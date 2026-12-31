@extends('layouts.admin')

@section('title', 'Karyawan – Admin Crystal')

@section('content')
  <h1>{{ $employee->exists ? 'Ubah karyawan' : 'Tambah karyawan' }}</h1>

  <form class="form" method="POST" enctype="multipart/form-data" action="{{ $employee->exists ? route('admin.employees.update', $employee) : route('admin.employees.store') }}">
    @csrf
    @if ($employee->exists) @method('PUT') @endif

    @if ($errors->any())
      <div class="err">@foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach</div>
    @endif

    <label for="application_id">Dari lamaran (opsional)</label>
    <select id="application_id" name="application_id">
      <option value="">Tidak ada</option>
      @foreach ($applications as $application)
        <option value="{{ $application->application_id }}" @selected(old('application_id', $employee->application_id) == $application->application_id)>{{ $application->applicant->full_name }}</option>
      @endforeach
    </select>

    <label for="full_name">Nama lengkap</label>
    <input id="full_name" type="text" name="full_name" value="{{ old('full_name', $employee->full_name) }}" required>

    <label for="position_id">Posisi</label>
    <select id="position_id" name="position_id" required>
      <option value="">Pilih posisi</option>
      @foreach ($positions as $position)
        <option value="{{ $position->position_id }}" @selected(old('position_id', $employee->position_id) == $position->position_id)>{{ $position->title }}</option>
      @endforeach
    </select>

    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email', $employee->email) }}">

    <label for="phone">Telepon</label>
    <input id="phone" type="tel" name="phone" value="{{ old('phone', $employee->phone) }}">

    <label for="hire_date">Tanggal masuk</label>
    <input id="hire_date" type="date" name="hire_date" value="{{ old('hire_date', $employee->hire_date?->format('Y-m-d')) }}" required>

    <label for="salary">Gaji (Rp)</label>
    <input id="salary" type="number" name="salary" min="0" step="any" value="{{ old('salary', $employee->salary) }}" required>

    <label for="status">Status</label>
    <select id="status" name="status">
      @foreach (\App\Models\Employee::STATUSES as $value => $label)
        <option value="{{ $value }}" @selected(old('status', $employee->status) === $value)>{{ $label }}</option>
      @endforeach
    </select>

    <label for="photo">Foto (maksimal 2 MB)</label>
    @if ($employee->photo_url)
      <img class="thumb" src="{{ asset('storage/' . $employee->photo_url) }}" alt="Foto saat ini">
    @endif
    <input id="photo" type="file" name="photo" accept="image/*">

    <div class="actions">
      <button class="btn solid" type="submit">Simpan</button>
      <a href="{{ route('admin.employees.index') }}">Batal</a>
    </div>
  </form>
@endsection
