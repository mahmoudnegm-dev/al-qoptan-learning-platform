@extends('layouts.app')
@section('title', 'إنشاء حساب — ' . ($siteSettings['brand_full'] ?? ''))

@section('content')
    <div class="auth">
        <div class="auth__art">
            <div>
                <span class="eyebrow"><x-icon name="graduation" style="width:14px;height:14px" /> حساب مجاني</span>
                <h2>ابدأ رحلتك مع {{ $siteSettings['brand'] ?? 'القبطان' }} في دقيقة</h2>
                <p class="lead">التسجيل مجاني وبيفتحلك دروس صفك وتقدمك وواجباتك.</p>
            </div>
            <ul class="auth__points">
                <li><x-icon name="check-circle" /><span>كل وحدات ودروس صفك مرتبة في مكان واحد.</span></li>
                <li><x-icon name="check-circle" /><span>تعلّم الدروس كمكتملة وتابع نسبة إنجازك.</span></li>
                <li><x-icon name="check-circle" /><span>الواجبات والاختبارات بنتايج فورية.</span></li>
            </ul>
        </div>

        <div class="auth__form">
            <div class="auth__box">
                <h1>إنشاء حساب طالب</h1>
                <p>باسمك ورقم موبايلك وصفك الدراسي.</p>

                <form method="POST" action="{{ route('register.store') }}" data-loading>
                    @csrf
                    <div class="field">
                        <label for="name">الاسم بالكامل</label>
                        <input class="input @error('name') has-error @enderror" id="name" name="name" value="{{ old('name') }}" required minlength="3" maxlength="80" placeholder="اسمك بالكامل" autofocus>
                        @error('name') <div class="field__error"><x-icon name="alert" /> {{ $message }}</div> @enderror
                    </div>
                    <div class="row row--2">
                        <div class="field">
                            <label for="r-phone">رقم الموبايل</label>
                            <input class="input @error('phone') has-error @enderror" id="r-phone" name="phone" value="{{ old('phone') }}" required inputmode="tel" pattern="01[0-9]{9}" dir="ltr" placeholder="01xxxxxxxxx">
                            @error('phone') <div class="field__error"><x-icon name="alert" /> {{ $message }}</div> @enderror
                        </div>
                        <div class="field">
                            <label for="grade_slug">الصف الدراسي</label>
                            <select class="input @error('grade_slug') has-error @enderror" id="grade_slug" name="grade_slug" required>
                                <option value="" disabled {{ old('grade_slug') ? '' : 'selected' }}>اختر الصف</option>
                                @foreach ($navStages as $stage)
                                    <optgroup label="{{ $stage->name }}">
                                        @foreach ($stage->grades as $grade)
                                            <option value="{{ $grade->slug }}" @selected(old('grade_slug') === $grade->slug)>{{ $grade->name }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('grade_slug') <div class="field__error"><x-icon name="alert" /> {{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="row row--2">
                        <div class="field">
                            <label for="password">الباسورد</label>
                            <input class="input @error('password') has-error @enderror" id="password" name="password" type="password" required minlength="6" autocomplete="new-password" placeholder="6 حروف على الأقل">
                            @error('password') <div class="field__error"><x-icon name="alert" /> {{ $message }}</div> @enderror
                        </div>
                        <div class="field">
                            <label for="password_confirmation">تأكيد الباسورد</label>
                            <input class="input" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="اكتبه تاني">
                        </div>
                    </div>
                    <button class="btn btn--primary btn--block btn--lg" type="submit">إنشاء الحساب</button>
                </form>

                <p class="auth__foot">عندك حساب بالفعل؟ <a href="{{ route('login') }}">تسجيل الدخول</a></p>
            </div>
        </div>
    </div>
@endsection
