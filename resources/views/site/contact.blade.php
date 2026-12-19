@extends('layouts.app')
@section('title', 'تواصل وحجز — ' . ($siteSettings['brand_full'] ?? ''))
@section('content')
    <section class="page-hero">
        <div class="wrap wrap--wide">
            <nav class="breadcrumb"><a href="{{ route('home') }}">الرئيسية</a><span class="sep">/</span><span aria-current="page">تواصل</span></nav>
            <span class="eyebrow"><x-icon name="phone" style="width:14px;height:14px" /> تواصل</span>
            <h1>احجز مكانك أو كلّم المستر</h1>
            <p>سيب بياناتك والمستر هيتواصل معاك لتأكيد الميعاد، أو كلمنا على الواتساب على طول.</p>
        </div>
    </section>

    <section class="section--tight">
        <div class="wrap wrap--wide">
            <div class="grid grid--2" style="align-items:start">
                <div class="card">
                    <h2 style="font-size:1.15rem">طلب حجز</h2>
                    <form method="POST" action="{{ route('booking.store') }}" data-loading>
                        @csrf
                        <div class="field">
                            <label for="b-name">الاسم بالكامل</label>
                            <input class="input" id="b-name" name="name" value="{{ old('name') }}" required maxlength="80" placeholder="اسمك بالكامل">
                            @error('name') <div class="field__error">{{ $message }}</div> @enderror
                        </div>
                        <div class="row row--2">
                            <div class="field">
                                <label for="b-phone">رقم الموبايل</label>
                                <input class="input" id="b-phone" name="phone" value="{{ old('phone') }}" required inputmode="tel"
                                       pattern="01[0-9]{9}" placeholder="01xxxxxxxxx" dir="ltr">
                                @error('phone') <div class="field__error">{{ $message }}</div> @enderror
                            </div>
                            <div class="field">
                                <label for="b-grade">الصف الدراسي</label>
                                <select class="input" id="b-grade" name="grade_label" required>
                                    <option value="" disabled {{ old('grade_label') ? '' : 'selected' }}>اختر الصف</option>
                                    @foreach ($navStages as $stage)
                                        <optgroup label="{{ $stage->name }}">
                                            @foreach ($stage->grades as $grade)
                                                <option value="{{ $grade->name }}" @selected(old('grade_label') === $grade->name)>{{ $grade->name }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                @error('grade_label') <div class="field__error">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="field">
                            <label for="b-time">الميعاد المفضل</label>
                            <input class="input" id="b-time" name="preferred_time" value="{{ old('preferred_time') }}" maxlength="80" placeholder="مثال: السبت بعد الضهر">
                            @error('preferred_time') <div class="field__error">{{ $message }}</div> @enderror
                        </div>
                        <div class="field">
                            <label for="b-note">ملاحظات (اختياري)</label>
                            <textarea class="input" id="b-note" name="note" maxlength="500" style="min-height:90px">{{ old('note') }}</textarea>
                        </div>
                        <button class="btn btn--primary btn--block" type="submit"><x-icon name="send" /> أرسل طلب الحجز</button>
                    </form>
                </div>

                <div style="display:grid;gap:var(--sp-4)">
                    <div class="card">
                        <h2 style="font-size:1.15rem">بيانات التواصل</h2>
                        <div style="display:grid;gap:10px">
                            @if (!empty($siteSettings['phone']))
                                <a class="resource" href="{{ \App\Support\Site::tel() }}"><x-icon name="phone" /><span dir="ltr">{{ $siteSettings['phone'] }}</span></a>
                            @endif
                            @if (!empty($siteSettings['whatsapp']))
                                <a class="resource" href="{{ \App\Support\Site::whatsapp() }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /><span>واتساب</span></a>
                            @endif
                            @if (!empty($siteSettings['facebook']))
                                <a class="resource" href="{{ $siteSettings['facebook'] }}" target="_blank" rel="noopener"><x-icon name="facebook" /><span>فيسبوك</span></a>
                            @endif
                            @if (!empty($siteSettings['youtube']))
                                <a class="resource" href="{{ $siteSettings['youtube'] }}" target="_blank" rel="noopener"><x-icon name="youtube" /><span>قناة اليوتيوب</span></a>
                            @endif
                            @if (!empty($siteSettings['address']))
                                <div class="resource"><x-icon name="pin" /><span>{{ $siteSettings['address'] }}</span></div>
                            @endif
                        </div>
                    </div>

                    @if (!empty($siteSettings['map_embed']))
                        <div class="card card--flush">
                            <iframe src="{{ $siteSettings['map_embed'] }}" style="width:100%;height:280px;border:0" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade" title="خريطة المقر"></iframe>
                        </div>
                    @endif

                    @if ($schedule->isNotEmpty())
                        <div class="card">
                            <h2 style="font-size:1.15rem">مواعيد المجموعات</h2>
                            <div style="display:grid;gap:10px">
                                @foreach ($schedule as $slot)
                                    <div class="lesson-row" style="grid-template-columns:1fr auto">
                                        <div>
                                            <p class="lesson-row__title">{{ $slot->title }}</p>
                                            <div class="lesson-row__meta">
                                                @if ($slot->grade_label)<span>{{ $slot->grade_label }}</span>@endif
                                                @if ($slot->day)<span>{{ $slot->day }}</span>@endif
                                                @if ($slot->time)<span>{{ $slot->time }}</span>@endif
                                                @if ($slot->place)<span>{{ $slot->place }}</span>@endif
                                            </div>
                                        </div>
                                        <span class="chip chip--green">متاح</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
