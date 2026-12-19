@extends('layouts.app')
@section('title', 'الطلب وصل')
@section('content')
    <div class="auth">
        <div class="auth__art">
            <div>
                <span class="eyebrow"><x-icon name="check-circle" style="width:14px;height:14px" /> تم</span>
                <h2>طلبك وصل للمستر</h2>
                <p class="lead">هيتواصل معاك على رقم موبايلك عشان تسلمك الباسورد الجديد.</p>
            </div>
        </div>
        <div class="auth__form">
            <div class="auth__box">
                <div class="empty" style="border-style:solid">
                    <div class="empty__icon" style="color:var(--green)"><x-icon name="check-circle" /></div>
                    <strong>الطلب اتبعت</strong>
                    @if ($phone)
                        هنراجع طلب الاستعادة للرقم <span dir="ltr">{{ $phone }}</span> والمستر هيكلمك.
                    @endif
                    <p class="small mt-3">لو محتاج تسرّع، ابعت للمستر على الواتساب.</p>
                    <div class="flex gap-2 wrap-flex" style="justify-content:center">
                        <a class="btn btn--wa btn--sm" href="{{ \App\Support\Site::whatsapp('محتاج أستعيد باسورد حسابي') }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> واتساب</a>
                        <a class="btn btn--ghost btn--sm" href="{{ route('login') }}">رجوع للدخول</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
