@extends('layouts.public')

@section('title', 'Talk to Us — ' . ($company->name ?? 'Bekiabe Trading PLC'))

@section('content')
    <section class="pt-14 pb-10 bg-[#EAE4D7] border-b border-[#DCD5C7]">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 space-y-2">
            <p class="text-xs sm:text-sm font-black uppercase tracking-widest text-[#9A6719]">{{ $company->motto ?? 'Peaceful Progress, Trusted Quality' }}</p>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#10241D]">Talk to Our Team</h1>
            <p class="text-sm sm:text-base text-[#4A5751] max-w-xl">We’re based in Addis Ababa and happy to chat about pricing, samples, or weekly deliveries for your kitchen.</p>
        </div>
    </section>

    <section class="py-14 bg-[#F3EFE6]">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
            <div class="lg:col-span-7">
                <div class="rounded-3xl border border-[#DCD5C7] bg-[#FAF7F0] p-6 sm:p-9 space-y-6">
                    @if(session('success'))
                        <div class="rounded-2xl border border-emerald-300 bg-emerald-50 p-4 text-sm font-medium text-emerald-950">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 space-y-1">
                            @foreach($errors->all() as $err)
                                <p>{{ $err }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.submit') }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-xs font-semibold text-[#10241D] mb-1.5">Your Name *</label>
                                <input id="name" name="name" type="text" required value="{{ old('name') }}" placeholder="e.g. Selamawit Tadesse" class="w-full rounded-xl border border-[#D8D0C0] bg-[#F3EFE6] px-4 py-2.5 text-sm text-[#10241D] focus:border-[#10241D] focus:bg-white focus:outline-none">
                            </div>
                            <div>
                                <label for="email" class="block text-xs font-semibold text-[#10241D] mb-1.5">Email Address *</label>
                                <input id="email" name="email" type="email" required value="{{ old('email') }}" placeholder="you@yourkitchen.com" class="w-full rounded-xl border border-[#D8D0C0] bg-[#F3EFE6] px-4 py-2.5 text-sm text-[#10241D] focus:border-[#10241D] focus:bg-white focus:outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="phone" class="block text-xs font-semibold text-[#10241D] mb-1.5">Phone Number</label>
                                <input id="phone" name="phone" type="text" value="{{ old('phone') }}" placeholder="+251 9..." class="w-full rounded-xl border border-[#D8D0C0] bg-[#F3EFE6] px-4 py-2.5 text-sm text-[#10241D] focus:border-[#10241D] focus:bg-white focus:outline-none">
                            </div>
                            <div>
                                <label for="company" class="block text-xs font-semibold text-[#10241D] mb-1.5">Bakery, Hotel, or Company</label>
                                <input id="company" name="company" type="text" value="{{ old('company') }}" placeholder="Optional" class="w-full rounded-xl border border-[#D8D0C0] bg-[#F3EFE6] px-4 py-2.5 text-sm text-[#10241D] focus:border-[#10241D] focus:bg-white focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label for="service" class="block text-xs font-semibold text-[#10241D] mb-1.5">How Can We Help?</label>
                            <select id="service" name="service" class="w-full rounded-xl border border-[#D8D0C0] bg-[#F3EFE6] px-4 py-2.5 text-sm text-[#10241D] focus:border-[#10241D] focus:bg-white focus:outline-none">
                                <option value="Bulk Product Quotation" @selected(old('service', $prefillService) === 'Bulk Product Quotation')>Check Ingredient Pricing &amp; Stock</option>
                                @foreach($services as $svc)
                                    <option value="{{ $svc }}" @selected(old('service', $prefillService) === $svc)>{{ $svc }}</option>
                                @endforeach
                                <option value="Partnership / Supply Account" @selected(old('service', $prefillService) === 'Partnership / Supply Account')>Open a Regular Supply Account</option>
                            </select>
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-semibold text-[#10241D] mb-1.5">Tell Us What You Need *</label>
                            <textarea id="message" name="message" rows="5" required placeholder="Share the ingredients, quantities, or delivery schedule that works best for your kitchen..." class="w-full rounded-xl border border-[#D8D0C0] bg-[#F3EFE6] px-4 py-3 text-sm text-[#10241D] focus:border-[#10241D] focus:bg-white focus:outline-none">{{ old('message', $prefillMessage) }}</textarea>
                        </div>

                        <button type="submit" class="w-full sm:w-auto rounded-full bg-[#10241D] px-8 py-3.5 text-xs font-semibold text-[#FAF7F0] hover:bg-[#1E4436] transition-colors">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-6">
                <div class="rounded-3xl border border-[#DCD5C7] bg-[#FAF7F0] p-7 space-y-5 text-sm">
                    <h2 class="text-base font-bold text-[#10241D]">Reach Us Directly</h2>
                    <div class="space-y-4">
                        <div class="border-b border-[#E6DFD1] pb-3">
                            <p class="text-xs text-[#7B7263]">Office Location</p>
                            <p class="font-semibold text-[#10241D] mt-0.5">{{ $company->location ?? 'Addis Ababa, Ethiopia' }}</p>
                        </div>
                        <div class="flex items-center justify-between gap-2 border-b border-[#E6DFD1] pb-3">
                            <div>
                                <p class="text-xs text-[#7B7263]">Call Us</p>
                                <p class="font-semibold text-[#10241D] mt-0.5">{{ $company->phone ?? '+251 11 000 0000' }}</p>
                            </div>
                            <button type="button" data-copy="{{ $company->phone ?? '+251 11 000 0000' }}" class="rounded-full border border-[#D8D0C0] bg-[#F3EFE6] px-3.5 py-1 text-xs font-medium text-[#10241D] hover:bg-[#EAE4D7]">Copy</button>
                        </div>
                        <div class="flex items-center justify-between gap-2 border-b border-[#E6DFD1] pb-3">
                            <div>
                                <p class="text-xs text-[#7B7263]">Email Us</p>
                                <p class="font-semibold text-[#10241D] mt-0.5">{{ $company->email ?? 'info@bekiabetrading.com' }}</p>
                            </div>
                            <button type="button" data-copy="{{ $company->email ?? 'info@bekiabetrading.com' }}" class="rounded-full border border-[#D8D0C0] bg-[#F3EFE6] px-3.5 py-1 text-xs font-medium text-[#10241D] hover:bg-[#EAE4D7]">Copy</button>
                        </div>
                        <div>
                            <p class="text-xs text-[#7B7263]">When We Are Open</p>
                            <p class="font-semibold text-[#10241D] mt-0.5">{{ $company->hours ?? 'Mon–Sat: 8:00 AM – 6:00 PM' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
