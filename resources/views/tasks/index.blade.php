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
            <li>{{ $task->title }}</li>
        @empty
            <li>Tiada tugasan lagi.</li>
        @endforelse
    </ul>
</body>
</html>