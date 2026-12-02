@extends('layouts.admin')

@section('title', 'Operations Analytics — Bekiabe Portal')
@section('breadcrumb', 'Operations Analytics')

@section('content')
    <div class="space-y-6 max-w-6xl mx-auto">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-[var(--ict-text)]">Operations Analytics</h1>
                <p class="text-xs text-[var(--ict-muted)] mt-0.5">Simple snapshot of active products, open inquiries, and wholesale orders.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.products.index') }}" class="cs-btn-secondary text-xs">Products</a>
                <a href="{{ route('admin.orders.index') }}" class="cs-btn-primary text-xs">Orders</a>
            </div>
        </div>

        <!-- 4 Clean KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="cs-card p-5 space-y-1">
                <p class="text-xs font-medium text-[var(--ict-muted)]">Active Products</p>
                <p class="text-2xl font-bold text-[var(--ict-text)]">{{ $stats['products_active'] }}</p>
                @if($stats['out_of_stock'] > 0)
                    <p class="text-xs font-semibold text-red-600 dark:text-red-400">
                        {{ $stats['out_of_stock'] }} out of stock (0)@if($stats['low_stock'] > 0) &middot; {{ $stats['low_stock'] }} low (&lt;10)@endif
                    </p>
                @elseif($stats['low_stock'] > 0)
                    <p class="text-xs font-semibold text-amber-700 dark:text-amber-300">
                        {{ $stats['low_stock'] }} low stock warning (&lt;10)
                    </p>
                @else
                    <p class="text-xs text-emerald-700 dark:text-emerald-300">
                        All active stock &ge; 10
                    </p>
                @endif
            </div>

            <div class="cs-card p-5 space-y-1">
                <p class="text-xs font-medium text-[var(--ict-muted)]">Pending Inquiries</p>
                <p class="text-2xl font-bold text-[var(--ict-text)]">{{ $stats['inquiries_pending'] }}</p>
                <p class="text-xs text-[var(--ict-muted)]">{{ $stats['inquiries_total'] }} total received</p>
            </div>

            <div class="cs-card p-5 space-y-1">
                <p class="text-xs font-medium text-[var(--ict-muted)]">Wholesale Orders</p>
                <p class="text-2xl font-bold text-[var(--ict-text)]">{{ $stats['orders_total'] }}</p>
                <p class="text-xs text-[var(--ict-muted)]">{{ $stats['orders_pending'] }} in progress</p>
            </div>

            <div class="cs-card p-5 space-y-1">
                <p class="text-xs font-medium text-[var(--ict-muted)]">Order Revenue</p>
                <p class="text-2xl font-bold text-amber-800 dark:text-amber-300">ETB {{ number_format($stats['orders_revenue'], 2) }}</p>
                <p class="text-xs text-[var(--ict-muted)]">{{ $stats['partners_total'] }} active partners</p>
            </div>
        </div>

        <!-- Two Simple Lists -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Recent Inquiries -->
            <div class="lg:col-span-7 cs-card overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[var(--ict-border)] flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-[var(--ict-text)]">Recent Inquiries</h2>
                    <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-medium text-amber-800 dark:text-amber-300 hover:underline">View all</a>
                </div>
                <div class="divide-y divide-[var(--ict-border)]">
                    @forelse($recentInquiries->take(5) as $inq)
                        <div class="px-5 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-[var(--ict-text)] truncate">{{ $inq->name }}</p>
                                <p class="text-xs text-[var(--ict-muted)] truncate">{{ $inq->service ?: ($inq->company ?: $inq->email) }}</p>
                            </div>
                            <span class="shrink-0 rounded-full border px-2.5 py-0.5 text-[11px] font-medium {{ $inq->status === 'completed' ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : 'border-amber-600/30 bg-amber-600/10 text-amber-800 dark:text-amber-300' }}">
                                {{ ucfirst($inq->status) }}
                            </span>
                        </div>
                    @empty
                        <p class="px-5 py-8 text-center text-xs text-[var(--ict-muted)]">No inquiries recorded yet.</p>
                    @endforelse
                </div>
            </div>

            <!-- Low Stock Watchlist -->
            <div class="lg:col-span-5 cs-card overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[var(--ict-border)] flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-[var(--ict-text)]">Stock Watch (&lt; 10 &amp; Out)</h2>
                    <a href="{{ route('admin.products.index', ['status' => $stats['out_of_stock'] > 0 ? 'out' : 'low']) }}" class="text-xs font-medium text-amber-800 dark:text-amber-300 hover:underline">Manage</a>
                </div>
                <div class="divide-y divide-[var(--ict-border)]">
                    @forelse($lowStockProducts->take(6) as $item)
                        <div class="px-5 py-3 flex items-center justify-between gap-3">
                            <span class="text-sm font-medium text-[var(--ict-text)] truncate">{{ $item->name }}</span>
                            @if($item->isOutOfStock())
                                <span class="shrink-0 rounded-full bg-red-600 text-white px-2.5 py-0.5 text-[11px] font-bold">
                                    Out of Stock (0 {{ $item->unit }})
                                </span>
                            @else
                                <span class="shrink-0 inline-flex items-center gap-1 rounded-full bg-amber-500/15 border border-amber-500/30 text-amber-800 dark:text-amber-300 px-2.5 py-0.5 text-[11px] font-semibold">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-600 animate-ping"></span>
                                    Warning: {{ $item->stock_quantity }} {{ $item->unit }}
                                </span>
                            @endif
                        </div>
                    @empty
                        <p class="px-5 py-8 text-center text-xs text-[var(--ict-muted)]">All active products have 10+ stock.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
