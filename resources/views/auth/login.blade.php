@extends('layouts.app')

@section('title', 'Masuk admin – Crystal')

@section('content')
<section class="wrap section">
  <h1>Masuk admin</h1>
  <form class="form" method="POST" action="{{ route('login') }}">
    @csrf
    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
    @error('email') <p class="err">{{ $message }}</p> @enderror

    <label for="password">Kata sandi</label>
    <input id="password" type="password" name="password" required>

    <div class="actions"><button class="btn solid" type="submit">Masuk</button></div>
  </form>
</section>
@endsection
