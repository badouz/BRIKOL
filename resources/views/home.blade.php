@extends('layouts.app')
@section('title', __('brikol.home.meta_title'))
@section('styles')
.hero{max-width:1160px;margin:0 auto;padding:62px 24px 50px;display:grid;grid-template-columns:1.08fr .92fr;gap:35px;align-items:center}.hero-copy{padding:15px 0}.hero-tag{display:inline-flex;align-items:center;gap:8px;padding:9px 13px;background:#e9efe3;border-radius:30px;color:var(--green);font-size:12px;font-weight:700}.hero-tag i{width:7px;height:7px;background:#5f9b67;border-radius:50%}.hero h1{font-size:clamp(43px,6vw,70px);line-height:1.02;letter-spacing:-3.8px;max-width:640px;margin:22px 0 18px}[dir="rtl"] .hero h1{letter-spacing:0;line-height:1.25;font-size:clamp(38px,5.2vw,60px)}.hero h1 em{font-family:Georgia,serif;font-weight:500;color:var(--green);letter-spacing:-3px}[dir="rtl"] .hero h1 em{font-family:inherit;font-style:normal;font-weight:900;letter-spacing:0}.hero-copy>p{font-size:17px;line-height:1.7;color:#68776f;max-width:500px;margin:0 0 26px}.searchbox{display:flex;align-items:center;gap:12px;max-width:590px;background:#fff;border:1px solid #e2e7df;border-radius:16px;padding:9px;box-shadow:0 14px 35px #2f492010}.search-mark{font-size:21px;padding-inline:10px 8px;color:var(--green)}.searchbox input{min-width:0;flex:1;border:0;outline:0;font:inherit;font-size:14px}.searchbox .button{border-radius:11px;white-space:nowrap}.trust-row{display:flex;align-items:center;gap:13px;margin-top:25px;color:#6a786e;font-size:12px}.trust-avatars{display:flex;padding-inline-start:6px}.trust-avatars b{margin-inline-start:-6px;width:27px;height:27px;border:2px solid var(--sand);border-radius:50%;display:grid;place-items:center;background:#d6e6ce;color:#36593e;font-size:10px}.trust-avatars b:nth-child(2){background:#f2d3b8}.trust-avatars b:nth-child(3){background:#d4dde8}.hero-art{min-height:430px;position:relative;border-radius:28px;overflow:hidden;background:radial-gradient(ellipse at 70% 22%,#f3d5ae 0 9%,transparent 10%),linear-gradient(145deg,#dfe9da 0%,#cbdcc7 46%,#a4c09f 100%);display:flex;align-items:end;justify-content:center}.sun{position:absolute;width:255px;height:255px;border-radius:50%;background:#e8efba;top:36px;right:40px;opacity:.9}.house{position:absolute;bottom:73px;width:260px;height:193px;background:#f4eee0;clip-path:polygon(50% 0,100% 40%,94% 40%,94% 100%,7% 100%,7% 40%,0 40%);filter:drop-shadow(0 12px 12px #354f3430)}.house:after{content:"";position:absolute;left:109px;bottom:0;width:52px;height:86px;background:#547b5c;border-radius:25px 25px 0 0}.house-window{position:absolute;z-index:1;bottom:120px;width:42px;height:42px;background:#bfd3af;border:5px solid #fff5e6;border-radius:5px}.window-left{left:calc(50% - 82px)}.window-right{left:calc(50% + 40px)}.sun-path{position:absolute;bottom:0;height:93px;width:130%;background:#93ad84;border-radius:50% 50% 0 0/35% 35% 0 0}.plant{position:absolute;bottom:80px;width:26px;height:37px;z-index:1;background:#5c8b53;border-radius:90% 0 90% 0;transform:rotate(-30deg)}.plant:after{content:"";position:absolute;width:23px;height:32px;left:14px;top:11px;background:#7da46b;border-radius:90% 0 90% 0;transform:rotate(48deg)}.plant-left{left:13%}.plant-right{right:13%;transform:rotate(-10deg) scale(1.12)}.float-card{position:absolute;z-index:2;background:#fff;border-radius:15px;padding:13px 15px;box-shadow:0 14px 35px #263c2633;font-size:12px}.float-card strong{display:block;font-size:13px;margin-bottom:4px}.float-top{top:35px;inset-inline-start:22px}.float-bottom{bottom:31px;inset-inline-end:20px;display:flex;align-items:center;gap:10px}.check-badge{width:30px;height:30px;border-radius:50%;display:grid;place-items:center;background:#e5f1dc;color:var(--green);font-weight:900}.section{max-width:1160px;margin:0 auto;padding:48px 24px}.section-heading{display:flex;align-items:end;justify-content:space-between;gap:20px;margin-bottom:22px}.section-heading h2{font-size:32px;letter-spacing:-1.2px;margin:7px 0}[dir="rtl"] .section-heading h2{letter-spacing:0}.section-heading p{color:var(--muted);margin:0;line-height:1.6}.text-link{font-size:14px;font-weight:700;color:var(--green);text-decoration:none;white-space:nowrap}.categories{display:grid;grid-template-columns:repeat(6,1fr);gap:13px}.category{padding:20px 14px;background:#fff;border:1px solid var(--line);border-radius:17px;text-decoration:none;transition:.18s}.category:hover{transform:translateY(-3px);border-color:#b4cbb5;box-shadow:0 10px 22px #243d2010}.category-icon{width:46px;height:46px;display:grid;place-items:center;border-radius:14px;background:#edf2e9;font-size:23px;margin-bottom:15px}.category strong{display:block;font-size:14px}.category small{display:block;color:var(--muted);margin-top:5px}.artisan-section{background:#edf0e7;margin-top:30px;padding-top:62px;padding-bottom:66px}.artisan-section .inner{max-width:1160px;margin:auto;padding:0 24px}.artisan-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.artisan-card{background:#fff;border-radius:19px;overflow:hidden;border:1px solid #e0e6dc}.artisan-cover{height:124px;position:relative;background:linear-gradient(135deg,#d1dfc7,#b3c9aa);display:flex;align-items:center;justify-content:center;font-size:52px}.artisan-card:nth-child(2) .artisan-cover{background:linear-gradient(135deg,#e5d3be,#d4bca5)}.artisan-card:nth-child(3) .artisan-cover{background:linear-gradient(135deg,#ccd9e1,#aabfca)}.verified{position:absolute;inset-inline-end:13px;top:13px;border-radius:30px;padding:7px 10px;background:#fff;font-size:10px;font-weight:700;color:var(--green)}.artisan-info{padding:18px}.artisan-info h3{font-size:17px;margin:0 0 5px}.artisan-info p{font-size:13px;color:var(--muted);margin:0 0 14px}.artisan-meta{display:flex;justify-content:space-between;align-items:center;border-top:1px solid #edf0ec;padding-top:13px;font-size:12px}.rating{color:#966723;font-weight:700}.how-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-top:27px}.how-step{padding:25px 23px;border-radius:18px;background:#fff;border:1px solid var(--line)}.how-num{font:italic 25px Georgia;color:#6d8c6b}[dir="rtl"] .how-num{font-style:normal;font-weight:800}.how-step h3{font-size:17px;margin:13px 0 8px}.how-step p{font-size:14px;line-height:1.6;color:var(--muted);margin:0}.cta{max-width:1112px;margin:10px auto 72px;padding:38px 42px;border-radius:23px;background:var(--green-dark);color:#fff;display:flex;justify-content:space-between;align-items:center;gap:24px}.cta h2{font-size:28px;letter-spacing:-.8px;margin:0 0 8px}[dir="rtl"] .cta h2{letter-spacing:0}.cta p{color:#d3dfd5;margin:0}.cta .eyebrow{color:var(--lime)}
@media(max-width:900px){.hero{grid-template-columns:1fr;padding-top:40px}.hero-art{min-height:350px}.categories{grid-template-columns:repeat(3,1fr)}.cta{margin-left:24px;margin-right:24px}}@media(max-width:600px){.hero{padding:32px 18px;gap:25px}.hero h1{letter-spacing:-2.4px}[dir="rtl"] .hero h1{letter-spacing:0}.hero-copy>p{font-size:15px}.searchbox{flex-wrap:wrap}.searchbox .button{width:100%}.hero-art{min-height:300px}.section{padding:38px 18px}.section-heading{align-items:start;flex-direction:column}.section-heading h2{font-size:27px}.categories{grid-template-columns:repeat(2,1fr);gap:10px}.artisan-section{padding:42px 0}.artisan-section .inner{padding:0 18px}.artisan-cards,.how-grid{grid-template-columns:1fr}.cta{margin:0 18px 48px;padding:27px 24px;align-items:start;flex-direction:column}.float-top{inset-inline-start:12px}.float-bottom{inset-inline-end:10px}}
@endsection
@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<section class="hero">
    <div class="hero-copy">
        <span class="hero-tag"><i></i> {{ __('brikol.home.badge') }}</span>
        <h1>{{ __('brikol.home.hero_title_1') }}<br>{{ __('brikol.home.hero_title_2') }} <em>{{ __('brikol.home.hero_title_em') }}</em></h1>
        <p>{{ __('brikol.home.hero_subtitle') }}</p>
        <form class="searchbox" action="{{ Route::has('directory.index') ? route('directory.index') : route('categories.index') }}" method="get">
            <span class="search-mark" aria-hidden="true">&#9906;</span>
            <input aria-label="{{ __('brikol.home.search_label') }}" name="q" placeholder="{{ __('brikol.home.search_placeholder') }}">
            <button class="button" type="submit">{{ __('brikol.home.search_btn') }} <span class="rtl-flip" aria-hidden="true">&rarr;</span></button>
        </form>
        <div class="trust-row"><span class="trust-avatars"><b>A</b><b>M</b><b>Y</b></span><span>{{ __('brikol.home.trust_text') }}</span></div>
    </div>
    <div class="hero-art" aria-label="{{ __('brikol.home.hero_aria') }}">
        <div class="sun"></div><div class="house"></div><div class="house-window window-left"></div><div class="house-window window-right"></div>
        <div class="sun-path"></div><span class="plant plant-left" aria-hidden="true"></span><span class="plant plant-right" aria-hidden="true"></span>
        <div class="float-card float-top"><strong>{{ __('brikol.home.float_top_title') }}</strong><span>{{ __('brikol.home.float_top_sub') }}</span></div>
        <div class="float-card float-bottom"><span class="check-badge">&#10003;</span><span><strong>{{ __('brikol.home.float_bottom_title') }}</strong>{{ __('brikol.home.float_bottom_sub') }}</span></div>
    </div>
</section>

<section class="section" id="categories">
    <div class="section-heading">
        <div>
            <p class="eyebrow">{{ __('brikol.home.cat_eyebrow') }}</p>
            <h2>{{ __('brikol.home.cat_title') }}</h2>
            <p>{{ __('brikol.home.cat_sub') }}</p>
        </div>
        <a class="text-link" href="{{ route('categories.index') }}">{{ __('brikol.home.cat_link') }} <span class="rtl-flip" aria-hidden="true">&rarr;</span></a>
    </div>
    <div class="categories">
        @if(isset($categories) && $categories->isNotEmpty())
            @foreach($categories as $category)
                <a class="category" href="{{ route('categories.show', $category) }}">
                    <span class="category-icon">{{ $category->icon ?: '🔧' }}</span>
                    <strong>{{ $isAr && $category->name_ar ? $category->name_ar : $category->name_fr }}</strong>
                    <small>{{ $isAr ? $category->name_fr : ($category->name_ar ?: __('brikol.home.cat_fallback_sub')) }}</small>
                </a>
            @endforeach
        @else
            <a class="category" href="{{ route('register') }}"><span class="category-icon">&#128295;</span><strong>{{ __('brikol.home.cat_plumbing') }}</strong><small>{{ __('brikol.home.cat_plumbing_sub') }}</small></a>
            <a class="category" href="{{ route('register') }}"><span class="category-icon">&#9889;</span><strong>{{ __('brikol.home.cat_electricity') }}</strong><small>{{ __('brikol.home.cat_electricity_sub') }}</small></a>
            <a class="category" href="{{ route('register') }}"><span class="category-icon">&#127912;</span><strong>{{ __('brikol.home.cat_painting') }}</strong><small>{{ __('brikol.home.cat_painting_sub') }}</small></a>
            <a class="category" href="{{ route('register') }}"><span class="category-icon">&#129521;</span><strong>{{ __('brikol.home.cat_masonry') }}</strong><small>{{ __('brikol.home.cat_masonry_sub') }}</small></a>
            <a class="category" href="{{ route('register') }}"><span class="category-icon">&#128296;</span><strong>{{ __('brikol.home.cat_carpentry') }}</strong><small>{{ __('brikol.home.cat_carpentry_sub') }}</small></a>
            <a class="category" href="{{ route('register') }}"><span class="category-icon">&#128666;</span><strong>{{ __('brikol.home.cat_delivery') }}</strong><small>{{ __('brikol.home.cat_delivery_sub') }}</small></a>
        @endif
    </div>
</section>

<section class="artisan-section" id="artisans"><div class="inner">
    <div class="section-heading">
        <div>
            <p class="eyebrow">{{ __('brikol.home.art_eyebrow') }}</p>
            <h2>{{ __('brikol.home.art_title') }}</h2>
            <p>{{ __('brikol.home.art_sub') }}</p>
        </div>
        <span class="text-link">{{ __('brikol.home.art_badge') }}</span>
    </div>
    <div class="artisan-cards">
        <article class="artisan-card"><div class="artisan-cover"><span aria-hidden="true">&#128119;</span><span class="verified">&#10003; {{ __('brikol.home.art_verified') }}</span></div><div class="artisan-info"><h3>{{ __('brikol.home.art_1_title') }}</h3><p>{{ __('brikol.home.art_location') }}</p><div class="artisan-meta"><span>{{ __('brikol.home.art_1_meta') }}</span><span class="rating">&#9733; {{ __('brikol.home.art_new') }}</span></div></div></article>
        <article class="artisan-card"><div class="artisan-cover"><span aria-hidden="true">&#128736;</span><span class="verified">&#10003; {{ __('brikol.home.art_verified') }}</span></div><div class="artisan-info"><h3>{{ __('brikol.home.art_2_title') }}</h3><p>{{ __('brikol.home.art_location') }}</p><div class="artisan-meta"><span>{{ __('brikol.home.art_2_meta') }}</span><span class="rating">&#9733; {{ __('brikol.home.art_new') }}</span></div></div></article>
        <article class="artisan-card"><div class="artisan-cover"><span aria-hidden="true">&#128268;</span><span class="verified">&#10003; {{ __('brikol.home.art_verified') }}</span></div><div class="artisan-info"><h3>{{ __('brikol.home.art_3_title') }}</h3><p>{{ __('brikol.home.art_location') }}</p><div class="artisan-meta"><span>{{ __('brikol.home.art_3_meta') }}</span><span class="rating">&#9733; {{ __('brikol.home.art_new') }}</span></div></div></article>
    </div>
</div></section>

<section class="section" id="fonctionnement">
    <div class="section-heading">
        <div>
            <p class="eyebrow">{{ __('brikol.home.how_eyebrow') }}</p>
            <h2>{{ __('brikol.home.how_title') }}</h2>
            <p>{{ __('brikol.home.how_sub') }}</p>
        </div>
    </div>
    <div class="how-grid">
        <article class="how-step"><span class="how-num">01</span><h3>{{ __('brikol.home.step_1_title') }}</h3><p>{{ __('brikol.home.step_1_desc') }}</p></article>
        <article class="how-step"><span class="how-num">02</span><h3>{{ __('brikol.home.step_2_title') }}</h3><p>{{ __('brikol.home.step_2_desc') }}</p></article>
        <article class="how-step"><span class="how-num">03</span><h3>{{ __('brikol.home.step_3_title') }}</h3><p>{{ __('brikol.home.step_3_desc') }}</p></article>
    </div>
</section>

<section class="cta">
    <div>
        <p class="eyebrow">{{ __('brikol.home.cta_eyebrow') }}</p>
        <h2>{{ __('brikol.home.cta_title') }}</h2>
        <p>{{ __('brikol.home.cta_sub') }}</p>
    </div>
    <a class="button button-lime" href="{{ route('register') }}">{{ __('brikol.home.cta_btn') }} <span class="rtl-flip" aria-hidden="true">&rarr;</span></a>
</section>
@endsection