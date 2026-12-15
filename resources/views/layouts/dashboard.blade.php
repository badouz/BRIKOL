@extends('layouts.app')

@section('content')
<div class="workspace-shell">
    <aside class="workspace-sidebar" aria-label="Menu espace">
        <div class="sidebar-role">
            <p class="eyebrow">@yield('sidebar-kicker', 'Espace personnel')</p>
            <strong>{{ auth()->user()->name }}</strong>
            <span class="muted" style="font-size:12px">{{ auth()->user()->email }}</span>
        </div>
        <nav class="sidebar-nav">
            @yield('sidebar')
        </nav>
    </aside>

    <section class="workspace-main">
        @include('partials.flash')
        @yield('workspace')
    </section>
</div>
@endsection
