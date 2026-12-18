<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#050b18">
    <title>@yield('title', ($siteSettings['brand_full'] ?? 'منصة القبطان'))</title>
    <meta name="description" content="@yield('description', $siteSettings['about_body'] ?? '')">
    <meta name="author" content="{{ $siteSettings['teacher_name'] ?? '' }}">
    <meta property="og:title" content="@yield('title', ($siteSettings['brand_full'] ?? 'منصة القبطان'))">
    <meta property="og:description" content="@yield('description', $siteSettings['about_body'] ?? '')">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="ar_EG">
    <meta property="og:image" content="{{ asset('img/people/teacher.webp') }}">
    <link rel="icon" href="{{ asset('img/logo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
<a class="hide" href="#main">تخطَّ إلى المحتوى</a>

<header class="site-head">
    <div class="wrap site-head__inner">
        <a class="brand" href="{{ route('home') }}">
            <img class="brand__logo" src="{{ asset('img/logo.webp') }}" alt="شعار {{ $siteSettings['brand_full'] ?? 'منصة القبطان' }}" width="38" height="38">
            <span class="brand__text">
                <span class="brand__name">{{ $siteSettings['brand'] ?? 'القبطان' }}</span>
                <span class="brand__sub">{{ $siteSettings['teacher_name'] ?? '' }}</span>
            </span>
        </a>

        <nav class="nav-desktop" aria-label="التنقل الرئيسي">
            <a href="{{ route('home') }}#about">عن المستر</a>
            <a href="{{ route('home') }}#stages">الصفوف</a>
            <a href="{{ route('videos') }}">الفيديوهات</a>
            <a href="{{ route('home') }}#packages">الباكدجات</a>
            <a href="{{ route('home') }}#schedule">المواعيد</a>
            <a href="{{ route('home') }}#booking">احجز</a>
            <a href="{{ route('home') }}#contact">تواصل</a>
        </nav>

        <div class="head-actions">
            @auth
                <a class="btn btn--ghost btn--sm" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard') }}">
                    <x-icon name="dashboard" style="width:16px;height:16px" />
                    <span>{{ auth()->user()->isAdmin() ? 'لوحة التحكم' : 'حسابي' }}</span>
                </a>
            @else
                <a class="btn btn--ghost btn--sm hide-xs" href="{{ route('login') }}">دخول</a>
                <a class="btn btn--primary btn--sm" href="{{ route('register') }}">سجّل الآن</a>
            @endauth
            <button class="burger" type="button" id="burger" aria-label="القائمة" aria-expanded="false" aria-controls="drawer">
                <x-icon name="menu" />
            </button>
        </div>
    </div>
</header>

<div class="scrim" id="scrim"></div>
<aside class="drawer" id="drawer" aria-hidden="true">
    <div class="drawer__head">
        <span class="brand__name">{{ $siteSettings['brand_full'] ?? 'منصة القبطان' }}</span>
        <button class="burger" type="button" id="drawerClose" aria-label="إغلاق القائمة"><x-icon name="x" /></button>
    </div>
    <a class="drawer__link" href="{{ route('home') }}">الرئيسية</a>
    <a class="drawer__link" href="{{ route('home') }}#about">عن المستر</a>
    <a class="drawer__link" href="{{ route('videos') }}">الفيديوهات</a>
    <a class="drawer__link" href="{{ route('home') }}#packages">الباكدجات</a>
    <a class="drawer__link" href="{{ route('home') }}#schedule">المواعيد</a>
    <a class="drawer__link" href="{{ route('home') }}#honor">لوحة الشرف</a>
    <a class="drawer__link" href="{{ route('home') }}#booking">احجز مكانك</a>
    <a class="drawer__link" href="{{ route('home') }}#contact">تواصل معنا</a>

    <div class="drawer__label">الصفوف الدراسية</div>
    @foreach ($navStages as $stage)
        <div class="drawer__label" style="padding-top:6px">{{ $stage->name }}</div>
        @foreach ($stage->grades as $grade)
            <a class="drawer__link" href="{{ route('grade.show', $grade->slug) }}">{{ $grade->name }}</a>
        @endforeach
    @endforeach

    <div class="mt-3"></div>
    @auth
        <a class="btn btn--ghost btn--block" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard') }}">حسابي</a>
    @else
        <a class="btn btn--primary btn--block" href="{{ route('register') }}">سجّل الآن</a>
        <a class="btn btn--ghost btn--block mt-2" href="{{ route('login') }}">تسجيل الدخول</a>
    @endauth
</aside>

<main id="main">
    @if (session('status'))
        <div class="wrap mt-3"><div class="alert alert--ok">{{ session('status') }}</div></div>
    @endif
    @yield('content')
</main>

<footer class="site-foot" id="contact">
    <div class="wrap">
        <div class="site-foot__grid">
            <div>
                <div class="brand mb-2">
                    <img class="brand__logo" src="{{ asset('img/logo.webp') }}" alt="" width="38" height="38">
                    <span class="brand__text">
                        <span class="brand__name">{{ $siteSettings['brand_full'] ?? '' }}</span>
                        <span class="brand__sub">{{ $siteSettings['teacher_name'] ?? '' }} — {{ $siteSettings['teacher_title'] ?? '' }}</span>
                    </span>
                </div>
                <p style="font-size:.86rem;max-width:36ch">{{ $siteSettings['about_body'] ?? '' }}</p>
                <div class="social-row">
                    @if (!empty($siteSettings['whatsapp']))
                        <a class="social" href="{{ \App\Support\Site::whatsapp() }}" target="_blank" rel="noopener" aria-label="واتساب"><x-icon name="whatsapp" /></a>
                    @endif
                    @if (!empty($siteSettings['facebook']))
                        <a class="social" href="{{ $siteSettings['facebook'] }}" target="_blank" rel="noopener" aria-label="فيسبوك"><x-icon name="facebook" /></a>
                    @endif
                    @if (!empty($siteSettings['youtube']))
                        <a class="social" href="{{ $siteSettings['youtube'] }}" target="_blank" rel="noopener" aria-label="يوتيوب"><x-icon name="youtube" /></a>
                    @endif
                    @if (!empty($siteSettings['phone']))
                        <a class="social" href="{{ \App\Support\Site::tel() }}" aria-label="اتصال"><x-icon name="phone" /></a>
                    @endif
                </div>
            </div>

            <div>
                <h4>الصفوف</h4>
                <ul>
                    @foreach ($navStages as $stage)
                        @foreach ($stage->grades as $grade)
                            <li><a href="{{ route('grade.show', $grade->slug) }}">{{ $grade->name }}</a></li>
                        @endforeach
                    @endforeach
                </ul>
            </div>

            <div>
                <h4>تواصل</h4>
                <ul>
                    @if (!empty($siteSettings['phone']))
                        <li><a href="{{ \App\Support\Site::tel() }}" dir="ltr" style="display:inline-block">{{ $siteSettings['phone'] }}</a></li>
                    @endif
                    @if (!empty($siteSettings['address']))
                        <li><span class="muted" style="font-size:.86rem">{{ $siteSettings['address'] }}</span></li>
                    @endif
                    @if (!empty($siteSettings['youtube']))
                        <li><a href="{{ $siteSettings['youtube'] }}" target="_blank" rel="noopener">قناة اليوتيوب</a></li>
                    @endif
                    <li><a href="{{ route('home') }}#booking">احجز مكانك</a></li>
                </ul>
            </div>
        </div>

        <div class="site-foot__bottom">
            <span>&copy; {{ date('Y') }} جميع الحقوق محفوظة — {{ $siteSettings['brand_full'] ?? '' }} / {{ $siteSettings['teacher_name'] ?? '' }}</span>
            <span>صُنع بعناية لطلاب {{ $siteSettings['teacher_place'] ?? '' }}</span>
        </div>
    </div>
</footer>

<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
@stack('scripts')
</body>
</html>
