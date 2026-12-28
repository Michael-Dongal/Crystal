@extends('layouts.app')

@section('title', 'Pemasok – Admin Crystal')

@section('content')
<section class="wrap section">
  <h1>{{ $supplier->exists ? 'Ubah pemasok' : 'Tambah pemasok' }}</h1>

  <form class="form" method="POST" action="{{ $supplier->exists ? route('admin.suppliers.update', $supplier) : route('admin.suppliers.store') }}">
    @csrf
    @if ($supplier->exists) @method('PUT') @endif

    @if ($errors->any())
      <div class="err">@foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach</div>
    @endif

    <label for="name">Nama pemasok</label>
    <input id="name" type="text" name="name" value="{{ old('name', $supplier->name) }}" required>

    <label for="contact_person">Narahubung</label>
    <input id="contact_person" type="text" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}">

    <label for="phone">Nomor WhatsApp</label>
    <input id="phone" type="tel" name="phone" value="{{ old('phone', $supplier->phone) }}" placeholder="08..." required>

    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email', $supplier->email) }}">

    <label for="address">Alamat</label>
    <textarea id="address" name="address" rows="3">{{ old('address', $supplier->address) }}</textarea>

    <fieldset>
      <legend>Produk yang dipasok</legend>
      @php $selected = old('_token') ? old('products', []) : $supplier->products->pluck('id')->all(); @endphp
      @foreach ($products as $product)
        <label class="check">
          <input type="checkbox" name="products[]" value="{{ $product->id }}" @checked(in_array($product->id, $selected))>
          {{ $product->name }}
        </label>
      @endforeach
    </fieldset>

    <div class="actions">
      <button class="btn solid" type="submit">Simpan</button>
      <a href="{{ route('admin.suppliers.index') }}">Batal</a>
    </div>
  </form>
</section>
@endsection
