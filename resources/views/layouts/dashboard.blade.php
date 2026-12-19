<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#04070e">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'حسابي') — {{ $siteSettings['brand_full'] ?? 'منصة القبطان' }}</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Tajawal:wght@500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ \App\Support\Site::assetVersion('css/app.css') }}">
</head>
<body>
@php
    $user = auth()->user();
    $unread = $user->unreadNotifications()->count();
    $nav = [
        ['route' => 'student.dashboard', 'label' => 'نظرة عامة', 'icon' => 'dashboard', 'match' => 'student.dashboard'],
        ['route' => 'student.courses', 'label' => 'كورساتي', 'icon' => 'book', 'match' => 'student.courses'],
        ['route' => 'student.assignments.index', 'label' => 'الواجبات', 'icon' => 'clipboard', 'match' => 'student.assignments.*'],
        ['route' => 'student.quizzes.index', 'label' => 'الاختبارات', 'icon' => 'target', 'match' => 'student.quizzes.*'],
        ['route' => 'student.results', 'label' => 'نتائجي', 'icon' => 'chart', 'match' => 'student.results'],
        ['route' => 'student.notifications', 'label' => 'الإشعارات', 'icon' => 'bell', 'match' => 'student.notifications', 'count' => $unread],
        ['route' => 'student.profile', 'label' => 'حسابي', 'icon' => 'user', 'match' => 'student.profile'],
    ];
@endphp

<div class="scrim" id="scrim"></div>
<aside class="side" id="side">
    <a class="side__brand brand" href="{{ route('home') }}">
        <img class="brand__logo" src="{{ asset('img/logo.webp') }}" alt="" width="36" height="36">
        <span class="brand__text">
            <span class="brand__name">{{ $siteSettings['brand'] ?? 'القبطان' }}</span>
            <span class="brand__sub">لوحة الطالب</span>
        </span>
    </a>

    <div class="side__label">التعلّم</div>
    @foreach ($nav as $item)
        @if (($item['label'] ?? '') === 'حسابي')
            <div class="side__label">الحساب</div>
        @endif
        <a class="side__link {{ request()->routeIs($item['match']) ? 'is-active' : '' }}" href="{{ route($item['route']) }}">
            <x-icon :name="$item['icon']" />
            <span>{{ $item['label'] }}</span>
            @if (!empty($item['count']))
                <span class="side__count">{{ $item['count'] }}</span>
            @endif
        </a>
    @endforeach

    <div class="side__label">الموقع</div>
    <a class="side__link" href="{{ route('home') }}"><x-icon name="home" /><span>الصفحة الرئيسية</span></a>
    <a class="side__link" href="{{ route('courses.index') }}"><x-icon name="globe" /><span>كل المواد</span></a>
    <a class="side__link" href="{{ route('videos') }}"><x-icon name="video" /><span>مكتبة الفيديو</span></a>

    <div class="side__foot">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="side__link" type="submit" style="width:100%"><x-icon name="logout" /><span>تسجيل الخروج</span></button>
        </form>
    </div>
</aside>

<div class="main">
    <div class="topbar">
        <button class="icon-btn side-toggle" type="button" data-side-toggle aria-label="القائمة"><x-icon name="menu" /></button>
        <div>
            <p class="topbar__crumb">لوحة الطالب</p>
            <h1 class="topbar__title">@yield('heading', 'نظرة عامة')</h1>
        </div>
        <div class="topbar__actions">
            <a class="icon-btn" href="{{ route('student.notifications') }}" aria-label="الإشعارات">
                <x-icon name="bell" />
                @if ($unread > 0)<span class="icon-btn__dot"></span>@endif
            </a>
            <a class="avatar" href="{{ route('student.profile') }}" aria-label="حسابي">{{ $user->initials() }}</a>
        </div>
    </div>

    <div class="page">
        @if (session('status'))
            <div class="toast-wrap">
                <div class="toast"><x-icon name="check-circle" /><span>{{ session('status') }}</span></div>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert--err">
                <x-icon name="alert" />
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif
        @yield('content')
    </div>
</div>

<script src="{{ asset('js/app.js') }}?v={{ \App\Support\Site::assetVersion('js/app.js') }}" defer></script>
@stack('scripts')
</body>
</html>
