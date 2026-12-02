<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    @php
        $brandName = $company->name ?? 'Bekiabe Trading PLC';
        $logoAsset = asset($company->logo ?: 'images/brand/bekiabe-logo.png');
        $metaDesc = trim((string) $__env->yieldContent('meta_description')) ?: ($site['seo_meta_description'] ?? $company->description ?? 'Wholesale food ingredients in Addis Ababa, Ethiopia.');
        $metaKeywords = $site['seo_meta_keywords'] ?? 'Bekiabe Trading PLC, food ingredients Ethiopia, wholesale bakery ingredients Addis Ababa';
        $metaRobots = $site['seo_robots'] ?? 'index, follow';
        $ogImage = asset($site['seo_og_image'] ?? 'images/hero/hero-slide-1.jpg');
        $pageTitle = trim((string) $__env->yieldContent('title')) ?: ($site['seo_title_suffix'] ?? $brandName);
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    @if(! empty($metaKeywords))
        <meta name="keywords" content="{{ $metaKeywords }}">
    @endif
    <meta name="robots" content="{{ $metaRobots }}">
    <link rel="canonical" href="{{ url()->current() }}">
    @if(! empty($site['seo_google_verification']))
        <meta name="google-site-verification" content="{{ $site['seo_google_verification'] }}">
    @endif

    <!-- Open Graph & Social SEO -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $brandName }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <!-- Circular Dark-Backed Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/brand/bekiabe-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/bekiabe-favicon.png') }}?v=2">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..500&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Structured Data (Schema.org WholesaleStore) -->
    @php
        $schemaOrg = [
            '@context' => 'https://schema.org',
            '@type' => 'WholesaleStore',
            'name' => $brandName,
            'description' => $metaDesc,
            'url' => url('/'),
            'logo' => $logoAsset,
            'image' => $ogImage,
            'telephone' => $company->phone ?? '+251 11 000 0000',
            'email' => $company->email ?? 'info@bekiabetrading.com',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $company->location ?? 'Addis Ababa',
                'addressCountry' => 'ET',
            ],
            'slogan' => $company->motto ?? 'Peaceful Progress, Trusted Quality',
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($schemaOrg, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        $gaEnabled = ($site['seo_ga_enabled'] ?? '1') === '1';
        $gaId = trim((string) ($site['seo_ga_measurement_id'] ?? ''));
        $gtmId = trim((string) ($site['seo_gtm_id'] ?? ''));
    @endphp

    @if($gaEnabled && $gaId !== '')
        <!-- Google Analytics (GA4) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($gaId) }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @json($gaId));
        </script>
    @endif

    @if($gaEnabled && $gtmId !== '')
        <!-- Google Tag Manager -->
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',@json($gtmId));</script>
    @endif
</head>
<body class="bg-[#F3EFE6] text-[#14201B] antialiased selection:bg-[#10241D] selection:text-[#F5D07A] flex min-h-screen flex-col overflow-x-clip">

    <!-- Responsive Single-Row Frosted Header -->
    <header id="site-navbar" class="sticky top-0 z-50 border-b border-[#DCD5C7]/80 bg-[#F3EFE6]/90 backdrop-blur-xl transition-all duration-300">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 sm:h-18 items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group min-w-0">
                    <span class="h-11 w-11 sm:h-12 sm:w-12 rounded-full bg-[#10241D] ring-1 ring-[#C98A2B]/50 shadow-sm overflow-hidden flex items-center justify-center p-1 shrink-0 transition-transform duration-300 group-hover:scale-105">
                        <img src="{{ $logoAsset }}" alt="{{ $brandName }} Logo" class="h-full w-full object-contain rounded-full">
                    </span>
                    <span class="text-sm sm:text-base font-bold tracking-tight text-[#10241D] truncate font-display">
                        {{ $brandName }}
                    </span>
                </a>

                <nav class="hidden md:flex items-center gap-6 lg:gap-8" aria-label="Main Navigation">
                    @php
                        $navLinks = [
                            ['route' => 'home', 'label' => 'Home'],
                            ['route' => 'products', 'label' => 'Ingredients'],
                            ['route' => 'services', 'label' => 'How We Help'],
                            ['route' => 'partners', 'label' => 'Partners'],
                            ['route' => 'about', 'label' => 'Our Story'],
                            ['route' => 'contact', 'label' => 'Talk to Us'],
                        ];
                    @endphp
                    @foreach($navLinks as $item)
                        @php $active = request()->routeIs($item['route']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="rounded-full px-3.5 py-1.5 text-sm transition-all duration-200 {{ $active ? 'bg-[#10241D] text-[#FAF7F0] font-semibold shadow-xs' : 'text-[#424E49] hover:bg-[#EAE4D7] hover:text-[#10241D]' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-2.5 shrink-0">
                    <a href="{{ route('contact') }}" class="hidden sm:inline-flex items-center justify-center rounded-full bg-[#10241D] px-5 py-2.5 text-xs font-semibold text-[#FAF7F0] transition-all duration-300 hover:bg-[#1C3D31] hover:-translate-y-0.5 shadow-sm">
                        Request Quote
                    </a>
                    <button id="mobile-menu-toggle" type="button" aria-expanded="false" class="md:hidden rounded-full border border-[#CFC6B4] bg-[#FAF7F0] px-4 py-2 text-xs font-semibold text-[#10241D] min-h-[38px]">
                        Menu
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Drawer -->
        <div id="mobile-menu-drawer" class="hidden md:hidden border-t border-[#DCD5C7] bg-[#FAF7F0]">
            <div class="mx-auto max-w-6xl px-4 py-4 space-y-1">
                <a href="{{ route('home') }}" class="block rounded-xl px-3.5 py-2.5 text-sm {{ request()->routeIs('home') ? 'bg-[#EAE4D6] font-semibold text-[#10241D]' : 'text-[#424E49]' }}">Home</a>
                <a href="{{ route('products') }}" class="block rounded-xl px-3.5 py-2.5 text-sm {{ request()->routeIs('products') ? 'bg-[#EAE4D6] font-semibold text-[#10241D]' : 'text-[#424E49]' }}">Ingredients</a>
                <a href="{{ route('services') }}" class="block rounded-xl px-3.5 py-2.5 text-sm {{ request()->routeIs('services') ? 'bg-[#EAE4D6] font-semibold text-[#10241D]' : 'text-[#424E49]' }}">How We Help</a>
                <a href="{{ route('partners') }}" class="block rounded-xl px-3.5 py-2.5 text-sm {{ request()->routeIs('partners') ? 'bg-[#EAE4D6] font-semibold text-[#10241D]' : 'text-[#424E49]' }}">Partners</a>
                <a href="{{ route('about') }}" class="block rounded-xl px-3.5 py-2.5 text-sm {{ request()->routeIs('about') ? 'bg-[#EAE4D6] font-semibold text-[#10241D]' : 'text-[#424E49]' }}">Our Story</a>
                <a href="{{ route('contact') }}" class="block rounded-xl px-3.5 py-2.5 text-sm {{ request()->routeIs('contact') ? 'bg-[#EAE4D6] font-semibold text-[#10241D]' : 'text-[#424E49]' }}">Talk to Us</a>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Warm, Humanized Footer with F12 ICT Solution Credit (Zero admin links) -->
    <footer class="border-t border-[#DCD5C7] bg-[#E8E2D5] text-[#45514B]">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-12 space-y-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-8">
                <div class="flex items-center gap-4">
                    <span class="h-12 w-12 rounded-full bg-[#10241D] ring-1 ring-[#C98A2B]/50 overflow-hidden flex items-center justify-center p-1 shrink-0">
                        <img src="{{ $logoAsset }}" alt="{{ $brandName }}" class="h-full w-full object-contain rounded-full">
                    </span>
                    <div class="space-y-1">
                        <p class="text-sm font-bold text-[#10241D] font-display">{{ $brandName }}</p>
                        <p class="text-xs font-black uppercase tracking-widest text-[#9A6719]">{{ $company->motto ?? 'Peaceful Progress, Trusted Quality' }}</p>
                        <p class="text-xs text-[#5A6761]">
                            {{ $company->location ?? 'Addis Ababa, Ethiopia' }} &middot;
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $company->phone ?? '+251110000000') }}" class="hover:text-[#10241D]">{{ $company->phone ?? '+251 11 000 0000' }}</a> &middot;
                            <a href="mailto:{{ $company->email ?? 'info@bekiabetrading.com' }}" class="hover:text-[#10241D]">{{ $company->email ?? 'info@bekiabetrading.com' }}</a>
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs font-medium text-[#4A5751]">
                    <a href="{{ route('products') }}" class="hover:text-[#10241D] transition-colors">Ingredients</a>
                    <a href="{{ route('services') }}" class="hover:text-[#10241D] transition-colors">How We Help</a>
                    <a href="{{ route('partners') }}" class="hover:text-[#10241D] transition-colors">Partners</a>
                    <a href="{{ route('about') }}" class="hover:text-[#10241D] transition-colors">Our Story</a>
                    <a href="{{ route('contact') }}" class="hover:text-[#10241D] transition-colors">Talk to Us</a>
                </div>
            </div>

            <div class="pt-6 border-t border-[#D6CEBE] flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#5A6761]">
                <p>&copy; {{ date('Y') }} {{ $brandName }}. All rights reserved.</p>
                <p class="font-semibold text-[#10241D]">
                    @if(! empty($site['footer_credit_url']))
                        <a href="{{ $site['footer_credit_url'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[#9A6719] transition-colors">
                            {{ $site['footer_credit'] ?? 'Developed By F12 ICT Solution' }}
                        </a>
                    @else
                        {{ $site['footer_credit'] ?? 'Developed By F12 ICT Solution' }}
                    @endif
                </p>
            </div>
        </div>
    </footer>

</body>
</html>
