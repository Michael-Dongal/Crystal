<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();

        $products = Product::with(['category', 'variants', 'images'])
            ->where('name', 'like', '%' . $search . '%')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products', 'search'));
    }

    public function create()
    {
        return $this->form(new Product(['is_active' => true]));
    }

    public function store(Request $request)
    {
        $this->save($request, new Product());

        return redirect()->route('admin.products.index')->with('status', 'Produk ditambahkan.');
    }

    public function edit(Product $product)
    {
        return $this->form($product);
    }

    public function update(Request $request, Product $product)
    {
        $this->save($request, $product);

        return redirect()->route('admin.products.index')->with('status', 'Produk disimpan.');
    }

    public function destroy(Product $product)
    {
        $files = $product->images->pluck('image_url')->all();
        $product->delete(); // variants and image rows are deleted by the database
        Storage::disk('public')->delete($files);

        return redirect()->route('admin.products.index')->with('status', 'Produk dihapus.');
    }

    private function form(Product $product)
    {
        $product->load(['category', 'variants.size', 'images']);
        $categories = Category::orderBy('name')->pluck('name');
        $sizes = Size::orderBy('name')->pluck('name');

        return view('admin.products.form', compact('product', 'categories', 'sizes'));
    }

    // Used by both store() and update()
    private function save(Request $request, Product $product): void
    {
        $data = $this->validated($request, $product);

        $newFiles = [];
        foreach ($request->file('photos', []) as $photo) {
            $newFiles[] = $photo->store('products', 'public');
        }

        try {
            $oldFiles = DB::transaction(function () use ($data, $product, $newFiles) {
                $category = Category::firstOrCreate(['name' => trim($data['category'])]);

                $product->fill([
                    'category_id' => $category->category_id,
                    'name' => $data['name'],
                    'description' => $data['description'] ?? null,
                    'is_active' => ! empty($data['is_active']),
                ])->save();

                // Delete variants that were removed from the form
                $keep = array_filter(array_column($data['variants'], 'id'));
                $product->variants()->whereNotIn('variant_id', $keep)->delete();

                foreach ($data['variants'] as $row) {
                    $size = Size::firstOrCreate(['name' => trim($row['size'])]);
                    $values = [
                        'size_id' => $size->size_id,
                        'variant_name' => $row['variant_name'] ?? null,
                        'color' => $row['color'] ?? null,
                        'sku' => $row['sku'],
                        'price' => $row['price'],
                        'stock' => $row['stock'],
                    ];

                    if (! empty($row['id'])) {
                        $product->variants()->findOrFail($row['id'])->update($values);
                    } else {
                        $product->variants()->create($values);
                    }
                }

                $removed = $product->images()->whereIn('image_id', $data['remove_images'] ?? [])->get();
                $removedFiles = $removed->pluck('image_url')->all();
                $removed->each->delete();

                $order = (int) $product->images()->max('sort_order');
                foreach ($newFiles as $path) {
                    $product->images()->create(['image_url' => $path, 'sort_order' => ++$order]);
                }

                return $removedFiles;
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($newFiles);
            throw $e;
        }

        Storage::disk('public')->delete($oldFiles);
    }

    private function validated(Request $request, Product $product): array
    {
        $rules = [
            'name' => 'required|string|max:150',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'variants' => 'required|array|min:1',
            'photos' => 'array|max:5',
            'photos.*' => 'image|max:2048',
            'remove_images' => 'array',
            'remove_images.*' => 'integer',
        ];

        foreach ((array) $request->input('variants', []) as $key => $row) {
            $id = $row['id'] ?? null;
            $rules["variants.$key.id"] = ['nullable', Rule::exists('product_variants', 'variant_id')->where('product_id', $product->product_id)];
            $rules["variants.$key.size"] = 'required|string|max:50';
            $rules["variants.$key.color"] = 'nullable|string|max:50';
            $rules["variants.$key.sku"] = ['required', 'string', 'max:50', 'distinct', Rule::unique('product_variants', 'sku')->ignore($id, 'variant_id')];
            $rules["variants.$key.variant_name"] = 'nullable|string|max:100';
            $rules["variants.$key.price"] = 'required|numeric|min:0|max:9999999999';
            $rules["variants.$key.stock"] = 'required|integer|min:0|max:1000000';
        }

        return $request->validate($rules, [
            'name.required' => 'Isi nama produk.',
            'category.required' => 'Isi kategori.',
            'variants.required' => 'Tambahkan minimal satu ukuran.',
            'variants.*.size.required' => 'Isi ukuran.',
            'variants.*.sku.required' => 'Isi SKU.',
            'variants.*.sku.distinct' => 'SKU tidak boleh sama.',
            'variants.*.sku.unique' => 'SKU sudah dipakai.',
            'variants.*.price.required' => 'Isi harga.',
            'variants.*.stock.required' => 'Isi stok.',
            'photos.max' => 'Maksimal 5 foto sekali unggah.',
            'photos.*.image' => 'Foto harus berupa JPG, PNG, atau WebP.',
            'photos.*.max' => 'Ukuran tiap foto maksimal 2 MB.',
            'photos.*.uploaded' => 'Foto gagal diunggah. Ukuran maksimal 2 MB.',
        ]);
    }
}
