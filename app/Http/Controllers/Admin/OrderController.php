<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryLog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', 'all'));
        $search = trim((string) $request->query('q', ''));

        $query = Order::with('items.product');

        if (in_array($status, ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $orders = $query->orderByDesc('created_at')->orderByDesc('id')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('admin.orders', compact('orders', 'products', 'status', 'search'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:100'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'business_type' => ['required', Rule::in(['hotel', 'restaurant', 'bakery', 'retail', 'individual'])],
            'delivery_address' => ['nullable', 'string', 'max:1000'],
            'delivery_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $qty = (int) $validated['quantity'];
        $availStock = (int) $product->stock_quantity;

        if ($availStock <= 0) {
            return back()->withInput()
                ->with('error', "Out of Stock Notification: \"{$product->name}\" currently has 0 {$product->unit} remaining. Please restock before dispatching.");
        }

        if ($qty > $availStock) {
            return back()->withInput()
                ->with('error', "Insufficient Stock Warning: Only {$availStock} {$product->unit} of \"{$product->name}\" left in stock.");
        }

        $updatedProduct = DB::transaction(function () use ($validated, $product, $qty) {
            $lockedProduct = Product::lockForUpdate()->findOrFail($product->id);
            $unitPrice = (float) $lockedProduct->price;
            $total = $qty * $unitPrice;

            $order = Order::create([
                'order_number' => 'BKB-'.date('Ymd').'-'.strtoupper(substr(uniqid(), -4)),
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_email' => $validated['customer_email'] ?? null,
                'business_type' => $validated['business_type'],
                'total_amount' => $total,
                'status' => 'pending',
                'payment_status' => 'pending',
                'delivery_address' => $validated['delivery_address'] ?? null,
                'delivery_date' => $validated['delivery_date'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $lockedProduct->id,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'total_price' => $total,
            ]);

            $prevStock = (int) $lockedProduct->stock_quantity;
            $newStock = max(0, $prevStock - $qty);
            $lockedProduct->update(['stock_quantity' => $newStock]);

            try {
                InventoryLog::create([
                    'product_id' => $lockedProduct->id,
                    'quantity_change' => $newStock - $prevStock,
                    'previous_quantity' => $prevStock,
                    'new_quantity' => $newStock,
                    'reason' => 'sale',
                    'reference_id' => $order->id,
                    'created_by' => Auth::id(),
                ]);
            } catch (\Throwable $e) {
                Log::warning('InventoryLog write skipped on order store: '.$e->getMessage());
            }

            return $lockedProduct->fresh();
        });

        $redirect = redirect()->route('admin.orders.index')
            ->with('success', 'Wholesale order recorded and inventory updated.');

        if ($updatedProduct->isOutOfStock()) {
            $redirect->with('stock_alert', "Out of Stock Notification: \"{$updatedProduct->name}\" just reached 0 {$updatedProduct->unit} remaining.")
                ->with('stock_alarm_trigger', true);
        } elseif ($updatedProduct->isLowStock()) {
            $redirect->with('stock_warning', "Low Stock Warning Alarm: \"{$updatedProduct->name}\" dropped to {$updatedProduct->stock_quantity} {$updatedProduct->unit} (below 10).")
                ->with('stock_alarm_trigger', true);
        }

        return $redirect;
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'])],
            'payment_status' => ['nullable', Rule::in(['pending', 'paid', 'partial'])],
        ]);

        $order->update([
            'status' => $validated['status'],
            'payment_status' => $validated['payment_status'] ?? $order->payment_status,
        ]);

        return redirect()->route('admin.orders.index')
            ->with('success', "Order {$order->order_number} updated.");
    }
}
