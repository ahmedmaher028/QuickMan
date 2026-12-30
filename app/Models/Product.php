<?php

namespace App\Models;

use App\Enums\ProductBadge;
use App\Traits\BelongsToStore;
use App\Traits\Filterable;
use App\Traits\HasActiveScope;
use App\Traits\HasSlug;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;

#[Fillable([
    'store_id',
    'category_id',
    'brand_id',
    'name',
    'slug',
    'sku',
    'barcode',
    'short_description',
    'description',
    'price',
    'compare_at_price',
    'cost_price',
    'unit_label',
    'stock_quantity',
    'low_stock_threshold',
    'weight_grams',
    'image_path',
    'badge',
    'nutrition_info',
    'storage_instructions',
    'origin',
    'rating_avg',
    'reviews_count',
    'views_count',
    'sales_count',
    'is_featured',
    'is_flash_deal',
    'flash_ends_at',
    'is_active',
])]
class Product extends Model
{
    use BelongsToStore, Filterable, HasActiveScope, HasFactory, HasSlug, LogsActivity, SoftDeletes;

    private const NUTRITION_LABELS = [
        'Calories' => 'models.product.nutrition_calories',
        'Protein' => 'models.product.nutrition_protein',
        'Carbs' => 'models.product.nutrition_carbs',
        'Storage' => 'models.product.nutrition_storage',
    ];

    private const STORAGE_VALUES = [
        'Keep chilled 2–4°C' => 'models.product.storage_chilled',
        'Keep chilled 2-4C' => 'models.product.storage_chilled_ascii',
        'Cool dry place' => 'models.product.storage_cool_dry',
    ];

    private const STORAGE_INSTRUCTIONS = [
        'Store refrigerated at 2–4°C and enjoy within 72 hours of opening.' => 'models.product.instructions_chilled',
        'Store refrigerated at 2-4C and enjoy within 72 hours.' => 'models.product.instructions_chilled_ascii',
        'Store in a cool, dry place away from direct sunlight.' => 'models.product.instructions_cool_dry',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'low_stock_threshold' => 'integer',
            'weight_grams' => 'integer',
            'badge' => ProductBadge::class,
            'nutrition_info' => 'array',
            'rating_avg' => 'decimal:2',
            'reviews_count' => 'integer',
            'views_count' => 'integer',
            'sales_count' => 'integer',
            'is_featured' => 'boolean',
            'is_flash_deal' => 'boolean',
            'flash_ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true)->latest();
    }

    public function bundles(): BelongsToMany
    {
        return $this->belongsToMany(Bundle::class)->withPivot('quantity');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function isInStock(): bool
    {
        return $this->stock_quantity > 0;
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity > 0 && $this->stock_quantity <= $this->low_stock_threshold;
    }

    public function isOnSale(): bool
    {
        return $this->compare_at_price !== null && (float) $this->compare_at_price > (float) $this->price;
    }

    protected function discountPercentage(): Attribute
    {
        return Attribute::get(fn () => discount_percent((float) $this->price, $this->compare_at_price ? (float) $this->compare_at_price : null));
    }

    protected function profitMargin(): Attribute
    {
        return Attribute::get(function (): ?float {
            if ($this->cost_price === null || (float) $this->price <= 0) {
                return null;
            }

            return round((((float) $this->price - (float) $this->cost_price) / (float) $this->price) * 100, 1);
        });
    }

    /**
     * @return list<array{label: string, value: mixed}>
     */
    public function displayNutritionInfo(): array
    {
        $items = [];

        foreach (($this->nutrition_info ?? []) as $key => $value) {
            $key = (string) $key;
            $labelKey = self::NUTRITION_LABELS[$key] ?? null;
            $label = $labelKey
                ? (string) translate_seeded_value($labelKey, $key)
                : Str::headline($key);

            if ($key === 'Storage' && is_string($value)) {
                $value = translate_known_copy($value, self::STORAGE_VALUES) ?? $value;
            }

            $items[] = ['label' => $label, 'value' => $value];
        }

        return $items;
    }

    public function displayStorageInstructions(): ?string
    {
        return translate_known_copy($this->storage_instructions, self::STORAGE_INSTRUCTIONS);
    }

    public function displayName(): string
    {
        return (string) translate_seeded_value('products.names.'.$this->slug, $this->name);
    }

    public static function translateName(?string $value): ?string
    {
        if ($value === null || $value === '' || app()->getLocale() === 'en') {
            return $value;
        }

        $english = Lang::get('products.names', [], 'en');

        if (! is_array($english)) {
            return $value;
        }

        $slug = array_search($value, $english, true);

        if ($slug === false) {
            return $value;
        }

        $localized = Lang::get('products.names.'.$slug);

        return is_string($localized) && $localized !== '' ? $localized : $value;
    }

    public static function translateUnitLabel(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }

        $localized = Lang::get('products.units');

        return is_array($localized) ? translate_exact_map($localized, $value) : $value;
    }

    public function displayUnitLabel(): ?string
    {
        return self::translateUnitLabel($this->unit_label);
    }

    public function displayShortDescription(): ?string
    {
        $value = $this->short_description;

        if (! is_string($value) || $value === '') {
            return $value;
        }

        return translate_seeded_value('products.short_descriptions.'.$this->slug, $value);
    }

    public function displayDescription(): ?string
    {
        $value = $this->description;

        if (! is_string($value) || $value === '') {
            return $value;
        }

        $key = 'products.short_descriptions.'.$this->slug;

        if (! Lang::has($key, 'en')) {
            return $value;
        }

        $englishShort = (string) Lang::get($key, [], 'en');
        $englishSuffix = (string) Lang::get('products.description_suffix', [], 'en');

        if ($value !== $englishShort.' '.$englishSuffix) {
            return $value;
        }

        return $this->displayShortDescription().' '.__('products.description_suffix');
    }

    public function displayOrigin(): ?string
    {
        $value = $this->origin;

        if ($value === null || $value === '') {
            return $value;
        }

        $localized = Lang::get('countries.items');

        return is_array($localized) ? translate_exact_map($localized, (string) $value) : $value;
    }

    public static function normalizeFilters(array $input): array
    {
        $sort = $input['sort'] ?? null;

        return [
            'search' => filled($input['q'] ?? null) ? trim((string) $input['q']) : null,
            'category' => filled($input['category'] ?? null) ? trim((string) $input['category']) : null,
            'brand' => filled($input['brand'] ?? null) ? trim((string) $input['brand']) : null,
            'badge' => filled($input['badge'] ?? null) ? trim((string) $input['badge']) : null,
            'min_price' => filled($input['min_price'] ?? null) ? (float) $input['min_price'] : null,
            'max_price' => filled($input['max_price'] ?? null) ? (float) $input['max_price'] : null,
            'in_stock' => filter_var($input['in_stock'] ?? false, FILTER_VALIDATE_BOOLEAN) ?: null,
            'on_sale' => filter_var($input['on_sale'] ?? false, FILTER_VALIDATE_BOOLEAN) ?: null,
            'sort' => in_array($sort, ['featured', 'price_asc', 'price_desc', 'newest', 'rating', 'bestsellers'], true)
                ? $sort
                : 'featured',
        ];
    }

    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('stock_quantity', '>', 0);
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->where('stock_quantity', '>', 0);
    }

    public function scopeOutOfStock(Builder $query): Builder
    {
        return $query->where('stock_quantity', '<=', 0);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeFlashDeals(Builder $query): Builder
    {
        return $query->where('is_flash_deal', true)
            ->where(fn (Builder $q) => $q->whereNull('flash_ends_at')->orWhere('flash_ends_at', '>', now()));
    }

    public function scopeOnSale(Builder $query): Builder
    {
        return $query->whereNotNull('compare_at_price')
            ->whereColumn('compare_at_price', '>', 'price');
    }

    protected function filterBySearch(Builder $query, string $value): void
    {
        $query->where(function (Builder $q) use ($value): void {
            $q->where('name', 'like', "%{$value}%")
                ->orWhere('short_description', 'like', "%{$value}%")
                ->orWhere('sku', 'like', "%{$value}%")
                ->orWhere('origin', 'like', "%{$value}%");
        });
    }

    protected function filterByCategory(Builder $query, string $value): void
    {
        $query->whereHas('category', fn (Builder $q) => $q->where('slug', $value)->orWhere('id', $value));
    }

    protected function filterByBrand(Builder $query, string $value): void
    {
        $query->whereHas('brand', fn (Builder $q) => $q->where('slug', $value)->orWhere('id', $value));
    }

    protected function filterByBadge(Builder $query, string $value): void
    {
        $query->where('badge', $value);
    }

    protected function filterByMinPrice(Builder $query, float|string $value): void
    {
        $query->where('price', '>=', (float) $value);
    }

    protected function filterByMaxPrice(Builder $query, float|string $value): void
    {
        $query->where('price', '<=', (float) $value);
    }

    protected function filterByInStock(Builder $query, bool|string $value): void
    {
        if (filter_var($value, FILTER_VALIDATE_BOOLEAN)) {
            $query->inStock();
        }
    }

    protected function filterByOnSale(Builder $query, bool|string $value): void
    {
        if (filter_var($value, FILTER_VALIDATE_BOOLEAN)) {
            $query->onSale();
        }
    }

    protected function filterByStockState(Builder $query, string $value): void
    {
        match ($value) {
            'low' => $query->lowStock(),
            'out' => $query->outOfStock(),
            'in' => $query->inStock(),
            default => null,
        };
    }

    protected function filterBySort(Builder $query, string $value): void
    {
        match ($value) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'newest' => $query->latest(),
            'rating' => $query->orderByDesc('rating_avg')->orderByDesc('reviews_count'),
            'bestsellers' => $query->orderByDesc('sales_count'),
            default => $query->orderByDesc('is_featured')->orderByDesc('sales_count'),
        };
    }
}
