@extends('layouts.public')

@section('title', 'How We Help — ' . ($company->name ?? 'Bekiabe Trading PLC'))

@section('content')
    <section class="pt-14 pb-10 bg-[#EAE4D7] border-b border-[#DCD5C7]">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 space-y-2">
            <p class="text-xs sm:text-sm font-black uppercase tracking-widest text-[#9A6719]">{{ $company->motto ?? 'Peaceful Progress, Trusted Quality' }}</p>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#10241D]">How We Help Your Kitchen</h1>
            <p class="text-sm sm:text-base text-[#4A5751] max-w-xl">Practical sourcing, friendly coordination, and reliable morning deliveries across Addis Ababa and Ethiopia.</p>
        </div>
    </section>

    <section class="py-14 bg-[#F3EFE6]">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
            @foreach($services as $index => $service)
                <article class="reveal smart-card rounded-2xl border border-[#DCD5C7] bg-[#FAF7F0] p-7 sm:p-8 flex flex-col justify-between space-y-6">
                    <div class="space-y-3">
                        <span class="text-xs font-bold tracking-widest text-[#9A6719]">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h2 class="text-xl font-bold text-[#10241D]">{{ $service->title }}</h2>
                        <p class="text-sm text-[#4A5751] leading-relaxed">{{ $service->description }}</p>
                    </div>

                    <div class="pt-4 border-t border-[#E6DFD1] flex flex-wrap items-center justify-between gap-4">
                        <span class="text-xs text-[#6B7670]">{{ $service->feature_list[0] ?? 'Personal Account Support' }}</span>
                        <a href="{{ route('contact', ['service' => $service->title]) }}" class="rounded-full bg-[#10241D] px-5 py-2 text-xs font-semibold text-[#FAF7F0] hover:bg-[#1E4436] transition-colors">
                            Talk to Us
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
