@extends('layouts.app')

@section('title', 'Karier – Crystal')
@section('view', 'karier')

@section('content')
<section class="wrap section careers">
  <div>
    <h1>Bergabung bersama kami</h1>
    <p class="muted">Lihat lowongan yang tersedia. Melamar tanpa perlu akun.</p>

    @forelse ($vacancies as $vacancy)
      <article class="panel vacancy">
        <h3>{{ $vacancy->position->title }}</h3>
        <p>{{ $vacancy->description }}</p>
        @if ($vacancy->closing_date)
          <p>Ditutup {{ $vacancy->closing_date->format('d/m/Y') }}</p>
        @endif
      </article>
    @empty
      <p>Belum ada lowongan saat ini.</p>
    @endforelse
  </div>

  <div>
    @if (session('status')) <p class="flash" role="status">{{ session('status') }}</p> @endif

    @if ($vacancies->isNotEmpty())
      <h2>Formulir lamaran</h2>
      <form class="form" method="POST" action="{{ route('careers.apply') }}" enctype="multipart/form-data">
        @csrf
        @if ($errors->any())
          <div class="err" role="alert">@foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach</div>
        @endif

        <label for="vacancy_id">Posisi yang dilamar</label>
        <select id="vacancy_id" name="vacancy_id" required>
          <option value="">Pilih posisi</option>
          @foreach ($vacancies as $vacancy)
            <option value="{{ $vacancy->vacancy_id }}" @selected(old('vacancy_id') == $vacancy->vacancy_id)>{{ $vacancy->position->title }}</option>
          @endforeach
        </select>

        <label for="full_name">Nama lengkap</label>
        <input id="full_name" type="text" name="full_name" value="{{ old('full_name') }}" maxlength="150" required>

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="150" required>

        <label for="phone">Nomor WhatsApp</label>
        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="08..." required>

        <label for="resume">CV (PDF, maksimal 2 MB)</label>
        <input id="resume" type="file" name="resume" accept="application/pdf,.pdf" required>
        <p class="muted">Data dan CV Anda hanya digunakan untuk proses rekrutmen.</p>

        <div class="actions"><button class="btn solid" type="submit">Kirim lamaran</button></div>
      </form>
    @endif
  </div>
</section>
@endsection
