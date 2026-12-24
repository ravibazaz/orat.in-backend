<?php

namespace App\Models;






use App\Models\admin\Category;
use App\Models\admin\SizeChart;
use App\Models\admin\Designer;
use App\Models\admin\Edit;
use App\Models\admin\Fabric;
use App\Models\admin\Pattern;
use App\Models\admin\ProductOccution;
use App\Models\admin\Style;
use App\Models\admin\SubCategory;
use App\Models\admin\ProductStock;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Campaign;
use App\Models\ProductVariant;
class Product extends Model
{
    use HasFactory;
    protected $guarded = [];

    /** Care text new products start with (admin can change it per product). */
    public const DEFAULT_CARE = 'Do not machine wash or bleach, professional hydrocarbon dry clean only, Do not use pre chemicals, Store the garment bag in fabric bag provided at all times.';

    /** Shop product page URLs are /products/{product_slug}. These words are shop routes, not products. */
    private const RESERVED_SLUGS = ['productdetails'];

    /** Base slug for a product name: "Zahira" -> "zahira" (never empty, never just digits). */
    public static function baseSlug(?string $title): string
    {
        $base = \Illuminate\Support\Str::slug((string) $title);
        if ($base === '') {
            $base = 'product';
        }
        if (ctype_digit($base) || in_array($base, self::RESERVED_SLUGS, true)) {
            $base = 'product-' . $base; // numbers are old /products/productdetails/{id} style ids
        }
        return $base;
    }

    /**
     * Unique slug for a product name: the first product called "Swara" gets "swara", later ones
     * "swara-2", "swara-3", ... A product that already has a valid unique slug for its name keeps
     * it (its URL does not change when it is saved again).
     */
    public static function uniqueSlug(?string $title, ?int $productId = null): string
    {
        $base = self::baseSlug($title);
        $others = static::query()->when($productId, fn ($q) => $q->where('id', '!=', $productId));

        if ($productId) {
            $current = static::query()->whereKey($productId)->value('product_slug');
            if ($current && preg_match('/^' . preg_quote($base, '/') . '(-\d+)?$/', $current)
                && !(clone $others)->where('product_slug', $current)->exists()) {
                return $current;
            }
        }

        $taken = (clone $others)->where(fn ($q) => $q->where('product_slug', $base)->orWhere('product_slug', 'like', $base . '-%'))
            ->pluck('product_slug')->flip();
        if (!isset($taken[$base])) {
            return $base;
        }
        for ($n = 2; isset($taken[$base . '-' . $n]); $n++);
        return $base . '-' . $n;
    }

    public function tags()
    {
        return $this->hasMany(ProductTags::class);
    }

    public function types()
    {
        return $this->belongsToMany(ProductType::class, 'added_product_types', 'product_id', 'product_type_id');
    }
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function category()
    {
        // Kept for backward compatibility; may be empty when multiple IDs are stored.
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Normalized list of campaign IDs stored as comma-separated values.
     */
    public function getCampaignIdListAttribute(): array
    {
        if ($this->campaign_id === null || $this->campaign_id === '') {
            return [];
        }

        return array_values(array_filter(array_map(static function ($id) {
            $id = trim((string) $id);
            return $id !== '' ? (int) $id : null;
        }, explode(',', (string) $this->campaign_id))));
    }

    /**
     * All campaigns assigned to this product.
     */
    public function getCampaignsListAttribute()
    {
        $ids = $this->campaign_id_list;
        if (empty($ids)) {
            return collect();
        }

        return Campaign::whereIn('id', $ids)->get();
    }

    /**
     * Normalized list of category IDs stored as comma-separated values.
     */
    public function getCategoryIdListAttribute(): array
    {
        if ($this->category_id === null || $this->category_id === '') {
            return [];
        }

        return array_values(array_filter(array_map(static function ($id) {
            $id = trim((string) $id);
            return $id !== '' ? (int) $id : null;
        }, explode(',', (string) $this->category_id))));
    }

    /**
     * All categories assigned to this product.
     */
    public function getCategoriesListAttribute()
    {
        $ids = $this->category_id_list;
        if (empty($ids)) {
            return collect();
        }

        return Category::whereIn('id', $ids)->get();
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

    public function occasion()
    {
        // Kept for backward compatibility; may be empty when multiple IDs are stored.
        return $this->belongsTo(ProductOccution::class, 'occution_id');
    }

    /**
     * Normalized list of fabric IDs stored as comma-separated values.
     */
    public function getFabricIdListAttribute(): array
    {
        if ($this->fabric_id === null || $this->fabric_id === '') {
            return [];
        }

        return array_values(array_filter(array_map(static function ($id) {
            $id = trim((string) $id);
            return $id !== '' ? (int) $id : null;
        }, explode(',', (string) $this->fabric_id))));
    }

    /**
     * All fabrics assigned to this product.
     */
    public function getFabricsListAttribute()
    {
        $ids = $this->fabric_id_list;
        if (empty($ids)) {
            return collect();
        }

        return Fabric::whereIn('id', $ids)->get();
    }

    /**
     * Normalized list of pattern IDs stored as comma-separated values.
     */
    public function getPatternIdListAttribute(): array
    {
        if ($this->pattern_id === null || $this->pattern_id === '') {
            return [];
        }

        return array_values(array_filter(array_map(static function ($id) {
            $id = trim((string) $id);
            return $id !== '' ? (int) $id : null;
        }, explode(',', (string) $this->pattern_id))));
    }

    /**
     * All patterns assigned to this product.
     */
    public function getPatternsListAttribute()
    {
        $ids = $this->pattern_id_list;
        if (empty($ids)) {
            return collect();
        }

        return Pattern::whereIn('id', $ids)->get();
    }

    /**
     * Normalized list of style IDs stored as comma-separated values.
     */
    public function getStyleIdListAttribute(): array
    {
        if ($this->style_id === null || $this->style_id === '') {
            return [];
        }

        return array_values(array_filter(array_map(static function ($id) {
            $id = trim((string) $id);
            return $id !== '' ? (int) $id : null;
        }, explode(',', (string) $this->style_id))));
    }

    /**
     * All styles assigned to this product.
     */
    public function getStylesListAttribute()
    {
        $ids = $this->style_id_list;
        if (empty($ids)) {
            return collect();
        }

        return Style::whereIn('id', $ids)->get();
    }

    /**
     * Normalized list of edit IDs stored as comma-separated values.
     */
    public function getEditIdListAttribute(): array
    {
        if ($this->edit_id === null || $this->edit_id === '') {
            return [];
        }

        return array_values(array_filter(array_map(static function ($id) {
            $id = trim((string) $id);
            return $id !== '' ? (int) $id : null;
        }, explode(',', (string) $this->edit_id))));
    }

    /**
     * All edits assigned to this product.
     */
    public function getEditsListAttribute()
    {
        $ids = $this->edit_id_list;
        if (empty($ids)) {
            return collect();
        }

        return Edit::whereIn('id', $ids)->get();
    }

    /**
     * Normalized list of occasion IDs stored as comma-separated values.
     */
    public function getOccutionIdListAttribute(): array
    {
        if ($this->occution_id === null || $this->occution_id === '') {
            return [];
        }

        return array_values(array_filter(array_map(static function ($id) {
            $id = trim((string) $id);
            return $id !== '' ? (int) $id : null;
        }, explode(',', (string) $this->occution_id))));
    }

    /**
     * All occasions assigned to this product.
     */
    public function getOccasionsListAttribute()
    {
        $ids = $this->occution_id_list;
        if (empty($ids)) {
            return collect();
        }

        return ProductOccution::whereIn('id', $ids)->get();
    }

    public function subOccasion()
    {
        return $this->belongsTo(ProductOccution::class, 'sub_occution_id');
    }

    /**
     * First designer only. designer_id can hold several comma-separated IDs;
     * use designer_id_list / designers_list for all of them.
     */
    public function designer()
    {
        return $this->belongsTo(Designer::class, 'designer_id');
    }

    /**
     * Normalized list of designer IDs stored as comma-separated values.
     */
    public function getDesignerIdListAttribute(): array
    {
        if ($this->designer_id === null || $this->designer_id === '') {
            return [];
        }

        return array_values(array_filter(array_map(static function ($id) {
            $id = trim((string) $id);
            return $id !== '' ? (int) $id : null;
        }, explode(',', (string) $this->designer_id))));
    }

    /**
     * All designers assigned to this product, in the order they were selected.
     */
    public function getDesignersListAttribute()
    {
        $ids = $this->designer_id_list;
        if (empty($ids)) {
            return collect();
        }

        $designers = Designer::whereIn('id', $ids)->get()->keyBy('id');
        return collect($ids)->map(fn ($id) => $designers->get($id))->filter()->values();
    }

    public function fabric()
    {
        // Kept for backward compatibility; may be empty when multiple IDs are stored.
        return $this->belongsTo(Fabric::class, 'fabric_id');
    }

    public function sizeChart()
    {
        return $this->belongsTo(SizeChart::class, 'size_chart_id');
    }
    public function product_stock()
    {
        return $this->hasOne(ProductStock::class);
    }
}
