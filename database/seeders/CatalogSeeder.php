<?php

namespace Database\Seeders;

use App\Enums\ProductBadge;
use App\Models\Brand;
use App\Models\Bundle;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categoriesData = [
            ['name' => 'QuickBakery', 'slug' => 'quick-bakery', 'icon' => 'croissant', 'color_hex' => '#D97706', 'sort_order' => 1, 'is_featured' => true, 'description' => 'Warm sourdough, flaky croissants, and traditional baladi baked before sunrise.'],
            ['name' => 'Farm Produce', 'slug' => 'farm-produce', 'icon' => 'leaf', 'color_hex' => '#059669', 'sort_order' => 2, 'is_featured' => true, 'description' => 'Crisp fruits, herbs, and leafy greens picked daily from Egyptian farms.'],
            ['name' => 'Dairy & Eggs', 'slug' => 'dairy-eggs', 'icon' => 'milk', 'color_hex' => '#2563EB', 'sort_order' => 3, 'is_featured' => true, 'description' => 'Free-range eggs, artisanal cheeses, Greek yogurt, and fresh farm milk.'],
            ['name' => 'Roastery & Coffee', 'slug' => 'roastery-coffee', 'icon' => 'coffee', 'color_hex' => '#7C2D12', 'sort_order' => 4, 'is_featured' => true, 'description' => 'Small-batch specialty coffee beans, espresso pods, and cold brews.'],
            ['name' => 'QuickKitchen Meals', 'slug' => 'quick-kitchen', 'icon' => 'chef-hat', 'color_hex' => '#FF6B2B', 'sort_order' => 5, 'is_featured' => true, 'description' => 'Chef-crafted ready-to-eat bowls, sandwiches, and wholesome dinners.'],
            ['name' => 'Meat & Poultry', 'slug' => 'meat-poultry', 'icon' => 'drumstick', 'color_hex' => '#DC2626', 'sort_order' => 6, 'is_featured' => true, 'description' => 'Chilled grass-fed cuts, marinated skewers, and antibiotic-free poultry.'],
            ['name' => 'Pantry Staples', 'slug' => 'pantry-staples', 'icon' => 'jar', 'color_hex' => '#9333EA', 'sort_order' => 7, 'is_featured' => false, 'description' => 'Olive oils, pasta, grains, honey, sauces, and baking essentials.'],
            ['name' => 'Snacks & Drinks', 'slug' => 'snacks-drinks', 'icon' => 'cup-soda', 'color_hex' => '#0891B2', 'sort_order' => 8, 'is_featured' => false, 'description' => 'Crunchy chips, dark chocolate, sparkling water, and fresh pressed juices.'],
            ['name' => 'Home & Cleaning', 'slug' => 'home-cleaning', 'icon' => 'sparkles', 'color_hex' => '#0D9488', 'sort_order' => 9, 'is_featured' => false, 'description' => 'Laundry pods, eco dish soaps, paper goods, and home essentials.'],
            ['name' => 'QuickRx & Care', 'slug' => 'quickrx-care', 'icon' => 'heart-pulse', 'color_hex' => '#E11D48', 'sort_order' => 10, 'is_featured' => false, 'description' => 'Vitamins, skincare, baby care, pet treats, and everyday wellness.'],
        ];

        $categories = collect($categoriesData)->mapWithKeys(function (array $row) {
            $category = Category::query()->firstOrCreate(['slug' => $row['slug']], array_merge($row, ['is_active' => true]));

            return [$row['slug'] => $category];
        });

        $brandsData = [
            ['name' => 'QuickMan Oven', 'slug' => 'quickman-oven', 'origin_country' => 'Egypt', 'is_local_artisan' => true, 'is_featured' => true, 'description' => 'Our in-house micro-bakery roasting fresh batches every 2 hours.'],
            ['name' => 'Nile Valley Harvest', 'slug' => 'nile-valley-harvest', 'origin_country' => 'Egypt', 'is_local_artisan' => true, 'is_featured' => true, 'description' => 'Traceable organic produce from Fayoum and Ismailia growers.'],
            ['name' => 'Qahwa Lab', 'slug' => 'qahwa-lab', 'origin_country' => 'Ethiopia / Egypt', 'is_local_artisan' => true, 'is_featured' => true, 'description' => 'Single-origin specialty beans roasted weekly in Cairo.'],
            ['name' => 'Juhayna Select', 'slug' => 'juhayna-select', 'origin_country' => 'Egypt', 'is_local_artisan' => false, 'is_featured' => true, 'description' => 'Everyday chilled milk, juices, and cultured yogurts.'],
            ['name' => 'Siwa Gold', 'slug' => 'siwa-gold', 'origin_country' => 'Egypt', 'is_local_artisan' => true, 'is_featured' => true, 'description' => 'Cold-pressed extra virgin olive oil and oasis dates.'],
            ['name' => 'Chef Table EG', 'slug' => 'chef-table-eg', 'origin_country' => 'Egypt', 'is_local_artisan' => true, 'is_featured' => true, 'description' => 'Scratch-made meals prepared by neighborhood culinary teams.'],
            ['name' => 'Delta Farms', 'slug' => 'delta-farms', 'origin_country' => 'Egypt', 'is_local_artisan' => true, 'is_featured' => false, 'description' => 'Free-range poultry and grass-fed beef raised responsibly.'],
            ['name' => 'PureHome', 'slug' => 'purehome', 'origin_country' => 'Germany', 'is_local_artisan' => false, 'is_featured' => false, 'description' => 'Plant-powered cleaning and laundry care solutions.'],
            ['name' => 'WellCare Rx', 'slug' => 'wellcare-rx', 'origin_country' => 'Switzerland', 'is_local_artisan' => false, 'is_featured' => false, 'description' => 'Daily supplements, dermatology, and personal wellness.'],
            ['name' => 'CrunchCo', 'slug' => 'crunchco', 'origin_country' => 'Egypt', 'is_local_artisan' => true, 'is_featured' => false, 'description' => 'Kettle chips, roasted nuts, and clean-ingredient snacks.'],
        ];

        $brands = collect($brandsData)->mapWithKeys(function (array $row) {
            $brand = Brand::query()->firstOrCreate(['slug' => $row['slug']], array_merge($row, ['is_active' => true]));

            return [$row['slug'] => $brand];
        });

        $products = [
            // QuickBakery
            ['cat' => 'quick-bakery', 'brand' => 'quickman-oven', 'name' => 'Country Sourdough Boule', 'price' => 85, 'compare' => 98, 'unit' => '650g loaf', 'stock' => 28, 'badge' => ProductBadge::FreshDaily, 'featured' => true, 'flash' => false, 'short' => 'Naturally leavened 36-hour sourdough with crackling crust.'],
            ['cat' => 'quick-bakery', 'brand' => 'quickman-oven', 'name' => 'French Butter Croissants', 'price' => 95, 'compare' => 115, 'unit' => '4 pcs box', 'stock' => 19, 'badge' => ProductBadge::BestSeller, 'featured' => true, 'flash' => true, 'short' => '27 flaky laminated layers baked golden with cultured butter.'],
            ['cat' => 'quick-bakery', 'brand' => 'quickman-oven', 'name' => 'Warm Baladi Bread Pack', 'price' => 24, 'compare' => null, 'unit' => '8 loaves', 'stock' => 65, 'badge' => ProductBadge::FreshDaily, 'featured' => true, 'flash' => false, 'short' => 'Whole-wheat stone-oven pita delivered still pillowy warm.'],
            ['cat' => 'quick-bakery', 'brand' => 'quickman-oven', 'name' => 'Cardamom Cinnamon Brioche', 'price' => 112, 'compare' => 135, 'unit' => '1 loaf', 'stock' => 8, 'badge' => ProductBadge::ChefPick, 'featured' => false, 'flash' => false, 'short' => 'Rich braided brioche swirled with aromatic green cardamom.'],
            ['cat' => 'quick-bakery', 'brand' => 'quickman-oven', 'name' => 'Sesame Simit Rings', 'price' => 48, 'compare' => null, 'unit' => '4 rings', 'stock' => 32, 'badge' => ProductBadge::NewArrival, 'featured' => false, 'flash' => false, 'short' => 'Crisp molasses-dipped bread rings toasted in sesame.'],
            ['cat' => 'quick-bakery', 'brand' => 'quickman-oven', 'name' => 'Pain au Chocolat', 'price' => 105, 'compare' => 129, 'unit' => '4 pcs', 'stock' => 14, 'badge' => ProductBadge::FlashDrop, 'featured' => false, 'flash' => true, 'short' => 'Dual batons of 70% dark Belgian chocolate in flaky pastry.'],

            // Farm Produce
            ['cat' => 'farm-produce', 'brand' => 'nile-valley-harvest', 'name' => 'Fayoum Baby Spinach', 'price' => 34, 'compare' => null, 'unit' => '250g pack', 'stock' => 44, 'badge' => ProductBadge::Organic, 'featured' => true, 'flash' => false, 'short' => 'Triple-washed tender organic baby spinach leaves.'],
            ['cat' => 'farm-produce', 'brand' => 'nile-valley-harvest', 'name' => 'Hass Avocados (Ripe)', 'price' => 145, 'compare' => 175, 'unit' => '2 pcs', 'stock' => 7, 'badge' => ProductBadge::BestSeller, 'featured' => true, 'flash' => true, 'short' => 'Hand-checked creamy avocados ready to slice today.'],
            ['cat' => 'farm-produce', 'brand' => 'nile-valley-harvest', 'name' => 'Heirloom Cherry Tomatoes', 'price' => 46, 'compare' => null, 'unit' => '400g punnet', 'stock' => 36, 'badge' => ProductBadge::Organic, 'featured' => true, 'flash' => false, 'short' => 'Sun-sweetened red, amber, and plum cherry tomatoes.'],
            ['cat' => 'farm-produce', 'brand' => 'nile-valley-harvest', 'name' => 'Ismailia Sweet Strawberries', 'price' => 68, 'compare' => 85, 'unit' => '500g box', 'stock' => 22, 'badge' => ProductBadge::FlashDrop, 'featured' => true, 'flash' => true, 'short' => 'Morning-harvested ruby berries packed at peak sweetness.'],
            ['cat' => 'farm-produce', 'brand' => 'nile-valley-harvest', 'name' => 'Persian Baby Cucumbers', 'price' => 32, 'compare' => null, 'unit' => '500g', 'stock' => 58, 'badge' => ProductBadge::FreshDaily, 'featured' => false, 'flash' => false, 'short' => 'Crisp, seedless, thin-skinned crunch for salads & snacking.'],
            ['cat' => 'farm-produce', 'brand' => 'nile-valley-harvest', 'name' => 'Fresh Basil & Mint Duo', 'price' => 22, 'compare' => null, 'unit' => '2 bunches', 'stock' => 40, 'badge' => ProductBadge::Organic, 'featured' => false, 'flash' => false, 'short' => 'Aromatic greenhouse herbs picked with roots for freshness.'],

            // Dairy & Eggs
            ['cat' => 'dairy-eggs', 'brand' => 'delta-farms', 'name' => 'Free-Range Brown Eggs', 'price' => 98, 'compare' => 112, 'unit' => '15 eggs', 'stock' => 52, 'badge' => ProductBadge::BestSeller, 'featured' => true, 'flash' => false, 'short' => 'Golden-yolk pasture eggs laid within 48 hours of delivery.'],
            ['cat' => 'dairy-eggs', 'brand' => 'juhayna-select', 'name' => 'Whole Farm Fresh Milk', 'price' => 46, 'compare' => null, 'unit' => '1 L bottle', 'stock' => 74, 'badge' => ProductBadge::FreshDaily, 'featured' => true, 'flash' => false, 'short' => 'Cold-chain pasteurized rich whole milk with no additives.'],
            ['cat' => 'dairy-eggs', 'brand' => 'juhayna-select', 'name' => 'Strained Greek Yogurt', 'price' => 72, 'compare' => 84, 'unit' => '500g tub', 'stock' => 29, 'badge' => ProductBadge::BestSeller, 'featured' => true, 'flash' => false, 'short' => 'Velvety high-protein yogurt ideal for bowls and smoothies.'],
            ['cat' => 'dairy-eggs', 'brand' => 'siwa-gold', 'name' => 'Artisanal Halloumi Block', 'price' => 118, 'compare' => null, 'unit' => '250g pack', 'stock' => 9, 'badge' => ProductBadge::ChefPick, 'featured' => false, 'flash' => false, 'short' => 'Squeaky golden grilling cheese infused with wild mint.'],
            ['cat' => 'dairy-eggs', 'brand' => 'juhayna-select', 'name' => 'Creamy Feta with Herbs', 'price' => 64, 'compare' => 75, 'unit' => '300g jar', 'stock' => 38, 'badge' => null, 'featured' => false, 'flash' => false, 'short' => 'Aged white cheese marinated in oregano and light brine.'],

            // Roastery & Coffee
            ['cat' => 'roastery-coffee', 'brand' => 'qahwa-lab', 'name' => 'Ethiopian Yirgacheffe Beans', 'price' => 315, 'compare' => 360, 'unit' => '250g bag', 'stock' => 21, 'badge' => ProductBadge::ChefPick, 'featured' => true, 'flash' => true, 'short' => 'Light-medium roast with jasmine, bergamot, and peach notes.'],
            ['cat' => 'roastery-coffee', 'brand' => 'qahwa-lab', 'name' => 'Cairo Midnight Espresso Blend', 'price' => 265, 'compare' => null, 'unit' => '250g bag', 'stock' => 34, 'badge' => ProductBadge::BestSeller, 'featured' => true, 'flash' => false, 'short' => 'Chocolatey crema-rich roast built for espresso & moka pots.'],
            ['cat' => 'roastery-coffee', 'brand' => 'qahwa-lab', 'name' => 'Vanilla Oat Cold Brew', 'price' => 62, 'compare' => 74, 'unit' => '250ml can', 'stock' => 45, 'badge' => ProductBadge::NewArrival, 'featured' => false, 'flash' => false, 'short' => '18-hour steeped cold brew blended with silky oat milk.'],
            ['cat' => 'roastery-coffee', 'brand' => 'qahwa-lab', 'name' => 'Cardamom Turkish Coffee', 'price' => 118, 'compare' => null, 'unit' => '200g tin', 'stock' => 41, 'badge' => ProductBadge::BestSeller, 'featured' => false, 'flash' => false, 'short' => 'Extra-fine dark roast stone-ground with whole green pods.'],

            // QuickKitchen Meals
            ['cat' => 'quick-kitchen', 'brand' => 'chef-table-eg', 'name' => 'Peri-Peri Chicken Power Bowl', 'price' => 165, 'compare' => 195, 'unit' => '420g bowl', 'stock' => 16, 'badge' => ProductBadge::ChefPick, 'featured' => true, 'flash' => true, 'short' => 'Flame-grilled chicken, charred corn, quinoa, and tahini lime.'],
            ['cat' => 'quick-kitchen', 'brand' => 'chef-table-eg', 'name' => 'Smoked Turkey Sourdough Melt', 'price' => 128, 'compare' => null, 'unit' => '1 sandwich', 'stock' => 23, 'badge' => ProductBadge::BestSeller, 'featured' => true, 'flash' => false, 'short' => 'House sourdough layered with turkey, gouda, and pesto.'],
            ['cat' => 'quick-kitchen', 'brand' => 'chef-table-eg', 'name' => 'Mediterranean Lentil Soup', 'price' => 78, 'compare' => null, 'unit' => '450ml cup', 'stock' => 18, 'badge' => ProductBadge::FreshDaily, 'featured' => false, 'flash' => false, 'short' => 'Comforting cumin-spiced red lentil soup with lemon wedge.'],
            ['cat' => 'quick-kitchen', 'brand' => 'chef-table-eg', 'name' => 'Overnight Berry Chia Jar', 'price' => 74, 'compare' => 88, 'unit' => '220g jar', 'stock' => 6, 'badge' => ProductBadge::Organic, 'featured' => false, 'flash' => false, 'short' => 'Almond milk chia pudding topped with granola and compote.'],
            ['cat' => 'quick-kitchen', 'brand' => 'chef-table-eg', 'name' => 'Garlic Herb Salmon Fillet', 'price' => 295, 'compare' => 340, 'unit' => '320g tray', 'stock' => 11, 'badge' => ProductBadge::ChefPick, 'featured' => false, 'flash' => true, 'short' => 'Oven-ready Norwegian salmon with baby potatoes and asparagus.'],

            // Meat & Poultry
            ['cat' => 'meat-poultry', 'brand' => 'delta-farms', 'name' => 'Free-Range Chicken Breasts', 'price' => 210, 'compare' => 238, 'unit' => '750g tray', 'stock' => 26, 'badge' => ProductBadge::FreshDaily, 'featured' => true, 'flash' => false, 'short' => 'Air-chilled trimmed fillets, never frozen, antibiotic-free.'],
            ['cat' => 'meat-poultry', 'brand' => 'delta-farms', 'name' => 'Grass-Fed Beef Striploin', 'price' => 420, 'compare' => null, 'unit' => '500g cut', 'stock' => 12, 'badge' => ProductBadge::ChefPick, 'featured' => false, 'flash' => false, 'short' => 'Wet-aged 21 days for tender steakhouse flavor at home.'],
            ['cat' => 'meat-poultry', 'brand' => 'delta-farms', 'name' => 'Spiced Kofta Skewers', 'price' => 245, 'compare' => 280, 'unit' => '600g pack', 'stock' => 17, 'badge' => ProductBadge::BestSeller, 'featured' => false, 'flash' => false, 'short' => 'Hand-minced beef & lamb kofta seasoned with fresh parsley.'],

            // Pantry Staples
            ['cat' => 'pantry-staples', 'brand' => 'siwa-gold', 'name' => 'Siwa Extra Virgin Olive Oil', 'price' => 340, 'compare' => 390, 'unit' => '500ml bottle', 'stock' => 24, 'badge' => ProductBadge::Organic, 'featured' => true, 'flash' => false, 'short' => 'First cold-pressed oasis olives with peppery bright finish.'],
            ['cat' => 'pantry-staples', 'brand' => 'siwa-gold', 'name' => 'Raw Clover Blossom Honey', 'price' => 185, 'compare' => null, 'unit' => '450g jar', 'stock' => 31, 'badge' => ProductBadge::Organic, 'featured' => false, 'flash' => false, 'short' => 'Unfiltered golden Egyptian honey straight from the hive.'],
            ['cat' => 'pantry-staples', 'brand' => 'siwa-gold', 'name' => 'Medjool Oasis Dates', 'price' => 155, 'compare' => 185, 'unit' => '500g box', 'stock' => 27, 'badge' => ProductBadge::BestSeller, 'featured' => false, 'flash' => false, 'short' => 'Plump caramel-sweet jumbo dates packed naturally.'],
            ['cat' => 'pantry-staples', 'brand' => 'crunchco', 'name' => 'Bronze-Die Rigatoni Pasta', 'price' => 58, 'compare' => null, 'unit' => '500g bag', 'stock' => 62, 'badge' => null, 'featured' => false, 'flash' => false, 'short' => 'Slow-dried durum wheat pasta engineered to hug rich sauces.'],
            ['cat' => 'pantry-staples', 'brand' => 'siwa-gold', 'name' => 'Stone-Ground White Tahini', 'price' => 96, 'compare' => null, 'unit' => '400g jar', 'stock' => 4, 'badge' => ProductBadge::FreshDaily, 'featured' => false, 'flash' => false, 'short' => '100% roasted sesame paste with silky pourable texture.'],

            // Snacks & Drinks
            ['cat' => 'snacks-drinks', 'brand' => 'crunchco', 'name' => 'Sea Salt & Vinegar Kettle Chips', 'price' => 44, 'compare' => 52, 'unit' => '150g bag', 'stock' => 60, 'badge' => ProductBadge::BestSeller, 'featured' => false, 'flash' => false, 'short' => 'Thick-cut golden potatoes kettle-cooked in sunflower oil.'],
            ['cat' => 'snacks-drinks', 'brand' => 'crunchco', 'name' => '72% Dark Chocolate Sea Salt Bar', 'price' => 89, 'compare' => null, 'unit' => '100g bar', 'stock' => 35, 'badge' => ProductBadge::NewArrival, 'featured' => false, 'flash' => false, 'short' => 'Single-estate cacao snap finished with flaky salt crystals.'],
            ['cat' => 'snacks-drinks', 'brand' => 'juhayna-select', 'name' => 'Cold-Pressed Valencia Orange', 'price' => 54, 'compare' => 66, 'unit' => '500ml bottle', 'stock' => 42, 'badge' => ProductBadge::FreshDaily, 'featured' => false, 'flash' => true, 'short' => 'Squeezed this morning — zero sugar, zero concentrate.'],
            ['cat' => 'snacks-drinks', 'brand' => 'crunchco', 'name' => 'Roasted Almonds & Cranberries', 'price' => 112, 'compare' => null, 'unit' => '250g pouch', 'stock' => 23, 'badge' => null, 'featured' => false, 'flash' => false, 'short' => 'Pocket fuel for desks, gym bags, and late-night cravings.'],

            // Home & Cleaning
            ['cat' => 'home-cleaning', 'brand' => 'purehome', 'name' => 'Botanical Laundry Pods', 'price' => 260, 'compare' => 299, 'unit' => '32 pods tub', 'stock' => 33, 'badge' => ProductBadge::BestSeller, 'featured' => false, 'flash' => false, 'short' => 'Tough on stains, gentle on skin, fresh eucalyptus scent.'],
            ['cat' => 'home-cleaning', 'brand' => 'purehome', 'name' => 'Lemon Dishwashing Gel', 'price' => 76, 'compare' => null, 'unit' => '750ml bottle', 'stock' => 47, 'badge' => null, 'featured' => false, 'flash' => false, 'short' => 'Grease-cutting biodegradable citrus formula.'],
            ['cat' => 'home-cleaning', 'brand' => 'purehome', 'name' => 'Bamboo Kitchen Towels', 'price' => 92, 'compare' => 110, 'unit' => '4 rolls', 'stock' => 29, 'badge' => ProductBadge::Organic, 'featured' => false, 'flash' => false, 'short' => 'Strong absorbent unbleached bamboo rolls, tree-free.'],

            // QuickRx & Care
            ['cat' => 'quickrx-care', 'brand' => 'wellcare-rx', 'name' => 'Vitamin C + Zinc Effervescent', 'price' => 142, 'compare' => null, 'unit' => '20 tablets', 'stock' => 48, 'badge' => ProductBadge::BestSeller, 'featured' => false, 'flash' => false, 'short' => 'Daily immune support with zesty blood orange flavor.'],
            ['cat' => 'quickrx-care', 'brand' => 'wellcare-rx', 'name' => 'HydraBarrier SPF 50+ Fluid', 'price' => 385, 'compare' => 440, 'unit' => '50ml tube', 'stock' => 15, 'badge' => ProductBadge::NewArrival, 'featured' => false, 'flash' => false, 'short' => 'Invisible featherlight daily UV defense for Cairo sun.'],
            ['cat' => 'quickrx-care', 'brand' => 'wellcare-rx', 'name' => 'Chamomile Baby Cleansing Wash', 'price' => 168, 'compare' => null, 'unit' => '400ml pump', 'stock' => 0, 'badge' => ProductBadge::Organic, 'featured' => false, 'flash' => false, 'short' => 'Tear-free pediatrician-tested soothing bath formula.'],
        ];

        $productModels = collect();

        foreach ($products as $index => $p) {
            $slug = str($p['name'])->slug()->toString();
            $model = Product::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categories[$p['cat']]->id,
                    'brand_id' => $brands[$p['brand']]->id,
                    'name' => $p['name'],
                    'sku' => sprintf('QM-%s-%03d', strtoupper(substr($p['cat'], 0, 3)), $index + 1),
                    'barcode' => '622100'.str_pad((string) ($index + 101), 7, '0', STR_PAD_LEFT),
                    'short_description' => $p['short'],
                    'description' => $p['short'].' Carefully chilled, quality-checked, and dispatched from your nearest QuickHub in insulated bags so every bite lands fresh at your doorstep.',
                    'price' => $p['price'],
                    'compare_at_price' => $p['compare'],
                    'cost_price' => round($p['price'] * 0.67, 2),
                    'unit_label' => $p['unit'],
                    'stock_quantity' => $p['stock'],
                    'low_stock_threshold' => 10,
                    'weight_grams' => rand(180, 1100),
                    'image_path' => 'assets/products/'.$slug.'.jpg',
                    'badge' => $p['badge'],
                    'nutrition_info' => [
                        'Calories' => rand(85, 340).' kcal',
                        'Protein' => rand(2, 24).'g',
                        'Carbs' => rand(4, 38).'g',
                        'Storage' => in_array($p['cat'], ['dairy-eggs', 'meat-poultry', 'quick-kitchen'], true) ? 'Keep chilled 2–4°C' : 'Cool dry place',
                    ],
                    'storage_instructions' => in_array($p['cat'], ['dairy-eggs', 'meat-poultry', 'quick-kitchen'], true)
                        ? 'Store refrigerated at 2–4°C and enjoy within 72 hours of opening.'
                        : 'Store in a cool, dry place away from direct sunlight.',
                    'origin' => $brands[$p['brand']]->origin_country,
                    'rating_avg' => round(4.2 + (rand(0, 8) / 10), 2),
                    'reviews_count' => rand(6, 74),
                    'views_count' => rand(120, 1800),
                    'sales_count' => rand(25, 420),
                    'is_featured' => $p['featured'],
                    'is_flash_deal' => $p['flash'],
                    'flash_ends_at' => $p['flash'] ? now()->addHours(rand(8, 30)) : null,
                    'is_active' => true,
                ]
            );
            $productModels->put($slug, $model);
        }

        // Chef-curated QuickMan Bundles
        $bundlesData = [
            [
                'name' => 'Cairo Morning Ritual',
                'slug' => 'cairo-morning-ritual',
                'tagline' => 'Croissants, sourdough, eggs & Ethiopian beans.',
                'description' => 'Everything for a slow weekend breakfast: two boxes of butter croissants, a country sourdough boule, free-range eggs and freshly roasted beans.',
                'price' => 495,
                'compare_at_price' => 593,
                'accent_color' => '#FF6B2B',
                'servings' => 4,
                'sort_order' => 1,
                'starts_at' => now()->subDays(5),
                'ends_at' => now()->addDays(25),
                'is_featured' => true,
                'items' => ['french-butter-croissants' => 2, 'country-sourdough-boule' => 1, 'free-range-brown-eggs' => 1, 'ethiopian-yirgacheffe-beans' => 1],
            ],
            [
                'name' => 'High-Protein Work Week',
                'slug' => 'high-protein-work-week',
                'tagline' => 'Balanced bowls, Greek yogurt & lean chicken.',
                'description' => 'Stay sharp through back-to-back calls with two chef-prepped power bowls, Greek yogurt, lean chicken and a berry chia jar.',
                'price' => 439,
                'compare_at_price' => 521,
                'accent_color' => '#0D9488',
                'servings' => 5,
                'sort_order' => 2,
                'is_featured' => true,
                'items' => ['peri-peri-chicken-power-bowl' => 2, 'strained-greek-yogurt' => 2, 'free-range-chicken-breasts' => 1, 'overnight-berry-chia-jar' => 1],
            ],
            [
                'name' => 'Friday Grill Night',
                'slug' => 'friday-grill-night',
                'tagline' => 'Kofta skewers, halloumi, baladi & tahini.',
                'description' => 'Skip the prep and fire up the grill. Two packs of kofta skewers, halloumi, warm baladi bread, tomatoes and stone-ground tahini.',
                'price' => 465,
                'compare_at_price' => 538,
                'accent_color' => '#0F172A',
                'servings' => 4,
                'sort_order' => 3,
                'ends_at' => now()->addWeeks(3),
                'is_featured' => true,
                'items' => ['spiced-kofta-skewers' => 2, 'artisanal-halloumi-block' => 1, 'warm-baladi-bread-pack' => 2, 'heirloom-cherry-tomatoes' => 1, 'stone-ground-white-tahini' => 1],
            ],
            [
                'name' => 'Fresh Farm Harvest Box',
                'slug' => 'fresh-farm-harvest-box',
                'tagline' => 'Daily-picked organic essentials for the week.',
                'description' => 'Direct from Fayoum & Ismailia growers to your kitchen counter: spinach, avocados, cherry tomatoes, strawberries and baby cucumbers.',
                'price' => 289,
                'compare_at_price' => 347,
                'accent_color' => '#059669',
                'servings' => 6,
                'sort_order' => 4,
                'is_featured' => true,
                'items' => ['fayoum-baby-spinach' => 2, 'hass-avocados-ripe' => 1, 'heirloom-cherry-tomatoes' => 1, 'ismailia-sweet-strawberries' => 2, 'persian-baby-cucumbers' => 2],
            ],
            [
                'name' => 'Weekend Family Feast',
                'slug' => 'weekend-family-feast',
                'tagline' => 'Pasta, roast chicken, greens & dates.',
                'description' => 'A complete weekend table for four. Scheduled to go live on Friday and run for two weeks.',
                'price' => 679,
                'compare_at_price' => 799,
                'accent_color' => '#B45309',
                'servings' => 6,
                'sort_order' => 5,
                'starts_at' => now()->addDays(2),
                'ends_at' => now()->addDays(16),
                'is_featured' => false,
                'items' => ['bronze-die-rigatoni-pasta' => 2, 'free-range-chicken-breasts' => 1, 'fayoum-baby-spinach' => 2, 'medjool-oasis-dates' => 1],
            ],
        ];

        foreach ($bundlesData as $b) {
            $bundle = Bundle::query()->updateOrCreate(
                ['slug' => $b['slug']],
                collect($b)->except('items')->merge(['is_active' => true])->all()
            );

            $sync = [];
            foreach ($b['items'] as $productSlug => $qty) {
                if ($productModels->has($productSlug)) {
                    $sync[$productModels->get($productSlug)->id] = ['quantity' => $qty];
                }
            }
            $bundle->products()->sync($sync);
        }
    }
}
