<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Senarai Tugasan</title>
    <style>
        :root { --bg:#f4f6fb; --card:#fff; --text:#1f2a44; --muted:#6b7488; --primary:#0e9aa7; --danger:#d64545; --border:#e3e7ef; }
        * { box-sizing: border-box; }
        body { margin:0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background:var(--bg); color:var(--text); }
        a { color:var(--primary); }
        .topbar { background:#1f2a44; color:#fff; padding:14px 20px; display:flex; justify-content:space-between; align-items:center; }
        .brand { color:#fff; text-decoration:none; font-weight:700; font-size:18px; }
        .nav { display:flex; gap:12px; align-items:center; font-size:14px; }
        .nav form { margin:0; }
        .container { max-width:720px; margin:24px auto; padding:0 16px; }
        .card { background:var(--card); border:1px solid var(--border); border-radius:12px; padding:20px; margin-bottom:16px; }
        .narrow { max-width:420px; margin:40px auto; }
        h1, h2 { margin-top:0; }
        label { display:block; font-size:13px; font-weight:600; margin:12px 0 4px; }
        .check { display:flex; align-items:center; gap:6px; font-weight:400; }
        input[type=text], input[type=email], input[type=password], input[type=date], select {
            width:100%; padding:10px 12px; border:1px solid var(--border); border-radius:8px;
            font-size:15px; background:#fff; color:var(--text);
        }
        .form-row { display:flex; gap:8px; flex-wrap:wrap; }
        .form-row > * { flex:1 1 140px; }
        .form-row .grow { flex:3 1 220px; }
        .form-row .btn { flex:0 0 auto; }
        .btn { display:inline-block; padding:9px 14px; border:0; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer; text-decoration:none; background:var(--border); color:var(--text); }
        .btn-primary { background:var(--primary); color:#fff; }
        .btn-danger { background:#fbe3e3; color:var(--danger); }
        .btn-ghost { background:transparent; color:#fff; border:1px solid rgba(255,255,255,.4); }
        .btn-sm { padding:5px 10px; font-size:13px; }
        .task { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:12px 0; border-bottom:1px solid var(--border); }
        .task:last-child { border-bottom:0; }
        .task-title { font-weight:600; }
        .task-done .task-title { text-decoration:line-through; color:var(--muted); }
        .task-actions { display:flex; gap:6px; align-items:center; flex-wrap:wrap; }
        .task-actions form { margin:0; }
        .muted { color:var(--muted); font-size:14px; }
        .error { color:var(--danger); font-size:13px; margin:4px 0 0; }
        .badge { display:inline-block; padding:2px 8px; border-radius:999px; font-size:12px; font-weight:600; background:#ddf3f5; color:#0b7c87; margin-right:6px; }
        .due { font-size:12px; color:var(--muted); }
        .overdue { color:var(--danger); font-weight:700; }
        .filters { display:flex; gap:6px; flex-wrap:wrap; margin-bottom:12px; }
        .filters a { padding:4px 12px; border-radius:999px; font-size:13px; text-decoration:none; background:var(--border); color:var(--text); }
        .filters a.active { background:var(--primary); color:#fff; }
    </style>
</head>
<body>
    <header class="topbar">
        <a href="{{ url('/') }}" class="brand">Senarai Tugasan</a>
        @auth
    <div class="nav">
        <span>{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-ghost">Log keluar</button>
        </form>
    </div>
@endauth
    </header>

    <main class="container">
        @yield('content')
    </main>
</body>
</html>