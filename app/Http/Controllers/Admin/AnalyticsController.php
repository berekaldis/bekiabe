<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyInfo;
use App\Models\ContactInquiry;
use App\Models\Order;
use App\Models\SiteSetting;
use App\Models\SiteVisit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(): View
    {
        $site = SiteSetting::allMap();
        $company = CompanyInfo::first();

        $today = Carbon::today()->toDateString();
        $last7 = Carbon::today()->subDays(6)->toDateString();
        $last14 = Carbon::today()->subDays(13)->toDateString();
        $last30 = Carbon::today()->subDays(29)->toDateString();

        $todayViews = 0;
        $views7d = 0;
        $unique7d = 0;
        $views30d = 0;
        $unique30d = 0;
        $orders30d = 0;
        $rawDaily = collect();
        $topPages = collect();
        $deviceRows = collect();
        $topReferrers = collect();

        try {
            $todayViews = SiteVisit::where('visit_date', $today)->count();
            $views7d = SiteVisit::where('visit_date', '>=', $last7)->count();
            $unique7d = SiteVisit::where('visit_date', '>=', $last7)->distinct('session_hash')->count('session_hash');
            $views30d = SiteVisit::where('visit_date', '>=', $last30)->count();
            $unique30d = SiteVisit::where('visit_date', '>=', $last30)->distinct('session_hash')->count('session_hash');

            $rawDaily = SiteVisit::where('visit_date', '>=', $last14)
                ->selectRaw('visit_date, COUNT(*) as views, COUNT(DISTINCT session_hash) as visitors')
                ->groupBy('visit_date')
                ->orderBy('visit_date')
                ->get()
                ->keyBy(fn ($r) => Carbon::parse($r->visit_date)->toDateString());

            $topPages = SiteVisit::where('visit_date', '>=', $last30)
                ->selectRaw('path, COUNT(*) as views, COUNT(DISTINCT session_hash) as visitors')
                ->groupBy('path')
                ->orderByDesc('views')
                ->take(8)
                ->get();

            $deviceRows = SiteVisit::where('visit_date', '>=', $last30)
                ->selectRaw('device_type, COUNT(*) as views')
                ->groupBy('device_type')
                ->pluck('views', 'device_type');

            $topReferrers = SiteVisit::where('visit_date', '>=', $last30)
                ->whereNotNull('referrer_host')
                ->where('referrer_host', '!=', '')
                ->selectRaw('referrer_host, COUNT(*) as views')
                ->groupBy('referrer_host')
                ->orderByDesc('views')
                ->take(6)
                ->get();
        } catch (\Throwable) {
        }

        try {
            $orders30d = Order::where('created_at', '>=', Carbon::now()->subDays(30))->count();
        } catch (\Throwable) {
        }

        $metrics = [
            'today_views' => $todayViews,
            'views_7d' => $views7d,
            'unique_7d' => $unique7d,
            'views_30d' => $views30d,
            'unique_30d' => $unique30d,
            'inquiries_30d' => ContactInquiry::where('created_at', '>=', Carbon::now()->subDays(30))->count(),
            'orders_30d' => $orders30d,
        ];

        $dailyChart = [];
        $maxViews = 1;
        for ($i = 13; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $key = $d->toDateString();
            $views = (int) ($rawDaily[$key]->views ?? 0);
            $visitors = (int) ($rawDaily[$key]->visitors ?? 0);
            if ($views > $maxViews) {
                $maxViews = $views;
            }
            $dailyChart[] = [
                'label' => $d->format('M d'),
                'views' => $views,
                'visitors' => $visitors,
            ];
        }

        $totalDeviceViews = max(1, (int) $deviceRows->sum());
        $devices = [
            ['label' => 'Desktop', 'count' => (int) ($deviceRows['desktop'] ?? 0), 'pct' => round((($deviceRows['desktop'] ?? 0) / $totalDeviceViews) * 100)],
            ['label' => 'Mobile', 'count' => (int) ($deviceRows['mobile'] ?? 0), 'pct' => round((($deviceRows['mobile'] ?? 0) / $totalDeviceViews) * 100)],
            ['label' => 'Tablet', 'count' => (int) ($deviceRows['tablet'] ?? 0), 'pct' => round((($deviceRows['tablet'] ?? 0) / $totalDeviceViews) * 100)],
        ];

        return view('admin.analytics', compact(
            'site',
            'company',
            'metrics',
            'dailyChart',
            'maxViews',
            'topPages',
            'devices',
            'topReferrers'
        ));
    }

    public function updateConfig(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'seo_ga_measurement_id' => ['nullable', 'string', 'max:40', 'regex:/^$|^(G|UA)-[A-Z0-9\-]+$/i'],
            'seo_gtm_id' => ['nullable', 'string', 'max:40', 'regex:/^$|^GTM-[A-Z0-9]+$/i'],
            'seo_google_verification' => ['nullable', 'string', 'max:255'],
            'seo_ga_enabled' => ['nullable', 'boolean'],
        ], [
            'seo_ga_measurement_id.regex' => 'GA4 Measurement ID must start with G- (e.g. G-XXXXXXXXXX).',
            'seo_gtm_id.regex' => 'Tag Manager ID must start with GTM- (e.g. GTM-XXXXXXX).',
        ]);

        SiteSetting::setValue('seo_ga_measurement_id', strtoupper(trim((string) ($validated['seo_ga_measurement_id'] ?? ''))), 'seo');
        SiteSetting::setValue('seo_gtm_id', strtoupper(trim((string) ($validated['seo_gtm_id'] ?? ''))), 'seo');
        SiteSetting::setValue('seo_google_verification', trim((string) ($validated['seo_google_verification'] ?? '')), 'seo');
        SiteSetting::setValue('seo_ga_enabled', $request->boolean('seo_ga_enabled') ? '1' : '0', 'seo');

        return redirect()->route('admin.analytics.index')
            ->with('success', 'Google Analytics (GA4) tracking settings updated.');
    }

    public function clearTraffic(): RedirectResponse
    {
        SiteVisit::truncate();

        return redirect()->route('admin.analytics.index')
            ->with('success', 'Local visitor log cleared.');
    }
}
