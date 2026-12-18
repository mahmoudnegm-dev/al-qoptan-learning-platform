@extends('layouts.app')

@section('title', 'تسجيل الدخول — ' . ($siteSettings['brand_full'] ?? ''))

@section('content')
    <section class="wrap auth-wrap">
        <div class="auth-card">
            <h1>تسجيل الدخول</h1>
            <p class="sub">ادخل برقم موبايلك والباسورد اللي سجلت بيهم.</p>

            @if ($errors->any())
                <div class="alert alert--err">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="field">
                    <label for="phone">رقم الموبايل</label>
                    <input class="input" id="phone" name="phone" value="{{ old('phone') }}" required
                           inputmode="tel" pattern="01[0-9]{9}" placeholder="01xxxxxxxxx" dir="ltr" autocomplete="username">
                </div>
                <div class="field">
                    <label for="password">الباسورد</label>
                    <input class="input" id="password" name="password" type="password" required autocomplete="current-password" placeholder="••••••••">
                </div>
                <div class="field flex items-center gap-2">
                    <input id="remember" name="remember" type="checkbox" value="1" style="width:auto">
                    <label for="remember" style="margin:0">افتكرني</label>
                </div>
                <button class="btn btn--primary btn--block" type="submit">دخول</button>
            </form>

            <p class="auth-alt">معندكش حساب؟ <a href="{{ route('register') }}">سجّل الآن</a></p>
        </div>

        <div class="auth-art center">
            <img src="{{ asset('img/people/teacher-cartoon.webp') }}" alt="{{ $siteSettings['teacher_name'] ?? '' }}"
                 style="max-width:320px;margin-inline:auto" width="700" height="586">
            <p class="mt-3" style="font-size:.9rem">رحلة {{ $siteSettings['brand'] ?? 'القبطان' }} بتبدأ من أول درس ⚓</p>
        </div>
    </section>
@endsection
