@php
    $locale = app()->getLocale();
    $isRtl = $locale === 'ar';
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', $locale) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f5ef">
    <title>@yield('title', __('brikol.site_title')) | BRIKOL</title>
    @if($isRtl)
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    @endif
    <style>
        :root {
            --ink: #17241e;
            --muted: #718078;
            --green: #286548;
            --green-dark: #174833;
            --mint: #e4eee5;
            --lime: #d6ed76;
            --sand: #f6f5ef;
            --line: #e5e9df;
            --white: #fff;
            --orange: #eb9363;
            --danger: #b93838;
            --danger-bg: #fdeaea;
            --warn: #9a5b13;
            --warn-bg: #fef3c7;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: var(--sand);
            font-synthesis: none;
        }
        [dir="rtl"]:root {
            font-family: "Noto Sans Arabic", "Segoe UI", Tahoma, Arial, sans-serif;
        }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: flex; flex-direction: column; }
        main { flex: 1; }
        a { color: inherit; }

        /* Header & Footer */
        .site-header {
            min-height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 12px max(24px, calc((100vw - 1160px) / 2));
            background: #f6f5efeb;
            border-bottom: 1px solid #e8e9e1;
            position: relative;
            z-index: 2;
        }
        .brand { font-size: 23px; font-weight: 900; letter-spacing: -1.1px; text-decoration: none; white-space: nowrap; direction: ltr; display: inline-block; }
        .brand b { color: var(--green); }
        .header-links { display: flex; gap: 24px; align-items: center; flex-wrap: wrap; }
        .header-links > a { font-size: 14px; text-decoration: none; color: #44564b; font-weight: 500; }
        .header-links > a:hover, .header-links > a.is-active { color: var(--green); font-weight: 700; }
        .header-auth { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .lang-switch {
            padding: 7px 13px;
            border-radius: 999px;
            border: 1px solid #d5ddd2;
            background: #fff;
            color: var(--green-dark);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: .15s ease;
        }
        .lang-switch:hover { background: var(--mint); border-color: var(--green); }
        .site-footer {
            border-top: 1px solid var(--line);
            padding: 25px max(24px, calc((100vw - 1160px) / 2));
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            color: var(--muted);
            font-size: 13px;
        }

        /* Buttons */
        .button {
            border: 0;
            border-radius: 999px;
            background: var(--green);
            color: #fff;
            padding: 12px 20px;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }
        .button:hover { background: var(--green-dark); transform: translateY(-1px); }
        .button-light { background: #fff; color: var(--green); border: 1px solid var(--line); }
        .button-light:hover { background: #f6faf5; }
        .button-lime { background: var(--lime); color: var(--ink); }
        .button-lime:hover { background: #c9e361; }
        .button-danger { background: var(--danger); color: #fff; }
        .button-danger:hover { background: #962828; }
        .button-sm { padding: 8px 14px; font-size: 13px; border-radius: 10px; }

        /* Layout & Typography */
        .page-shell { max-width: 1160px; margin: 0 auto; padding: 44px 24px 68px; }
        .eyebrow { font-size: 12px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; color: var(--green); margin: 0; }
        [dir="rtl"] .eyebrow { letter-spacing: 0; font-size: 13px; }
        .muted { color: var(--muted); line-height: 1.65; }
        .panel { background: #fff; border: 1px solid var(--line); border-radius: 20px; padding: 28px; box-shadow: 0 14px 35px #253e2410; }
        .narrow { max-width: 480px; margin: 24px auto; }
        .auth-wrap { min-height: calc(100vh - 150px); display: grid; place-items: center; padding: 16px; }
        .auth-panel h1 { font-size: 34px; letter-spacing: -1.2px; margin: 8px 0; }
        [dir="rtl"] .auth-panel h1 { letter-spacing: 0; }
        .auth-panel .intro { color: var(--muted); margin: 0 0 25px; line-height: 1.65; }
        .auth-panel .button { width: 100%; margin-top: 8px; }

        /* Forms */
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .field { display: grid; gap: 7px; margin: 14px 0; }
        .form-grid .field { margin: 0; }
        .field.full { grid-column: 1 / -1; }
        .field label { font-size: 13px; font-weight: 700; color: var(--ink); }
        .field input, .field select, .field textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d9e0d7;
            border-radius: 11px;
            background: #fff;
            font: inherit;
            color: var(--ink);
            outline: none;
        }
        .field input:focus, .field select:focus, .field textarea:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px #28654819;
        }
        .error { font-size: 13px; color: #a83232; }

        /* Cards & Grids */
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-top: 22px; }
        .stat-card { padding: 22px; border: 1px solid var(--line); border-radius: 17px; background: #fff; }
        .stat-card strong { display: block; font-size: 25px; margin: 10px 0 4px; }
        .dashboard-title { display: flex; justify-content: space-between; align-items: end; gap: 20px; flex-wrap: wrap; }
        .dashboard-title h1 { font-size: clamp(28px, 4vw, 40px); letter-spacing: -1.4px; margin: 8px 0 4px; }
        [dir="rtl"] .dashboard-title h1 { letter-spacing: 0; }
        .dashboard-title p { max-width: 600px; margin: 0; }
        .admin-band { background: var(--green-dark); color: #fff; border-radius: 22px; padding: 28px 32px; margin-bottom: 22px; }
        .admin-band .eyebrow { color: var(--lime); }
        .admin-band h2 { font-size: 24px; margin: 8px 0; }
        .admin-band p { color: #d0ddd3; max-width: 580px; line-height: 1.6; margin: 0; }

        /* Alerts */
        .alert { padding: 13px 16px; border-radius: 12px; margin-bottom: 18px; font-size: 14px; font-weight: 600; border: 1px solid transparent; }
        .alert-success { background: var(--mint); color: var(--green-dark); border-color: #c5dcc8; }
        .alert-error { background: var(--danger-bg); color: #9b2c2c; border-color: #f5c2c2; }
        .alert-info { background: #e8f1fa; color: #1e4d7b; border-color: #c2daf2; }
        .alert-list { margin: 8px 0 0; padding-inline-start: 20px; font-weight: 500; }

        /* Badges */
        .badge { display: inline-flex; align-items: center; gap: 5px; font-size: 12px; padding: 5px 11px; border-radius: 999px; font-weight: 700; }
        .badge-success { background: var(--mint); color: var(--green-dark); }
        .badge-warning { background: var(--warn-bg); color: var(--warn); }
        .badge-danger { background: var(--danger-bg); color: #9b2c2c; }
        .badge-muted { background: #ecefe9; color: #4f5c54; }

        /* Tables */
        .table-wrap { overflow-x: auto; background: #fff; border: 1px solid var(--line); border-radius: 16px; }
        .table { width: 100%; border-collapse: collapse; font-size: 14px; text-align: start; }
        .table th, .table td { padding: 13px 16px; border-bottom: 1px solid #eef1ec; vertical-align: middle; }
        .table th { font-size: 12px; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); background: #fafbf8; }
        [dir="rtl"] .table th { letter-spacing: 0; }
        .table tr:last-child td { border-bottom: 0; }

        /* Empty state */
        .empty-state { text-align: center; padding: 42px 24px; background: #fff; border: 1px dashed #cfd8cc; border-radius: 18px; }
        .empty-state h3 { margin: 0 0 8px; font-size: 19px; }
        .empty-state p { margin: 0 auto 16px; max-width: 440px; color: var(--muted); }

        /* Workspace Shell (Sidebar + Content) */
        .workspace-shell {
            max-width: 1220px;
            margin: 0 auto;
            padding: 32px 24px 64px;
            display: grid;
            grid-template-columns: 250px minmax(0, 1fr);
            gap: 24px;
            align-items: start;
        }
        .workspace-sidebar {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 18px;
            position: sticky;
            top: 20px;
        }
        .sidebar-role { padding: 10px 12px 14px; border-bottom: 1px solid #eef1ec; margin-bottom: 12px; }
        .sidebar-role strong { display: block; font-size: 15px; margin-top: 4px; }
        .sidebar-nav { display: flex; flex-direction: column; gap: 4px; }
        .sidebar-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 11px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            color: #3f4f45;
            transition: .15s ease;
        }
        .sidebar-link:hover { background: #f2f6ef; color: var(--green); }
        .sidebar-link.is-active { background: var(--mint); color: var(--green-dark); font-weight: 700; }
        .sidebar-badge { font-size: 11px; padding: 2px 8px; border-radius: 999px; background: #f1f4ee; color: var(--muted); }
        .workspace-main { min-width: 0; }

        /* RTL helpers */
        [dir="rtl"] .rtl-flip { display: inline-block; transform: scaleX(-1); }

        @media (max-width: 920px) {
            .workspace-shell { grid-template-columns: 1fr; padding: 24px 18px 48px; }
            .workspace-sidebar { position: static; }
            .sidebar-nav { flex-direction: row; flex-wrap: wrap; }
        }
        @media (max-width: 760px) {
            .site-header { height: auto; padding: 13px 18px; flex-wrap: wrap; }
            .header-links { display: none; }
            .header-auth { gap: 8px; }
            .header-auth .button { padding: 9px 12px; font-size: 13px; }
            .page-shell { padding: 30px 18px 48px; }
            .site-footer { padding: 22px 18px; flex-direction: column; align-items: flex-start; }
            .panel { padding: 21px; }
            .form-grid { grid-template-columns: 1fr; }
            .dashboard-title { align-items: start; flex-direction: column; }
        }
        @yield('styles')
    </style>
    @stack('styles')
</head>
<body>
<header class="site-header">
    <a class="brand" href="{{ route('home') }}">BRI<b>KOL</b><span style="color:#96a184">.</span></a>

    <nav class="header-links" aria-label="Navigation principale">
        @if(Route::has('directory.index'))
            <a href="{{ route('directory.index') }}" class="{{ request()->routeIs('directory.*') ? 'is-active' : '' }}">{{ __('brikol.nav.directory') }}</a>
        @endif
        <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'is-active' : '' }}">{{ __('brikol.nav.categories') }}</a>
        <a href="{{ route('home') }}#fonctionnement">{{ __('brikol.nav.how_it_works') }}</a>
    </nav>

    <div class="header-auth">
        @if(Route::has('locale.switch'))
            <a class="lang-switch" href="{{ route('locale.switch', $locale === 'ar' ? 'fr' : 'ar') }}" hreflang="{{ $locale === 'ar' ? 'fr' : 'ar' }}">
                {{ $locale === 'ar' ? 'FR' : 'العربية' }}
            </a>
        @endif

        @auth
            @php
                $dashboardRoute = match(true) {
                    auth()->user()->isAdmin() => 'admin.dashboard',
                    auth()->user()->isArtisan() && Route::has('artisan.dashboard') => 'artisan.dashboard',
                    auth()->user()->isAgent() && Route::has('agent.artisans.index') => 'agent.artisans.index',
                    default => 'user.dashboard',
                };
                $dashboardLabel = match(true) {
                    auth()->user()->isAdmin() => __('brikol.nav.admin_space'),
                    auth()->user()->isArtisan() => __('brikol.nav.artisan_space'),
                    auth()->user()->isAgent() => __('brikol.nav.agent_space'),
                    default => __('brikol.nav.user_space'),
                };
            @endphp
            <a class="button button-light" href="{{ route($dashboardRoute) }}">{{ $dashboardLabel }}</a>
            <form method="post" action="{{ route('logout') }}" style="margin:0">
                @csrf
                <button class="button button-light" type="submit">{{ __('brikol.nav.logout') }}</button>
            </form>
        @else
            <a class="button button-light" href="{{ route('login') }}">{{ __('brikol.nav.login') }}</a>
            <a class="button" href="{{ route('register') }}">{{ __('brikol.nav.register') }} <span class="rtl-flip" aria-hidden="true">&rarr;</span></a>
        @endauth
    </div>
</header>

<main>@yield('content')</main>

<footer class="site-footer">
    <a class="brand" href="{{ route('home') }}">BRI<b>KOL</b><span style="color:#96a184">.</span></a>
    <span>{{ __('brikol.tagline') }}</span>
    <span>&copy; {{ date('Y') }} BRIKOL</span>
</footer>

@stack('scripts')
</body>
</html>