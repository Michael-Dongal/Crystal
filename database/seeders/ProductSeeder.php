<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use Illuminate\Database\Seeder;

// Sample data only. Replace it with the store's real products.
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // name => [category, SKU prefix, [[size, price, stock], ...]]
        $items = [
            'Wadah thinwall'  => ['Wadah', 'TW', [['500 ml', 1500, 120], ['750 ml', 2000, 8], ['1000 ml', 2500, 0]]],
            'Gelas kertas'    => ['Gelas', 'GK', [['8 oz', 500, 9], ['12 oz', 700, 0]]],
            'Baki makanan'    => ['Wadah', 'BM', [['Kecil', 800, 50], ['Besar', 1200, 40]]],
            'Kantong plastik' => ['Kantong', 'KP', [['Kecil', 5000, 0], ['Besar', 9000, 0]]],
        ];

        foreach ($items as $name => [$categoryName, $prefix, $variants]) {
            $category = Category::firstOrCreate(['name' => $categoryName]);
            $product = Product::firstOrCreate(
                ['name' => $name],
                ['category_id' => $category->category_id, 'description' => 'Deskripsi contoh.']
            );

            foreach ($variants as $i => [$sizeName, $price, $stock]) {
                $size = Size::firstOrCreate(['name' => $sizeName]);
                ProductVariant::firstOrCreate(
                    ['sku' => $prefix . '-' . ($i + 1)],
                    ['product_id' => $product->product_id, 'size_id' => $size->size_id, 'price' => $price, 'stock' => $stock]
                );
            }
        }
    }
}
