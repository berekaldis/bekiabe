<?php

namespace App\Http\Controllers;

use App\Models\CompanyInfo;
use App\Models\CompanyStructure;
use App\Models\ContactInquiry;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\View;
use Illuminate\View\View as BladeView;

class PublicController extends Controller
{
    public function __construct()
    {
        try {
            $company = CompanyInfo::first();
            $site = SiteSetting::allMap();
            $productCategories = Product::where('is_active', true)
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->distinct()
                ->orderBy('category')
                ->pluck('category');

            View::share('company', $company);
            View::share('site', $site);
            View::share('navCategories', $productCategories);
        } catch (\Throwable) {
            View::share('company', null);
            View::share('site', SiteSetting::defaults());
            View::share('navCategories', collect());
        }
    }

    public function home(): BladeView
    {
        $featuredProducts = Product::where('is_active', true)
            ->orderByDesc('stock_quantity')
            ->orderBy('id')
            ->take(8)
            ->get();

        $allProductsCount = Product::where('is_active', true)->count();
        $categoriesCount = Product::where('is_active', true)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct('category')
            ->count('category');

        $services = Service::where('is_active', true)
            ->orderBy('id')
            ->take(6)
            ->get();

        $partners = Partner::where('is_active', true)
            ->orderBy('id')
            ->get();

        $spotlightProducts = Product::where('is_active', true)
            ->whereNotNull('image')
            ->orderBy('id')
            ->take(4)
            ->get();

        return view('public.home', compact(
            'featuredProducts',
            'allProductsCount',
            'categoriesCount',
            'services',
            'partners',
            'spotlightProducts'
        ));
    }

    public function about(): BladeView
    {
        $structureNodes = CompanyStructure::orderBy('level')
            ->orderBy('order_index')
            ->orderBy('id')
            ->get()
            ->groupBy('level');

        $stats = [
            'products' => Product::where('is_active', true)->count(),
            'services' => Service::where('is_active', true)->count(),
            'partners' => Partner::where('is_active', true)->count(),
            'categories' => Product::where('is_active', true)->distinct('category')->count('category'),
        ];

        return view('public.about', compact('structureNodes', 'stats'));
    }

    public function services(): BladeView
    {
        $services = Service::where('is_active', true)
            ->orderBy('id')
            ->get();

        $partners = Partner::where('is_active', true)
            ->orderBy('id')
            ->take(8)
            ->get();

        return view('public.services', compact('services', 'partners'));
    }

    public function products(Request $request): BladeView
    {
        $query = Product::where('is_active', true);

        $selectedCategory = trim((string) $request->query('category', ''));
        $search = trim((string) $request->query('q', ''));
        $sort = (string) $request->query('sort', 'featured');

        if ($selectedCategory !== '' && strtolower($selectedCategory) !== 'all') {
            $query->where('category', $selectedCategory);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            'stock_desc' => $query->orderBy('stock_quantity', 'desc'),
            default => $query->orderBy('id', 'asc'),
        };

        $products = $query->get();

        $categories = Product::where('is_active', true)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        return view('public.products', compact(
            'products',
            'categories',
            'selectedCategory',
            'search',
            'sort'
        ));
    }

    public function partners(Request $request): BladeView
    {
        $selectedType = trim((string) $request->query('type', 'all'));

        $query = Partner::where('is_active', true);
        if ($selectedType !== '' && $selectedType !== 'all' && array_key_exists($selectedType, Partner::TYPES)) {
            $query->where('type', $selectedType);
        }

        $partners = $query->orderBy('id')->get();
        $typeCounts = Partner::where('is_active', true)
            ->selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type');

        return view('public.partners', compact('partners', 'selectedType', 'typeCounts'));
    }

    public function contact(Request $request): BladeView
    {
        $services = Service::where('is_active', true)->orderBy('title')->pluck('title');
        $products = Product::where('is_active', true)->orderBy('name')->pluck('name');

        $prefillService = trim((string) $request->query('service', ''));
        $prefillProduct = trim((string) $request->query('product', ''));

        $prefillMessage = '';
        if ($prefillProduct !== '') {
            $prefillMessage = "Hello Bekiabe Trading PLC team,\n\nI would like to request wholesale pricing, lead time, and minimum order details for: {$prefillProduct}.\n\nPlease share your quotation and specification sheet.";
        }

        return view('public.contact', compact(
            'services',
            'products',
            'prefillService',
            'prefillProduct',
            'prefillMessage'
        ));
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:100'],
            'company' => ['nullable', 'string', 'max:255'],
            'service' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        ContactInquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? '',
            'company' => $validated['company'] ?? '',
            'service' => $validated['service'] ?? 'General Inquiry',
            'message' => $validated['message'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you. Your inquiry has been recorded and our commercial desk in Addis Ababa will respond promptly.');
    }

    public function sitemap(): Response
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'freq' => 'weekly'],
            ['loc' => route('products'), 'priority' => '0.9', 'freq' => 'daily'],
            ['loc' => route('services'), 'priority' => '0.8', 'freq' => 'monthly'],
            ['loc' => route('partners'), 'priority' => '0.8', 'freq' => 'weekly'],
            ['loc' => route('about'), 'priority' => '0.7', 'freq' => 'monthly'],
            ['loc' => route('contact'), 'priority' => '0.7', 'freq' => 'monthly'],
        ];

        $lastmod = now()->toAtomString();
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.e($u['loc'])."</loc>\n";
            $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "    <changefreq>{$u['freq']}</changefreq>\n";
            $xml .= "    <priority>{$u['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin\nSitemap: ".route('sitemap')."\n";

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
