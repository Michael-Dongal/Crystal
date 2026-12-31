@extends('layouts.admin')

@section('title', $label . ' – Admin Crystal')

@section('content')
  <div class="toolbar">
    <h1>{{ $label }}</h1>
    <a class="btn solid" href="{{ route('admin.' . $route . '.create') }}">Tambah {{ strtolower($label) }}</a>
  </div>

  @if (session('status')) <p class="flash" role="status">{{ session('status') }}</p> @endif
  @if (session('error')) <p class="err" role="alert">{{ session('error') }}</p> @endif

  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr>@foreach (array_keys($columns) as $heading) <th>{{ $heading }}</th> @endforeach <th>Aksi</th></tr></thead>
      <tbody>
        @forelse ($items as $item)
          <tr>
            @foreach ($columns as $value) <td>{{ $value($item) }}</td> @endforeach
            <td>
              <div class="acts">
                <a class="btn" href="{{ route('admin.' . $route . '.edit', $item->getKey()) }}">Ubah</a>
                <form method="POST" action="{{ route('admin.' . $route . '.destroy', $item->getKey()) }}" onsubmit="return confirm('Hapus data ini?')">
                  @csrf @method('DELETE')
                  <button class="btn danger" type="submit">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="{{ count($columns) + 1 }}">Belum ada data.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="pager">{{ $items->links() }}</div>
@endsection
