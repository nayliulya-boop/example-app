<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Edit Tugasan</title>
</head>
<body>
    <h1>Edit Tugasan</h1>

    <form method="POST" action="{{ route('tasks.update', $task) }}">
        @csrf
        @method('PUT')
        <input type="text" name="title" value="{{ old('title', $task->title) }}">
        <button type="submit">Simpan</button>
        <a href="{{ route('tasks.index') }}">Batal</a>
    </form>

    @error('title')
        <p style="color:red">{{ $message }}</p>
    @enderror
</body>
</html>