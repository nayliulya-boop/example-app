@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Senarai Tugasan</h1>

    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <div class="form-row">
            <input type="text" name="title" placeholder="Tugasan baru..." value="{{ old('title') }}" class="grow">
            <select name="category">
                <option value="">Tiada kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <input type="date" name="due_date" value="{{ old('due_date') }}">
            <button type="submit" class="btn btn-primary">Tambah</button>
        </div>
    </form>
    @foreach (['title', 'category', 'due_date'] as $field)
        @error($field)
            <p class="error">{{ $message }}</p>
        @enderror
    @endforeach
</div>

<div class="card">
    <div class="filters">
        <a href="{{ route('tasks.index') }}" class="{{ $current ? '' : 'active' }}">Semua</a>
        @foreach ($categories as $cat)
            <a href="{{ route('tasks.index', ['category' => $cat]) }}"
               class="{{ $current === $cat ? 'active' : '' }}">{{ $cat }}</a>
        @endforeach
    </div>

    @forelse ($tasks as $task)
        <div class="task {{ $task->is_done ? 'task-done' : '' }}">
            <div>
                <div class="task-title">{{ $task->title }}</div>
                <div>
                    @if ($task->category)
                        <span class="badge">{{ $task->category }}</span>
                    @endif
                    @if ($task->due_date)
                        <span class="due {{ ! $task->is_done && $task->due_date->lt(today()) ? 'overdue' : '' }}">
                            Akhir: {{ $task->due_date->format('d/m/Y') }}
                            @if (! $task->is_done && $task->due_date->lt(today()))
                                (lewat)
                            @endif
                        </span>
                    @endif
                </div>
            </div>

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