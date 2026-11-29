@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Edit Tugasan</h1>

    <form method="POST" action="{{ route('tasks.update', $task) }}">
        @csrf
        @method('PUT')

        <label>Tajuk</label>
        <input type="text" name="title" value="{{ old('title', $task->title) }}">
        @error('title')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Kategori</label>
        <select name="category">
            <option value="">Tiada kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected(old('category', $task->category) === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Tarikh akhir</label>
        <input type="date" name="due_date" value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}">
        @error('due_date')
            <p class="error">{{ $message }}</p>
        @enderror

        <p>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('tasks.index') }}" class="btn">Batal</a>
        </p>
    </form>
</div>
@endsection