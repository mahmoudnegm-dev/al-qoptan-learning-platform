<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#04070e">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Tajawal:wght@500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ \App\Support\Site::assetVersion('css/app.css') }}">
    @stack('head')
</head>
<body class="@yield('body_class')">
<a class="hide" href="#main">تخطَّ إلى المحتوى</a>

<header class="site-head" id="siteHead">
    <div class="wrap wrap--wide site-head__inner">
        <a class="brand" href="{{ route('home') }}">
            <img class="brand__logo" src="{{ asset('img/logo.webp') }}" alt="شعار {{ $siteSettings['brand_full'] ?? 'منصة القبطان' }}" width="40" height="40">
            <span class="brand__text">
                <span class="brand__name">{{ $siteSettings['brand_full'] ?? 'منصة القبطان' }}</span>
                <span class="brand__sub">{{ $siteSettings['teacher_name'] ?? '' }}</span>
            </span>
        </a>

        <nav class="nav-desktop" aria-label="التنقل الرئيسي">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">الرئيسية</a>

            <div class="nav-item">
                <button type="button" aria-expanded="false" aria-haspopup="true">
                    الصفوف <x-icon name="chevron-down" />
                </button>
                <div class="nav-drop" role="menu">
                    <span class="nav-drop__col-title">المراحل والصفوف الدراسية</span>
                    @foreach ($navStages as $stage)
                        @foreach ($stage->grades as $grade)
                            <a href="{{ route('grade.show', $grade->slug) }}" role="menuitem">
                                {{ $grade->name }}
                                <span class="count">{{ $grade->lessons_count ?? 0 }} درس</span>
                            </a>
                        @endforeach
                    @endforeach
                    <a href="{{ route('grades.index') }}" style="color:var(--primary)">كل الصفوف ←</a>
                </div>
            </div>

            <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*', 'subjects.*') ? 'is-active' : '' }}">المواد</a>
            <a href="{{ route('videos') }}" class="{{ request()->routeIs('videos') ? 'is-active' : '' }}">الفيديوهات</a>
            <a href="{{ route('packages.index') }}" class="{{ request()->routeIs('packages.*') ? 'is-active' : '' }}">الباقات</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'is-active' : '' }}">عن المستر</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'is-active' : '' }}">تواصل</a>
        </nav>

        <div class="head-actions">
            @auth
                <a class="btn btn--ghost btn--sm" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard') }}">
                    <x-icon name="dashboard" />
                    <span class="hide-xs">{{ auth()->user()->isAdmin() ? 'لوحة التحكم' : 'حسابي' }}</span>
                </a>
            @else
                <a class="btn btn--ghost btn--sm" href="{{ route('login') }}">دخول</a>
                <a class="btn btn--primary btn--sm" href="{{ route('register') }}">سجّل الآن</a>
            @endauth
            <button class="burger" type="button" id="burger" aria-label="القائمة" aria-expanded="false" aria-controls="drawer">
                <x-icon name="menu" />
            </button>
        </div>
    </div>
</header>

<div class="scrim" id="scrim"></div>
<aside class="drawer" id="drawer" aria-hidden="true" aria-label="قائمة الموقع">
    <div class="drawer__head">
        <span class="brand__name">{{ $siteSettings['brand_full'] ?? 'منصة القبطان' }}</span>
        <button class="burger" type="button" id="drawerClose" aria-label="إغلاق القائمة"><x-icon name="x" /></button>
    </div>
    <a class="drawer__link" href="{{ route('home') }}">الرئيسية <x-icon name="chevron-left" style="width:14px;height:14px" /></a>
    <a class="drawer__link" href="{{ route('courses.index') }}">المواد والمناهج <x-icon name="chevron-left" style="width:14px;height:14px" /></a>
    <a class="drawer__link" href="{{ route('videos') }}">الفيديوهات <x-icon name="chevron-left" style="width:14px;height:14px" /></a>
    <a class="drawer__link" href="{{ route('packages.index') }}">الباقات <x-icon name="chevron-left" style="width:14px;height:14px" /></a>
    <a class="drawer__link" href="{{ route('about') }}">عن المستر <x-icon name="chevron-left" style="width:14px;height:14px" /></a>
    <a class="drawer__link" href="{{ route('faq') }}">أسئلة شائعة <x-icon name="chevron-left" style="width:14px;height:14px" /></a>
    <a class="drawer__link" href="{{ route('contact') }}">تواصل معنا <x-icon name="chevron-left" style="width:14px;height:14px" /></a>

    <div class="drawer__label">الصفوف الدراسية</div>
    @foreach ($navStages as $stage)
        <div class="drawer__label" style="padding-top:4px;color:var(--text-3)">{{ $stage->name }}</div>
        @foreach ($stage->grades as $grade)
            <a class="drawer__link" href="{{ route('grade.show', $grade->slug) }}" style="border:0;padding-block:8px">{{ $grade->name }}</a>
        @endforeach
    @endforeach

    <div class="drawer__cta">
        @auth
            <a class="btn btn--primary btn--block" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard') }}">حسابي</a>
        @else
            <a class="btn btn--primary btn--block" href="{{ route('register') }}">سجّل الآن</a>
            <a class="btn btn--ghost btn--block" href="{{ route('login') }}">تسجيل الدخول</a>
        @endauth
        <a class="btn btn--wa btn--block" href="{{ \App\Support\Site::whatsapp() }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> واتساب المستر</a>
    </div>
</aside>

<main id="main">
    @if (session('status'))
        <div class="toast-wrap">
            <div class="toast"><x-icon name="check-circle" /><span>{{ session('status') }}</span></div>
        </div>
    @endif
    @yield('content')
</main>

<footer class="site-foot" id="contact">
    <div class="wrap wrap--wide">
        <div class="site-foot__grid">
            <div>
                <div class="brand mb-3">
                    <img class="brand__logo" src="{{ asset('img/logo.webp') }}" alt="" width="40" height="40">
                    <span class="brand__text">
                        <span class="brand__name">{{ $siteSettings['brand_full'] ?? '' }}</span>
                        <span class="brand__sub">{{ $siteSettings['teacher_name'] ?? '' }}</span>
                    </span>
                </div>
                <p class="small" style="max-width:38ch">{{ $siteSettings['about_body'] ?? '' }}</p>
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
                <h4>المنصة</h4>
                <ul>
                    <li><a href="{{ route('courses.index') }}">المواد والمناهج</a></li>
                    <li><a href="{{ route('videos') }}">مكتبة الفيديو</a></li>
                    <li><a href="{{ route('packages.index') }}">الباقات</a></li>
                    <li><a href="{{ route('faq') }}">أسئلة شائعة</a></li>
                    <li><a href="{{ route('about') }}">عن المستر</a></li>
                    <li><a href="{{ route('login') }}">دخول الطلاب</a></li>
                </ul>
            </div>

            <div>
                <h4>تواصل</h4>
                <ul>
                    @if (!empty($siteSettings['phone']))
                        <li><a href="{{ \App\Support\Site::tel() }}" dir="ltr" style="display:inline-block">{{ $siteSettings['phone'] }}</a></li>
                    @endif
                    @if (!empty($siteSettings['address']))
                        <li><span>{{ $siteSettings['address'] }}</span></li>
                    @endif
                    @if (!empty($siteSettings['youtube']))
                        <li><a href="{{ $siteSettings['youtube'] }}" target="_blank" rel="noopener">قناة اليوتيوب</a></li>
                    @endif
                    <li><a href="{{ route('contact') }}">احجز مكانك</a></li>
                </ul>
            </div>
        </div>

        <div class="site-foot__bottom">
            <span>&copy; {{ date('Y') }} {{ $siteSettings['brand_full'] ?? '' }} — كل الحقوق محفوظة.</span>
            <span class="site-foot__credit">
                <span class="dot"></span>
                Designed by <strong>Eng. Mahmoud Negm</strong>
            </span>
        </div>
    </div>
</footer>

<script src="{{ asset('assets/lib/gsap.min.js') }}" defer></script>
<script src="{{ asset('assets/lib/ScrollTrigger.min.js') }}" defer></script>
<script src="{{ asset('assets/lib/lenis.min.js') }}" defer></script>
<script src="{{ asset('js/app.js') }}?v={{ \App\Support\Site::assetVersion('js/app.js') }}" defer></script>
<script src="{{ asset('js/motion.js') }}?v={{ \App\Support\Site::assetVersion('js/motion.js') }}" defer type="module"></script>
@stack('scripts')
</body>
</html>
