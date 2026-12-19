@extends('layouts.app')

@section('title', 'المواد والمناهج — ' . ($siteSettings['brand_full'] ?? ''))
@section('description', 'كل مواد المنصة مقسّمة حسب الصف الدراسي: وحدات ودروس وموارد واختبارات.')

@section('content')
    <section class="page-hero">
        <div class="wrap wrap--wide">
            <nav class="breadcrumb" aria-label="مسار التنقل">
                <a href="{{ route('home') }}">الرئيسية</a><span class="sep">/</span>
                <span aria-current="page">المواد والمناهج</span>
            </nav>
            <div class="flex between items-end wrap-flex gap-4">
                <div>
                    <span class="eyebrow"><x-icon name="book" style="width:14px;height:14px" /> المكتبة التعليمية</span>
                    <h1>كل مواد <span class="accent">{{ $siteSettings['brand'] ?? 'القبطان' }}</span></h1>
                    <p>ابحث عن صفك أو مادتك، وابدأ من أول وحدة لآخر درس — الترتيب جاهز والتقدم بيتحفظ.</p>
                </div>
                <div class="chip chip--cyan"><x-icon name="layers" /> {{ $subjects->count() }} مادة متاحة</div>
            </div>
        </div>
    </section>

    <section class="section--tight">
        <div class="wrap wrap--wide">
            <form class="filter-bar" method="GET" action="{{ route('courses.index') }}">
                <div class="grow">
                    <label class="search-bar">
                        <x-icon name="search" />
                        <input type="search" name="q" value="{{ $q }}" placeholder="ابحث باسم المادة أو الصف...">
                    </label>
                </div>
                <select class="input" name="grade" style="max-width:220px" aria-label="الصف">
                    <option value="all">كل الصفوف</option>
                    @foreach ($grades as $grade)
                        <option value="{{ $grade->slug }}" @selected($gradeSlug === $grade->slug)>{{ $grade->name }}</option>
                    @endforeach
                </select>
                <select class="input" name="sort" style="max-width:190px" aria-label="الترتيب">
                    <option value="recommended" @selected($sort === 'recommended')>الترتيب المقترح</option>
                    <option value="grade" @selected($sort === 'grade')>حسب الصف</option>
                    <option value="az" @selected($sort === 'az')>أبجدياً</option>
                </select>
                <button class="btn btn--primary btn--sm" type="submit"><x-icon name="filter" /> تطبيق</button>
                @if ($q || ($gradeSlug && $gradeSlug !== 'all'))
                    <a class="btn btn--ghost btn--sm" href="{{ route('courses.index') }}">مسح</a>
                @endif
            </form>
        </div>
    </section>

    <section class="section--flush" style="padding-bottom:var(--sp-8)">
        <div class="wrap wrap--wide">
            @if ($subjects->isEmpty())
                <div class="empty">
                    <div class="empty__icon"><x-icon name="search" /></div>
                    <strong>مفيش نتايج مطابقة</strong>
                    جرّب كلمة تانية أو اختار «كل الصفوف».
                    <div class="mt-4"><a class="btn btn--ghost btn--sm" href="{{ route('courses.index') }}">شوف كل المواد</a></div>
                </div>
            @else
                <div class="grid grid--3" data-reveal-group>
                    @foreach ($subjects as $subject)
                        <a class="subject-card subject-card--{{ $subject->color }}" href="{{ route('subjects.show', $subject) }}" data-reveal>
                            <div class="subject-card__top">
                                <div class="icon-box {{ $subject->color === 'gold' ? 'icon-box--gold' : ($subject->color === 'green' ? 'icon-box--green' : '') }}" style="margin:0">
                                    <x-icon :name="$subject->icon" />
                                </div>
                                <span class="chip">{{ $subject->grade->name }}</span>
                            </div>
                            <div>
                                <h3 class="subject-card__title">{{ $subject->name }}</h3>
                                <span class="subject-card__grade">{{ $subject->grade->stage->name ?? '' }}</span>
                            </div>
                            <p class="subject-card__desc">{{ $subject->description }}</p>
                            <div class="subject-card__foot">
                                <div class="subject-card__meta">
                                    <span><x-icon name="layers" /> {{ $subject->units()->count() }} وحدات</span>
                                    <span><x-icon name="video" /> {{ $subject->lessonsCount() }} درس</span>
                                </div>
                                <x-icon name="arrow-left" style="width:16px;height:16px;color:var(--primary)" />
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
