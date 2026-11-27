<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') - Service AC</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body{margin:0;min-height:100vh;display:grid;place-items:center;background:#f7f5f1;color:#231d19;font-family:'Inter',sans-serif;text-align:center;padding:1rem}
        .code{font-family:'DM Serif Display',serif;font-size:clamp(5rem,22vw,10rem);color:#c24d4b;line-height:1}
        h1{font-family:'DM Serif Display',serif;font-weight:400;font-size:2rem;margin:.5rem 0}
        p{color:#6f655e;margin:0 0 1.5rem}
        a{display:inline-block;background:#231d19;color:#fff;text-decoration:none;font-weight:600;border-radius:999px;padding:.7rem 1.5rem}
    </style>
</head>
<body>
    <div>
        <div class="code">@yield('code')</div>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <a href="/">Kembali ke Beranda</a>
    </div>
    @yield('scripts')
</body>
</html>
