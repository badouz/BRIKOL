<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BRIKOL') · BRIKOL</title>
    <style>
        :root{font-family:Arial,Helvetica,sans-serif;color:#17211d;background:#f5f7f4;font-synthesis:none}*{box-sizing:border-box}body{margin:0;min-height:100vh}a{color:inherit}.top{height:72px;background:#fff;border-bottom:1px solid #e5eae5;display:flex;align-items:center;justify-content:space-between;padding:0 max(24px,calc((100vw - 1100px)/2))}.brand{font-weight:800;letter-spacing:.08em;font-size:20px;text-decoration:none}.brand span{color:#638b54}.top nav{display:flex;align-items:center;gap:20px}.top nav a{text-decoration:none;font-size:14px;color:#536059}.wrap{max-width:1100px;margin:48px auto;padding:0 24px}.panel{background:#fff;border:1px solid #e5eae5;border-radius:16px;padding:30px;box-shadow:0 8px 30px #203c2010}.narrow{max-width:460px;margin:56px auto}.eyebrow{font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#638b54}.muted{color:#718078;line-height:1.6}.field{display:grid;gap:8px;margin:18px 0}.field label{font-size:14px;font-weight:600}.field input{width:100%;padding:12px 14px;border:1px solid #d7dfd8;border-radius:9px;font:inherit}.button{border:0;border-radius:9px;background:#315c3c;color:#fff;padding:12px 18px;font:inherit;font-weight:700;text-decoration:none;display:inline-block;cursor:pointer}.button:hover{background:#24492f}.error{font-size:13px;color:#a83232}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:16px;margin-top:24px}.stat{padding:22px;border:1px solid #e5eae5;border-radius:12px}.stat strong{display:block;font-size:24px;margin-bottom:7px}.logout{background:none;border:0;padding:0;color:#536059;font:inherit;cursor:pointer}@media(max-width:600px){.top{padding:0 18px}.wrap{margin:28px auto;padding:0 16px}.panel{padding:22px}}
    </style>
</head>
<body>
<header class="top"><a class="brand" href="{{ auth()->check() ? (auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard')) : route('login') }}">BRI<span>KOL</span></a>
    <nav>@auth
        <span>{{ auth()->user()->name }}</span>
        <form method="post" action="{{ route('logout') }}">@csrf<button class="logout" type="submit">Déconnexion</button></form>
    @else<a href="{{ route('login') }}">Connexion</a><a href="{{ route('register') }}">Inscription</a>@endauth</nav>
</header>
<main class="wrap">@yield('content')</main>
</body></html>
