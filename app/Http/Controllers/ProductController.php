<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Landing page: the 4 newest products
    public function home()
    {
        $products = Product::with(['variants', 'images'])
            ->where('is_active', true)
            ->latest('product_id')
            ->take(4)
            ->get();

        return view('home', compact('products'));
    }

    // Product list: searching + category filter + pagination
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();
        $categoryId = $request->integer('category');

        $products = Product::with(['variants', 'images'])
            ->where('is_active', true)
            ->where('name', 'like', '%' . $search . '%')
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->orderBy('name')
            ->paginate(8)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories', 'search', 'categoryId'));
    }

    // Product detail
    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        $product->load(['category', 'images', 'variants.size']);

        return view('products.show', compact('product'));
    }
}
