<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f5ef">
    <title>@yield('title', 'Artisans de confiance &agrave; Ben Guerir') | BRIKOL</title>
    <style>
        :root{--ink:#17241e;--muted:#718078;--green:#286548;--green-dark:#174833;--mint:#e4eee5;--lime:#d6ed76;--sand:#f6f5ef;--line:#e5e9df;--white:#fff;--orange:#eb9363;font-family:Inter,"Segoe UI",Arial,sans-serif;color:var(--ink);background:var(--sand);font-synthesis:none}*{box-sizing:border-box}body{margin:0;min-height:100vh}a{color:inherit}.site-header{height:78px;display:flex;align-items:center;justify-content:space-between;padding:0 max(24px,calc((100vw - 1160px)/2));background:#f6f5efeb;border-bottom:1px solid #e8e9e1;position:relative;z-index:2}.brand{font-size:23px;font-weight:900;letter-spacing:-1.1px;text-decoration:none}.brand b{color:var(--green)}.header-links{display:flex;gap:28px;align-items:center}.header-links>a{font-size:14px;text-decoration:none;color:#44564b}.header-links>a:hover{color:var(--green)}.header-auth{display:flex;align-items:center;gap:12px}.button{border:0;border-radius:999px;background:var(--green);color:#fff;padding:13px 20px;font:inherit;font-size:14px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:8px;cursor:pointer;transition:.18s ease}.button:hover{background:var(--green-dark);transform:translateY(-1px)}.button-light{background:#fff;color:var(--green);border:1px solid var(--line)}.button-light:hover{background:#f6faf5}.button-lime{background:var(--lime);color:var(--ink)}.button-lime:hover{background:#c9e361}.page-shell{max-width:1160px;margin:0 auto;padding:54px 24px 72px}.site-footer{border-top:1px solid var(--line);padding:25px max(24px,calc((100vw - 1160px)/2));display:flex;justify-content:space-between;gap:16px;color:var(--muted);font-size:13px}.eyebrow{font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--green)}.muted{color:var(--muted);line-height:1.7}.panel{background:#fff;border:1px solid var(--line);border-radius:20px;padding:30px;box-shadow:0 14px 35px #253e2410}.narrow{max-width:480px;margin:24px auto}.auth-wrap{min-height:calc(100vh - 150px);display:grid;place-items:center}.auth-panel h1{font-size:34px;letter-spacing:-1.2px;margin:8px 0}.auth-panel .intro{color:var(--muted);margin:0 0 25px;line-height:1.65}.field{display:grid;gap:8px;margin:17px 0}.field label{font-size:13px;font-weight:700}.field input{width:100%;padding:14px 15px;border:1px solid #d9e0d7;border-radius:11px;background:#fff;font:inherit;outline:none}.field input:focus{border-color:var(--green);box-shadow:0 0 0 3px #28654819}.auth-panel .button{width:100%;margin-top:8px}.error{font-size:13px;color:#a83232}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:18px;margin-top:25px}.stat-card{padding:23px;border:1px solid var(--line);border-radius:17px;background:#fff}.stat-card strong{display:block;font-size:25px;margin:12px 0 5px}.user-chip{font-size:14px;color:#526258}.logout{background:transparent;border:0;padding:8px;color:#536059;font:inherit;cursor:pointer}.dashboard-title{display:flex;justify-content:space-between;align-items:end;gap:20px}.dashboard-title h1{font-size:clamp(30px,4vw,45px);letter-spacing:-1.8px;margin:9px 0}.dashboard-title p{max-width:600px}.admin-band{background:var(--green-dark);color:#fff;border-radius:22px;padding:32px;margin-bottom:22px}.admin-band .eyebrow{color:var(--lime)}.admin-band h2{font-size:25px;margin:9px 0}.admin-band p{color:#d0ddd3;max-width:580px;line-height:1.6;margin-bottom:0}@media(max-width:760px){.site-header{height:auto;min-height:72px;padding:13px 18px;gap:14px}.header-links{display:none}.header-auth{gap:8px}.header-auth .button{padding:11px 14px}.page-shell{padding:35px 18px 52px}.site-footer{padding:22px 18px;flex-direction:column}.panel{padding:23px}.dashboard-title{align-items:start;flex-direction:column}}
        @yield('styles')
    </style>
</head>
<body>
<header class="site-header">
    <a class="brand" href="{{ route('home') }}">BRI<b>KOL</b><span style="color:#96a184">.</span></a>
    <nav class="header-links" aria-label="Navigation principale"><a href="{{ route('home') }}#categories">Trouver un artisan</a><a href="{{ route('home') }}#fonctionnement">Comment &ccedil;a marche</a></nav>
    <div class="header-auth">
        @auth
            <span class="user-chip">{{ auth()->user()->name }}</span>
            <form method="post" action="{{ route('logout') }}">@csrf<button class="button button-light" type="submit">D&eacute;connexion</button></form>
        @else
            <a class="button button-light" href="{{ route('login') }}">Connexion</a>
            <a class="button" href="{{ route('register') }}">Cr&eacute;er un compte <span aria-hidden="true">&rarr;</span></a>
        @endauth
    </div>
</header>
<main>@yield('content')</main>
<footer class="site-footer"><a class="brand" href="{{ route('home') }}">BRI<b>KOL</b><span style="color:#96a184">.</span></a><span>Les bons artisans, tout pr&egrave;s de chez vous &agrave; Ben Guerir.</span><span>&copy; {{ date('Y') }} BRIKOL</span></footer>
</body></html>
