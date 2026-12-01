<?php

namespace Database\Seeders;

use App\Models\CompanyInfo;
use App\Models\CompanyStructure;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (User::count() === 0) {
            User::create([
                'username' => 'Admin',
                'full_name' => 'Administrator',
                'email' => 'admin@bekiabe.com',
                'password_hash' => Hash::make('admin123'),
                'role' => 'admin',
                'department' => 'management',
                'is_active' => true,
            ]);
        }

        if (CompanyInfo::count() === 0) {
            CompanyInfo::create([
                'name' => 'Bekiabe Trading PLC',
                'description' => "A dynamic and forward-looking company specializing in the distribution of food ingredients essential for the food processing industry in Ethiopia. With a strong focus on Addis Ababa, established in 2024, we supply hotels, restaurants, cafés, bakeries, and manufacturers with reliable, high-quality ingredients that support their production and growth.",
                'established' => '2024',
                'location' => 'Addis Ababa, Ethiopia',
                'phone' => '+251 123 456 789',
                'email' => 'info@bekiabe.com',
                'website' => 'https://www.bekiabe.com',
                'logo' => 'images/brand/bekiabe-logo.svg',
                'motto' => 'Peaceful Progress, Trusted Quality',
                'vision' => "To contribute to the development of Ethiopia's food industry by delivering essential food ingredients and services, while expanding our business into new horizons by 2028.",
                'mission' => "To provide consistent, high-quality food ingredients to hotels, restaurants, bakeries, cafés, and manufacturers while building long-term partnerships based on trust and reliability.",
                'hours' => 'Monday - Friday: 8:00 AM - 6:00 PM',
            ]);
        }

        if (CompanyStructure::count() === 0) {
            $nodes = [
                ['Managing Director', 1, null, null, 1],
                ['General Manager', 2, 1, 'Managing Director', 2],
                ['Sales Manager', 3, 2, 'General Manager', 3],
                ['Area Sales Managers', 4, 3, 'Sales Manager', 4],
                ['Retail Sales Supervisor (Account Supervisor)', 4, 3, 'Sales Manager', 5],
                ['Marketing Manager', 3, 2, 'General Manager', 6],
                ['Finance Manager', 3, 2, 'General Manager', 7],
                ['Accountant', 4, 7, 'Finance Manager', 8],
                ['Supply Chain Manager', 3, 2, 'General Manager', 9],
                ['Warehouse Supervisor', 4, 9, 'Supply Chain Manager', 10],
                ['Store/Warehouse Staff', 5, 10, 'Warehouse Supervisor', 11],
            ];
            foreach ($nodes as [$position, $level, $parentId, $reportsTo, $orderIndex]) {
                CompanyStructure::create([
                    'position' => $position,
                    'level' => $level,
                    'parent_id' => $parentId,
                    'reports_to' => $reportsTo,
                    'order_index' => $orderIndex,
                ]);
            }
        }

        if (Service::count() === 0) {
            $services = [
                ['Food Ingredient Distribution', 'Reliable distribution of high-quality food ingredients to hotels, restaurants, cafés, bakeries, and manufacturers across Addis Ababa.', 'distribution', 'On-time Delivery, Quality Assurance, Competitive Pricing, Wide Product Range'],
                ['Bulk Supply', 'Cost-effective bulk ordering solutions for businesses with high-volume requirements.', 'bulk', 'Volume Discounts, Flexible Payment Terms, Consistent Quality, Scheduled Deliveries'],
                ['Supply Chain Support', 'End-to-end supply chain management ensuring seamless operations for our partners.', 'supply-chain', 'Inventory Management, Logistics Coordination, Quality Control, Real-time Tracking'],
                ['Custom Sourcing', 'Specialized ingredient sourcing for unique business requirements.', 'sourcing', 'Global Sourcing, Custom Specifications, Quality Verification, Competitive Pricing'],
                ['Import Services', "Strategic import of key food ingredients to strengthen Ethiopia's food processing sector (planned for 2028).", 'import', 'International Trade, Customs Clearance, Quality Certification, Market Expansion'],
            ];
            foreach ($services as [$title, $desc, $icon, $features]) {
                Service::create([
                    'title' => $title,
                    'description' => $desc,
                    'icon' => $icon,
                    'features' => $features,
                    'is_active' => true,
                ]);
            }
        }

        // Sync partner logos (preferring real uploaded photos) and ensure all partners exist
        $partnerLogos = [
            'Zions Pastry' => 'images/partners/zions-pastry.jpg',
            'Occasion Café' => 'images/partners/occasion-pastry.jpg',
            'Goldetulip Hotel' => 'images/partners/goldetulip-hotel.svg',
            'Stay Easy Hotel' => 'images/partners/stayeasy-plus.jpg',
            'Milk and Honey Cafe' => 'images/partners/milk-and-honey.jpg',
            'Sami Cafe' => 'images/partners/sami-cafe.svg',
            'Caravan Cafe' => 'images/partners/caravan-cafe.svg',
            'Taem Bakery' => 'images/partners/taem-bakery.svg',
            "Kaldi's Coffee" => 'images/partners/kaldis-coffee.jpg',
            'Haile Grand Addis Ababa' => 'images/partners/haile-grand.jpg',
            'Addis International Catering' => 'images/partners/addis-catering.jpg',
            'Tabor Bakery & Cake' => 'images/partners/tabor-bakery.jpg',
            'Hi Soul Bakery & Croissant' => 'images/partners/hi-soul.jpg',
            'Feresula Café & Restaurant' => 'images/partners/feresula-cafe.jpg',
            'Chanoly Noodle' => 'images/partners/chanoly-noodle.jpg',
        ];

        $defaultPartners = [
            ["Kaldi's Coffee", "Ethiopia's signature coffeehouse group relying on fine dairy, cocoa, and pastry ingredients", 'cafe'],
            ['Haile Grand Addis Ababa', 'Landmark hospitality destination sourcing culinary oils, dairy, and bakery staples', 'hotel'],
            ['Addis International Catering', 'Large-scale culinary & airline catering kitchens trusted for consistent bulk food supply', 'restaurant'],
            ['Tabor Bakery & Cake', 'High-volume bakery and cake kitchen crafting daily breads, sponges, and pastries', 'bakery'],
            ['Hi Soul Bakery & Croissant', 'Artisan viennoiserie & croissant house baking with selected pastry butter and flours', 'bakery'],
            ['Occasion Café', 'Celebration cakes, layered pastries, and café hospitality in Addis Ababa', 'bakery'],
            ['Feresula Café & Restaurant', 'Modern neighborhood café & dining kitchen serving fresh daily plates and coffee', 'cafe'],
            ['Zions Pastry', 'Crafting memorable cakes and pastries with a touch of love and pure cocoa', 'bakery'],
            ['Stay Easy Hotel', 'Trusted hospitality comfort supported by dependable breakfast and kitchen supply', 'hotel'],
            ['Chanoly Noodle', 'Fast-casual culinary kitchens serving hot noodle dishes with essential seasonings and oils', 'restaurant'],
            ['Milk and Honey Cafe', 'Warm café favorite known for milk-based drinks, sweets, and fresh counter bakes', 'cafe'],
            ['Goldetulip Hotel', 'Luxury hotel dining kitchens across Addis Ababa', 'hotel'],
            ['Sami Cafe', 'Welcoming café serving fresh pastries and specialty beverages', 'cafe'],
            ['Caravan Cafe', 'Modern specialty coffeehouse and pastry kitchen', 'cafe'],
            ['Taem Bakery', 'Neighborhood artisanal bakery producing fresh daily breads and rolls', 'bakery'],
        ];

        foreach ($defaultPartners as [$name, $desc, $type]) {
            $partner = Partner::where('name', $name)->first();
            if ($partner) {
                $partner->update([
                    'logo' => $partnerLogos[$name],
                    'description' => $desc,
                ]);
            } else {
                Partner::create([
                    'name' => $name,
                    'description' => $desc,
                    'logo' => $partnerLogos[$name],
                    'address' => 'Addis Ababa, Ethiopia',
                    'type' => $type,
                    'is_active' => true,
                ]);
            }
        }

        if ($company = CompanyInfo::first()) {
            $company->update(['logo' => 'images/brand/bekiabe-logo.png']);
        }

        $this->call(RbacSeeder::class);

        // Sync real product images onto existing products + add uploaded photo products
        $existingImageMap = [
            'Premium Wheat Flour' => 'images/products/wheat-flour.jpg',
            'Fine Sugar' => 'images/products/fine-sugar.jpg',
            'Cooking Oil' => 'images/products/cooking-oil.jpg',
            'Butter' => 'images/products/dairy-butter.jpg',
            'Yeast' => 'images/products/instant-yeast.jpg',
            'Vanilla Essence' => 'images/products/vanilla-powder-mix.jpg',
            'Baking Powder' => 'images/products/baking-powder.jpg',
            'Cocoa Powder' => 'images/products/cocoa-powder.jpg',
            'Margarine' => 'images/products/vegetable-shortening.jpg',
            'Food Coloring' => 'images/products/food-coloring.jpg',
        ];

        foreach ($existingImageMap as $productName => $imagePath) {
            $product = Product::where('name', $productName)->first();
            if ($product) {
                $product->update(['image' => $imagePath]);
            }
        }

        $catalogAdditions = [
            ['Premium Wheat Flour', 'High-quality wheat flour ideal for breads, pastries, and all baking needs', 'Flour', 45.00, 'kg', 5000, 'images/products/wheat-flour.jpg'],
            ['Fine Sugar', 'Pure white granulated sugar for all food processing needs', 'Sweeteners', 55.00, 'kg', 3000, 'images/products/fine-sugar.jpg'],
            ['Cooking Oil', 'Pure sunflower cooking oil for deep frying and commercial food preparation', 'Oils', 120.00, 'liter', 2000, 'images/products/cooking-oil.jpg'],
            ['Butter', 'Premium quality pastry butter for baking and culinary use', 'Dairy', 250.00, 'kg', 1000, 'images/products/dairy-butter.jpg'],
            ['Yeast', 'Instant dry yeast for professional bread and pastry fermentation', 'Baking Ingredients', 180.00, 'kg', 500, 'images/products/instant-yeast.jpg'],
            ['Vanilla Essence', 'Aromatic vanilla powder mix and essence for bakery and beverage applications', 'Flavors', 350.00, 'kg', 200, 'images/products/vanilla-powder-mix.jpg'],
            ['Baking Powder', 'Double-acting baking powder for consistent bakery volume and rise', 'Baking Ingredients', 95.00, 'kg', 800, 'images/products/baking-powder.jpg'],
            ['Cocoa Powder', 'Natural and Dutch-processed cocoa powder for rich chocolates, cakes, and desserts', 'Baking Ingredients', 420.00, 'kg', 300, 'images/products/cocoa-powder.jpg'],
            ['Margarine', 'High-performance bakery margarine and vegetable shortening for flaky pastries', 'Fats', 180.00, 'kg', 1500, 'images/products/vegetable-shortening.jpg'],
            ['Food Coloring', 'Professional liquid food coloring for cakes, icings, and pastries', 'Food Colors', 85.00, 'bottle', 500, 'images/products/food-coloring.jpg'],
            ['Monosodium Glutamate (MSG)', 'Foodcom food-grade 25kg monosodium glutamate seasoning enhancer for industrial food processing', 'Seasonings', 210.00, 'kg', 1200, 'images/products/msg-foodcom.jpg'],
            ['Couverture & Compound Chocolate', 'Premium dark and milk chocolate blocks crafted for pastry glazes, ganache, and molding', 'Chocolate', 480.00, 'kg', 450, 'images/products/chocolate-bars.jpg'],
            ['Krem Şanti Whipped Topping', 'Commercial whipped cream topping mix delivering smooth texture and clean hold for cakes', 'Dairy & Toppings', 290.00, 'box', 600, 'images/products/whipped-topping.jpg'],
            ['Fruit Flavour Liquids', 'Concentrated pineapple, mango, and orange liquid flavourings for beverages and confectionery', 'Flavors', 390.00, 'liter', 350, 'images/products/fruit-flavour-liquids.jpg'],
            ['Food Flavor (Milk Flavor)', 'Concentrated dairy milk food flavoring liquid for biscuits, breads, and confectionery', 'Flavors', 340.00, 'liter', 300, 'images/products/food-flavor-milk.jpg'],
            ['Vegetable Shortening', 'Refined commercial vegetable shortening adding richness and tenderness to baked goods', 'Fats', 195.00, 'kg', 1100, 'images/products/vegetable-shortening.jpg'],
            ['Omaar Solid Light Meat Tuna', 'High-grade canned solid light meat tuna for hotel kitchens, salads, and catering', 'Pantry & Canned', 165.00, 'tin', 900, 'images/products/omaar-tuna.jpg'],
            ['Custard Powder', 'Smooth instant custard powder for pastry fillings, tarts, and warm desserts', 'Baking Ingredients', 140.00, 'kg', 700, 'images/products/custard-powder.jpg'],
            ['Mr. Kool Dessert Syrups', 'Chocolate, strawberry, and caramel topping syrups for cafés, ice cream, and pastries', 'Syrups & Sauces', 175.00, 'bottle', 650, 'images/products/dessert-syrups.jpg'],
            ['Lato Milk Full Cream Powder', 'Spray-dried instant full cream milk powder for bakeries, cafés, and food manufacturing', 'Dairy', 460.00, 'kg', 1400, 'images/products/lato-milk-powder.jpg'],
            ['Quaker White Oats', 'Wholesome rolled white oats for hotel breakfast buffets, bakery granola, and catering', 'Grains & Cereals', 155.00, 'tin', 750, 'images/products/quaker-white-oats.jpg'],
            ['Tomato Ketchup (Bulk & Retail)', 'Rich tomato ketchup available in foodservice and table formats for restaurants and cafés', 'Syrups & Sauces', 130.00, 'bottle', 850, 'images/products/tomato-ketchup.jpg'],
        ];

        foreach ($catalogAdditions as [$name, $desc, $cat, $price, $unit, $stock, $img]) {
            Product::firstOrCreate(
                ['name' => $name],
                [
                    'description' => $desc,
                    'category' => $cat,
                    'price' => $price,
                    'unit' => $unit,
                    'stock_quantity' => $stock,
                    'image' => $img,
                    'is_active' => true,
                ]
            );
        }
    }
}
