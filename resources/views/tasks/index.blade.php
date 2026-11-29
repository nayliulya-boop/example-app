<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Senarai Tugasan</title>
</head>
<body>
    <h1>Senarai Tugasan</h1>

    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <input type="text" name="title" placeholder="Tugasan baru..." value="{{ old('title') }}">
        <button type="submit">Tambah</button>
    </form>

    @error('title')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <ul>
        @forelse ($tasks as $task)
            <li>
                <span style="{{ $task->is_done ? 'text-decoration: line-through; color: gray;' : '' }}">
                    {{ $task->title }}
                </span>

                <form method="POST" action="{{ route('tasks.toggle', $task) }}" style="display:inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit">{{ $task->is_done ? 'Batal siap' : 'Tanda siap' }}</button>
                </form>

                <a href="{{ route('tasks.edit', $task) }}">Edit</a>

                <form method="POST" action="{{ route('tasks.destroy', $task) }}" style="display:inline"
                      onsubmit="return confirm('Padam tugasan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Padam</button>
                </form>
            </li>
        @empty
            <li>Tiada tugasan lagi.</li>
        @endforelse
    </ul>
</body>
</html>