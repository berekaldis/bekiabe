@extends('layouts.public')

@section('title', 'Our Ingredients — ' . ($company->name ?? 'Bekiabe Trading PLC'))

@section('content')
    <!-- Culinary Atelier Header -->
    <section class="pt-14 sm:pt-20 pb-12 bg-[#EAE4D7] border-b border-[#DCD5C7]">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 space-y-7">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="space-y-3 max-w-2xl">
                    <p class="text-xs sm:text-sm font-black uppercase tracking-widest text-[#9A6719]">{{ $company->motto ?? 'Peaceful Progress, Trusted Quality' }}</p>
                    <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-[#10241D]">Pantry &amp; Baking Ingredients</h1>
                    <p class="text-sm sm:text-base text-[#4A5751] leading-relaxed">
                        Every ingredient we keep in Addis Ababa is chosen for clean flavor, steady performance in Ethiopian ovens, and reliable year-round supply.
                    </p>
                </div>

                <!-- Integrated Live Search & Sort -->
                <form method="GET" action="{{ route('products') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full lg:w-auto">
                    @if($selectedCategory)
                        <input type="hidden" name="category" value="{{ $selectedCategory }}">
                    @endif
                    <input id="live-ingredient-search" type="search" name="q" value="{{ $search }}" placeholder="Search flour, cocoa, butter..." class="w-full sm:w-64 rounded-full border border-[#CFC6B4] bg-[#FAF7F0] px-5 py-2.5 text-sm text-[#10241D] placeholder:text-[#7D7567] focus:border-[#10241D] focus:bg-white focus:outline-none">
                    <select name="sort" onchange="this.form.submit()" class="rounded-full border border-[#CFC6B4] bg-[#FAF7F0] px-4 py-2.5 text-xs font-semibold text-[#10241D] focus:border-[#10241D] focus:outline-none">
                        <option value="featured" @selected($sort === 'featured')>Curated Order</option>
                        <option value="name_asc" @selected($sort === 'name_asc')>Alphabetical (A–Z)</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Price: Low to High</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Price: High to Low</option>
                    </select>
                </form>
            </div>

            <!-- Category Pills -->
            <div class="flex flex-wrap items-center justify-between gap-4 pt-2 border-t border-[#DCD5C7]">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('products', array_filter(['q' => $search, 'sort' => $sort])) }}"
                       class="rounded-full px-4 py-2 text-xs font-semibold transition-all duration-200 {{ $selectedCategory === '' ? 'bg-[#10241D] text-[#FAF7F0] shadow-xs' : 'bg-[#FAF7F0] text-[#43504A] border border-[#D8D0C0] hover:border-[#10241D]' }}">
                        All Ingredients
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('products', array_filter(['category' => $cat->category, 'q' => $search, 'sort' => $sort])) }}"
                           class="rounded-full px-4 py-2 text-xs font-semibold transition-all duration-200 {{ $selectedCategory === $cat->category ? 'bg-[#10241D] text-[#FAF7F0] shadow-xs' : 'bg-[#FAF7F0] text-[#43504A] border border-[#D8D0C0] hover:border-[#10241D]' }}">
                            {{ $cat->category }} <span class="opacity-65">({{ $cat->count }})</span>
                        </a>
                    @endforeach
                </div>
                <span id="live-ingredient-count" class="text-xs font-semibold text-[#64706A]">
                    {{ $products->count() }} ingredient{{ $products->count() === 1 ? '' : 's' }} shown
                </span>
            </div>
        </div>
    </section>

    <!-- Tactile Gallery Grid -->
    <section class="py-12 sm:py-16 bg-[#F3EFE6]">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @if($products->isEmpty())
                <div class="rounded-3xl border border-[#DCD5C7] bg-[#FAF7F0] p-12 text-center space-y-4">
                    <h2 class="text-xl font-bold text-[#10241D]">We didn’t find a match for that search</h2>
                    <p class="text-sm text-[#5A6761] max-w-md mx-auto">Our warehouse adds custom items regularly—tell our Addis Ababa desk what your kitchen is looking for.</p>
                    <div class="pt-1 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('products') }}" class="rounded-full bg-[#10241D] px-6 py-2.5 text-xs font-semibold text-[#FAF7F0]">Show All Ingredients</a>
                        <a href="{{ route('contact') }}" class="rounded-full border border-[#CFC6B4] px-6 py-2.5 text-xs font-semibold text-[#10241D]">Ask Our Team</a>
                    </div>
                </div>
            @else
                <div id="products-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($products as $product)
                        @php
                            $qvPayload = json_encode([
                                'name' => $product->name,
                                'category' => $product->category,
                                'price' => $product->formatted_price,
                                'stock' => $product->stock_quantity > 0 ? "Ready in Addis Ababa ({$product->stock_quantity} {$product->unit})" : 'Available by Scheduled Order',
                                'description' => $product->description,
                                'image' => $product->image_url,
                            ]);
                        @endphp
                        <article data-product-card
                                 data-search-text="{{ $product->name }} {{ $product->category }} {{ $product->description }}"
                                 class="reveal smart-card group rounded-3xl border border-[#DCD5C7] bg-[#FAF7F0] p-3.5 flex flex-col justify-between space-y-4">
                            <div class="space-y-4">
                                <!-- Framed Image with Hover Quick-Look Pill -->
                                <div data-product-media class="relative aspect-[4/3] rounded-2xl bg-[#EFEADF] overflow-hidden">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                    <div class="absolute inset-x-3 top-3 flex items-center justify-between gap-2">
                                        <span class="rounded-full bg-[#FAF7F0]/95 backdrop-blur-sm border border-[#DCD5C7] px-3 py-1 text-[11px] font-bold text-[#10241D]">
                                            {{ $product->category }}
                                        </span>
                                        <span class="rounded-full bg-[#10241D]/85 backdrop-blur-sm px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-[#FAF7F0]">
                                            per {{ $product->unit }}
                                        </span>
                                    </div>
                                    <button type="button" data-quick-view="{{ $qvPayload }}" class="absolute bottom-3 right-3 rounded-full bg-[#FAF7F0]/95 border border-[#DCD5C7] px-3.5 py-1.5 text-[11px] font-bold text-[#10241D] opacity-95 sm:opacity-0 sm:translate-y-1 sm:group-hover:opacity-100 sm:group-hover:translate-y-0 transition-all duration-300 shadow-sm hover:bg-[#10241D] hover:text-[#FAF7F0]">
                                        Quick Look
                                    </button>
                                </div>

                                <div class="px-1.5 space-y-1.5">
                                    <h2 class="text-lg font-bold text-[#10241D] group-hover:text-[#9A6719] transition-colors leading-snug">{{ $product->name }}</h2>
                                    <p class="text-xs sm:text-sm text-[#5A6761] line-clamp-2 leading-relaxed">{{ $product->description }}</p>
                                </div>
                            </div>

                            <div class="px-1.5 pt-3.5 border-t border-[#E6DFD1] flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-base font-extrabold text-[#10241D]">{{ $product->formatted_price }}</p>
                                    <p class="text-[11px] font-medium {{ $product->stock_quantity > 0 ? 'text-[#2D6A4F]' : 'text-[#9A6719]' }}">
                                        {{ $product->stock_quantity > 0 ? 'Ready in stock' : 'Prepared to order' }}
                                    </p>
                                </div>
                                <a href="{{ route('contact', ['product' => $product->name]) }}" class="rounded-full bg-[#10241D] px-4 py-2 text-xs font-semibold text-[#FAF7F0] hover:bg-[#9A6719] transition-colors">
                                    Ask Price
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- Custom Sourcing Banner -->
    <section class="pb-16 bg-[#F3EFE6]">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-[#EAE4D7] border border-[#DCD5C7] p-7 sm:p-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-1.5 max-w-xl">
                    <p class="text-xs font-bold uppercase tracking-widest text-[#9A6719]">Need Custom Quantities?</p>
                    <h2 class="text-xl sm:text-2xl font-bold text-[#10241D]">Let us prepare a weekly supply plan for your bakery or hotel</h2>
                </div>
                <a href="{{ route('contact') }}" class="rounded-full bg-[#10241D] px-7 py-3 text-xs font-semibold text-[#FAF7F0] hover:bg-[#1E4436] transition-colors text-center shrink-0">
                    Talk to Our Desk
                </a>
            </div>
        </div>
    </section>

    <!-- Quick Look Modal -->
    <div id="product-quickview-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0D1A15]/70 backdrop-blur-sm">
        <div class="bg-[#FAF7F0] rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-[#DCD5C7] grid grid-cols-1 md:grid-cols-2">
            <div class="bg-[#EFEADF] aspect-square md:aspect-auto">
                <img data-qv-image src="" alt="Product preview" class="h-full w-full object-cover">
            </div>
            <div class="p-6 sm:p-8 flex flex-col justify-between space-y-6">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span data-qv-category class="text-[11px] font-bold uppercase tracking-wider text-[#9A6719]"></span>
                        <button type="button" data-qv-close class="rounded-full border border-[#D4CBB9] px-3.5 py-1 text-xs font-medium text-[#43504A] hover:text-[#10241D]">Close</button>
                    </div>
                    <h3 data-qv-title class="text-2xl font-bold text-[#10241D]"></h3>
                    <p data-qv-price class="text-lg font-extrabold text-[#10241D]"></p>
                    <p data-qv-stock class="text-xs font-semibold text-[#2D6A4F]"></p>
                    <p data-qv-description class="text-sm text-[#4A5751] leading-relaxed pt-2"></p>
                </div>
                <a data-qv-quote href="{{ route('contact') }}" class="text-center rounded-full bg-[#10241D] px-6 py-3.5 text-xs font-semibold text-[#FAF7F0] hover:bg-[#9A6719] transition-colors">
                    Request Pricing for This Item
                </a>
            </div>
        </div>
    </div>
@endsection
