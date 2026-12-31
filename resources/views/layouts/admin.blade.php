<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Admin Crystal')</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
<style>{!! file_get_contents(resource_path('css/app.css')) !!}</style>
</head>
<body>
<div class="admin">
  <aside class="side">
    <span class="box logo-s">LOGO</span>
    <span class="name">Crystal</span>
    <nav aria-label="Menu admin">
      <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'on' : '' }}">Produk</a>
      <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'on' : '' }}">Kategori</a>
      <a href="{{ route('admin.sizes.index') }}" class="{{ request()->routeIs('admin.sizes.*') ? 'on' : '' }}">Ukuran</a>
      <a href="{{ route('admin.suppliers.index') }}" class="{{ request()->routeIs('admin.suppliers.*') ? 'on' : '' }}">Pemasok</a>
      <a href="{{ route('admin.employees.index') }}" class="{{ request()->routeIs('admin.employees.*') ? 'on' : '' }}">Karyawan</a>
      <a href="{{ route('admin.positions.index') }}" class="{{ request()->routeIs('admin.positions.*') ? 'on' : '' }}">Posisi</a>
      <a href="{{ route('admin.vacancies.index') }}" class="{{ request()->routeIs('admin.vacancies.*') ? 'on' : '' }}">Lowongan</a>
      <a href="{{ route('admin.applications.index') }}" class="{{ request()->routeIs('admin.applications.*') ? 'on' : '' }}">Lamaran</a>
      <a href="{{ route('admin.interviews.index') }}" class="{{ request()->routeIs('admin.interviews.*') ? 'on' : '' }}">Wawancara</a>
      @php $unread = auth()->user()->notifications()->where('is_read', false)->count(); @endphp
      <a href="{{ route('admin.notifications.index') }}" class="{{ request()->routeIs('admin.notifications.*') ? 'on' : '' }}">Notifikasi{{ $unread ? " ($unread)" : '' }}</a>
      <a href="{{ route('home') }}">Lihat situs</a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar</button>
      </form>
    </nav>
  </aside>

  <main class="content">
    @yield('content')
  </main>
</div>
<script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
