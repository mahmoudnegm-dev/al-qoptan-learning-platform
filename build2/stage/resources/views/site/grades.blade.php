@extends('layouts.app')
@section('title', 'الصفوف الدراسية — ' . ($siteSettings['brand_full'] ?? ''))
@section('content')
    <section class="page-hero">
        <div class="wrap wrap--wide">
            <nav class="breadcrumb"><a href="{{ route('home') }}">الرئيسية</a><span class="sep">/</span><span aria-current="page">الصفوف</span></nav>
            <span class="eyebrow"><x-icon name="graduation" style="width:14px;height:14px" /> المسارات التعليمية</span>
            <h1>الصفوف الدراسية</h1>
            <p>من الصف الرابع الابتدائي لحد الثالث الثانوي — كل صف له وحداته ودروسه وموارده.</p>
        </div>
    </section>

    <section class="section">
        <div class="wrap wrap--wide">
            @foreach ($stages as $stage)
                <div style="margin-bottom:var(--sp-7)">
                    <div class="unit-head">
                        <span class="unit-dot unit-dot--{{ $loop->index === 1 ? 'gold' : ($loop->index === 2 ? 'green' : 'blue') }}"></span>
                        <h2 style="font-size:1.15rem;margin:0">{{ $stage->name }}</h2>
                        <span class="chip">{{ $stage->grades->count() }} صفوف</span>
                    </div>
                    <div class="grid grid--3" data-reveal-group>
                        @foreach ($stage->grades as $grade)
                            <a class="grade-card" href="{{ route('grade.show', $grade->slug) }}" data-reveal>
                                <img class="grade-card__img" src="{{ $grade->coverUrl() }}" alt="{{ $grade->name }}" loading="lazy" width="480" height="320">
                                <span class="grade-card__arrow"><x-icon name="arrow-left" style="width:15px;height:15px" /></span>
                                <div class="grade-card__body">
                                    <span class="chip chip--cyan" style="align-self:flex-start">{{ $grade->units_count }} وحدات</span>
                                    <h3 class="grade-card__name">{{ $grade->name }}</h3>
                                    <div class="grade-card__meta"><span>{{ $grade->tagline }}</span></div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
