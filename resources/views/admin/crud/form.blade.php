@extends('layouts.admin')

@section('title', $label . ' – Admin Crystal')

@section('content')
  <h1>{{ $item->exists ? 'Ubah' : 'Tambah' }} {{ strtolower($label) }}</h1>

  <form class="form" method="POST" action="{{ $item->exists ? route('admin.' . $route . '.update', $item->getKey()) : route('admin.' . $route . '.store') }}">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    @include('admin._errors')

    @foreach ($fields as $name => $field)
      @php
        $value = old($name, $item->$name);
        if ($value instanceof \DateTimeInterface) { $value = $value->format('Y-m-d'); }
        $required = str_starts_with($field['rules'], 'required');
      @endphp
      <label for="{{ $name }}">{{ $field['label'] }}</label>
      @if ($field['type'] === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="4" @required($required)>{{ $value }}</textarea>
      @elseif ($field['type'] === 'select')
        <select id="{{ $name }}" name="{{ $name }}" @required($required)>
          @foreach ($field['options'] as $key => $text)
            <option value="{{ $key }}" @selected((string) $value === (string) $key)>{{ $text }}</option>
          @endforeach
        </select>
      @else
        <input id="{{ $name }}" type="{{ $field['type'] }}" name="{{ $name }}" value="{{ $value }}" @if ($field['type'] === 'number') min="0" step="any" @endif @required($required)>
      @endif
    @endforeach

    <div class="actions">
      <button class="btn solid" type="submit">Simpan</button>
      <a href="{{ route('admin.' . $route . '.index') }}">Batal</a>
    </div>
  </form>
@endsection
