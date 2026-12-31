@extends('layouts.app')

@section('title', 'Produk – Crystal')
@section('view', 'produk')

@section('content')
<section class="wrap section">
  <h1>Produk</h1>

  <form class="search" action="{{ route('products.index') }}" method="GET">
    <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama produk" aria-label="Cari nama produk">
    <select name="category" aria-label="Kategori">
      <option value="">Semua kategori</option>
      @foreach ($categories as $category)
        <option value="{{ $category->category_id }}" @selected($categoryId === $category->category_id)>{{ $category->name }}</option>
      @endforeach
    </select>
    <button class="btn solid" type="submit">Cari</button>
  </form>

  @if ($products->isEmpty())
    <p>Produk tidak ditemukan.</p>
  @else
    <div class="grid">
      @foreach ($products as $product)
        @include('products._card')
      @endforeach
    </div>
  @endif

  <div class="pager">{{ $products->links() }}</div>
</section>
@endsection
