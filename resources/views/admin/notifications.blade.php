@extends('layouts.admin')

@section('title', 'Notifikasi – Admin Crystal')

@section('content')
  <div class="toolbar">
    <h1>Notifikasi</h1>
    <form method="POST" action="{{ route('admin.notifications.readAll') }}">
      @csrf @method('PUT')
      <button class="btn" type="submit">Tandai semua dibaca</button>
    </form>
  </div>

  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Waktu</th><th>Pesan</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse ($notifications as $notification)
          <tr>
            <td>{{ $notification->created_at->format('d/m/Y H:i') }}</td>
            <td>
              @if ($notification->is_read)
                {{ $notification->message }}
              @else
                <strong>{{ $notification->message }}</strong>
              @endif
            </td>
            <td>
              <div class="acts">
                @unless ($notification->is_read)
                  <form method="POST" action="{{ route('admin.notifications.read', $notification) }}">
                    @csrf @method('PUT')
                    <button class="btn" type="submit">Dibaca</button>
                  </form>
                @endunless
                <form method="POST" action="{{ route('admin.notifications.destroy', $notification) }}">
                  @csrf @method('DELETE')
                  <button class="btn danger" type="submit">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="3">Belum ada notifikasi.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="pager">{{ $notifications->links() }}</div>
@endsection
