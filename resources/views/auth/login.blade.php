@extends('layouts.app')
@section('title', 'تسجيل الدخول — ' . ($siteSettings['brand_full'] ?? ''))

@section('content')
    <div class="auth">
        <div class="auth__art">
            <div>
                <span class="eyebrow"><x-icon name="shield" style="width:14px;height:14px" /> دخول آمن</span>
                <h2>أهلاً بيك تاني في منصة {{ $siteSettings['brand'] ?? 'القبطان' }}</h2>
                <p class="lead">تقدمك، دروسك، وواجباتك مستنيينك من حيث ما وقفت.</p>
            </div>
            <ul class="auth__points">
                <li><x-icon name="check-circle" /><span>تقدمك في كل درس محفوظ على حسابك.</span></li>
                <li><x-icon name="check-circle" /><span>الواجبات والاختبارات ونتايجها في مكان واحد.</span></li>
                <li><x-icon name="check-circle" /><span>إشعارات أول ما المستر يضيف درس أو نتيجة.</span></li>
            </ul>
        </div>

        <div class="auth__form">
            <div class="auth__box">
                <h1>تسجيل الدخول</h1>
                <p>ادخل برقم موبايلك والباسورد.</p>

                <form method="POST" action="{{ route('login.store') }}" data-loading>
                    @csrf
                    <div class="field">
                        <label for="phone">رقم الموبايل</label>
                        <input class="input @error('phone') has-error @enderror" id="phone" name="phone" value="{{ old('phone') }}"
                               required inputmode="tel" autocomplete="tel" dir="ltr" placeholder="01xxxxxxxxx" autofocus>
                        @error('phone') <div class="field__error"><x-icon name="alert" /> {{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label for="password">الباسورد</label>
                        <input class="input @error('password') has-error @enderror" id="password" name="password" type="password" required autocomplete="current-password" placeholder="••••••••">
                        @error('password') <div class="field__error"><x-icon name="alert" /> {{ $message }}</div> @enderror
                    </div>
                    <div class="flex between items-center mb-4 wrap-flex gap-2">
                        <label class="check"><input type="checkbox" name="remember" value="1"> افتكرني</label>
                        <a href="{{ route('password.request') }}" style="font-size:.82rem;color:var(--primary);font-weight:600">نسيت الباسورد؟</a>
                    </div>
                    <button class="btn btn--primary btn--block btn--lg" type="submit">دخول</button>
                </form>

                <p class="auth__foot">معندكش حساب؟ <a href="{{ route('register') }}">سجّل الآن مجاناً</a></p>
            </div>
        </div>
    </div>
@endsection
