<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryLog;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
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
        $validated = $request->validate($this->validationRules());

        $imagePath = trim((string) ($validated['image_path'] ?? ''));
        if ($request->hasFile('image')) {
            if (! $this->hasValidImageExtension($request->file('image'))) {
                return back()->withInput()->with('error', 'Product photo must be JPG, JPEG, PNG, or WEBP.');
            }
            try {
                $imagePath = $this->storeImage($request->file('image'), $validated['name']);
            } catch (\Throwable $e) {
                Log::warning('Product image upload failed on store: '.$e->getMessage());

                return back()->withInput()->with('error', 'Could not save uploaded product image. Check folder permissions or use Image Path.');
            }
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
            $this->recordInventoryLog($product->id, $stockQty, 0, $stockQty, 'restock');
        }

        return $this->redirectWithStockStatus($product, "Product \"{$product->name}\" created.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            if (! $this->hasValidImageExtension($request->file('image'))) {
                return back()->withInput()->with('error', 'Product photo must be JPG, JPEG, PNG, or WEBP.');
            }
            try {
                $imagePath = $this->storeImage($request->file('image'), $validated['name']);
            } catch (\Throwable $e) {
                Log::warning('Product image upload failed on update: '.$e->getMessage());

                return back()->withInput()->with('error', 'Could not save uploaded product image. Check folder permissions or use Image Path.');
            }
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
            $this->recordInventoryLog(
                $product->id,
                $newQty - $prevQty,
                $prevQty,
                $newQty,
                $newQty > $prevQty ? 'restock' : 'adjustment'
            );
        }

        return $this->redirectWithStockStatus($product, "Product \"{$product->name}\" updated.");
    }

    private function validationRules(): array
    {
        $imageRule = extension_loaded('fileinfo')
            ? ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']
            : ['nullable', 'file', 'max:4096'];

        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'category' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'image' => $imageRule,
            'image_path' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    private function hasValidImageExtension(\Illuminate\Http\UploadedFile $file): bool
    {
        $ext = strtolower($file->getClientOriginalExtension());

        return in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true);
    }

    private function recordInventoryLog(int $productId, int $change, int $previousQty, int $newQty, string $reason): void
    {
        try {
            InventoryLog::create([
                'product_id' => $productId,
                'quantity_change' => $change,
                'previous_quantity' => $previousQty,
                'new_quantity' => $newQty,
                'reason' => $reason,
                'created_by' => Auth::id(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('InventoryLog write skipped: '.$e->getMessage());
        }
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
