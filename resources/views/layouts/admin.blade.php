<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#050b18">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'لوحة التحكم') — {{ $siteSettings['brand_full'] ?? 'منصة القبطان' }}</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
<div class="admin-shell">
    <aside class="admin-side">
        <a class="admin-side__brand" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('img/logo.webp') }}" alt="" width="34" height="34">
            <span class="brand__text">
                <span class="brand__name">{{ $siteSettings['brand'] ?? 'القبطان' }}</span>
                <span class="brand__sub">لوحة التحكم</span>
            </span>
        </a>

        <a class="admin-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}">
            <x-icon name="dashboard" /> نظرة عامة
        </a>
        <a class="admin-link {{ request()->routeIs('admin.grades.*') ? 'is-active' : '' }}" href="{{ route('admin.grades.index') }}">
            <x-icon name="layers" /> الصفوف والوحدات
        </a>
        <a class="admin-link {{ request()->routeIs('admin.lessons.*') ? 'is-active' : '' }}" href="{{ route('admin.lessons.index') }}">
            <x-icon name="book" /> الدروس
        </a>
        <a class="admin-link {{ request()->routeIs('admin.videos.*') ? 'is-active' : '' }}" href="{{ route('admin.videos.index') }}">
            <x-icon name="video" /> الفيديوهات
        </a>
        <a class="admin-link {{ request()->routeIs('admin.packages.*') ? 'is-active' : '' }}" href="{{ route('admin.packages.index') }}">
            <x-icon name="money" /> الباكدجات
        </a>
        <a class="admin-link {{ request()->routeIs('admin.schedule.*') ? 'is-active' : '' }}" href="{{ route('admin.schedule.index') }}">
            <x-icon name="calendar" /> المواعيد
        </a>
        <a class="admin-link {{ request()->routeIs('admin.honor.*') ? 'is-active' : '' }}" href="{{ route('admin.honor.index') }}">
            <x-icon name="trophy" /> لوحة الشرف
        </a>
        <a class="admin-link {{ request()->routeIs('admin.testimonials.*') ? 'is-active' : '' }}" href="{{ route('admin.testimonials.index') }}">
            <x-icon name="chat" /> آراء الطلبة
        </a>
        <a class="admin-link {{ request()->routeIs('admin.bookings.*') ? 'is-active' : '' }}" href="{{ route('admin.bookings.index') }}">
            <x-icon name="user" /> طلبات الحجز
        </a>
        <a class="admin-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}" href="{{ route('admin.settings.edit') }}">
            <x-icon name="settings" /> إعدادات الموقع
        </a>

        <div style="margin-top:auto;padding-top:16px;border-top:1px solid var(--line)">
            <a class="admin-link" href="{{ route('home') }}" target="_blank" rel="noopener"><x-icon name="eye" /> عرض الموقع</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="admin-link" type="submit" style="background:none;border:0;width:100%;cursor:pointer;text-align:start;font-family:inherit">
                    <x-icon name="logout" /> خروج
                </button>
            </form>
        </div>
    </aside>

    <main class="admin-main">
        @if (session('status'))
            <div class="alert alert--ok">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert--err">
                <strong>فيه حاجات محتاجة تصحيح:</strong>
                <ul style="margin:6px 0 0;padding-inline-start:18px">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
@stack('scripts')
</body>
</html>
