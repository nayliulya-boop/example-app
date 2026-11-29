@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Edit Tugasan</h1>

    <form method="POST" action="{{ route('tasks.update', $task) }}">
        @csrf
        @method('PUT')
        <input type="text" name="title" value="{{ old('title', $task->title) }}">
        @error('title')
            <p class="error">{{ $message }}</p>
        @enderror

        <p>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('tasks.index') }}" class="btn">Batal</a>
        </p>
    </form>
</div>
@endsection