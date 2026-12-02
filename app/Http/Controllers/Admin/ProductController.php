<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryLog;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query();

        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($category !== '' && $category !== 'all') {
            $query->where('category', $category);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        } elseif ($status === 'out') {
            $query->outOfStock();
        } elseif ($status === 'low') {
            $query->lowStock();
        }

        $products = $query->orderByDesc('id')->get();
        $outOfStockCount = Product::outOfStock()->count();
        $lowStockCount = Product::lowStock()->count();
        $categories = Product::whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('admin.products', compact(
            'products',
            'categories',
            'search',
            'category',
            'status',
            'outOfStockCount',
            'lowStockCount'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'category' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_path' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = trim((string) ($validated['image_path'] ?? ''));
        if ($request->hasFile('image')) {
            $imagePath = $this->storeImage($request->file('image'), $validated['name']);
        }

        $stockQty = (int) ($validated['stock_quantity'] ?? 0);

        $product = Product::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? '',
            'category' => $validated['category'],
            'price' => $validated['price'],
            'unit' => $validated['unit'],
            'stock_quantity' => $stockQty,
            'image' => $imagePath ?: null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($stockQty > 0) {
            InventoryLog::create([
                'product_id' => $product->id,
                'quantity_change' => $stockQty,
                'previous_quantity' => 0,
                'new_quantity' => $stockQty,
                'reason' => 'restock',
                'created_by' => Auth::id(),
            ]);
        }

        return $this->redirectWithStockStatus($product, "Product \"{$product->name}\" created.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'category' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_path' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            $imagePath = $this->storeImage($request->file('image'), $validated['name']);
        } elseif (! empty($validated['image_path'])) {
            $imagePath = trim((string) $validated['image_path']);
        }

        $prevQty = (int) $product->stock_quantity;
        $newQty = isset($validated['stock_quantity']) ? (int) $validated['stock_quantity'] : $prevQty;

        $product->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? '',
            'category' => $validated['category'],
            'price' => $validated['price'],
            'unit' => $validated['unit'],
            'stock_quantity' => $newQty,
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($newQty !== $prevQty) {
            InventoryLog::create([
                'product_id' => $product->id,
                'quantity_change' => $newQty - $prevQty,
                'previous_quantity' => $prevQty,
                'new_quantity' => $newQty,
                'reason' => $newQty > $prevQty ? 'restock' : 'adjustment',
                'created_by' => Auth::id(),
            ]);
        }

        return $this->redirectWithStockStatus($product, "Product \"{$product->name}\" updated.");
    }

    private function redirectWithStockStatus(Product $product, string $successMessage): RedirectResponse
    {
        $redirect = redirect()->route('admin.products.index')->with('success', $successMessage);

        if ($product->isOutOfStock()) {
            $redirect->with('stock_alert', "Out of Stock Notification: \"{$product->name}\" has 0 {$product->unit} in stock.")
                ->with('stock_alarm_trigger', true);
        } elseif ($product->isLowStock()) {
            $redirect->with('stock_warning', "Low Stock Warning Alarm: \"{$product->name}\" has only {$product->stock_quantity} {$product->unit} left (below 10).")
                ->with('stock_alarm_trigger', true);
        }

        return $redirect;
    }

    public function toggle(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        return redirect()->route('admin.products.index')
            ->with('success', "Product \"{$product->name}\" status updated.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "Product \"{$name}\" removed.");
    }

    private function storeImage(\Illuminate\Http\UploadedFile $file, string $name): string
    {
        $dir = public_path('images/products');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = Str::slug($name).'-'.time().'.'.$ext;
        $file->move($dir, $filename);

        return 'images/products/'.$filename;
    }
}
