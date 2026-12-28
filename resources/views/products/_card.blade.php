@php
  [$label, $class] = \App\Models\ProductVariant::stockStatus((int) $product->variants->sum('stock'));
  $image = $product->images->first();
@endphp
<article class="card">
  <a href="{{ route('products.show', $product) }}">
    @if ($image)
      <img class="photo-img" src="{{ asset('storage/' . $image->image_url) }}" alt="{{ $product->name }}">
    @else
      <div class="box photo">FOTO PRODUK</div>
    @endif
    <h3>{{ $product->name }}</h3>
    <p>{{ $product->variants->count() }} pilihan</p>
    <span class="badge {{ $class }}">{{ $label }}</span>
  </a>
</article>
