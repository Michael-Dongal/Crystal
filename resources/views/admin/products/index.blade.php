@extends('layouts.admin')

@section('title', 'Produk – Admin Crystal')

@section('content')
  <div class="toolbar">
    <h1>Produk</h1>
    <a class="btn solid" href="{{ route('admin.products.create') }}">Tambah produk</a>
  </div>

  @if (session('status')) <p class="flash" role="status">{{ session('status') }}</p> @endif

  <form class="search" method="GET" action="{{ route('admin.products.index') }}">
    <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama produk" aria-label="Cari nama produk">
    <button class="btn" type="submit">Cari</button>
  </form>

  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Foto</th><th>Produk</th><th>Kategori</th><th>Stok</th><th>Tampil</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse ($products as $product)
          <tr>
            <td>
              @if ($product->images->first())
                <img class="thumb" src="{{ asset('storage/' . $product->images->first()->image_url) }}" alt="">
              @else
                <div class="box thumb">FOTO</div>
              @endif
            </td>
            <td>{{ $product->name }}<br><span class="muted">{{ $product->variants->count() }} pilihan</span></td>
            <td>{{ $product->category->name }}</td>
            <td>{{ $product->variants->sum('stock') }}</td>
            <td>{{ $product->is_active ? 'Ya' : 'Tidak' }}</td>
            <td>
              <div class="acts">
                <a class="btn" href="{{ route('admin.products.edit', $product) }}">Ubah</a>
                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini beserta semua ukuran dan fotonya?')">
                  @csrf @method('DELETE')
                  <button class="btn danger" type="submit">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6">Belum ada produk.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="pager">{{ $products->links() }}</div>
@endsection
