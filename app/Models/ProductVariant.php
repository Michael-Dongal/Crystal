<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    // At or below this number the stock counts as "running low"
    public const LOW_STOCK = 10;

    public $timestamps = false;

    protected $primaryKey = 'variant_id';

    protected $fillable = ['product_id', 'size_id', 'variant_name', 'color', 'sku', 'price', 'stock'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function size()
    {
        return $this->belongsTo(Size::class, 'size_id');
    }

    // Returns [label, CSS class] for a stock number
    public static function stockStatus(int $stock): array
    {
        if ($stock <= 0) {
            return ['Stok habis', 'out'];
        }

        return $stock <= self::LOW_STOCK ? ['Stok menipis', 'low'] : ['Tersedia', 'ok'];
    }

    public function priceLabel(): string
    {
        return 'Rp ' . number_format((float) $this->price, 0, ',', '.');
    }
}
