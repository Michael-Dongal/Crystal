<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Crystal')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
<style>{!! file_get_contents(resource_path('css/app.css')) !!}</style>
</head>
<body data-view="@yield('view')">
<div class="page">
  <header>
    <div class="wrap bar">
      <a class="brand" href="{{ route('home') }}">
        <span class="box logo-s">LOGO</span>
        <span class="name">Crystal</span>
      </a>
      <nav aria-label="Menu utama">
        @auth
          <a href="{{ route('home') }}">Lihat situs</a>
          <a href="{{ route('admin.products.index') }}">Produk</a>
          <a href="{{ route('admin.suppliers.index') }}" class="{{ request()->routeIs('admin.suppliers.*') ? 'on' : '' }}">Pemasok</a>
          <a href="{{ route('admin.employees.index') }}" class="{{ request()->routeIs('admin.employees.*') ? 'on' : '' }}">Karyawan</a>
          <a href="{{ route('admin.applications.index') }}" class="{{ request()->routeIs('admin.applications.*') ? 'on' : '' }}">Lamaran</a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="navbtn" type="submit">Keluar</button>
          </form>
        @else
          <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}">Beranda</a>
          <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'on' : '' }}">Produk</a>
          <a href="{{ route('home') }}#pemasok">Pemasok</a>
          <a href="{{ route('careers') }}" class="{{ request()->routeIs('careers') ? 'on' : '' }}">Karier</a>
        @endauth
      </nav>
    </div>
  </header>

  <main>
    @yield('content')
  </main>

  <footer>
    <div class="wrap foot">
      <span class="name">Crystal</span>
      <span>[Alamat toko] · [Jam buka] · [Nomor WhatsApp]</span>
      @guest <a href="{{ route('login') }}">Masuk admin</a> @endguest
    </div>
  </footer>
</div>

<div class="modal" id="confirm" role="dialog" aria-modal="true" aria-labelledby="c-title">
  <div class="sheet">
    <h3 id="c-title">Buka WhatsApp?</h3>
    <p>Anda akan meninggalkan halaman ini untuk mengobrol dengan Crystal di WhatsApp. Lanjutkan?</p>
    <a class="btn wa" id="c-go" href="#" target="_blank" rel="noopener">Lanjut ke WhatsApp</a>
    <button class="btn line" id="c-cancel" type="button">Tetap di halaman ini</button>
  </div>
</div>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
