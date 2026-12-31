@extends('layouts.app')

@section('title', $product->name . ' – Crystal')
@section('view', 'detail')

@section('content')
<section class="wrap section">
  <a href="{{ route('products.index') }}">← Kembali ke produk</a>

  <div class="detail">
    <div>
      @if ($product->images->isEmpty())
        <div class="box photo">FOTO PRODUK</div>
      @else
        <img class="photo-img" src="{{ asset('storage/' . $product->images->first()->image_url) }}" alt="{{ $product->name }}">
        <div class="thumbs">
          @foreach ($product->images->skip(1) as $image)
            <img class="photo-img" src="{{ asset('storage/' . $image->image_url) }}" alt="{{ $product->name }}">
          @endforeach
        </div>
      @endif
    </div>

    <div>
      <p class="muted">{{ $product->category->name }}</p>
      <h1>{{ $product->name }}</h1>
      <p class="muted">{{ $product->description }}</p>

      @if ($product->variants->isEmpty())
        <p>Belum ada pilihan ukuran.</p>
      @else
        <p><strong>Pilih ukuran</strong></p>
        <div class="sizes">
          @foreach ($product->variants as $variant)
            @php
              [$label, $class] = \App\Models\ProductVariant::stockStatus((int) $variant->stock);
              $title = trim($variant->size->name . ' ' . $variant->variant_name . ' ' . $variant->color);
            @endphp
            <button type="button" class="size" aria-pressed="false"
              data-price="{{ $variant->priceLabel() }}"
              data-stock="{{ $label }}"
              data-class="{{ $class }}"
              data-sku="{{ $variant->sku }}"
              data-message="Halo Crystal, apakah {{ $product->name }} {{ $title }} ({{ $variant->sku }}) tersedia?"
            >{{ $title }}</button>
          @endforeach
        </div>
        <p class="price" id="v-price"></p>
        <p><span class="badge" id="v-stock"></span></p>
        <p class="muted">SKU <span id="v-sku"></span></p>
      @endif

      <a class="btn wa" id="v-wa" data-wa="Halo Crystal, saya ingin bertanya tentang {{ $product->name }}." href="#">Tanya via WhatsApp</a>
    </div>
  </div>
</section>
@endsection
