@extends('layouts.public')

@section('title', 'Our Partners — ' . ($company->name ?? 'Bekiabe Trading PLC'))

@section('content')
    <!-- Warm Editorial Header -->
    <section class="pt-14 sm:pt-20 pb-12 bg-[#EAE4D7] border-b border-[#DCD5C7]">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="space-y-3 max-w-2xl">
                    <p class="text-xs sm:text-sm font-black uppercase tracking-widest text-[#9A6719]">{{ $company->motto ?? 'Peaceful Progress, Trusted Quality' }}</p>
                    <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-[#10241D]">Kitchens &amp; Brands We Grow With</h1>
                    <p class="text-sm sm:text-base text-[#4A5751] leading-relaxed">
                        From Ethiopia’s favorite neighborhood cafés and artisan pastry shops to flagship hotels and international caterers—every partnership starts with showing up on time.
                    </p>
                </div>
                <div class="shrink-0">
                    <span class="inline-block rounded-full bg-[#FAF7F0] border border-[#D8D0C0] px-4 py-2 text-xs font-bold text-[#10241D]">
                        {{ $typeCounts->sum() }} Trusted Partners
                    </span>
                </div>
            </div>

            <!-- Type Filter Pills -->
            <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-[#DCD5C7]">
                <a href="{{ route('partners') }}" class="rounded-full px-4 py-2 text-xs font-semibold transition-all duration-200 {{ $selectedType === 'all' ? 'bg-[#10241D] text-[#FAF7F0]' : 'bg-[#FAF7F0] text-[#43504A] border border-[#D8D0C0] hover:border-[#10241D]' }}">
                    All Partners ({{ $typeCounts->sum() }})
                </a>
                @foreach(\App\Models\Partner::TYPES as $key => $label)
                    @if(($typeCounts[$key] ?? 0) > 0)
                        <a href="{{ route('partners', ['type' => $key]) }}" class="rounded-full px-4 py-2 text-xs font-semibold transition-all duration-200 {{ $selectedType === $key ? 'bg-[#10241D] text-[#FAF7F0]' : 'bg-[#FAF7F0] text-[#43504A] border border-[#D8D0C0] hover:border-[#10241D]' }}">
                            {{ $label }} ({{ $typeCounts[$key] }})
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    <!-- Infinite Circular Medallion Ribbon -->
    @if($partners->isNotEmpty())
        <section class="py-10 bg-[#F3EFE6] border-b border-[#DCD5C7] overflow-hidden">
            <div class="partner-marquee">
                <div class="partner-marquee-track gap-8 sm:gap-12 px-4 py-2 items-center">
                    @foreach($partners->concat($partners) as $partner)
                        @php $isRaster = ! str_ends_with(strtolower((string) $partner->logo), '.svg'); @endphp
                        <div class="partner-circle-item flex flex-col items-center gap-2.5 w-28 sm:w-32 shrink-0">
                            <div class="h-22 w-22 sm:h-24 sm:w-24 rounded-full bg-[#FAF7F0] border-2 border-[#D8D0C0] flex items-center justify-center {{ $isRaster ? 'p-0' : 'p-4' }} overflow-hidden shadow-sm">
                                <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }} logo" class="{{ $isRaster ? 'h-full w-full object-cover' : 'max-h-full max-w-full object-contain' }}">
                            </div>
                            <span class="text-[11px] font-bold text-[#10241D] text-center line-clamp-1">{{ $partner->name }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Elevated Partner Story Cards -->
    <section class="py-12 sm:py-16 bg-[#F3EFE6]">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($partners as $partner)
                    @php $isRaster = ! str_ends_with(strtolower((string) $partner->logo), '.svg'); @endphp
                    <article class="reveal smart-card partner-circle-item rounded-3xl border border-[#DCD5C7] bg-[#FAF7F0] p-7 flex flex-col justify-between space-y-6">
                        <div class="space-y-5">
                            <div class="flex items-center gap-4">
                                <div class="h-20 w-20 rounded-full bg-[#F3EFE6] border-2 border-[#D8D0C0] ring-2 ring-[#FAF7F0] shadow-sm flex items-center justify-center {{ $isRaster ? 'p-0' : 'p-3' }} overflow-hidden shrink-0">
                                    <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }} logo" class="{{ $isRaster ? 'h-full w-full object-cover' : 'max-h-full max-w-full object-contain' }}">
                                </div>
                                <div class="min-w-0 space-y-1">
                                    <span class="inline-block rounded-full bg-[#EAE4D7] px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#9A6719]">
                                        {{ $partner->type_label }}
                                    </span>
                                    <h2 class="text-lg font-bold text-[#10241D] leading-snug">{{ $partner->name }}</h2>
                                </div>
                            </div>

                            <p class="text-sm text-[#4A5751] leading-relaxed">{{ $partner->description }}</p>
                        </div>

                        <div class="pt-4 border-t border-[#E6DFD1] flex items-center justify-between text-xs">
                            <span class="text-[#7B7263]">{{ $partner->address ?: 'Addis Ababa, Ethiopia' }}</span>
                            @if($partner->safe_website)
                                <a href="{{ $partner->safe_website }}" target="_blank" rel="noopener noreferrer" class="font-bold text-[#10241D] underline decoration-[#C98A2B] underline-offset-4 hover:text-[#9A6719]">
                                    Visit Site
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Warm Partnership Invitation -->
            <div class="reveal rounded-3xl bg-[#10241D] text-[#FAF7F0] p-8 sm:p-11 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-2 max-w-xl">
                    <p class="text-xs font-bold uppercase tracking-widest text-[#F5B841]">Become a Partner</p>
                    <h2 class="text-2xl font-bold">Supply Your Hotel, Café, Bakery, or Kitchen</h2>
                    <p class="text-sm text-[#D8D2C5] leading-relaxed">Let’s build a predictable, friendly weekly schedule tailored around what your pastry chefs and cooks use most.</p>
                </div>
                <a href="{{ route('contact', ['service' => 'Partnership / Supply Account']) }}" class="rounded-full bg-[#E5A93B] px-7 py-3.5 text-xs font-bold text-[#10241D] hover:bg-[#F3BC57] transition-colors text-center shrink-0">
                    Start a Partnership
                </a>
            </div>
        </div>
    </section>
@endsection
