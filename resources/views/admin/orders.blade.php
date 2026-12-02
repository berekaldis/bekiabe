@extends('layouts.admin')

@section('title', 'Wholesale Orders — Admin Workspace')
@section('breadcrumb', 'Wholesale Orders')

@section('header_actions')
    <button type="button" data-modal-open="create-order-modal" class="cs-btn-primary text-xs">+ New Order</button>
@endsection

@section('content')
    <div class="space-y-6 max-w-7xl">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-zinc-950">Wholesale Orders</h1>
            <p class="text-sm text-zinc-500">Record B2B dispatches, deduct inventory automatically, and track payment completion.</p>
        </div>

        <form method="GET" action="{{ route('admin.orders.index') }}" class="cs-card p-4 grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-6">
                <input type="search" name="q" value="{{ $search }}" placeholder="Search order #, customer, phone..." class="cs-input">
            </div>
            <div class="sm:col-span-4">
                <select name="status" class="cs-input">
                    <option value="all">All Order Status</option>
                    @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2 flex gap-2">
                <button type="submit" class="cs-btn-secondary flex-1">Filter</button>
            </div>
        </form>

        <div class="cs-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-zinc-50 border-b border-zinc-200 text-xs text-zinc-500">
                        <tr>
                            <th class="text-left font-medium px-5 py-3">Order #</th>
                            <th class="text-left font-medium px-5 py-3">Customer</th>
                            <th class="text-left font-medium px-5 py-3">Items</th>
                            <th class="text-left font-medium px-5 py-3">Total (ETB)</th>
                            <th class="text-left font-medium px-5 py-3">Fulfillment &amp; Payment</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse($orders as $order)
                            <tr class="hover:bg-zinc-50/70 align-top">
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <p class="font-semibold text-zinc-950">{{ $order->order_number }}</p>
                                    <p class="text-[11px] text-zinc-500">{{ $order->created_at?->format('Y-m-d') }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-medium text-zinc-950">{{ $order->customer_name }}</p>
                                    <p class="text-xs text-zinc-500">{{ $order->customer_phone }} &middot; {{ ucfirst($order->business_type) }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-zinc-700 space-y-0.5">
                                    @foreach($order->items as $item)
                                        <p>{{ $item->product?->name ?? 'Item #' . $item->product_id }} &times; {{ $item->quantity }}</p>
                                    @endforeach
                                </td>
                                <td class="px-5 py-3.5 font-semibold text-zinc-950 whitespace-nowrap">ETB {{ number_format((float) $order->total_amount, 2) }}</td>
                                <td class="px-5 py-3.5">
                                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="flex flex-wrap items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="rounded-md border border-zinc-200 bg-white px-2 py-1 text-xs">
                                            @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'] as $st)
                                                <option value="{{ $st }}" @selected($order->status === $st)>{{ ucfirst($st) }}</option>
                                            @endforeach
                                        </select>
                                        <select name="payment_status" onchange="this.form.submit()" class="rounded-md border border-zinc-200 bg-white px-2 py-1 text-xs">
                                            @foreach(['pending', 'partial', 'paid'] as $pst)
                                                <option value="{{ $pst }}" @selected($order->payment_status === $pst)>Pay: {{ ucfirst($pst) }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-xs text-zinc-500">No wholesale orders recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="create-order-modal" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-950/60">
        <div class="cs-card w-full max-w-lg p-6 space-y-4 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-zinc-200 pb-3">
                <h2 class="text-base font-semibold text-zinc-950">Record Wholesale Order</h2>
                <button type="button" data-modal-close class="text-xs font-medium text-zinc-500 hover:text-zinc-950">Close</button>
            </div>
            <form method="POST" action="{{ route('admin.orders.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Customer / Business *</label>
                        <input name="customer_name" type="text" required class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Phone *</label>
                        <input name="customer_phone" type="text" required class="cs-input">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Business Type *</label>
                        <select name="business_type" class="cs-input">
                            <option value="hotel">Hotel</option>
                            <option value="bakery">Bakery</option>
                            <option value="restaurant">Restaurant</option>
                            <option value="retail">Retail</option>
                            <option value="individual">Individual</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Delivery Date</label>
                        <input name="delivery_date" type="date" class="cs-input">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Product *</label>
                        <select name="product_id" class="cs-input">
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}" @disabled($prod->isOutOfStock())>
                                    {{ $prod->name }} ({{ $prod->formatted_price }}) —
                                    @if($prod->isOutOfStock())
                                        OUT OF STOCK (0 {{ $prod->unit }})
                                    @elseif($prod->isLowStock())
                                        LOW: {{ $prod->stock_quantity }} {{ $prod->unit }}
                                    @else
                                        Stock: {{ $prod->stock_quantity }} {{ $prod->unit }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Quantity *</label>
                        <input name="quantity" type="number" min="1" value="1" required class="cs-input">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Delivery Address</label>
                    <input name="delivery_address" type="text" class="cs-input">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Notes</label>
                    <textarea name="notes" rows="2" class="cs-input"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-zinc-100">
                    <button type="button" data-modal-close class="cs-btn-secondary">Cancel</button>
                    <button type="submit" class="cs-btn-primary">Save Order</button>
                </div>
            </form>
        </div>
    </div>
@endsection
