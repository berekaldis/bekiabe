<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyInfo;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function index(): View
    {
        $site = SiteSetting::allMap();
        $company = CompanyInfo::first();

        return view('admin.content', compact('site', 'company'));
    }

    public function updateContent(Request $request): RedirectResponse
    {
        $keys = [
            'hero_headline',
            'hero_subtitle',
            'hero_primary_cta',
            'hero_secondary_cta',
            'home_products_kicker',
            'home_products_title',
            'home_products_subtitle',
            'home_services_kicker',
            'home_services_title',
            'home_partners_kicker',
            'home_partners_title',
            'home_cta_title',
            'home_cta_body',
            'home_cta_button',
            'footer_credit',
            'footer_credit_url',
        ];

        $validated = $request->validate([
            'hero_headline' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:1000'],
            'hero_primary_cta' => ['nullable', 'string', 'max:100'],
            'hero_secondary_cta' => ['nullable', 'string', 'max:100'],
            'home_products_kicker' => ['nullable', 'string', 'max:120'],
            'home_products_title' => ['nullable', 'string', 'max:200'],
            'home_products_subtitle' => ['nullable', 'string', 'max:500'],
            'home_services_kicker' => ['nullable', 'string', 'max:120'],
            'home_services_title' => ['nullable', 'string', 'max:200'],
            'home_partners_kicker' => ['nullable', 'string', 'max:120'],
            'home_partners_title' => ['nullable', 'string', 'max:200'],
            'home_cta_title' => ['nullable', 'string', 'max:255'],
            'home_cta_body' => ['nullable', 'string', 'max:1000'],
            'home_cta_button' => ['nullable', 'string', 'max:120'],
            'footer_credit' => ['nullable', 'string', 'max:255'],
            'footer_credit_url' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($keys as $key) {
            SiteSetting::setValue($key, $validated[$key] ?? '', 'content');
        }

        return redirect()->route('admin.content.index')
            ->with('success', 'Public page headlines, sections, and footer settings updated.');
    }

    public function updateSlidesAndLogo(Request $request): RedirectResponse
    {
        $request->validate([
            'hero_slide_1_caption' => ['nullable', 'string', 'max:255'],
            'hero_slide_2_caption' => ['nullable', 'string', 'max:255'],
            'hero_slide_3_caption' => ['nullable', 'string', 'max:255'],
            'hero_slide_1_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hero_slide_2_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hero_slide_3_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'brand_logo_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,svg,webp', 'max:3072'],
        ]);

        for ($i = 1; $i <= 3; $i++) {
            $captionKey = "hero_slide_{$i}_caption";
            SiteSetting::setValue($captionKey, $request->input($captionKey, ''), 'media');

            $fileKey = "hero_slide_{$i}_file";
            if ($request->hasFile($fileKey)) {
                $dir = public_path('images/hero');
                if (! is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                $file = $request->file($fileKey);
                $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
                $filename = "hero-slide-{$i}-".time().'.'.$ext;
                $file->move($dir, $filename);
                SiteSetting::setValue("hero_slide_{$i}", 'images/hero/'.$filename, 'media');
            }
        }

        if ($request->hasFile('brand_logo_file')) {
            $dir = public_path('images/brand');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('brand_logo_file');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
            $filename = 'brand-logo-'.time().'.'.$ext;
            $file->move($dir, $filename);

            $company = CompanyInfo::first();
            if ($company) {
                $company->update(['logo' => 'images/brand/'.$filename]);
            }
        }

        return redirect()->route('admin.content.index')
            ->with('success', 'Hero slideshow and brand emblem updated.');
    }

    public function updateSeo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'seo_title_suffix' => ['required', 'string', 'max:255'],
            'seo_meta_description' => ['required', 'string', 'max:500'],
            'seo_meta_keywords' => ['nullable', 'string', 'max:1000'],
            'seo_robots' => ['required', 'string', 'max:80'],
            'seo_google_verification' => ['nullable', 'string', 'max:255'],
            'seo_og_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        foreach (['seo_title_suffix', 'seo_meta_description', 'seo_meta_keywords', 'seo_robots', 'seo_google_verification'] as $key) {
            SiteSetting::setValue($key, $validated[$key] ?? '', 'seo');
        }

        if ($request->hasFile('seo_og_image_file')) {
            $dir = public_path('images/hero');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('seo_og_image_file');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = 'og-share-'.time().'.'.$ext;
            $file->move($dir, $filename);
            SiteSetting::setValue('seo_og_image', 'images/hero/'.$filename, 'seo');
        }

        return redirect()->route('admin.content.index')
            ->with('success', 'SEO metadata, Open Graph preview, and indexing settings saved.');
    }
}
