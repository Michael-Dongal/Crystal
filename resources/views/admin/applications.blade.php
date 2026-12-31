@extends('layouts.admin')

@section('title', 'Lamaran – Admin Crystal')

@section('content')
  <h1>Lamaran</h1>

  @if (session('status')) <p class="flash" role="status">{{ session('status') }}</p> @endif

  <form class="search" method="GET" action="{{ route('admin.applications.index') }}">
    <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama pelamar" aria-label="Cari nama pelamar">
    <button class="btn" type="submit">Cari</button>
  </form>

  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Pelamar</th><th>Posisi</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse ($applications as $application)
          <tr>
            <td>{{ $application->applicant->full_name }}<br><span class="muted">{{ $application->applicant->email }} · {{ $application->applicant->phone }}</span></td>
            <td>{{ $application->vacancy->position->title }}</td>
            <td>{{ $application->applied_date->format('d/m/Y') }}</td>
            <td>
              <form class="acts" method="POST" action="{{ route('admin.applications.update', $application) }}">
                @csrf @method('PUT')
                <select name="status" aria-label="Status">
                  @foreach (\App\Models\Application::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected($application->status === $value)>{{ $label }}</option>
                  @endforeach
                </select>
                <button class="btn" type="submit">Simpan</button>
              </form>
            </td>
            <td>
              <div class="acts">
                <a class="btn" href="{{ route('admin.applications.cv', $application) }}">Unduh CV</a>
                @if (in_array($application->status, ['new', 'reviewed', 'interview']))
                  <a class="btn" href="{{ route('admin.interviews.create', ['application' => $application->application_id]) }}">Jadwalkan</a>
                @elseif ($application->status === 'accepted' && ! $application->employee)
                  <a class="btn solid" href="{{ route('admin.employees.create', ['application' => $application->application_id]) }}">Jadikan karyawan</a>
                @endif
                <form method="POST" action="{{ route('admin.applications.destroy', $application) }}" onsubmit="return confirm('Hapus lamaran ini?')">
                  @csrf @method('DELETE')
                  <button class="btn danger" type="submit">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5">Belum ada lamaran.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="pager">{{ $applications->links() }}</div>
@endsection
