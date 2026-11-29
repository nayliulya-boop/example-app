@extends('layouts.app')

@section('content')
<div class="card narrow">
    <h2>Daftar akaun</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label>Nama</label>
        <input type="text" name="name" value="{{ old('name') }}" required autofocus>
        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Emel</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Kata laluan (minimum 8 aksara)</label>
        <input type="password" name="password" required>
        @error('password')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Sahkan kata laluan</label>
        <input type="password" name="password_confirmation" required>

        <p><button type="submit" class="btn btn-primary">Daftar</button></p>
    </form>

    <p class="muted">Sudah ada akaun? <a href="{{ route('login') }}">Log masuk</a></p>
</div>
@endsection