@extends('layouts.app')
@section('title', 'استعادة الباسورد')
@section('content')
    <div class="auth">
        <div class="auth__art">
            <div>
                <span class="eyebrow"><x-icon name="key" style="width:14px;height:14px" /> استعادة الحساب</span>
                <h2>نسيت الباسورد؟ مش مشكلة</h2>
                <p class="lead">ابعت طلب برقم موبايلك والمستر هيحطلك باسورد جديد ويكلمك بيه.</p>
            </div>
            <ul class="auth__points">
                <li><x-icon name="check-circle" /><span>مفيش إيميل مطلوب — الطلب بيوصل للمستر مباشرة.</span></li>
                <li><x-icon name="check-circle" /><span>الباسورد الجديد بيتحدد من لوحة المستر ومبيتبعتش في رسالة عامة.</span></li>
                <li><x-icon name="check-circle" /><span>لو رقمك مش مسجل، اتأكد منه أو كلّم المستر على الواتساب.</span></li>
            </ul>
        </div>
        <div class="auth__form">
            <div class="auth__box">
                <h1>استعادة الباسورد</h1>
                <p>اكتب رقم الموبايل المسجل على حسابك.</p>
                <form method="POST" action="{{ route('password.email') }}" data-loading>
                    @csrf
                    <div class="field">
                        <label for="phone">رقم الموبايل</label>
                        <input class="input @error('phone') has-error @enderror" id="phone" name="phone" value="{{ old('phone') }}" required inputmode="tel" pattern="01[0-9]{9}" dir="ltr" placeholder="01xxxxxxxxx" autofocus>
                        @error('phone') <div class="field__error"><x-icon name="alert" /> {{ $message }}</div> @enderror
                    </div>
                    <button class="btn btn--primary btn--block btn--lg" type="submit">ابعت طلب الاستعادة</button>
                </form>
                <p class="auth__foot"><a href="{{ route('login') }}">رجوع لتسجيل الدخول</a></p>
            </div>
        </div>
    </div>
@endsection
