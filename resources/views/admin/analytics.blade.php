@extends('layouts.admin')

@section('title', 'Google Analytics — Bekiabe Portal')
@section('breadcrumb', 'Google Analytics')

@section('header_actions')
    <a href="https://analytics.google.com/" target="_blank" rel="noopener noreferrer" class="cs-btn-secondary text-xs">Open Google Analytics &rarr;</a>
@endsection

@section('content')
    @php
        $gaId = trim((string) ($site['seo_ga_measurement_id'] ?? ''));
        $gtmId = trim((string) ($site['seo_gtm_id'] ?? ''));
        $gaActive = ($site['seo_ga_enabled'] ?? '1') === '1' && $gaId !== '';
    @endphp

    <div class="space-y-6 max-w-6xl mx-auto">
        <!-- Header & Status Badge -->
        <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-[var(--ict-border)]">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl font-bold tracking-tight text-[var(--ict-text)]">Google Analytics &amp; Traffic Insights</h1>
                    @if($gaActive)
                        <span class="rounded-full bg-emerald-600/10 text-emerald-700 dark:text-emerald-300 border border-emerald-600/25 px-2.5 py-0.5 text-xs font-semibold">
                            GA4 Active ({{ $gaId }})
                        </span>
                    @else
                        <span class="rounded-full bg-amber-700/10 text-amber-800 dark:text-amber-300 border border-amber-700/25 px-2.5 py-0.5 text-xs font-semibold">
                            GA4 Tag Not Configured
                        </span>
                    @endif
                </div>
                <p class="text-xs text-[var(--ict-muted)] mt-0.5">Connect your Google Analytics 4 (`gtag.js`) property and inspect built-in visitor telemetry across public pages.</p>
            </div>
        </div>

        <!-- GA4 Configuration Card -->
        <div class="cs-card p-5 sm:p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[var(--ict-border)] pb-3">
                <div>
                    <h2 class="text-sm font-semibold text-[var(--ict-text)]">Google Analytics 4 &amp; Search Console Setup</h2>
                    <p class="text-xs text-[var(--ict-muted)]">Automatically injects Google Analytics (`gtag.js`) across all public routes (`/`, `/products`, `/services`, `/partners`, `/about`, `/contact`) while excluding `/admin/*`.</p>
                </div>
                <a href="https://search.google.com/search-console" target="_blank" rel="noopener noreferrer" class="text-xs font-medium text-amber-800 dark:text-amber-300 hover:underline">
                    Search Console &rarr;
                </a>
            </div>

            <form method="POST" action="{{ route('admin.analytics.config') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="seo_ga_measurement_id" class="block text-xs font-medium mb-1">GA4 Measurement ID</label>
                        <input id="seo_ga_measurement_id" name="seo_ga_measurement_id" type="text" value="{{ old('seo_ga_measurement_id', $gaId) }}" placeholder="G-XXXXXXXXXX" class="cs-input font-mono text-xs">
                    </div>
                    <div>
                        <label for="seo_gtm_id" class="block text-xs font-medium mb-1">Google Tag Manager ID (Optional)</label>
                        <input id="seo_gtm_id" name="seo_gtm_id" type="text" value="{{ old('seo_gtm_id', $gtmId) }}" placeholder="GTM-XXXXXXX" class="cs-input font-mono text-xs">
                    </div>
                    <div>
                        <label for="seo_google_verification" class="block text-xs font-medium mb-1">Google Site Verification Code</label>
                        <input id="seo_google_verification" name="seo_google_verification" type="text" value="{{ old('seo_google_verification', $site['seo_google_verification'] ?? '') }}" placeholder="Verification meta token" class="cs-input font-mono text-xs">
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                    <label class="flex items-center gap-2 text-xs text-[var(--ict-text)] cursor-pointer">
                        <input type="checkbox" name="seo_ga_enabled" value="1" @checked(($site['seo_ga_enabled'] ?? '1') === '1') class="rounded border-[var(--ict-border)]">
                        <span>Enable Google Analytics script on public pages</span>
                    </label>
                    <button type="submit" class="cs-btn-primary text-xs">Save Tracking Settings</button>
                </div>
            </form>
        </div>

        <!-- 4 Live Traffic KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="cs-card p-5 space-y-1">
                <p class="text-xs font-medium text-[var(--ict-muted)]">Today's Pageviews</p>
                <p class="text-2xl font-bold text-[var(--ict-text)]">{{ number_format($metrics['today_views']) }}</p>
                <p class="text-xs text-[var(--ict-muted)]">Public site visits today</p>
            </div>
            <div class="cs-card p-5 space-y-1">
                <p class="text-xs font-medium text-[var(--ict-muted)]">Last 7 Days</p>
                <p class="text-2xl font-bold text-[var(--ict-text)]">{{ number_format($metrics['views_7d']) }}</p>
                <p class="text-xs text-amber-800 dark:text-amber-300">{{ number_format($metrics['unique_7d']) }} unique visitors</p>
            </div>
            <div class="cs-card p-5 space-y-1">
                <p class="text-xs font-medium text-[var(--ict-muted)]">Last 30 Days</p>
                <p class="text-2xl font-bold text-[var(--ict-text)]">{{ number_format($metrics['views_30d']) }}</p>
                <p class="text-xs text-amber-800 dark:text-amber-300">{{ number_format($metrics['unique_30d']) }} unique visitors</p>
            </div>
            <div class="cs-card p-5 space-y-1">
                <p class="text-xs font-medium text-[var(--ict-muted)]">30-Day Conversions</p>
                <p class="text-2xl font-bold text-emerald-700 dark:text-emerald-300">{{ $metrics['inquiries_30d'] + $metrics['orders_30d'] }}</p>
                <p class="text-xs text-[var(--ict-muted)]">{{ $metrics['inquiries_30d'] }} inquiries &middot; {{ $metrics['orders_30d'] }} orders</p>
            </div>
        </div>

        <!-- 14-Day Traffic Bar Chart -->
        <div class="cs-card p-5 sm:p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-[var(--ict-text)]">14-Day Public Traffic Trend</h2>
                    <p class="text-xs text-[var(--ict-muted)]">Daily non-bot pageviews recorded across public pages</p>
                </div>
                <form method="POST" action="{{ route('admin.analytics.clear') }}" onsubmit="return confirm('Clear all local traffic logs?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-medium text-[var(--ict-muted)] hover:text-red-600">Reset Local Log</button>
                </form>
            </div>

            <div class="h-44 flex items-end gap-1.5 sm:gap-2.5 pt-4 border-b border-[var(--ict-border)] pb-2 overflow-x-auto">
                @foreach($dailyChart as $day)
                    @php
                        $pct = $maxViews > 0 ? max(6, round(($day['views'] / $maxViews) * 100)) : 6;
                    @endphp
                    <div class="flex-1 min-w-[24px] flex flex-col items-center justify-end h-full gap-1.5 group" title="{{ $day['label'] }}: {{ $day['views'] }} views ({{ $day['visitors'] }} visitors)">
                        <span class="text-[10px] font-semibold text-[var(--ict-muted)] opacity-80 group-hover:opacity-100">{{ $day['views'] }}</span>
                        <div class="w-full max-w-[34px] rounded-t-md bg-amber-700/80 dark:bg-amber-500/80 group-hover:bg-amber-600 transition-all" style="height: {{ $day['views'] > 0 ? $pct : 4 }}%;"></div>
                    </div>
                @endforeach
            </div>
            <div class="flex items-center justify-between gap-1.5 sm:gap-2.5 text-[10px] text-[var(--ict-muted)] overflow-x-auto">
                @foreach($dailyChart as $day)
                    <span class="flex-1 min-w-[24px] text-center truncate">{{ $day['label'] }}</span>
                @endforeach
            </div>
        </div>

        <!-- Top Pages, Devices & Referrers -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Top Pages -->
            <div class="lg:col-span-6 cs-card overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[var(--ict-border)]">
                    <h2 class="text-sm font-semibold text-[var(--ict-text)]">Top Visited Pages (30 Days)</h2>
                </div>
                <div class="divide-y divide-[var(--ict-border)]">
                    @forelse($topPages as $pg)
                        <div class="px-5 py-3 flex items-center justify-between gap-3 text-sm">
                            <span class="font-mono text-xs text-[var(--ict-text)] truncate">{{ $pg->path }}</span>
                            <span class="text-xs text-[var(--ict-muted)] shrink-0">
                                <strong class="text-[var(--ict-text)]">{{ number_format($pg->views) }}</strong> views &middot; {{ $pg->visitors }} unique
                            </span>
                        </div>
                    @empty
                        <p class="px-5 py-8 text-center text-xs text-[var(--ict-muted)]">No visits recorded yet. Visit public pages to populate analytics.</p>
                    @endforelse
                </div>
            </div>

            <!-- Devices & Referrers -->
            <div class="lg:col-span-6 space-y-5">
                <div class="cs-card p-5 space-y-3">
                    <h2 class="text-sm font-semibold text-[var(--ict-text)]">Visitor Devices (30 Days)</h2>
                    <div class="space-y-2.5">
                        @foreach($devices as $dev)
                            <div class="space-y-1">
                                <div class="flex justify-between text-xs">
                                    <span class="font-medium text-[var(--ict-text)]">{{ $dev['label'] }}</span>
                                    <span class="text-[var(--ict-muted)]">{{ $dev['count'] }} ({{ $dev['pct'] }}%)</span>
                                </div>
                                <div class="h-2 rounded-full bg-amber-700/10 overflow-hidden">
                                    <div class="h-full rounded-full bg-amber-700 dark:bg-amber-500" style="width: {{ $dev['pct'] }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="cs-card overflow-hidden">
                    <div class="px-5 py-3 border-b border-[var(--ict-border)]">
                        <h2 class="text-sm font-semibold text-[var(--ict-text)]">Top External Referrers</h2>
                    </div>
                    <div class="divide-y divide-[var(--ict-border)]">
                        @forelse($topReferrers as $ref)
                            <div class="px-5 py-2.5 flex items-center justify-between text-xs">
                                <span class="font-medium text-[var(--ict-text)]">{{ $ref->referrer_host }}</span>
                                <span class="text-[var(--ict-muted)]">{{ number_format($ref->views) }} visits</span>
                            </div>
                        @empty
                            <p class="px-5 py-5 text-center text-xs text-[var(--ict-muted)]">No external referrers logged yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
