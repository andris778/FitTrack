<!DOCTYPE html>
<html lang="lv">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Treniņi') · FitTrack</title>
<style>
:root{--navy:#14233c;--ink:#1c2433;--muted:#5f6b7c;--line:#dfe4ec;--bg:#f4f6fa;--card:#fff;--teal:#12806f;--teal-d:#0d6154;--warn:#b4472f;--warn-bg:#fbeeea}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.5 "Segoe UI",system-ui,-apple-system,Roboto,sans-serif}
header{background:var(--navy);color:#fff}
.bar{max-width:880px;margin:0 auto;padding:14px 20px;display:flex;flex-wrap:wrap;align-items:center;gap:8px 28px}
.brand{font-size:1.25rem;font-weight:700;color:#fff;text-decoration:none;letter-spacing:-.01em}
nav{display:flex;gap:4px;flex-wrap:wrap}
nav a{color:#c9d3e3;text-decoration:none;padding:6px 12px;border-radius:8px}
nav a:hover{background:#22365a;color:#fff}
nav a.on{background:#22365a;color:#fff}
main{max-width:880px;margin:0 auto;padding:24px 20px 64px}
h1{font-size:1.9rem;line-height:1.15;margin:0 0 18px;letter-spacing:-.02em}
h2{font-size:1.15rem;margin:0 0 12px}
.panel{background:var(--card);border:1px solid var(--line);border-radius:12px;padding:18px;margin-bottom:20px}
.row{display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end}
.grow{flex:1 1 220px}
label{display:flex;flex-direction:column;gap:4px;font-size:.9rem;color:var(--muted)}
input[type=text],input[type=date],input[type=number],input[type=file],select,textarea{font:inherit;color:var(--ink);padding:9px 11px;border:1px solid #c5ccd8;border-radius:8px;background:#fff;min-width:0}
input:focus,select:focus,textarea:focus,button:focus-visible,a:focus-visible{outline:3px solid #7cd0c0;outline-offset:1px}
.btn{font:inherit;font-weight:600;background:var(--teal);color:#fff;border:0;border-radius:8px;padding:10px 18px;cursor:pointer}
.btn:hover{background:var(--teal-d)}
.btn.ghost{background:#fff;color:var(--ink);border:1px solid #c5ccd8}
.btn.ghost:hover{background:#eef1f6}
.link-danger{font:inherit;background:none;border:0;color:var(--warn);cursor:pointer;padding:4px 6px;border-radius:6px}
.link-danger:hover{background:var(--warn-bg)}
table{width:100%;border-collapse:collapse}
th,td{text-align:left;padding:10px 8px;border-bottom:1px solid var(--line)}
th{font-size:.85rem;color:var(--muted);font-weight:600}
td.num,th.num{text-align:right;font-variant-numeric:tabular-nums}
tr:last-child td{border-bottom:0}
a{color:var(--teal-d)}
.muted{color:var(--muted)}
.flash{background:#e4f5f1;border:1px solid #9fd8cc;color:#0d4f44;padding:10px 14px;border-radius:8px;margin-bottom:16px}
.err{background:var(--warn-bg);border:1px solid #efc3b8;color:#7d2d1a;padding:10px 14px;border-radius:8px;margin-bottom:16px}
.field-err{color:var(--warn);font-size:.85rem}
.tag{display:inline-block;font-size:.78rem;background:#fff3d6;color:#7a5600;border-radius:999px;padding:1px 9px;margin-left:6px}
.check{flex-direction:row;align-items:center;gap:8px;color:var(--ink);padding-bottom:10px}
.records{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:10px}
.records div{border-left:4px solid var(--teal);padding:4px 12px}
.records strong{display:block;font-size:1.4rem;font-variant-numeric:tabular-nums}
.set-form{position:sticky;top:0;z-index:2}
.scroll{overflow-x:auto}
@media (max-width:560px){h1{font-size:1.5rem}}
@media (prefers-reduced-motion:no-preference){.btn{transition:background .15s}}
</style>
</head>
<body>
<header>
  <div class="bar">
    <a class="brand" href="{{ route('workouts.index') }}">FitTrack</a>
    <nav>
      <a href="{{ route('workouts.index') }}" class="{{ request()->routeIs('workouts.*') ? 'on' : '' }}">Treniņi</a>
      <a href="{{ route('exercises.index') }}" class="{{ request()->routeIs('exercises.*') ? 'on' : '' }}">Vingrinājumi</a>
      <a href="{{ route('backup.index') }}" class="{{ request()->routeIs('backup.*') ? 'on' : '' }}">Rezerves kopija</a>
    </nav>
  </div>
</header>
<main>
  @if (session('ok'))<div class="flash" role="status">{{ session('ok') }}</div>@endif
  @if ($errors->has('delete'))<div class="err" role="alert">{{ $errors->first('delete') }}</div>@endif
  @yield('content')
</main>
</body>
</html>
