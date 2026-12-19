@extends('layouts.app')
@section('title', 'عن المستر — ' . ($siteSettings['teacher_name'] ?? ''))
@section('content')
    <section class="page-hero">
        <div class="wrap wrap--wide">
            <nav class="breadcrumb"><a href="{{ route('home') }}">الرئيسية</a><span class="sep">/</span><span aria-current="page">عن المستر</span></nav>
            <span class="eyebrow"><x-icon name="user" style="width:14px;height:14px" /> عن المستر</span>
            <h1>{{ $siteSettings['teacher_name'] ?? '' }}</h1>
            <p>{{ $siteSettings['teacher_title'] ?? '' }} — {{ $siteSettings['teacher_place'] ?? '' }}</p>
        </div>
    </section>

    <section class="section">
        <div class="wrap wrap--wide">
            <div class="teacher-card">
                <div class="teacher-card__photo">
                    <span class="hero__ring" aria-hidden="true" style="width:240px"></span>
                    <img src="{{ asset('img/people/teacher.webp') }}" alt="{{ $siteSettings['teacher_name'] ?? 'المستر' }}" width="260" height="360">
                </div>
                <div>
                    <span class="chip chip--cyan"><x-icon name="shield" /> المنصة الرسمية</span>
                    <h2 class="mt-3">{{ $siteSettings['about_title'] ?? '' }}</h2>
                    <p>{{ $siteSettings['about_body'] ?? '' }}</p>
                    <div class="flex wrap-flex gap-2 mt-4">
                        @foreach (\App\Support\Site::stats() as $stat)
                            <span class="chip"><strong style="color:var(--text)">{{ $stat['value'] }}</strong> {{ $stat['label'] }}</span>
                        @endforeach
                    </div>
                    <div class="flex wrap-flex gap-2 mt-4">
                        <a class="btn btn--primary btn--sm" href="{{ route('courses.index') }}">شوف المواد <x-icon name="arrow-left" /></a>
                        <a class="btn btn--wa btn--sm" href="{{ \App\Support\Site::whatsapp() }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> واتساب</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--alt">
        <div class="wrap wrap--wide">
            <div class="section-head section-head--center">
                <span class="eyebrow">طريقة الشرح</span>
                <h2>ليه الطلبة بتحب القبطان؟</h2>
            </div>
            <div class="grid grid--3" data-reveal-group>
                @foreach (\App\Support\Site::features() as $feature)
                    <article class="feature" data-reveal>
                        <div class="icon-box"><x-icon :name="$feature['icon']" /></div>
                        <h3>{{ $feature['title'] }}</h3>
                        <p>{{ $feature['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @if ($honor->isNotEmpty())
        <section class="section--tight">
            <div class="wrap wrap--wide">
                <div class="unit-head"><span class="unit-dot unit-dot--gold"></span><h2 style="font-size:1.1rem;margin:0">لوحة الشرف</h2></div>
                <div class="grid grid--3">
                    @foreach ($honor as $student)
                        <div class="honor-card {{ $loop->first ? 'honor-card--first' : '' }}">
                            <div class="avatar">{{ $student->initials() }}</div>
                            <div>
                                <div class="honor-card__name">{{ $student->name }}</div>
                                <div class="honor-card__meta">{{ $student->score }}</div>
                            </div>
                            @if ($student->rank)<span class="honor-card__rank">{{ $student->rank }}</span>@endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($testimonials->isNotEmpty())
        <section class="section--tight">
            <div class="wrap wrap--wide">
                <div class="section-head"><span class="eyebrow">آراء الطلبة</span><h2>كلامهم عن المنصة</h2></div>
                <div class="grid grid--3">
                    @foreach ($testimonials as $testimonial)
                        <article class="quote">
                            <p class="quote__body">{{ $testimonial->body }}</p>
                            <div class="quote__who">
                                <div class="avatar">{{ mb_substr($testimonial->name, 0, 1) }}</div>
                                <div>
                                    <div class="quote__name">{{ $testimonial->name }}</div>
                                    <div class="quote__grade">{{ $testimonial->grade_label }}</div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section--tight">
        <div class="wrap wrap--wide">
            <div class="cta-band">
                <h2>ابدأ مع القبطان النهاردة</h2>
                <p>سجّل حسابك، اختار صفك، وابدأ أول درس في دقايق.</p>
                <div class="cta-band__actions">
                    <a class="btn btn--primary btn--lg" href="{{ route('register') }}">سجّل الآن <x-icon name="arrow-left" /></a>
                    <a class="btn btn--ghost btn--lg" href="{{ route('contact') }}">تواصل معانا</a>
                </div>
            </div>
        </div>
    </section>
@endsection
