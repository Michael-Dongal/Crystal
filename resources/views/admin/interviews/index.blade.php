@extends('layouts.admin')

@section('title', 'Wawancara – Admin Crystal')

@section('content')
  <div class="toolbar">
    <h1>Wawancara</h1>
    <a class="btn solid" href="{{ route('admin.interviews.create') }}">Jadwalkan wawancara</a>
  </div>

  @if (session('status')) <p class="flash" role="status">{{ session('status') }}</p> @endif

  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Nama</th><th>Tanggal</th><th>Jam</th><th>Hasil</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse ($interviews as $interview)
          <tr>
            <td>{{ $interview->application->applicant->full_name }}<br><span class="muted">{{ $interview->application->vacancy->position->title }}</span></td>
            <td>{{ $interview->scheduled_at->format('d/m/Y') }}</td>
            <td>{{ $interview->scheduled_at->format('H:i') }}</td>
            <td>
              <form class="acts" method="POST" action="{{ route('admin.interviews.result', $interview) }}">
                @csrf @method('PUT')
                <select name="is_passed" aria-label="Hasil">
                  <option value="" @selected($interview->is_passed === null)>Belum ada</option>
                  <option value="1" @selected($interview->is_passed === true)>Lulus</option>
                  <option value="0" @selected($interview->is_passed === false)>Tidak lulus</option>
                </select>
                <button class="btn" type="submit">Simpan</button>
              </form>
            </td>
            <td>
              <div class="acts">
                <a class="btn" href="{{ route('admin.interviews.edit', $interview) }}">Ubah</a>
                <form method="POST" action="{{ route('admin.interviews.destroy', $interview) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                  @csrf @method('DELETE')
                  <button class="btn danger" type="submit">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5">Belum ada jadwal wawancara.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="pager">{{ $interviews->links() }}</div>
@endsection
