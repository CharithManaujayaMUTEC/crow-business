<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Support') · Crow.lk</title>
    <meta name="robots" content="noindex">
    <style>
        :root { --y:#f5c518; --yd:#c99700; --k:#141414; --bg:#f6f5f0; }
        * { box-sizing: border-box; }
        body { margin:0; background:var(--bg); color:var(--k); font:16px/1.5 system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif; }
        .top { background:#fff; box-shadow:0 4px 16px rgba(0,0,0,.06); }
        .top .in { max-width:760px; margin:0 auto; padding:14px 20px; display:flex; align-items:center; gap:12px; }
        .top img { height:38px; }
        .top .tag { margin-left:auto; font-size:13px; color:#737373; }
        main { max-width:760px; margin:24px auto 60px; padding:0 20px; }
        .card { background:#fff; border-radius:20px; padding:28px; box-shadow:0 8px 28px rgba(20,20,20,.07); margin-bottom:20px; }
        h1 { margin:0 0 4px; font-size:26px; letter-spacing:-.02em; }
        h2 { margin:0 0 12px; font-size:18px; }
        .sub { color:#737373; margin:0 0 22px; }
        label { display:block; font-weight:600; font-size:14px; margin:16px 0 6px; }
        input,select,textarea { width:100%; padding:12px 14px; border:1.5px solid #e5e2d6; border-radius:12px; font:inherit; background:#fff; }
        input:focus,select:focus,textarea:focus { outline:none; border-color:var(--y); box-shadow:0 0 0 4px rgba(245,197,24,.25); }
        textarea { min-height:140px; resize:vertical; }
        .row { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
        @media (max-width:600px){ .row{grid-template-columns:1fr;} }
        button,.btn { display:inline-block; background:var(--y); color:var(--k); border:0; border-radius:999px; padding:13px 28px; font:700 16px system-ui; cursor:pointer; box-shadow:0 6px 16px rgba(245,197,24,.45); text-decoration:none; margin-top:22px; }
        button:hover { background:var(--yd); }
        .err { color:#b91c1c; font-size:13px; margin-top:4px; }
        .ok { background:#ecfdf3; border:1px solid #a7f3d0; color:#065f46; padding:14px 18px; border-radius:14px; margin-bottom:20px; }
        .badge { display:inline-block; padding:3px 12px; border-radius:999px; font-size:12px; font-weight:700; background:#fff6cc; border:1px solid var(--y); }
        .msg { border-radius:14px; padding:14px 16px; margin:10px 0; background:#faf9f4; }
        .msg.staff { background:#fff6cc; }
        .msg small { color:#737373; display:block; margin-bottom:4px; }
        .hp { position:absolute; left:-9999px; }
        .meta { color:#737373; font-size:14px; }
        footer { text-align:center; color:#a3a3a3; font-size:13px; padding-bottom:30px; }
    </style>
</head>
<body>
<div class="top"><div class="in">
    <img src="{{ asset('images/crow-logo.png') }}" alt="Crow.lk" onerror="this.style.display='none'">
    <span class="tag">Help &amp; Support</span>
</div></div>
<main>@yield('content')</main>
<footer>Crow.lk · hello@crow.lk · 077 437 9390</footer>
</body>
</html>
