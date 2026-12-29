<?php

namespace Database\Seeders;

use App\Enums\CouponType;
use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ProductBadge;
use App\Enums\UserRole;
use App\Models\Brand;
use App\Models\Bundle;
use App\Models\Category;
use App\Models\DeliveryZone;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreSetting;
use App\Services\StoreContext;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BulkDemoSeeder extends Seeder
{
    private const TARGET_USERS = 5000;

    private const TARGET_CATEGORIES = 140;

    private const TARGET_PRODUCTS = 2000;

    private const TARGET_ORDERS = 87000;

    private const YEAR_SECONDS = 31536000;

    private const BASE_CATEGORIES = [
        'quick-bakery' => [
            'Sourdough & Artisan Loaves',
            'Croissants & Pastries',
            'Baladi & Pita Breads',
            'Cakes & Desserts',
            'Cookies & Biscuits',
            'Gluten-Free Bakes',
        ],
        'farm-produce' => [
            'Leafy Greens',
            'Root Vegetables',
            'Tomatoes & Peppers',
            'Citrus & Oranges',
            'Berries & Grapes',
            'Fresh Herbs',
        ],
        'dairy-eggs' => [
            'Fresh Milk',
            'Greek Yogurt',
            'Farm Eggs',
            'Artisan Cheese',
            'Butter & Cream',
            'Plant-Based Dairy',
        ],
        'roastery-coffee' => [
            'Single Origin Beans',
            'Espresso Blends',
            'Cold Brew & Ready to Drink',
            'Turkish Coffee',
            'Coffee Pods & Capsules',
            'Tea & Matcha',
        ],
        'quick-kitchen' => [
            'Power Bowls',
            'Sandwiches & Wraps',
            'Soups & Stews',
            'Breakfast & Overnight Jars',
            'Grill & Seafood Trays',
            'Vegan & Vegetarian',
        ],
        'meat-poultry' => [
            'Chicken & Turkey',
            'Beef Cuts',
            'Lamb & Kofta',
            'Marinated & Ready to Grill',
            'Seafood',
            'Deli & Cold Cuts',
        ],
        'pantry-staples' => [
            'Olive Oil & Vinegars',
            'Rice & Grains',
            'Pasta & Noodles',
            'Honey & Spreads',
            'Sauces & Condiments',
            'Baking Essentials',
        ],
        'snacks-drinks' => [
            'Chips & Crisps',
            'Chocolate & Sweets',
            'Nuts & Dried Fruit',
            'Juices & Sodas',
            'Sparkling & Water',
            'Energy & Wellness Drinks',
        ],
        'home-cleaning' => [
            'Laundry Care',
            'Dishwashing',
            'Surface Cleaners',
            'Paper & Disposables',
            'Kitchen & Storage',
            'Air Fresheners',
        ],
        'quickrx-care' => [
            'Vitamins & Supplements',
            'Skin Care',
            'Baby Care',
            'Personal Care',
            'First Aid',
            'Pet Care',
        ],
    ];

    private const ADJECTIVES = [
        'Artisan',
        'Golden',
        'Organic',
        'Farm-Fresh',
        'Premium',
        'Classic',
        'Fresh Daily',
        'Roasted',
        'Handpicked',
        'Signature',
        'Everyday',
        'Seasonal',
    ];

    private const BASE_NOUNS = [
        'quick-bakery' => ['sourdough loaf', 'butter croissant box', 'baladi bread pack', 'cinnamon roll', 'sesame simit', 'brioche loaf', 'focaccia tray', 'date cookie box', 'seeded crackers', 'muffin pack'],
        'farm-produce' => ['baby spinach', 'cherry tomatoes', 'vine tomatoes', 'green apples', 'sweet oranges', 'ripe avocados', 'persian cucumbers', 'fresh mint bunch', 'red onions', 'seasonal grapes'],
        'dairy-eggs' => ['whole milk', 'greek yogurt', 'farm eggs', 'halloumi block', 'feta cheese', 'butter block', 'cream cheese', 'labneh tub', 'rice pudding', 'organic kefir'],
        'roastery-coffee' => ['yirgacheffe beans', 'espresso blend', 'cold brew can', 'turkish coffee', 'single origin beans', 'filter roast', 'coffee pods', 'matcha powder', 'black tea tin', 'herbal infusion'],
        'quick-kitchen' => ['chicken power bowl', 'turkey sandwich', 'lentil soup', 'chia pudding jar', 'salmon fillet', 'beef wrap', 'falafel plate', 'quinoa salad', 'shakshuka bowl', 'grilled halloumi bowl'],
        'meat-poultry' => ['chicken breast tray', 'beef striploin', 'kofta skewers', 'lamb chops', 'marinated chicken', 'beef burger patties', 'turkey mince', 'spiced sausage', 'shrimp pack', 'sea bass fillet'],
        'pantry-staples' => ['olive oil bottle', 'clover honey jar', 'medjool dates', 'rigatoni pasta', 'white tahini', 'basmati rice', 'black lentils', 'tomato paste', 'sea salt grinder', 'balsamic vinegar'],
        'snacks-drinks' => ['kettle chips', 'dark chocolate bar', 'valencia orange juice', 'roasted almonds', 'mixed nuts pouch', 'sparkling water', 'date energy bites', 'popcorn bag', 'iced tea bottle', 'mango juice'],
        'home-cleaning' => ['laundry pods', 'dishwashing gel', 'kitchen towels', 'surface cleaner', 'fabric softener', 'garbage bags', 'glass cleaner', 'floor cleaner', 'sponges pack', 'air freshener'],
        'quickrx-care' => ['vitamin c tablets', 'spf 50 fluid', 'baby wash', 'hand sanitizer', 'toothpaste', 'daily multivitamin', 'face cleanser', 'body lotion', 'first aid kit', 'pet treats pouch'],
    ];

    private const BASE_BRANDS = [
        'quick-bakery' => 'quickman-oven',
        'farm-produce' => 'nile-valley-harvest',
        'dairy-eggs' => 'juhayna-select',
        'roastery-coffee' => 'qahwa-lab',
        'quick-kitchen' => 'chef-table-eg',
        'meat-poultry' => 'delta-farms',
        'pantry-staples' => 'siwa-gold',
        'snacks-drinks' => 'crunchco',
        'home-cleaning' => 'purehome',
        'quickrx-care' => 'wellcare-rx',
    ];

    private const BASE_PRICE_RANGE = [
        'quick-bakery' => [25, 180],
        'farm-produce' => [18, 160],
        'dairy-eggs' => [30, 150],
        'roastery-coffee' => [80, 420],
        'quick-kitchen' => [65, 320],
        'meat-poultry' => [110, 520],
        'pantry-staples' => [35, 380],
        'snacks-drinks' => [18, 150],
        'home-cleaning' => [45, 280],
        'quickrx-care' => [55, 450],
    ];

    private const BASE_UNITS = [
        'quick-bakery' => ['1 loaf', '4 pcs box', 'pack of 6', '500g tray', '4 pcs'],
        'farm-produce' => ['250g pack', '500g punnet', '1 kg box', '2 pcs', 'bunch'],
        'dairy-eggs' => ['1 L bottle', '500g tub', '12 pcs', '250g pack', '200g block'],
        'roastery-coffee' => ['250g bag', '1 kg bag', '250ml can', '200g tin', '12 pods'],
        'quick-kitchen' => ['380g bowl', '1 sandwich', '450ml cup', '220g jar', '320g tray'],
        'meat-poultry' => ['500g tray', '750g tray', '600g pack', '400g pack', '250g pack'],
        'pantry-staples' => ['500ml bottle', '450g jar', '500g box', '500g bag', '400g jar'],
        'snacks-drinks' => ['150g bag', '100g bar', '500ml bottle', '250g pouch', '330ml can'],
        'home-cleaning' => ['32 pods', '750ml bottle', '4 rolls', '500ml spray', '20 bags'],
        'quickrx-care' => ['20 tablets', '50ml tube', '400ml pump', '100ml bottle', '30 capsules'],
    ];

    private const FIRST_NAMES = [
        'Ahmed', 'Mariam', 'Youssef', 'Salma', 'Omar', 'Nour', 'Karim', 'Farida', 'Hassan', 'Laila',
        'Seif', 'Hana', 'Ziad', 'Rania', 'Tarek', 'Dina', 'Mostafa', 'Yasmin', 'Khaled', 'Aya',
        'Mahmoud', 'Mona', 'Ali', 'Sara',
    ];

    private const LAST_NAMES = [
        'El-Sherif', 'Hassan', 'Mahmoud', 'Fahmy', 'Nabil', 'El-Sayed', 'Mansour', 'Ibrahim',
        'Fawzy', 'Ali', 'Gaber', 'Youssef', 'Tamer', 'Adel', 'Sami', 'Rashad',
        'Kamel', 'Farouk', 'Naguib', 'Sultan', 'El-Masry', 'Ramadan', 'Shawky', 'Zaki',
    ];

    public function run(): void
    {
        $this->call(StoreSeeder::class);
        $this->call(RolePermissionSeeder::class);

        $stores = Store::query()->orderByDesc('is_default')->orderBy('id')->get();
        $storeCount = max(1, $stores->count());

        $targets = [
            'users' => intdiv(self::TARGET_USERS, $storeCount),
            'categories' => intdiv(self::TARGET_CATEGORIES, $storeCount),
            'products' => intdiv(self::TARGET_PRODUCTS, $storeCount),
            'orders' => intdiv(self::TARGET_ORDERS, $storeCount),
        ];

        $context = app(StoreContext::class);
        $roleIds = DB::table('roles')->pluck('id', 'slug')->all();
        $passwordHash = Hash::make('password');

        foreach ($stores as $store) {
            $isDefault = $store->is_default;

            $this->prepareStoreBaseData($store, $context, $isDefault);

            if (! $isDefault) {
                $this->seedSecondaryStoreStaff($store->id, $roleIds, $passwordHash);
            }

            $this->seedSubcategories($store->id, $targets['categories']);
            $this->seedSyntheticUsers($store->id, $passwordHash, $targets['users']);
            $this->seedSyntheticProducts($store->id, $targets['products']);
            $this->seedSyntheticOrders($store->id, $targets['orders']);
        }

        $this->command?->info(sprintf(
            'Bulk demo data ready: %d users, %d categories, %d products, %d orders.',
            DB::table('users')->count(),
            DB::table('categories')->count(),
            DB::table('products')->count(),
            DB::table('orders')->count(),
        ));
    }

    private function prepareStoreBaseData(Store $store, StoreContext $context, bool $isDefault): void
    {
        $context->run($store, function () use ($isDefault): void {
            if (DeliveryZone::query()->count() === 0) {
                $this->call(DeliveryZoneSeeder::class);
            }

            if (
                Category::query()->count() === 0
                || Brand::query()->count() === 0
                || Product::query()->count() === 0
                || Bundle::query()->count() === 0
            ) {
                $this->call(CatalogSeeder::class);
            }

            if (StoreSetting::query()->count() === 0) {
                $this->call(MarketingSeeder::class);
            }

            if ($isDefault && ! DB::table('users')->where('email', 'admin@quickman.eg')->exists()) {
                $this->call(UserSeeder::class);
            }
        });
    }

    /**
     * @param  array<string, int>  $roleIds
     */
    private function seedSecondaryStoreStaff(int $storeId, array $roleIds, string $passwordHash): void
    {
        $staff = [
            ['name' => 'Omar El-Sherif', 'email' => 'alex.admin@quickman.eg', 'role' => UserRole::Admin, 'phone' => '01005550201', 'wallet' => 850.00, 'quickpass' => true],
            ['name' => 'Dina Fahmy', 'email' => 'alex.ops@quickman.eg', 'role' => UserRole::OperationsManager, 'phone' => '01005550202', 'wallet' => 320.00, 'quickpass' => true],
            ['name' => 'Hany Samir', 'email' => 'alex.support@quickman.eg', 'role' => UserRole::SupportAgent, 'phone' => '01005550203', 'wallet' => 110.00, 'quickpass' => false],
            ['name' => 'Ahmed Talaat', 'email' => 'alex.rider1@quickman.eg', 'role' => UserRole::Rider, 'phone' => '01112220201', 'wallet' => 75.00, 'quickpass' => false, 'vehicle_type' => 'motorcycle', 'vehicle_plate' => 'ALX-3182'],
            ['name' => 'Mahmoud Adel', 'email' => 'alex.rider2@quickman.eg', 'role' => UserRole::Rider, 'phone' => '01112220202', 'wallet' => 60.00, 'quickpass' => false, 'vehicle_type' => 'scooter', 'vehicle_plate' => 'ALX-4470'],
            ['name' => 'Kareem Fathy', 'email' => 'alex.rider3@quickman.eg', 'role' => UserRole::Rider, 'phone' => '01112220203', 'wallet' => 95.00, 'quickpass' => false, 'vehicle_type' => 'motorcycle', 'vehicle_plate' => 'ALX-9024'],
            ['name' => 'Yasser Hamed', 'email' => 'alex.rider4@quickman.eg', 'role' => UserRole::Rider, 'phone' => '01112220204', 'wallet' => 50.00, 'quickpass' => false, 'vehicle_type' => 'bicycle', 'vehicle_plate' => 'ALX-5510'],
        ];

        $now = now();

        foreach ($staff as $member) {
            $userId = DB::table('users')->where('email', $member['email'])->value('id');

            if (! $userId) {
                $userId = DB::table('users')->insertGetId([
                    'store_id' => $storeId,
                    'name' => $member['name'],
                    'email' => $member['email'],
                    'role' => $member['role']->value,
                    'password' => $passwordHash,
                    'phone' => $member['phone'],
                    'avatar_path' => null,
                    'wallet_balance' => $member['wallet'],
                    'loyalty_points' => $member['quickpass'] ? 1800 : 260,
                    'is_quickpass_member' => $member['quickpass'] ? 1 : 0,
                    'quickpass_expires_at' => $member['quickpass'] ? $now->copy()->addMonths(6) : null,
                    'is_active' => 1,
                    'rider_status' => $member['role'] === UserRole::Rider ? 'approved' : null,
                    'vehicle_type' => $member['vehicle_type'] ?? null,
                    'vehicle_plate' => $member['vehicle_plate'] ?? null,
                    'rider_notes' => null,
                    'rider_approved_at' => $member['role'] === UserRole::Rider ? $now : null,
                    'locale' => 'en',
                    'email_verified_at' => $now,
                    'last_login_at' => $now->copy()->subHours(rand(1, 24)),
                    'remember_token' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                    'deleted_at' => null,
                ]);
            }

            $roleId = $roleIds[$member['role']->value] ?? null;
            if ($roleId) {
                DB::table('role_user')->insertOrIgnore([
                    'user_id' => (int) $userId,
                    'role_id' => (int) $roleId,
                ]);
            }
        }
    }

    private function seedSubcategories(int $storeId, int $target): void
    {
        $current = DB::table('categories')->where('store_id', $storeId)->count();
        $needed = $target - $current;

        if ($needed <= 0) {
            return;
        }

        $baseCategories = DB::table('categories')
            ->where('store_id', $storeId)
            ->whereNull('parent_id')
            ->whereNull('deleted_at')
            ->get()
            ->keyBy('slug');

        $existingSlugs = DB::table('categories')
            ->where('store_id', $storeId)
            ->pluck('slug')
            ->flip()
            ->all();

        $now = now()->toDateTimeString();
        $rows = [];

        foreach (self::BASE_CATEGORIES as $baseSlug => $subcategories) {
            $base = $baseCategories[$baseSlug] ?? null;

            if (! $base) {
                continue;
            }

            foreach ($subcategories as $index => $subcategoryName) {
                $slug = Str::slug($baseSlug.'-'.$subcategoryName);

                if (isset($existingSlugs[$slug])) {
                    continue;
                }

                $rows[] = [
                    'store_id' => $storeId,
                    'parent_id' => $base->id,
                    'name' => $subcategoryName,
                    'slug' => $slug,
                    'description' => "Shop {$subcategoryName} from {$base->name} at QuickMan.",
                    'icon' => $base->icon ?: 'cart',
                    'image_path' => null,
                    'color_hex' => $base->color_hex ?: '#FF6B2B',
                    'sort_order' => $index + 1,
                    'is_featured' => 0,
                    'is_active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                    'deleted_at' => null,
                ];

                $existingSlugs[$slug] = true;

                if (count($rows) >= $needed) {
                    break 2;
                }
            }
        }

        foreach (array_chunk($rows, 60) as $chunk) {
            DB::table('categories')->insert($chunk);
        }
    }

    private function seedSyntheticUsers(int $storeId, string $passwordHash, int $target): void
    {
        $current = DB::table('users')->where('store_id', $storeId)->count();
        $deficit = $target - $current;

        if ($deficit <= 0) {
            return;
        }

        $zones = DB::table('delivery_zones')
            ->where('store_id', $storeId)
            ->orderBy('id')
            ->get(['id', 'hub_name'])
            ->all();

        if (empty($zones)) {
            return;
        }

        $existingEmails = DB::table('users')
            ->where('store_id', $storeId)
            ->where('email', 'like', "customer.{$storeId}.%@demo.quickman.eg")
            ->pluck('email')
            ->flip()
            ->all();

        $nextId = ((int) DB::table('users')->max('id')) + 1;
        $seq = 1;
        $nowTs = time();
        $chunkSize = 400;

        while ($deficit > 0) {
            $users = [];
            $addresses = [];
            $limit = min($chunkSize, $deficit);

            while (count($users) < $limit) {
                $email = "customer.{$storeId}.{$seq}@demo.quickman.eg";

                if (isset($existingEmails[$email])) {
                    $seq++;

                    continue;
                }

                $userId = $nextId++;
                $createdTs = $nowTs - (($seq * 9973 + $storeId * 3571) % self::YEAR_SECONDS);
                $createdAt = date('Y-m-d H:i:s', $createdTs);
                $isQuickPass = $seq % 6 === 0;
                $firstName = self::FIRST_NAMES[$seq % count(self::FIRST_NAMES)];
                $lastName = self::LAST_NAMES[intdiv($seq, count(self::FIRST_NAMES)) % count(self::LAST_NAMES)];
                $name = "{$firstName} {$lastName}";
                $phone = sprintf('01%d%08d', [0, 1, 2, 5][$seq % 4], ($seq + $storeId * 1000) % 100000000);
                $walletBalance = $seq % 5 === 0 ? round((($seq * 173) % 65000) / 100, 2) : 0.0;

                $users[] = [
                    'id' => $userId,
                    'store_id' => $storeId,
                    'name' => $name,
                    'email' => $email,
                    'role' => UserRole::Customer->value,
                    'password' => $passwordHash,
                    'phone' => $phone,
                    'avatar_path' => null,
                    'wallet_balance' => $walletBalance,
                    'loyalty_points' => ($seq * 73) % 4000,
                    'is_quickpass_member' => $isQuickPass ? 1 : 0,
                    'quickpass_expires_at' => $isQuickPass ? date('Y-m-d H:i:s', $nowTs + (30 * 86400 * (1 + $seq % 9))) : null,
                    'is_active' => $seq % 41 === 0 ? 0 : 1,
                    'locale' => 'en',
                    'email_verified_at' => $createdAt,
                    'last_login_at' => date('Y-m-d H:i:s', $nowTs - (($seq * 37) % (30 * 86400))),
                    'remember_token' => null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                    'deleted_at' => null,
                ];

                $zone = $zones[($seq + $storeId) % count($zones)];

                $addresses[] = [
                    'store_id' => $storeId,
                    'user_id' => $userId,
                    'delivery_zone_id' => $zone->id,
                    'label' => 'Home',
                    'street' => 'Road '.(9 + ($seq % 40)).', Block '.($seq % 12 + 1),
                    'building' => (string) (12 + ($seq % 50)),
                    'floor' => (string) (($seq % 8) + 1),
                    'apartment' => (string) (10 + ($seq % 40)),
                    'landmark' => 'Near '.$zone->hub_name,
                    'phone' => $phone,
                    'is_default' => 1,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                    'deleted_at' => null,
                ];

                $existingEmails[$email] = true;
                $seq++;
                $deficit--;
            }

            DB::transaction(function () use ($users, $addresses): void {
                DB::table('users')->insert($users);
                DB::table('addresses')->insert($addresses);
            });
        }
    }

    private function seedSyntheticProducts(int $storeId, int $target): void
    {
        $current = DB::table('products')->where('store_id', $storeId)->count();
        $deficit = $target - $current;

        if ($deficit <= 0) {
            return;
        }

        $categories = DB::table('categories')
            ->where('store_id', $storeId)
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get(['id', 'parent_id', 'slug'])
            ->all();

        if (empty($categories)) {
            return;
        }

        $categoryById = [];
        foreach ($categories as $category) {
            $categoryById[$category->id] = $category;
        }

        $categoryBaseMap = [];
        foreach ($categories as $category) {
            $parent = $category->parent_id ? ($categoryById[$category->parent_id] ?? null) : null;
            $categoryBaseMap[$category->id] = $parent?->slug ?? $category->slug;
        }

        $brands = DB::table('brands')
            ->where('store_id', $storeId)
            ->get(['id', 'slug', 'name', 'origin_country'])
            ->all();

        $brandsBySlug = [];
        foreach ($brands as $brand) {
            $brandsBySlug[$brand->slug] = $brand;
        }

        $baseCounts = [];
        $maxSkuSeq = 0;

        $syntheticRows = DB::table('products')
            ->where('store_id', $storeId)
            ->where('sku', 'like', "QM-D{$storeId}-%")
            ->get(['category_id', 'sku']);

        foreach ($syntheticRows as $row) {
            $baseSlug = $categoryBaseMap[$row->category_id] ?? 'pantry-staples';
            $baseCounts[$baseSlug] = ($baseCounts[$baseSlug] ?? 0) + 1;

            if (preg_match('/-(\d+)$/', $row->sku, $matches)) {
                $maxSkuSeq = max($maxSkuSeq, (int) $matches[1]);
            }
        }

        $nextSkuSeq = $maxSkuSeq + 1;
        $usedSlugs = DB::table('products')->where('store_id', $storeId)->pluck('slug')->flip()->all();

        $images = glob(public_path('assets/products/*.jpg')) ?: [];
        sort($images);
        $imagePaths = array_map(fn (string $path): string => 'assets/products/'.basename($path), $images);

        $categoryCount = count($categories);
        $categoryCursor = $current % $categoryCount;
        $nowTs = time();
        $chunk = [];
        $remaining = $deficit;

        while ($remaining > 0) {
            $category = $categories[$categoryCursor % $categoryCount];
            $categoryCursor++;

            $baseSlug = $categoryBaseMap[$category->id] ?? 'pantry-staples';
            $comboIdx = $baseCounts[$baseSlug] ?? 0;
            $baseCounts[$baseSlug] = $comboIdx + 1;

            $nouns = self::BASE_NOUNS[$baseSlug] ?? self::BASE_NOUNS['pantry-staples'];
            $adjective = self::ADJECTIVES[$comboIdx % count(self::ADJECTIVES)];
            $noun = $nouns[intdiv($comboIdx, count(self::ADJECTIVES)) % count($nouns)];
            $name = ucwords($adjective.' '.$noun);
            $slug = Str::slug($name);

            if (isset($usedSlugs[$slug])) {
                $suffix = 2;
                while (isset($usedSlugs[$slug.'-'.$suffix])) {
                    $suffix++;
                }
                $slug = $slug.'-'.$suffix;
            }
            $usedSlugs[$slug] = true;

            $skuSeq = $nextSkuSeq++;
            $sku = sprintf('QM-D%d-%05d', $storeId, $skuSeq);

            $brandSlug = self::BASE_BRANDS[$baseSlug] ?? null;
            $brand = ($brandSlug && isset($brandsBySlug[$brandSlug]))
                ? $brandsBySlug[$brandSlug]
                : ($brands[0] ?? null);
            $brandId = $brand?->id;
            $brandName = $brand?->name ?? 'QuickMan';
            $brandOrigin = $brand?->origin_country ?? 'Egypt';

            [$minPrice, $maxPrice] = self::BASE_PRICE_RANGE[$baseSlug] ?? [30, 300];
            $priceSteps = max(1, intdiv($maxPrice - $minPrice, 5) + 1);
            $price = $minPrice + ((($comboIdx * 7) + ($storeId * 3) + strlen($baseSlug)) % $priceSteps) * 5;
            $compareAtPrice = (($comboIdx + $storeId) % 3) === 0 ? round($price * 1.2, 2) : null;
            $costPrice = round($price * 0.66, 2);

            $units = self::BASE_UNITS[$baseSlug] ?? ['1 pc'];
            $unitLabel = $units[$comboIdx % count($units)];

            $stockSeed = ($comboIdx * 13 + $storeId * 5) % 100;
            $stockQuantity = $stockSeed < 5 ? 0 : 5 + ($stockSeed % 90);

            $badgeMod = ($comboIdx * 17 + $storeId) % 20;
            $badge = match ($badgeMod) {
                14 => ProductBadge::FreshDaily->value,
                15 => ProductBadge::BestSeller->value,
                16 => ProductBadge::FlashDrop->value,
                17 => ProductBadge::Organic->value,
                18 => ProductBadge::ChefPick->value,
                19 => ProductBadge::NewArrival->value,
                default => null,
            };

            $isFeatured = (($comboIdx * 11 + $storeId * 7) % 17) === 0 ? 1 : 0;
            $isFlashDeal = (($comboIdx * 19 + $storeId * 3) % 29) === 0 ? 1 : 0;
            $flashEndsAt = $isFlashDeal
                ? date('Y-m-d H:i:s', $nowTs + 3600 * (6 + ($comboIdx % 24)))
                : null;

            $createdTs = $nowTs - (($comboIdx * 3600 + $storeId * 86400 + $categoryCursor * 1800) % self::YEAR_SECONDS);
            $createdAt = date('Y-m-d H:i:s', $createdTs);
            $isChilled = in_array($baseSlug, ['dairy-eggs', 'meat-poultry', 'quick-kitchen'], true);
            $imagePath = $imagePaths ? $imagePaths[$skuSeq % count($imagePaths)] : null;

            $chunk[] = [
                'store_id' => $storeId,
                'category_id' => $category->id,
                'brand_id' => $brandId,
                'name' => $name,
                'slug' => $slug,
                'sku' => $sku,
                'barcode' => null,
                'short_description' => Str::limit($name.' from '.$brandName.' — carefully sourced for quick everyday delivery.', 270),
                'description' => $name.' is a '.strtolower($adjective).' pick from '.$brandName.'. '.($isChilled ? 'Kept chilled from hub to door.' : 'Packed with care and delivered from your nearest QuickHub.'),
                'price' => $price,
                'compare_at_price' => $compareAtPrice,
                'cost_price' => $costPrice,
                'unit_label' => $unitLabel,
                'stock_quantity' => $stockQuantity,
                'low_stock_threshold' => 10,
                'weight_grams' => 150 + (($comboIdx * 53 + $storeId * 29) % 1000),
                'image_path' => $imagePath,
                'badge' => $badge,
                'nutrition_info' => json_encode([
                    'Calories' => (85 + (($comboIdx * 7 + $storeId) % 260)).' kcal',
                    'Storage' => $isChilled ? 'Keep chilled 2-4C' : 'Cool dry place',
                ]),
                'storage_instructions' => $isChilled
                    ? 'Store refrigerated at 2-4C and enjoy within 72 hours.'
                    : 'Store in a cool, dry place away from direct sunlight.',
                'origin' => $brandOrigin,
                'rating_avg' => round(3.8 + (($comboIdx * 13 + $storeId) % 12) / 10, 2),
                'reviews_count' => (($comboIdx * 23 + $storeId * 7) % 160) + (($comboIdx % 5 === 0) ? 0 : 4),
                'views_count' => 80 + (($comboIdx * 131 + $storeId * 53) % 2400),
                'sales_count' => 8 + (($comboIdx * 71 + $storeId * 19) % 750),
                'is_featured' => $isFeatured,
                'is_flash_deal' => $isFlashDeal,
                'flash_ends_at' => $flashEndsAt,
                'is_active' => 1,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
                'deleted_at' => null,
            ];

            $remaining--;

            if (count($chunk) >= 400) {
                DB::table('products')->insert($chunk);
                $chunk = [];
            }
        }

        if ($chunk !== []) {
            DB::table('products')->insert($chunk);
        }
    }

    private function seedSyntheticOrders(int $storeId, int $target): void
    {
        $current = DB::table('orders')->where('store_id', $storeId)->count();
        $deficit = $target - $current;

        if ($deficit <= 0) {
            return;
        }

        $customers = DB::table('users')
            ->where('store_id', $storeId)
            ->where('role', UserRole::Customer->value)
            ->orderBy('id')
            ->get(['id', 'phone', 'is_quickpass_member'])
            ->all();

        $zoneRows = DB::table('delivery_zones')
            ->where('store_id', $storeId)
            ->orderBy('id')
            ->get()
            ->all();

        if (empty($customers) || empty($zoneRows)) {
            return;
        }

        $zoneMap = [];
        foreach ($zoneRows as $zone) {
            $zoneMap[$zone->id] = $zone;
        }

        $this->ensureCustomerAddresses($storeId, $customers, $zoneRows);

        $addressesByUser = [];
        $addressRows = DB::table('addresses')
            ->where('store_id', $storeId)
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get();

        foreach ($addressRows as $address) {
            if (! isset($addressesByUser[$address->user_id])) {
                $addressesByUser[$address->user_id] = $address;
            }
        }

        $products = DB::table('products')
            ->where('store_id', $storeId)
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get(['id', 'name', 'sku', 'unit_label', 'image_path', 'price'])
            ->all();

        if (empty($products)) {
            return;
        }

        $coupons = DB::table('coupons')
            ->where('store_id', $storeId)
            ->get(['id', 'code', 'type', 'value', 'min_order_amount', 'max_discount_amount'])
            ->all();

        $riderIds = DB::table('users')
            ->where('store_id', $storeId)
            ->where('role', UserRole::Rider->value)
            ->orderBy('id')
            ->pluck('id')
            ->all();

        $syntheticCount = DB::table('orders')
            ->where('store_id', $storeId)
            ->where('order_number', 'like', "QM-D{$storeId}-%")
            ->count();

        $nextOrderId = ((int) DB::table('orders')->max('id')) + 1;
        $seq = $syntheticCount + 1;
        $nowTs = time();
        $chunkLimit = 500;
        $orderChunk = [];
        $itemChunk = [];
        $formatTs = fn (?int $ts): ?string => $ts === null ? null : date('Y-m-d H:i:s', $ts);
        $customerCount = count($customers);
        $productCount = count($products);
        $zoneCount = count($zoneRows);
        $riderCount = count($riderIds);
        $couponCount = count($coupons);
        $cancellationReasons = [
            'Customer updated schedule',
            'Duplicate order',
            'Customer requested cancellation',
            'Payment not confirmed',
        ];

        while ($deficit > 0) {
            $customer = $customers[($seq - 1) % $customerCount];
            $address = $addressesByUser[$customer->id] ?? null;
            $zoneId = $address?->delivery_zone_id ?? $zoneRows[($seq + $storeId) % $zoneCount]->id;
            $zone = $zoneMap[$zoneId] ?? $zoneRows[0];

            $statusBucket = ($seq * 37 + $storeId * 11) % 100;
            $status = match (true) {
                $statusBucket < 52 => OrderStatus::Delivered,
                $statusBucket < 58 => OrderStatus::NearYou,
                $statusBucket < 66 => OrderStatus::OutForDelivery,
                $statusBucket < 72 => OrderStatus::ReadyForPickup,
                $statusBucket < 78 => OrderStatus::Packed,
                $statusBucket < 82 => OrderStatus::Preparing,
                $statusBucket < 86 => OrderStatus::Confirmed,
                $statusBucket < 92 => OrderStatus::Pending,
                $statusBucket < 97 => OrderStatus::Cancelled,
                default => OrderStatus::Refunded,
            };

            $itemCount = 2 + (($seq + $storeId) % 4);
            $subtotal = 0.0;
            $orderItems = [];

            for ($j = 0; $j < $itemCount; $j++) {
                $product = $products[($seq * 31 + $j * 197 + $storeId * 17) % $productCount];
                $quantity = 1 + (($seq * 7 + $j * 3 + $storeId) % 3);
                $unitPrice = (float) $product->price;
                $lineTotal = round($unitPrice * $quantity, 2);
                $subtotal += $lineTotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'unit_label' => $product->unit_label,
                    'image_path' => $product->image_path,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ];
            }

            $subtotal = round($subtotal, 2);

            $coupon = null;
            $discountAmount = 0.0;
            $deliveryFee = $subtotal >= (float) $zone->free_delivery_threshold ? 0.0 : (float) $zone->delivery_fee;

            if ($couponCount > 0 && (($seq * 13 + $storeId) % 100) < 12) {
                $candidate = $coupons[$seq % $couponCount];

                if ($subtotal >= (float) $candidate->min_order_amount) {
                    $coupon = $candidate;

                    if ($candidate->type === CouponType::Fixed->value) {
                        $discountAmount = min((float) $candidate->value, $subtotal);
                    } elseif ($candidate->type === CouponType::Percentage->value) {
                        $discountAmount = $subtotal * ((float) $candidate->value / 100);

                        if ($candidate->max_discount_amount !== null) {
                            $discountAmount = min($discountAmount, (float) $candidate->max_discount_amount);
                        }
                    } elseif ($candidate->type === CouponType::FreeDelivery->value) {
                        $deliveryFee = 0.0;
                    }
                }
            }

            $discountAmount = round($discountAmount, 2);

            $tipAmount = 0.0;
            if (
                in_array($status, [OrderStatus::Delivered, OrderStatus::OutForDelivery], true)
                && (($seq + $storeId) % 4) === 0
            ) {
                $tipAmount = (float) [0, 10, 15, 20][$seq % 4];
            }

            $total = round(max(0.0, $subtotal - $discountAmount + $deliveryFee + $tipAmount), 2);
            $deliveryType = (($seq * 3 + $storeId) % 4) === 0 ? DeliveryType::QuickDawn : DeliveryType::QuickNow;

            $paymentBucket = ($seq * 19 + $storeId) % 10;
            $paymentMethod = match (true) {
                $paymentBucket < 6 => PaymentMethod::CashOnDelivery,
                $paymentBucket < 8 => PaymentMethod::Card,
                default => PaymentMethod::Wallet,
            };

            $paymentStatus = match ($status) {
                OrderStatus::Delivered => PaymentStatus::Paid,
                OrderStatus::Refunded => PaymentStatus::Refunded,
                default => PaymentStatus::Pending,
            };

            $paymentReference = $paymentMethod === PaymentMethod::CashOnDelivery
                ? null
                : sprintf('PAY-D%d-%06d', $storeId, $seq);

            $riderId = null;
            if (
                $riderCount > 0
                && in_array($status, [OrderStatus::Delivered, OrderStatus::NearYou, OrderStatus::OutForDelivery, OrderStatus::Refunded], true)
            ) {
                $riderId = $riderIds[($seq + $storeId) % $riderCount];
            }

            $createdTs = $nowTs - (($seq * 7919 + $storeId * 104729) % self::YEAR_SECONDS);
            $createdAt = $formatTs($createdTs);
            $step = $status->step();
            $fulfilled = $status === OrderStatus::Refunded;
            $progress = $fulfilled ? 8 : $step;
            $confirmedTs = $progress >= 2 ? $createdTs + 120 : null;
            $preparingTs = $progress >= 3 ? $createdTs + 300 : null;
            $packedTs = $progress >= 4 ? $createdTs + 540 : null;
            $readyForPickupTs = $progress >= 5 ? $createdTs + 720 : null;
            $dispatchedTs = $progress >= 6 ? $createdTs + 840 : null;
            $nearYouTs = $progress >= 7 ? $createdTs + 1260 : null;
            $deliveredTs = ($status === OrderStatus::Delivered || $fulfilled) ? $createdTs + 1560 : null;
            $cancelledTs = $status === OrderStatus::Cancelled ? $createdTs + 420 : null;
            $etaSeconds = $deliveryType === DeliveryType::QuickDawn ? 12 * 3600 : ((int) $zone->eta_minutes) * 60;

            $formattedAddress = implode(', ', array_filter([
                $address?->street,
                $address?->building ? 'Bldg '.$address->building : null,
                $address?->floor ? 'Floor '.$address->floor : null,
                $address?->apartment ? 'Apt '.$address->apartment : null,
                $zone->name,
            ]));

            $snapshot = [
                'label' => $address?->label ?? 'Home',
                'zone_name' => $zone->name,
                'city' => $zone->city,
                'hub_name' => $zone->hub_name,
                'street' => $address?->street,
                'building' => $address?->building,
                'floor' => $address?->floor,
                'apartment' => $address?->apartment,
                'landmark' => $address?->landmark,
                'phone' => $address?->phone,
                'formatted' => $formattedAddress,
            ];

            $orderId = $nextOrderId++;

            $orderChunk[] = [
                'id' => $orderId,
                'store_id' => $storeId,
                'order_number' => sprintf('QM-D%d-%06d', $storeId, $seq),
                'user_id' => $customer->id,
                'rider_id' => $riderId,
                'delivery_zone_id' => $zone->id,
                'delivery_slot_id' => null,
                'address_id' => $address?->id,
                'coupon_id' => $coupon?->id,
                'delivery_type' => $deliveryType->value,
                'status' => $status->value,
                'payment_method' => $paymentMethod->value,
                'payment_status' => $paymentStatus->value,
                'payment_reference' => $paymentReference,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'delivery_fee' => round($deliveryFee, 2),
                'tax_amount' => 0,
                'tip_amount' => $tipAmount,
                'total' => $total,
                'cashback_earned' => $status === OrderStatus::Delivered
                    ? round($total * (((int) $customer->is_quickpass_member) === 1 ? 0.02 : 0.015), 2)
                    : 0,
                'coupon_code' => $coupon?->code,
                'shipping_snapshot' => json_encode($snapshot),
                'notes' => null,
                'leave_at_door' => $seq % 2 === 0 ? 1 : 0,
                'estimated_delivery_at' => $formatTs($createdTs + $etaSeconds),
                'confirmed_at' => $formatTs($confirmedTs),
                'preparing_at' => $formatTs($preparingTs),
                'packed_at' => $formatTs($packedTs),
                'ready_for_pickup_at' => $formatTs($readyForPickupTs),
                'dispatched_at' => $formatTs($dispatchedTs),
                'near_you_at' => $formatTs($nearYouTs),
                'delivered_at' => $formatTs($deliveredTs),
                'cancelled_at' => $formatTs($cancelledTs),
                'cancellation_reason' => $status === OrderStatus::Cancelled
                    ? $cancellationReasons[$seq % count($cancellationReasons)]
                    : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
                'deleted_at' => null,
            ];

            foreach ($orderItems as $item) {
                $itemChunk[] = array_merge($item, [
                    'store_id' => $storeId,
                    'order_id' => $orderId,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }

            $seq++;
            $deficit--;

            if (count($orderChunk) >= $chunkLimit || $deficit === 0) {
                $this->flushOrderChunk($orderChunk, $itemChunk);
            }
        }
    }

    /**
     * @param  array<int, object>  $customers
     * @param  array<int, object>  $zones
     */
    private function ensureCustomerAddresses(int $storeId, array $customers, array $zones): void
    {
        $existingUserIds = DB::table('addresses')
            ->where('store_id', $storeId)
            ->whereNull('deleted_at')
            ->pluck('user_id')
            ->flip()
            ->all();

        $rows = [];
        $now = now()->toDateTimeString();
        $zoneCount = count($zones);

        foreach ($customers as $index => $customer) {
            if (isset($existingUserIds[$customer->id])) {
                continue;
            }

            $zone = $zones[($index + $storeId) % $zoneCount];

            $rows[] = [
                'store_id' => $storeId,
                'user_id' => $customer->id,
                'delivery_zone_id' => $zone->id,
                'label' => 'Home',
                'street' => 'Road '.(9 + ($index % 40)).', Block '.($index % 12 + 1),
                'building' => (string) (12 + ($index % 50)),
                'floor' => (string) (($index % 8) + 1),
                'apartment' => (string) (10 + ($index % 40)),
                'landmark' => 'Near '.$zone->hub_name,
                'phone' => $customer->phone,
                'is_default' => 1,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => null,
            ];
        }

        foreach (array_chunk($rows, 400) as $chunk) {
            DB::table('addresses')->insert($chunk);
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $orders
     * @param  array<int, array<string, mixed>>  $items
     */
    private function flushOrderChunk(array &$orders, array &$items): void
    {
        if ($orders === []) {
            return;
        }

        DB::transaction(function () use ($orders, $items): void {
            foreach (array_chunk($orders, 250) as $chunk) {
                DB::table('orders')->insert($chunk);
            }

            foreach (array_chunk($items, 500) as $chunk) {
                DB::table('order_items')->insert($chunk);
            }
        });

        $orders = [];
        $items = [];
    }
}
