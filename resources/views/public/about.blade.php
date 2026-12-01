@extends('layouts.public')

@section('title', 'About ' . ($company->name ?? 'Bekiabe Trading PLC'))

@section('content')
    <section class="pt-14 sm:pt-20 pb-12 sm:pb-16 bg-[#EAE4D7] border-b border-[#DCD5C7]">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 space-y-5">
            <p class="text-xs sm:text-sm font-black uppercase tracking-widest text-[#9A6719]">{{ $company->motto ?? 'Peaceful Progress, Trusted Quality' }}</p>

            <!-- Animated "About Bekiabe Trading PLC" Title -->
            <h1 class="about-animated-title text-3xl sm:text-5xl font-extrabold" aria-label="About Bekiabe Trading PLC">
                <span class="about-word" style="--word-delay: 40ms;">About</span>
                <span class="about-word about-word-accent" style="--word-delay: 110ms;">Bekiabe</span>
                <span class="about-word about-word-accent" style="--word-delay: 180ms;">Trading</span>
                <span class="about-word" style="--word-delay: 250ms;">PLC</span>
            </h1>

            <p class="text-base sm:text-lg text-[#43504A] max-w-2xl leading-relaxed">
                Since {{ $company->established ?? '2024' }}, we have worked side by side with Ethiopian bakers, pastry chefs, hotel kitchens, and food makers—bringing dependable ingredients from trusted global producers right to your door in Addis Ababa.
            </p>
        </div>
    </section>

    <section class="py-14 sm:py-20 bg-[#F3EFE6]">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 space-y-14">
            <!-- Human Story & Promise -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-6 reveal rounded-3xl bg-[#FAF7F0] border border-[#DCD5C7] p-7 sm:p-9 space-y-4">
                    <span class="inline-block text-xs font-bold uppercase tracking-widest text-[#9A6719]">Why We Started</span>
                    <h2 class="text-xl sm:text-2xl font-bold text-[#10241D]">Built Around Trust and Daily Craft</h2>
                    <p class="text-sm sm:text-base text-[#4A5751] leading-relaxed">
                        {{ $company->description ?? 'We started with a simple promise: a baker should never have to delay the morning oven because of missing cocoa, butter, or flour improvers.' }}
                    </p>
                </div>

                <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-6">
                    <div class="reveal rounded-2xl bg-[#FAF7F0] border border-[#DCD5C7] p-7 space-y-2.5">
                        <span class="text-xs font-bold uppercase tracking-widest text-[#9A6719]">Our Vision</span>
                        <p class="text-sm text-[#4A5751] leading-relaxed">{{ $company->vision ?? 'To support Ethiopia’s food industry with dependable global ingredients and lasting human partnerships.' }}</p>
                    </div>
                    <div class="reveal rounded-2xl bg-[#FAF7F0] border border-[#DCD5C7] p-7 space-y-2.5">
                        <span class="text-xs font-bold uppercase tracking-widest text-[#9A6719]">Our Mission</span>
                        <p class="text-sm text-[#4A5751] leading-relaxed">{{ $company->mission ?? 'To keep every customer’s kitchen stocked with honest, certified ingredients and personal care.' }}</p>
                    </div>
                </div>
            </div>

            <!-- People Behind Bekiabe -->
            @if($structureNodes->isNotEmpty())
                <div class="space-y-6">
                    <div class="space-y-1">
                        <p class="text-xs font-bold uppercase tracking-widest text-[#9A6719]">The Team</p>
                        <h2 class="text-2xl font-bold text-[#10241D]">People Keeping Your Orders Moving</h2>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                        @foreach($structureNodes->flatten() as $node)
                            <div class="reveal smart-card rounded-2xl border border-[#DCD5C7] bg-[#FAF7F0] p-5">
                                <p class="text-sm font-bold text-[#10241D]">{{ $node->position }}</p>
                                <p class="text-xs text-[#64706A] mt-1">{{ $node->reports_to ? 'Working closely with ' . $node->reports_to : 'Leadership & Direction' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
