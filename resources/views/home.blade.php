@extends('layouts.app')

@section('title', 'Crystal – Beranda')
@section('view', 'beranda')

@section('content')
@php
  // Sample data. Later this comes from the database.
  $products = [
        ['Wadah thinwall', '3 ukuran', 'Tersedia', 'ok'],
        ['Gelas kertas', '2 ukuran', 'Stok menipis', 'low'],
        ['Baki makanan', '4 ukuran', 'Tersedia', 'ok'],
        ['Kantong plastik', '3 ukuran', 'Stok habis', 'out'],
      ];
@endphp
<section class="wrap hero">
  <div>
    <h1>Kemasan dan kebutuhan harian, sesuai ukuran yang Anda perlukan</h1>
    <p class="lead">Lihat produk kami dan cek ketersediaannya. Belanja langsung di toko, atau tanyakan lewat WhatsApp.</p>
    <div class="actions">
      <a class="btn solid" href="#produk">Lihat produk</a>
      <a class="btn wa" data-wa href="#">Tanya via WhatsApp</a>
    </div>
  </div>
  <div class="box logo-l">LOGO</div>
</section>

<section class="band" id="produk">
  <div class="wrap">
    <h2>Produk unggulan</h2>
    <div class="grid">
      @foreach ($products as [$name, $sizes, $stock, $class])
        <article class="card">
          <div class="box photo">FOTO PRODUK</div>
          <h3>{{ $name }}</h3>
          <p>{{ $sizes }}</p>
          <span class="badge {{ $class }}">{{ $stock }}</span>
        </article>
      @endforeach
    </div>
  </div>
</section>

<section class="wrap split">
  <div class="panel" id="pemasok">
    <h2>Jadi pemasok kami</h2>
    <p>Beri tahu kami produk yang Anda pasok, minimum pemesanan, dan area pengiriman Anda.</p>
    <a class="btn wa" data-wa="Halo Crystal, saya ingin menjadi pemasok." href="#">Hubungi via WhatsApp</a>
  </div>
  <div class="panel" id="karier">
    <h2>Bergabung bersama kami</h2>
    <p>Halaman lowongan sedang disiapkan. Untuk sementara, tanyakan lowongan lewat WhatsApp.</p>
    <a class="btn line" data-wa="Halo Crystal, apakah ada lowongan?" href="#">Tanya lowongan</a>
  </div>
</section>
@endsection
