@extends('layouts.app')

@section('content')
<div class="card narrow">
    <h2>Log masuk</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>Emel</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Kata laluan</label>
        <input type="password" name="password" required>

        <label class="check"><input type="checkbox" name="remember"> Ingat saya</label>

        <p><button type="submit" class="btn btn-primary">Log masuk</button></p>
    </form>

    <p class="muted">Belum ada akaun? <a href="{{ route('register') }}">Daftar</a></p>
</div>
@endsection