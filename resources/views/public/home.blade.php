@extends('layouts.public')

@section('title', $site['seo_title_suffix'] ?? (($company->name ?? 'Bekiabe Trading PLC') . ' — Premium Food Ingredients for Ethiopian Industry'))

@section('content')
    @php
        $headline = trim((string) ($site['hero_headline'] ?? 'Premium Food Ingredients for Ethiopian Industry'));
        $headlineWords = preg_split('/\s+/', $headline) ?: ['Premium', 'Food', 'Ingredients', 'for', 'Ethiopian', 'Industry'];

        $mottoRaw = trim((string) ($company->motto ?? 'Peaceful Progress, Trusted Quality'));
        $mottoParts = array_values(array_filter(array_map('trim', explode(',', $mottoRaw))));
        $mottoPart1 = $mottoParts[0] ?? 'Peaceful Progress';
        $mottoPart2 = $mottoParts[1] ?? null;

        $slide1 = asset($site['hero_slide_1'] ?? 'images/hero/hero-slide-1.jpg');
        $slide2 = asset($site['hero_slide_2'] ?? 'images/hero/hero-slide-2.jpg');
        $slide3 = asset($site['hero_slide_3'] ?? 'images/hero/hero-slide-3.jpg');
    @endphp

    <!-- CALM EDITORIAL HERO WITH BACKGROUND SLIDESHOW -->
    <section class="relative overflow-hidden bg-[#10241D] text-[#FAF7F0] min-h-[540px] sm:min-h-[600px] lg:min-h-[650px] flex items-center">
        <!-- Background Image Slideshow -->
        <div id="hero-slideshow" class="absolute inset-0 pointer-events-none select-none" aria-hidden="true">
            <div class="hero-slide is-active" data-caption="{{ $site['hero_slide_1_caption'] ?? 'Baked Fresh Across Ethiopia' }}">
                <img src="{{ $slide1 }}" alt="{{ $site['hero_slide_1_caption'] ?? 'Artisan baking ingredients and dough' }}">
            </div>
            <div class="hero-slide" data-caption="{{ $site['hero_slide_2_caption'] ?? 'Selected Cocoa, Oils & Dairy' }}">
                <img src="{{ $slide2 }}" alt="{{ $site['hero_slide_2_caption'] ?? 'Pure cocoa, culinary oils, and fine dairy ingredients' }}">
            </div>
            <div class="hero-slide" data-caption="{{ $site['hero_slide_3_caption'] ?? 'Delivered Fresh From Addis Ababa' }}">
                <img src="{{ $slide3 }}" alt="{{ $site['hero_slide_3_caption'] ?? 'Clean food ingredient distribution center' }}">
            </div>
            <div class="absolute inset-0 z-10 bg-gradient-to-b from-[#0C1B15]/78 via-[#10241D]/62 to-[#0C1B15]/82"></div>
        </div>

        <div class="relative z-20 mx-auto max-w-4xl w-full px-4 sm:px-6 lg:px-8 py-20 sm:py-24 text-center space-y-7">
            <!-- Extra Bold Animated In-and-Out Motto -->
            <div class="flex justify-center">
                <div class="motto-animated-pill" aria-label="{{ $mottoRaw }}">
                    <span class="motto-phrase-a font-black">{{ $mottoPart1 }}</span>
                    @if($mottoPart2)
                        <span class="motto-dot" aria-hidden="true"></span>
                        <span class="motto-phrase-b font-black">{{ $mottoPart2 }}</span>
                    @endif
                </div>
            </div>

            <!-- Interactive Hover & Animated Headline (fluid for all zoom levels) -->
            <h1 class="hero-interactive-title justify-center font-extrabold" style="font-size: clamp(1.85rem, 4.5vw, 3.75rem);" aria-label="{{ $headline }}">
                @foreach($headlineWords as $idx => $word)
                    @php
                        $isAccent = in_array(strtolower(preg_replace('/[^a-z]/i', '', $word)), ['food', 'ingredients', 'ethiopian', 'industry', 'quality', 'premium'], true);
                    @endphp
                    <span class="hero-word {{ $isAccent ? 'hero-word-accent' : '' }}" style="--word-delay: {{ 40 + ($idx * 60) }}ms;">{{ $word }}</span>
                @endforeach
            </h1>

            <p class="mx-auto max-w-xl text-sm sm:text-base lg:text-lg text-[#E6E0D3] leading-relaxed">
                {{ $site['hero_subtitle'] ?? 'Standing beside Ethiopia’s bakers, hotel chefs, café owners, and food makers—delivering honest, consistent ingredients every morning.' }}
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3.5 pt-2">
                <a href="{{ route('products') }}" class="w-full sm:w-auto rounded-full bg-[#E5A93B] px-8 py-3.5 text-sm font-bold text-[#10241D] transition-all duration-300 hover:bg-[#F3BC57] hover:-translate-y-0.5 shadow-lg shadow-black/20">
                    {{ $site['hero_primary_cta'] ?? 'Explore Our Ingredients' }}
                </a>
                <a href="{{ route('contact') }}" class="w-full sm:w-auto rounded-full border border-[#FAF7F0]/35 bg-[#FAF7F0]/10 backdrop-blur-md px-8 py-3.5 text-sm font-semibold text-[#FAF7F0] transition-all duration-300 hover:bg-[#FAF7F0] hover:text-[#10241D]">
                    {{ $site['hero_secondary_cta'] ?? 'Speak With Our Team' }}
                </a>
            </div>

            <!-- Subtle Numbered Slide Controls -->
            <div class="pt-3 flex items-center justify-center gap-2">
                <button type="button" data-hero-dot="0" class="px-3 py-1 rounded-full border text-[11px] font-bold tracking-wider transition-all duration-300 bg-amber-300 text-stone-950 border-amber-300">01</button>
                <button type="button" data-hero-dot="1" class="px-3 py-1 rounded-full border text-[11px] font-bold tracking-wider transition-all duration-300 bg-white/10 text-white/85 border-white/20">02</button>
                <button type="button" data-hero-dot="2" class="px-3 py-1 rounded-full border text-[11px] font-bold tracking-wider transition-all duration-300 bg-white/10 text-white/85 border-white/20">03</button>
            </div>
        </div>
    </section>

    <!-- HANDPICKED INGREDIENTS (Warm Ivory Cards on Soft Oat Canvas) -->
    <section class="py-16 sm:py-24 bg-[#F3EFE6]">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 space-y-10 sm:space-y-12">
            <div class="reveal flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-1.5">
                    <p class="text-xs font-bold uppercase tracking-widest text-[#9A6719]">{{ $site['home_products_kicker'] ?? 'From Our Shelves' }}</p>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#10241D]">{{ $site['home_products_title'] ?? 'Everyday Kitchen Favorites' }}</h2>
                    <p class="text-sm text-[#5A6761]">{{ $site['home_products_subtitle'] ?? 'Handpicked essentials trusted by pastry chefs and commercial kitchens across Addis Ababa.' }}</p>
                </div>
                <a href="{{ route('products') }}" class="text-sm font-semibold text-[#10241D] hover:text-[#9A6719] transition-colors underline decoration-[#C98A2B] underline-offset-4 shrink-0">
                    See all {{ $allProductsCount }} ingredients
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-7">
                @foreach($featuredProducts->take(4) as $product)
                    <a href="{{ route('products', ['q' => $product->name]) }}" class="reveal smart-card group block rounded-2xl bg-[#FAF7F0] border border-[#DFD8CA] p-3.5 space-y-3.5">
                        <div class="aspect-square rounded-xl bg-[#EFEADF] overflow-hidden">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </div>
                        <div class="px-1 pb-1 space-y-1">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#8C7A5B]">{{ $product->category }}</p>
                            <h3 class="text-sm font-bold text-[#10241D] group-hover:text-[#9A6719] transition-colors">{{ $product->name }}</h3>
                            <p class="text-sm font-semibold text-[#3C4B44]">{{ $product->formatted_price }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- HUMANIZED SERVICES PILLARS -->
    <section class="py-16 sm:py-24 bg-[#EAE4D7] border-y border-[#DCD5C7]">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 space-y-10 sm:space-y-12">
            <div class="reveal flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-1.5">
                    <p class="text-xs font-bold uppercase tracking-widest text-[#9A6719]">{{ $site['home_services_kicker'] ?? 'How We Work With You' }}</p>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#10241D]">{{ $site['home_services_title'] ?? 'More Than Delivery—A Steady Hand' }}</h2>
                </div>
                <a href="{{ route('services') }}" class="text-sm font-semibold text-[#10241D] hover:text-[#9A6719] transition-colors underline decoration-[#C98A2B] underline-offset-4 shrink-0">
                    Read how we help
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                @foreach($services->take(3) as $index => $service)
                    <div class="reveal smart-card rounded-2xl bg-[#FAF7F0] border border-[#DCD5C7] p-7 space-y-3">
                        <span class="inline-block text-xs font-bold tracking-widest text-[#9A6719]">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="text-lg font-bold text-[#10241D]">{{ $service->title }}</h3>
                        <p class="text-sm text-[#515E58] leading-relaxed">{{ $service->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- INFINITE CIRCULAR PARTNER LOGO SLIDE -->
    <section class="py-16 sm:py-20 bg-[#F3EFE6] overflow-hidden">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 mb-10 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-1.5">
                <p class="text-xs font-bold uppercase tracking-widest text-[#9A6719]">{{ $site['home_partners_kicker'] ?? 'Our Community' }}</p>
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#10241D]">{{ $site['home_partners_title'] ?? 'Kitchens & Hotels We Proudly Serve' }}</h2>
            </div>
            <a href="{{ route('partners') }}" class="text-sm font-semibold text-[#10241D] hover:text-[#9A6719] transition-colors underline decoration-[#C98A2B] underline-offset-4 shrink-0">
                Meet all partners
            </a>
        </div>

        @if($partners->isNotEmpty())
            <div class="partner-marquee">
                <div class="partner-marquee-track gap-8 sm:gap-12 px-4 py-2 items-start">
                    @foreach($partners->concat($partners) as $partner)
                        @php $isRaster = ! str_ends_with(strtolower((string) $partner->logo), '.svg'); @endphp
                        <a href="{{ route('partners') }}" class="partner-circle-item group flex flex-col items-center text-center gap-3 w-32 sm:w-36 shrink-0">
                            <div class="h-24 w-24 sm:h-28 sm:w-28 rounded-full bg-[#FAF7F0] border-2 border-[#D8D0C0] shadow-sm flex items-center justify-center {{ $isRaster ? 'p-0' : 'p-4' }} overflow-hidden transition-all duration-300 group-hover:border-[#C98A2B] group-hover:shadow-md">
                                <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }} logo" class="{{ $isRaster ? 'h-full w-full object-cover' : 'max-h-full max-w-full object-contain' }}">
                            </div>
                            <div class="space-y-0.5 px-1">
                                <p class="text-xs font-bold text-[#10241D] leading-snug line-clamp-1 group-hover:text-[#9A6719] transition-colors">{{ $partner->name }}</p>
                                <p class="text-[11px] text-[#6B7670]">{{ $partner->type_label }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    <!-- WARM HUMAN CONVERSATION CTA -->
    <section class="py-16 sm:py-20 bg-[#F3EFE6]">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="reveal rounded-3xl bg-[#10241D] text-[#FAF7F0] p-8 sm:p-12 text-center space-y-5 shadow-xl shadow-[#10241D]/10">
                <p class="text-xs sm:text-sm font-black uppercase tracking-widest text-[#F5B841]">{{ $mottoRaw }}</p>
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">{{ $site['home_cta_title'] ?? 'Planning Your Next Bake or Kitchen Order?' }}</h2>
                <p class="mx-auto max-w-xl text-sm sm:text-base text-[#D8D2C5] leading-relaxed">
                    {{ $site['home_cta_body'] ?? 'Tell us what your team uses each week. Our local Addis Ababa desk will prepare clear wholesale pricing and sample options for you.' }}
                </p>
                <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="{{ route('contact') }}" class="w-full sm:w-auto rounded-full bg-[#E5A93B] px-7 py-3 text-sm font-bold text-[#10241D] hover:bg-[#F3BC57] transition-colors">
                        {{ $site['home_cta_button'] ?? 'Start a Conversation' }}
                    </a>
                    <a href="{{ route('about') }}" class="w-full sm:w-auto rounded-full border border-[#FAF7F0]/30 px-7 py-3 text-sm font-semibold text-[#FAF7F0] hover:bg-[#FAF7F0] hover:text-[#10241D] transition-colors">
                        Read Our Story
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
