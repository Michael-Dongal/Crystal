@extends('layouts.app')

@section('title', 'Karyawan – Admin Crystal')

@section('content')
<section class="wrap section">
  <div class="toolbar">
    <h1>Karyawan</h1>
    <a class="btn solid" href="{{ route('admin.employees.create') }}">Tambah karyawan</a>
  </div>

  @if (session('status')) <p class="flash" role="status">{{ session('status') }}</p> @endif

  <form class="search" method="GET" action="{{ route('admin.employees.index') }}">
    <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama karyawan" aria-label="Cari nama karyawan">
    <button class="btn" type="submit">Cari</button>
  </form>

  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Foto</th><th>Nama</th><th>Posisi</th><th>Tanggal masuk</th><th>Gaji</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse ($employees as $employee)
          <tr>
            <td>
              @if ($employee->photo_url)
                <img class="thumb" src="{{ asset('storage/' . $employee->photo_url) }}" alt="Foto {{ $employee->full_name }}">
              @else
                <div class="box thumb">FOTO</div>
              @endif
            </td>
            <td>{{ $employee->full_name }}<br><span class="muted">{{ $employee->phone }}</span></td>
            <td>{{ $employee->position->title }}</td>
            <td>{{ $employee->hire_date->format('d/m/Y') }}</td>
            <td>Rp {{ number_format((float) $employee->salary, 0, ',', '.') }}</td>
            <td>{{ \App\Models\Employee::STATUSES[$employee->status] ?? $employee->status }}</td>
            <td>
              <div class="acts">
                <a class="btn" href="{{ route('admin.employees.edit', $employee) }}">Ubah</a>
                <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}" onsubmit="return confirm('Hapus karyawan ini?')">
                  @csrf @method('DELETE')
                  <button class="btn danger" type="submit">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7">Belum ada karyawan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="pager">{{ $employees->links() }}</div>
</section>
@endsection
