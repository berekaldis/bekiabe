<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $table = 'site_settings';

    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    public static function defaults(): array
    {
        return [
            // Hero & Home
            'hero_headline' => 'Premium Food Ingredients for Ethiopian Industry',
            'hero_subtitle' => 'Standing beside Ethiopia’s bakers, hotel chefs, café owners, and food makers—delivering honest, consistent ingredients every morning.',
            'hero_primary_cta' => 'Explore Our Ingredients',
            'hero_secondary_cta' => 'Speak With Our Team',
            'hero_slide_1' => 'images/hero/hero-slide-1.jpg',
            'hero_slide_2' => 'images/hero/hero-slide-2.jpg',
            'hero_slide_3' => 'images/hero/hero-slide-3.jpg',
            'hero_slide_1_caption' => 'Baked Fresh Across Ethiopia',
            'hero_slide_2_caption' => 'Selected Cocoa, Oils & Dairy',
            'hero_slide_3_caption' => 'Delivered Fresh From Addis Ababa',
            'home_products_kicker' => 'From Our Shelves',
            'home_products_title' => 'Everyday Kitchen Favorites',
            'home_products_subtitle' => 'Handpicked essentials trusted by pastry chefs and commercial kitchens across Addis Ababa.',
            'home_services_kicker' => 'How We Work With You',
            'home_services_title' => 'More Than Delivery—A Steady Hand',
            'home_partners_kicker' => 'Our Community',
            'home_partners_title' => 'Kitchens & Hotels We Proudly Serve',
            'home_cta_title' => 'Planning Your Next Bake or Kitchen Order?',
            'home_cta_body' => 'Tell us what your team uses each week. Our local Addis Ababa desk will prepare clear wholesale pricing and sample options for you.',
            'home_cta_button' => 'Start a Conversation',

            // Footer & Credits
            'footer_credit' => 'Developed By F12 ICT Solution',
            'footer_credit_url' => '',

            // SEO Features
            'seo_title_suffix' => 'Bekiabe Trading PLC — Wholesale Food Ingredients Ethiopia',
            'seo_meta_description' => 'Bekiabe Trading PLC supplies premium wholesale food ingredients, bakery powders, cocoa, dairy, oils, and flavor extracts in Addis Ababa, Ethiopia. Peaceful Progress, Trusted Quality.',
            'seo_meta_keywords' => 'Bekiabe Trading PLC, food ingredients Ethiopia, wholesale bakery ingredients Addis Ababa, cocoa powder Ethiopia, dairy butter wholesale Ethiopia, food flavors Ethiopia',
            'seo_robots' => 'index, follow',
            'seo_og_image' => 'images/hero/hero-slide-1.jpg',
            'seo_google_verification' => '',
            'seo_ga_enabled' => '1',
            'seo_ga_measurement_id' => '',
            'seo_gtm_id' => '',
        ];
    }

    public static function allMap(): array
    {
        $defaults = self::defaults();

        try {
            $stored = self::query()->pluck('value', 'key')->all();

            return array_merge($defaults, array_filter($stored, fn ($v) => $v !== null && $v !== ''));
        } catch (\Throwable) {
            return $defaults;
        }
    }

    public static function setValue(string $key, ?string $value, string $group = 'content'): void
    {
        self::updateOrCreate(
            ['key' => $key],
            ['value' => (string) ($value ?? ''), 'group' => $group]
        );
    }
}
