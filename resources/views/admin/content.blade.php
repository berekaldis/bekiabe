@extends('layouts.admin')

@section('title', 'Site Content & SEO — Admin Workspace')
@section('breadcrumb', 'Site Content & SEO')

@section('header_actions')
    <a href="{{ route('home') }}" target="_blank" class="cs-btn-secondary text-xs">Preview Live Site</a>
@endsection

@section('content')
    <div class="space-y-8 max-w-5xl">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-zinc-950">Public Content, Slideshow &amp; SEO Manager</h1>
            <p class="text-sm text-zinc-500">Control every headline, hero slideshow photo, brand logo/favicon, footer credit, and search engine SEO metadata displayed on the public website.</p>
        </div>

        <!-- 1. Hero & Section Copy + Footer Credit -->
        <div class="cs-card p-6 space-y-5">
            <div class="border-b border-zinc-200 pb-3">
                <h2 class="text-base font-semibold text-zinc-950">1. Hero Copy, Section Headings &amp; Footer Credit</h2>
                <p class="text-xs text-zinc-500">Changes appear immediately across the public landing page and footer.</p>
            </div>

            <form method="POST" action="{{ route('admin.content.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Hero Interactive Headline *</label>
                    <input name="hero_headline" type="text" required value="{{ old('hero_headline', $site['hero_headline'] ?? '') }}" class="cs-input">
                    <p class="text-[11px] text-zinc-400 mt-1">Each word animates individually and responds on hover.</p>
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Hero Subtitle</label>
                    <textarea name="hero_subtitle" rows="2" class="cs-input">{{ old('hero_subtitle', $site['hero_subtitle'] ?? '') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Primary CTA Button Text</label>
                        <input name="hero_primary_cta" type="text" value="{{ old('hero_primary_cta', $site['hero_primary_cta'] ?? '') }}" class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Secondary CTA Button Text</label>
                        <input name="hero_secondary_cta" type="text" value="{{ old('hero_secondary_cta', $site['hero_secondary_cta'] ?? '') }}" class="cs-input">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-zinc-100">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Products Section Kicker</label>
                        <input name="home_products_kicker" type="text" value="{{ old('home_products_kicker', $site['home_products_kicker'] ?? '') }}" class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Products Section Title</label>
                        <input name="home_products_title" type="text" value="{{ old('home_products_title', $site['home_products_title'] ?? '') }}" class="cs-input">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Products Section Subtitle</label>
                    <input name="home_products_subtitle" type="text" value="{{ old('home_products_subtitle', $site['home_products_subtitle'] ?? '') }}" class="cs-input">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Services Section Kicker</label>
                        <input name="home_services_kicker" type="text" value="{{ old('home_services_kicker', $site['home_services_kicker'] ?? '') }}" class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Services Section Title</label>
                        <input name="home_services_title" type="text" value="{{ old('home_services_title', $site['home_services_title'] ?? '') }}" class="cs-input">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Partners Section Kicker</label>
                        <input name="home_partners_kicker" type="text" value="{{ old('home_partners_kicker', $site['home_partners_kicker'] ?? '') }}" class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Partners Section Title</label>
                        <input name="home_partners_title" type="text" value="{{ old('home_partners_title', $site['home_partners_title'] ?? '') }}" class="cs-input">
                    </div>
                </div>

                <div class="pt-2 border-t border-zinc-100 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Bottom CTA Title</label>
                            <input name="home_cta_title" type="text" value="{{ old('home_cta_title', $site['home_cta_title'] ?? '') }}" class="cs-input">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Bottom CTA Button</label>
                            <input name="home_cta_button" type="text" value="{{ old('home_cta_button', $site['home_cta_button'] ?? '') }}" class="cs-input">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Bottom CTA Message</label>
                        <textarea name="home_cta_body" rows="2" class="cs-input">{{ old('home_cta_body', $site['home_cta_body'] ?? '') }}</textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-zinc-100">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Footer Developer Credit</label>
                        <input name="footer_credit" type="text" value="{{ old('footer_credit', $site['footer_credit'] ?? 'Developed By F12 ICT Solution') }}" class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Developer Credit Link (optional)</label>
                        <input name="footer_credit_url" type="url" placeholder="https://..." value="{{ old('footer_credit_url', $site['footer_credit_url'] ?? '') }}" class="cs-input">
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="cs-btn-primary">Save Public Copy</button>
                </div>
            </form>
        </div>

        <!-- 2. Hero Background Slideshow & Brand Logo/Favicon -->
        <div class="cs-card p-6 space-y-5">
            <div class="border-b border-zinc-200 pb-3">
                <h2 class="text-base font-semibold text-zinc-950">2. Hero Background Slideshow &amp; Brand Logo / Favicon</h2>
                <p class="text-xs text-zinc-500">Upload updated landing slideshow backgrounds or replace the circular brand logo and favicon.</p>
            </div>

            <form method="POST" action="{{ route('admin.content.slides') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Brand Logo / Favicon -->
                <div class="rounded-lg border border-zinc-200 bg-zinc-50/70 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="h-14 w-14 rounded-full bg-zinc-900 p-1.5 overflow-hidden shrink-0">
                            <img src="{{ asset($company->logo ?? 'images/brand/bekiabe-logo.png') }}" alt="Current logo" class="h-full w-full object-contain rounded-full">
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-950">Brand Logo &amp; Favicon</p>
                            <p class="text-xs text-zinc-500">Used inside circular header/footer emblem and browser tab favicon.</p>
                        </div>
                    </div>
                    <input type="file" name="brand_logo_file" accept="image/*" class="text-xs text-zinc-600">
                </div>

                <!-- 3 Hero Slides -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @for($i = 1; $i <= 3; $i++)
                        @php
                            $slidePath = $site["hero_slide_{$i}"] ?? "images/hero/hero-slide-{$i}.jpg";
                            $slideCap = $site["hero_slide_{$i}_caption"] ?? '';
                        @endphp
                        <div class="rounded-lg border border-zinc-200 p-3.5 space-y-3 bg-white">
                            <div class="aspect-video rounded-md overflow-hidden bg-zinc-100 border border-zinc-200">
                                <img src="{{ asset($slidePath) }}" alt="Hero slide {{ $i }}" class="h-full w-full object-cover">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-zinc-700 mb-1">Slide 0{{ $i }} Caption</label>
                                <input type="text" name="hero_slide_{{ $i }}_caption" value="{{ $slideCap }}" class="cs-input text-xs">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-zinc-700 mb-1">Replace Image</label>
                                <input type="file" name="hero_slide_{{ $i }}_file" accept="image/*" class="text-xs text-zinc-600 w-full">
                            </div>
                        </div>
                    @endfor
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="cs-btn-primary">Update Media &amp; Slides</button>
                </div>
            </form>
        </div>

        <!-- 3. SEO Metadata & Indexing -->
        <div class="cs-card p-6 space-y-5">
            <div class="border-b border-zinc-200 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-semibold text-zinc-950">3. Search Engine Optimization (SEO)</h2>
                    <p class="text-xs text-zinc-500">Controls Google Search snippets, Open Graph link previews, Schema.org data, and indexing rules.</p>
                </div>
                <div class="flex items-center gap-3 text-xs font-medium">
                    <a href="{{ route('sitemap') }}" target="_blank" class="underline text-zinc-700 hover:text-zinc-950">sitemap.xml</a>
                    <a href="{{ route('robots') }}" target="_blank" class="underline text-zinc-700 hover:text-zinc-950">robots.txt</a>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.content.seo') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Default SEO Title *</label>
                        <input name="seo_title_suffix" type="text" required value="{{ old('seo_title_suffix', $site['seo_title_suffix'] ?? '') }}" class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Search Robots Directive *</label>
                        <select name="seo_robots" class="cs-input">
                            <option value="index, follow" @selected(($site['seo_robots'] ?? '') === 'index, follow')>index, follow (Recommended)</option>
                            <option value="noindex, nofollow" @selected(($site['seo_robots'] ?? '') === 'noindex, nofollow')>noindex, nofollow (Hide from search)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Meta Description *</label>
                    <textarea name="seo_meta_description" rows="2" required class="cs-input">{{ old('seo_meta_description', $site['seo_meta_description'] ?? '') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">SEO Keywords (comma separated)</label>
                    <input name="seo_meta_keywords" type="text" value="{{ old('seo_meta_keywords', $site['seo_meta_keywords'] ?? '') }}" class="cs-input">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Google Site Verification Code</label>
                        <input name="seo_google_verification" type="text" placeholder="Optional verification token" value="{{ old('seo_google_verification', $site['seo_google_verification'] ?? '') }}" class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Social Share (OG) Preview Image</label>
                        <input name="seo_og_image_file" type="file" accept="image/*" class="text-xs text-zinc-600">
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="cs-btn-primary">Save SEO Settings</button>
                </div>
            </form>
        </div>
    </div>
@endsection
