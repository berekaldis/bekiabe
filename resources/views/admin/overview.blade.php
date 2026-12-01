@extends('layouts.admin')

@section('title', 'Overview — Bekiabe Trading PLC Admin Portal')
@section('breadcrumb', 'Overview')

@section('content')
    @php
        $hour = (int) now()->format('G');
        $greeting = $hour < 12 ? 'Good Morning' : ($hour < 18 ? 'Good Afternoon' : 'Good Evening');
        $userName = auth()->user()->full_name ?: auth()->user()->username;
    @endphp

    <!-- Open borderless & cardless ICT-Portal style Overview canvas -->
    <div class="relative w-full min-h-[calc(100vh-11rem)] flex items-center justify-center overflow-hidden">
        <!-- Decorative ambient circles (exact ICT-Portal dashboard accent style) -->
        <div class="pointer-events-none absolute top-6 left-6 opacity-10 dark:opacity-5">
            <div class="h-16 w-16 rotate-12 rounded-full bg-amber-800"></div>
        </div>
        <div class="pointer-events-none absolute right-6 bottom-6 opacity-10 dark:opacity-5">
            <div class="h-20 w-20 -rotate-12 rounded-full bg-amber-800"></div>
        </div>
        <div class="pointer-events-none absolute top-1/2 right-10 opacity-5 dark:opacity-5">
            <div class="h-24 w-24 rounded-full bg-amber-900"></div>
        </div>

        <div class="relative z-10 w-full max-w-4xl mx-auto px-4 py-8 sm:py-12 flex flex-col items-center text-center space-y-6 sm:space-y-8">
            <!-- Greeting -->
            <div class="space-y-3">
                <h1 class="font-bold text-amber-900 dark:text-amber-100 tracking-tight leading-tight" style="font-size: clamp(1.85rem, 4.2vw, 3.6rem);">
                    {{ $greeting }}, {{ $userName }}!
                </h1>
                <p class="font-semibold text-amber-800 dark:text-amber-200" style="font-size: clamp(1.1rem, 2.2vw, 1.55rem);">
                    Welcome to {{ $company?->name ?? 'Bekiabe Trading PLC' }} Portal
                </p>
                <p class="font-black uppercase tracking-widest text-amber-700 dark:text-amber-300 text-xs sm:text-base">
                    {{ $company?->motto ?? 'Peaceful Progress, Trusted Quality' }}
                </p>
            </div>

            <!-- Borderless Flying Golden Dove + Wordmark (No Circle, No Card) -->
            <div class="relative pt-6 pb-4 flex flex-col items-center justify-center select-none">
                <!-- Animated wind / flight stream trails behind the flying bird -->
                <div class="pointer-events-none absolute -top-4 left-1/2 -translate-x-1/2 w-[min(90vw,26rem)] h-48 opacity-75">
                    <svg viewBox="0 0 400 180" class="h-full w-full">
                        <defs>
                            <linearGradient id="windTrail1" x1="0%" y1="100%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#D97706" stop-opacity="0" />
                                <stop offset="50%" stop-color="#D97706" stop-opacity="0.28" />
                                <stop offset="100%" stop-color="#FDE68A" stop-opacity="0" />
                            </linearGradient>
                        </defs>
                        <path d="M40 130 Q120 95 210 110 T360 75" fill="none" stroke="url(#windTrail1)" stroke-width="2.5" stroke-linecap="round">
                            <animate attributeName="d" values="M40 130 Q120 95 210 110 T360 75; M40 120 Q125 110 215 95 T360 85; M40 130 Q120 95 210 110 T360 75" dur="3.6s" repeatCount="indefinite" />
                        </path>
                        <path d="M60 155 Q150 130 235 142 T350 115" fill="none" stroke="url(#windTrail1)" stroke-width="2" stroke-linecap="round">
                            <animate attributeName="d" values="M60 155 Q150 130 235 142 T350 115; M60 148 Q155 142 235 128 T350 124; M60 155 Q150 130 235 142 T350 115" dur="4.2s" repeatCount="indefinite" />
                        </path>
                    </svg>
                </div>

                <!-- Flying Bird (Isolated Dove PNG with Soar + Wing Beat Keyframes) -->
                <div class="relative z-10 dove-flight-wrap">
                    <img src="{{ asset('images/brand/bekiabe-dove.png') }}"
                         alt="Bekiabe Flying Dove Emblem"
                         class="dove-wing-beat h-40 sm:h-52 md:h-60 w-auto object-contain drop-shadow-[0_12px_22px_rgba(180,83,9,0.28)]">
                </div>

                <!-- Ground shadow subtly gliding beneath flight -->
                <div class="dove-shadow-glide h-2 w-28 sm:w-36 rounded-full bg-amber-900/20 dark:bg-amber-300/15 blur-xs my-2"></div>

                <!-- Isolated Golden BEKIABE TRADING PLC Wordmark -->
                <div class="relative z-10 mt-1">
                    <img src="{{ asset('images/brand/bekiabe-wordmark.png') }}"
                         alt="Bekiabe Trading PLC"
                         class="h-10 sm:h-12 md:h-14 w-auto object-contain drop-shadow-sm">
                </div>
            </div>
        </div>
    </div>
@endsection
