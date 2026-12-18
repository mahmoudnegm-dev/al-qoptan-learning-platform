@extends('layouts.app')

@section('title', 'إنشاء حساب — ' . ($siteSettings['brand_full'] ?? ''))

@section('content')
    <section class="wrap auth-wrap">
        <div class="auth-card">
            <h1>إنشاء حساب</h1>
            <p class="sub">سجّل بياناتك عشان تتابع دروسك وتقدمك في صفك.</p>

            @if ($errors->any())
                <div class="alert alert--err">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="field">
                    <label for="name">الاسم بالكامل</label>
                    <input class="input" id="name" name="name" value="{{ old('name') }}" required maxlength="80" autocomplete="name">
                </div>
                <div class="field">
                    <label for="phone">رقم الموبايل</label>
                    <input class="input" id="phone" name="phone" value="{{ old('phone') }}" required
                           inputmode="tel" pattern="01[0-9]{9}" placeholder="01xxxxxxxxx" dir="ltr" autocomplete="username">
                    <div class="field__hint">هو ده اللي هتدخل بيه، 11 رقم يبدأ بـ 01.</div>
                </div>
                <div class="field">
                    <label for="grade_slug">الصف الدراسي</label>
                    <select class="input" id="grade_slug" name="grade_slug" required>
                        <option value="" disabled {{ old('grade_slug') ? '' : 'selected' }}>اختر الصف</option>
                        @foreach ($navStages as $stage)
                            <optgroup label="{{ $stage->name }}">
                                @foreach ($stage->grades as $grade)
                                    <option value="{{ $grade->slug }}" @selected(old('grade_slug') === $grade->slug)>{{ $grade->name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>
                <div class="row row--2">
                    <div class="field">
                        <label for="password">الباسورد</label>
                        <input class="input" id="password" name="password" type="password" required minlength="6" autocomplete="new-password">
                    </div>
                    <div class="field">
                        <label for="password_confirmation">تأكيد الباسورد</label>
                        <input class="input" id="password_confirmation" name="password_confirmation" type="password" required minlength="6" autocomplete="new-password">
                    </div>
                </div>
                <button class="btn btn--primary btn--block" type="submit">إنشاء الحساب</button>
            </form>

            <p class="auth-alt">عندك حساب؟ <a href="{{ route('login') }}">تسجيل الدخول</a></p>
        </div>

        <div class="auth-art center">
            <img src="{{ asset('img/people/teacher-cartoon.webp') }}" alt="{{ $siteSettings['teacher_name'] ?? '' }}"
                 style="max-width:320px;margin-inline:auto" width="700" height="586">
            <p class="mt-3" style="font-size:.9rem">خطوة واحدة وتكون مع {{ $siteSettings['brand'] ?? 'القبطان' }} ⚓</p>
        </div>
    </section>
@endsection
