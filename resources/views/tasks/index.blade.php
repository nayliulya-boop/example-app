@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Senarai Tugasan</h1>

    <form method="POST" action="{{ route('tasks.store') }}" class="form-row">
        @csrf
        <input type="text" name="title" placeholder="Tugasan baru..." value="{{ old('title') }}" class="grow">
        <button type="submit" class="btn btn-primary">Tambah</button>
    </form>
    @error('title')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="card">
    @forelse ($tasks as $task)
        <div class="task {{ $task->is_done ? 'task-done' : '' }}">
            <span class="task-title">{{ $task->title }}</span>

            <div class="task-actions">
                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm">{{ $task->is_done ? 'Batal siap' : 'Tanda siap' }}</button>
                </form>

                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm">Edit</a>

                <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                      onsubmit="return confirm('Padam tugasan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Padam</button>
                </form>
            </div>
        </div>
    @empty
        <p class="muted">Tiada tugasan lagi.</p>
    @endforelse
</div>
@endsection