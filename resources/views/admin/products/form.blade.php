@extends('layouts.admin')

@section('title', 'Produk – Admin Crystal')

@section('content')
  <h1>{{ $product->exists ? 'Ubah produk' : 'Tambah produk' }}</h1>

  @php
    $rows = old('variants', $product->variants->map(fn ($v) => [
        'id' => $v->variant_id, 'size' => $v->size->name, 'variant_name' => $v->variant_name, 'color' => $v->color,
        'sku' => $v->sku, 'price' => $v->price, 'stock' => $v->stock,
    ])->all());
    if (! $rows) { $rows = [[]]; }
  @endphp

  <form class="form wide" method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf
    @if ($product->exists) @method('PUT') @endif

    @if ($errors->any())
      <div class="err" role="alert">@foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach</div>
    @endif

    <label for="name">Nama produk</label>
    <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required>

    <label for="category">Kategori</label>
    <input id="category" type="text" name="category" value="{{ old('category', $product->category?->name) }}" list="categories" required>
    <datalist id="categories">@foreach ($categories as $name) <option value="{{ $name }}"> @endforeach</datalist>

    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="4">{{ old('description', $product->description) }}</textarea>

    <label class="check">
      <input type="hidden" name="is_active" value="0">
      <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))>
      Tampilkan di situs
    </label>

    <h2>Ukuran, harga, dan stok</h2>
    <datalist id="sizes">@foreach ($sizes as $name) <option value="{{ $name }}"> @endforeach</datalist>
    <div id="variants">
      @foreach ($rows as $i => $row)
        @include('admin.products._variant')
      @endforeach
    </div>
    <template id="variant-template">
      @include('admin.products._variant', ['i' => '__i__', 'row' => []])
    </template>
    <div><button class="btn" type="button" id="add-variant">Tambah ukuran</button></div>

    <h2>Foto</h2>
    @if ($product->images->isNotEmpty())
      <div class="photos">
        @foreach ($product->images as $image)
          <label class="check">
            <img class="thumb" src="{{ asset('storage/' . $image->image_url) }}" alt="Foto produk">
            <input type="checkbox" name="remove_images[]" value="{{ $image->image_id }}"> Hapus
          </label>
        @endforeach
      </div>
    @endif
    <label for="photos">Tambah foto (maksimal 2 MB per foto)</label>
    <input id="photos" type="file" name="photos[]" accept="image/*" multiple>

    <div class="actions">
      <button class="btn solid" type="submit">Simpan</button>
      <a href="{{ route('admin.products.index') }}">Batal</a>
    </div>
  </form>
@endsection
