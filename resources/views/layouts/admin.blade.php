<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#04070e">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة التحكم') — {{ $siteSettings['brand_full'] ?? 'منصة القبطان' }}</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Tajawal:wght@500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ \App\Support\Site::assetVersion('css/app.css') }}">
</head>
<body>
@php
    $groups = [
        'المحتوى' => [
            ['route' => 'admin.dashboard', 'label' => 'نظرة عامة', 'icon' => 'dashboard', 'match' => 'admin.dashboard'],
            ['route' => 'admin.grades.index', 'label' => 'الصفوف والوحدات', 'icon' => 'layers', 'match' => 'admin.grades.*'],
            ['route' => 'admin.subjects.index', 'label' => 'المواد', 'icon' => 'book', 'match' => 'admin.subjects.*'],
            ['route' => 'admin.lessons.index', 'label' => 'الدروس والموارد', 'icon' => 'list-check', 'match' => 'admin.lessons.*'],
            ['route' => 'admin.videos.index', 'label' => 'الفيديوهات', 'icon' => 'video', 'match' => 'admin.videos.*'],
        ],
        'الطلاب' => [
            ['route' => 'admin.students.index', 'label' => 'الطلاب', 'icon' => 'users', 'match' => 'admin.students.*'],
            ['route' => 'admin.enrollments.index', 'label' => 'الاشتراكات', 'icon' => 'card', 'match' => 'admin.enrollments.*', 'count' => \App\Models\Enrollment::where('status', 'pending')->count()],
            ['route' => 'admin.submissions.index', 'label' => 'النتائج', 'icon' => 'chart', 'match' => 'admin.results.*'],
            ['route' => 'admin.reset-requests.index', 'label' => 'استعادة الباسورد', 'icon' => 'key', 'match' => 'admin.reset-requests.*', 'count' => \App\Models\PasswordResetRequest::where('status', 'pending')->count()],
        ],
        'التعليم' => [
            ['route' => 'admin.assignments.index', 'label' => 'الواجبات', 'icon' => 'clipboard', 'match' => 'admin.assignments.*'],
            ['route' => 'admin.submissions.index', 'label' => 'التسليمات', 'icon' => 'upload', 'match' => 'admin.submissions.*'],
            ['route' => 'admin.quizzes.index', 'label' => 'الاختبارات', 'icon' => 'target', 'match' => 'admin.quizzes.*'],
            ['route' => 'admin.announcements.index', 'label' => 'الإعلانات', 'icon' => 'bell', 'match' => 'admin.announcements.*'],
        ],
        'التفاعل' => [
            ['route' => 'admin.reviews.index', 'label' => 'تقييمات المواد', 'icon' => 'star', 'match' => 'admin.reviews.*', 'count' => \App\Models\Review::where('is_approved', false)->count()],
            ['route' => 'admin.testimonials.index', 'label' => 'آراء الطلبة', 'icon' => 'chat', 'match' => 'admin.testimonials.*', 'count' => \App\Models\Testimonial::where('is_approved', false)->count()],
            ['route' => 'admin.bookings.index', 'label' => 'طلبات الحجز', 'icon' => 'calendar', 'match' => 'admin.bookings.*', 'count' => \App\Models\Booking::where('status', 'new')->count()],
        ],
        'الموقع' => [
            ['route' => 'admin.packages.index', 'label' => 'الباقات', 'icon' => 'money', 'match' => 'admin.packages.*'],
            ['route' => 'admin.schedule.index', 'label' => 'المواعيد', 'icon' => 'clock', 'match' => 'admin.schedule.*'],
            ['route' => 'admin.honor.index', 'label' => 'لوحة الشرف', 'icon' => 'trophy', 'match' => 'admin.honor.*'],
            ['route' => 'admin.settings.edit', 'label' => 'إعدادات الموقع', 'icon' => 'settings', 'match' => 'admin.settings.*'],
        ],
    ];
@endphp

<div class="scrim" id="scrim"></div>
<aside class="side" id="side">
    <a class="side__brand brand" href="{{ route('admin.dashboard') }}">
        <img class="brand__logo" src="{{ asset('img/logo.webp') }}" alt="" width="36" height="36">
        <span class="brand__text">
            <span class="brand__name">{{ $siteSettings['brand'] ?? 'القبطان' }}</span>
            <span class="brand__sub">لوحة المستر</span>
        </span>
    </a>

    @foreach ($groups as $label => $links)
        <div class="side__label">{{ $label }}</div>
        @foreach ($links as $link)
            <a class="side__link {{ request()->routeIs($link['match']) ? 'is-active' : '' }}" href="{{ route($link['route']) }}">
                <x-icon :name="$link['icon']" />
                <span>{{ $link['label'] }}</span>
                @if (!empty($link['count']))
                    <span class="side__count">{{ $link['count'] }}</span>
                @endif
            </a>
        @endforeach
    @endforeach

    <div class="side__foot">
        <a class="side__link" href="{{ route('home') }}" target="_blank"><x-icon name="globe" /><span>فتح الموقع</span></a>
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
            <p class="topbar__crumb">لوحة المستر</p>
            <h1 class="topbar__title">@yield('heading', 'نظرة عامة')</h1>
        </div>
        <div class="topbar__actions">
            <a class="icon-btn" href="{{ route('home') }}" target="_blank" aria-label="الموقع"><x-icon name="globe" /></a>
            <span class="avatar" aria-hidden="true">{{ auth()->user()->initials() }}</span>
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
