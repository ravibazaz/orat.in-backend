<?php

namespace App\Models;

use App\Models\admin\ProductColor;
use App\Models\admin\ProductSize;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function size()
    {
        return $this->belongsTo(ProductSize::class, 'product_size_id');
    }

    public function color()
    {
        return $this->belongsTo(ProductColor::class, 'product_color_id');
    }

    /**
     * Size order for the "starting at" card price: smallest size first, unknown sizes last.
     * Same order the shop's product cards use, so the first price shown is the final one.
     */
    public const CARD_SIZE_ORDER_SQL = "FIELD(LOWER(TRIM(%s)), '6xl','5xl','4xl','xxxl','3xl','xxl','2xl','xl','l','m','s','xs','xxs','3xs') DESC";

    /**
     * SQL for the id of a product's card-price variant (enabled, smallest size, then oldest).
     * $productIdColumn is the outer query's product id column, e.g. 'products.id'.
     */
    public static function cardPriceVariantIdSql(string $productIdColumn): string
    {
        return '(SELECT cpv.id FROM product_variants AS cpv
                 LEFT JOIN product_sizes AS cps ON cps.id = cpv.product_size_id
                 WHERE cpv.product_id = ' . $productIdColumn . ' AND cpv.product_price_enable = 1
                 ORDER BY ' . sprintf(self::CARD_SIZE_ORDER_SQL, 'cps.size') . ', cpv.id ASC
                 LIMIT 1)';
    }

    /** The variant whose price a product card shows. */
    public static function cardPrice($productId): ?self
    {
        return static::query()
            ->from('product_variants')
            ->leftJoin('product_sizes', 'product_sizes.id', '=', 'product_variants.product_size_id')
            ->where('product_variants.product_id', $productId)
            ->where('product_variants.product_price_enable', 1)
            ->orderByRaw(sprintf(self::CARD_SIZE_ORDER_SQL, 'product_sizes.size'))
            ->orderBy('product_variants.id')
            ->select('product_variants.*')
            ->first();
    }
}
