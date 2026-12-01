@extends('layouts.admin')

@section('title', 'Dashboard — Admin Workspace')
@section('breadcrumb', 'Dashboard')

@section('header_actions')
    <a href="{{ route('admin.content.index') }}" class="cs-btn-secondary text-xs">Site Content &amp; SEO</a>
    <a href="{{ route('admin.products.index') }}" class="cs-btn-secondary text-xs">Manage Catalog</a>
    <a href="{{ route('admin.orders.index') }}" class="cs-btn-primary text-xs">Record Order</a>
@endsection

@section('content')
    <div class="space-y-6 max-w-7xl">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-zinc-950">Operations Overview</h1>
            <p class="text-sm text-zinc-500 mt-0.5">Live inventory, wholesale orders, and customer inquiry queue.</p>
        </div>

        <!-- 4 Neutral Company-System KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="cs-card p-5 space-y-1">
                <p class="text-xs font-medium text-zinc-500">Active Products</p>
                <p class="text-2xl font-semibold tracking-tight text-zinc-950">{{ $stats['products_active'] }} <span class="text-xs font-normal text-zinc-400">/ {{ $stats['products_total'] }} total</span></p>
                <p class="text-xs {{ $stats['low_stock'] > 0 ? 'text-amber-600' : 'text-emerald-600' }}">{{ $stats['low_stock'] }} low-stock items (&le; 25)</p>
            </div>

            <div class="cs-card p-5 space-y-1">
                <p class="text-xs font-medium text-zinc-500">Pending Inquiries</p>
                <p class="text-2xl font-semibold tracking-tight text-zinc-950">{{ $stats['inquiries_pending'] }}</p>
                <p class="text-xs text-zinc-500">{{ $stats['inquiries_total'] }} total submissions</p>
            </div>

            <div class="cs-card p-5 space-y-1">
                <p class="text-xs font-medium text-zinc-500">Wholesale Orders</p>
                <p class="text-2xl font-semibold tracking-tight text-zinc-950">{{ $stats['orders_total'] }}</p>
                <p class="text-xs text-zinc-500">{{ $stats['orders_pending'] }} active pipeline</p>
            </div>

            <div class="cs-card p-5 space-y-1">
                <p class="text-xs font-medium text-zinc-500">Order Volume (ETB)</p>
                <p class="text-2xl font-semibold tracking-tight text-zinc-950">ETB {{ number_format($stats['orders_revenue'], 2) }}</p>
                <p class="text-xs text-zinc-500">{{ $stats['partners_total'] }} partners &middot; {{ $stats['services_total'] }} services</p>
            </div>
        </div>

        <!-- Main Tables Split -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Recent Inquiries -->
            <div class="lg:col-span-7 cs-card overflow-hidden">
                <div class="px-5 py-4 border-b border-zinc-200 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-zinc-950">Recent Inquiries</h2>
                        <p class="text-xs text-zinc-500">Incoming requests from public contact &amp; quotation forms</p>
                    </div>
                    <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-medium text-zinc-700 hover:text-zinc-950">View all &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-zinc-50/80 border-b border-zinc-200 text-xs text-zinc-500">
                            <tr>
                                <th class="text-left font-medium px-5 py-2.5">Contact</th>
                                <th class="text-left font-medium px-5 py-2.5">Topic</th>
                                <th class="text-left font-medium px-5 py-2.5">Status</th>
                                <th class="text-right font-medium px-5 py-2.5">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            @forelse($recentInquiries as $inq)
                                <tr class="hover:bg-zinc-50/70">
                                    <td class="px-5 py-3">
                                        <p class="font-medium text-zinc-950">{{ $inq->name }}</p>
                                        <p class="text-xs text-zinc-500">{{ $inq->company ?: $inq->email }}</p>
                                    </td>
                                    <td class="px-5 py-3 text-xs text-zinc-600">{{ $inq->service ?: 'General' }}</td>
                                    <td class="px-5 py-3">
                                        @php
                                            $badge = match($inq->status) {
                                                'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                'processing' => 'bg-blue-50 text-blue-700 border-blue-200',
                                                default => 'bg-amber-50 text-amber-700 border-amber-200',
                                            };
                                        @endphp
                                        <span class="inline-flex rounded-full border px-2.5 py-0.5 text-[11px] font-medium {{ $badge }}">{{ ucfirst($inq->status) }}</span>
                                    </td>
                                    <td class="px-5 py-3 text-right text-xs text-zinc-500">{{ $inq->created_at?->format('M d') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-8 text-center text-xs text-zinc-400">No inquiries yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Low Stock & Category Snapshot -->
            <div class="lg:col-span-5 space-y-6">
                <div class="cs-card overflow-hidden">
                    <div class="px-5 py-4 border-b border-zinc-200 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-semibold text-zinc-950">Stock Watchlist</h2>
                            <p class="text-xs text-zinc-500">Lowest current inventory counts</p>
                        </div>
                        <a href="{{ route('admin.products.index', ['status' => 'low']) }}" class="text-xs font-medium text-zinc-700 hover:text-zinc-950">Manage</a>
                    </div>
                    <div class="divide-y divide-zinc-100">
                        @foreach($lowStockProducts as $item)
                            <div class="px-5 py-3 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="h-8 w-8 rounded-md object-cover border border-zinc-200 bg-zinc-100 shrink-0">
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-zinc-950 truncate">{{ $item->name }}</p>
                                        <p class="text-[11px] text-zinc-500">{{ $item->category }}</p>
                                    </div>
                                </div>
                                <span class="text-xs font-semibold {{ $item->stock_quantity <= 25 ? 'text-amber-700' : 'text-zinc-700' }} shrink-0">
                                    {{ $item->stock_quantity }} {{ $item->unit }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="cs-card p-5 space-y-3">
                    <h2 class="text-sm font-semibold text-zinc-950">Catalog Categories</h2>
                    <div class="space-y-2.5">
                        @foreach($categoryBreakdown as $row)
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-zinc-700">{{ $row->category }}</span>
                                <span class="text-zinc-500">{{ $row->count }} SKUs &middot; {{ number_format($row->stock_sum) }} units</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
