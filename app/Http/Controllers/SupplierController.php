<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();

        $suppliers = Supplier::with('products')
            ->where('name', 'like', '%' . $search . '%')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.suppliers.index', compact('suppliers', 'search'));
    }

    public function create()
    {
        return $this->form(new Supplier());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $supplier = Supplier::create($data);
        $supplier->products()->sync($data['products'] ?? []);

        return redirect()->route('admin.suppliers.index')->with('status', 'Pemasok ditambahkan.');
    }

    public function edit(Supplier $supplier)
    {
        return $this->form($supplier);
    }

    public function update(Request $request, Supplier $supplier)
    {
        $data = $this->validated($request);
        $supplier->update($data);
        $supplier->products()->sync($data['products'] ?? []);

        return redirect()->route('admin.suppliers.index')->with('status', 'Pemasok disimpan.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route('admin.suppliers.index')->with('status', 'Pemasok dihapus.');
    }

    private function form(Supplier $supplier)
    {
        $products = Product::orderBy('name')->get();

        return view('admin.suppliers.form', compact('supplier', 'products'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:150',
            'contact_person' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:150',
            'phone' => 'required|string|max:30',
            'address' => 'nullable|string',
            'products' => 'array',
            'products.*' => 'exists:products,product_id',
        ], [
            'name.required' => 'Isi nama pemasok.',
            'phone.required' => 'Isi nomor WhatsApp.',
            'email.email' => 'Format email tidak benar.',
        ]);
    }
}
