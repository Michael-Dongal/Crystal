@extends('layouts.admin')

@section('title', 'Wawancara – Admin Crystal')

@section('content')
  <h1>{{ $interview->exists ? 'Ubah jadwal' : 'Jadwalkan wawancara' }}</h1>

  <form class="form" method="POST" action="{{ $interview->exists ? route('admin.interviews.update', $interview) : route('admin.interviews.store') }}">
    @csrf
    @if ($interview->exists) @method('PUT') @endif
    @include('admin._errors')

    <label for="application_id">Nama pelamar</label>
    <select id="application_id" name="application_id" required>
      <option value="">Pilih pelamar</option>
      @foreach ($applications as $application)
        <option value="{{ $application->application_id }}" @selected(old('application_id', $interview->application_id) == $application->application_id)>{{ $application->applicant->full_name }} ({{ $application->vacancy->position->title }})</option>
      @endforeach
    </select>

    <label for="scheduled_at">Tanggal dan jam</label>
    <input id="scheduled_at" type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $interview->scheduled_at?->format('Y-m-d\TH:i')) }}" required>

    <div class="actions">
      <button class="btn solid" type="submit">Simpan</button>
      <a href="{{ route('admin.interviews.index') }}">Batal</a>
    </div>
  </form>
@endsection
