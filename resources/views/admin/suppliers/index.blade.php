@extends('layouts.app')

@section('title', 'Pemasok – Admin Crystal')

@section('content')
<section class="wrap section">
  <div class="toolbar">
    <h1>Pemasok</h1>
    <a class="btn solid" href="{{ route('admin.suppliers.create') }}">Tambah pemasok</a>
  </div>

  @if (session('status')) <p class="flash" role="status">{{ session('status') }}</p> @endif

  <form class="search" method="GET" action="{{ route('admin.suppliers.index') }}">
    <input type="search" name="search" value="{{ $search }}" placeholder="Cari pemasok" aria-label="Cari pemasok">
    <button class="btn" type="submit">Cari</button>
  </form>

  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Pemasok</th><th>Narahubung</th><th>Produk</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse ($suppliers as $supplier)
          <tr>
            <td>{{ $supplier->name }}</td>
            <td>{{ $supplier->contact_person ?: '-' }}<br><span class="muted">{{ $supplier->phone }}</span></td>
            <td>{{ $supplier->products->pluck('name')->join(', ') ?: '-' }}</td>
            <td>
              <div class="acts">
                <a class="btn wa" href="{{ $supplier->whatsappUrl() }}" target="_blank" rel="noopener">WhatsApp</a>
                <a class="btn" href="{{ route('admin.suppliers.edit', $supplier) }}">Ubah</a>
                <form method="POST" action="{{ route('admin.suppliers.destroy', $supplier) }}" onsubmit="return confirm('Hapus pemasok ini?')">
                  @csrf @method('DELETE')
                  <button class="btn danger" type="submit">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="4">Belum ada pemasok.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="pager">{{ $suppliers->links() }}</div>
</section>
@endsection
