@extends('layouts.app')

@section('title', $grade->name . ' — ' . ($siteSettings['brand_full'] ?? ''))
@section('description', $grade->intro ?? '')

@section('content')
    <section class="page-hero" style="position:relative;overflow:hidden">
        <img src="{{ $grade->coverUrl() }}" alt="" aria-hidden="true" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.18;z-index:-1">
        <div class="wrap wrap--wide">
            <nav class="breadcrumb">
                <a href="{{ route('home') }}">الرئيسية</a><span class="sep">/</span>
                <a href="{{ route('grades.index') }}">الصفوف</a><span class="sep">/</span>
                <span>{{ $grade->stage->name }}</span><span class="sep">/</span>
                <span aria-current="page">{{ $grade->name }}</span>
            </nav>

            <div class="flex between items-end wrap-flex gap-4">
                <div>
                    @if ($grade->badge)<span class="eyebrow">{{ $grade->badge }}</span>@endif
                    <h1>أهلاً بك في رحلة <span class="accent">{{ $grade->name }}</span></h1>
                    <p style="max-width:56ch">{{ $grade->tagline }}</p>
                    <div class="flex wrap-flex gap-2">
                        <a class="btn btn--primary" href="#lessons">ابدأ المغامرة <x-icon name="arrow-left" /></a>
                        <a class="btn btn--ghost" href="{{ route('courses.index', ['grade' => $grade->slug]) }}">مواد الصف</a>
                    </div>
                </div>
                <div class="chip chip--gold"><x-icon name="user" /> {{ $siteSettings['teacher_name'] ?? '' }}</div>
            </div>

            <div class="grid grid--4 mt-5">
                <div class="kpi"><div class="kpi__value">{{ $grade->units->count() }}</div><div class="kpi__label">وحدات</div></div>
                <div class="kpi"><div class="kpi__value">{{ $lessonCount }}</div><div class="kpi__label">دروس</div></div>
                <div class="kpi"><div class="kpi__value">{{ $readyCount }}</div><div class="kpi__label">دروس بفيديو</div></div>
                @auth
                    <div class="kpi"><div class="kpi__value">{{ $progress['percent'] }}%</div><div class="kpi__label">تقدمك</div></div>
                @else
                    <div class="kpi"><div class="kpi__value">{{ $grade->subjects->count() }}</div><div class="kpi__label">مواد</div></div>
                @endauth
            </div>
        </div>
    </section>

    @if ($grade->subjects->isNotEmpty())
        <section class="section--tight">
            <div class="wrap wrap--wide">
                <div class="grid grid--3" data-reveal-group>
                    @foreach ($grade->subjects as $subject)
                        <a class="subject-card subject-card--{{ $subject->color }}" href="{{ route('subjects.show', $subject) }}" data-reveal>
                            <div class="subject-card__top">
                                <div class="icon-box" style="margin:0"><x-icon :name="$subject->icon" /></div>
                                <span class="chip">{{ $subject->lessonsCount() }} درس</span>
                            </div>
                            <h3 class="subject-card__title">{{ $subject->name }}</h3>
                            <div class="subject-card__foot">
                                <div class="subject-card__meta"><span><x-icon name="layers" /> {{ $subject->units()->count() }} وحدات</span></div>
                                <x-icon name="arrow-left" style="width:16px;height:16px;color:var(--primary)" />
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section" id="lessons">
        <div class="wrap wrap--wide">
            <div class="section-head">
                <span class="eyebrow">خريطة التفوق</span>
                <h2>المنهج درس بدرس</h2>
                <p>{{ $grade->intro }}</p>
            </div>

            @foreach ($grade->units as $unit)
                <div class="panel mb-4">
                    <div class="panel__head">
                        <div class="flex items-center gap-3">
                            <span class="unit-dot unit-dot--{{ $unit->color }}"></span>
                            <h2>{{ $unit->name }}</h2>
                        </div>
                        <span class="chip">{{ $unit->lessons->count() }} دروس</span>
                    </div>
                    <div class="panel__body" style="display:grid;gap:10px">
                        @foreach ($unit->lessons as $lesson)
                            @php($done = in_array($lesson->id, $completed))
                            <a class="lesson-row {{ $done ? 'is-done' : '' }}" href="{{ route('lessons.show', $lesson) }}">
                                <span class="lesson-row__index">
                                    @if ($done)<x-icon name="check" style="width:15px;height:15px" />@else{{ str_pad($lesson->position, 2, '0', STR_PAD_LEFT) }}@endif
                                </span>
                                <div>
                                    <p class="lesson-row__title">{{ $lesson->title }}</p>
                                    <div class="lesson-row__meta">
                                        <span>{{ \Illuminate\Support\Str::limit($lesson->description, 70) }}</span>
                                    </div>
                                </div>
                                <span class="lesson-row__go"><x-icon name="chevron-left" /></span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach

            @if ($grade->units->isEmpty())
                <div class="empty">
                    <div class="empty__icon"><x-icon name="layers" /></div>
                    <strong>الوحدات لسه متضافتش</strong>
                    المستر لسه مضافش وحدات {{ $grade->name }} على المنصة.
                </div>
            @endif
        </div>
    </section>

    @if ($packages->isNotEmpty())
        <section class="section section--alt" id="packages">
            <div class="wrap wrap--wide">
                <div class="section-head section-head--center">
                    <span class="eyebrow eyebrow--gold">الباقات</span>
                    <h2>اختار باقتك وابدأ</h2>
                </div>
                <div class="grid grid--2" style="max-width:860px;margin-inline:auto">
                    @foreach ($packages as $package)
                        <div class="package-card {{ $package->is_popular ? 'package-card--popular' : '' }}">
                            @if ($package->badge)<span class="package-card__flag">{{ $package->badge }}</span>@endif
                            <h3>{{ $package->title }}</h3>
                            <div class="package-card__price">
                                <span class="package-card__amount">{{ number_format($package->price) }}</span>
                                <span class="package-card__cur">{{ $package->currency }}</span>
                            </div>
                            <ul class="package-card__feats">
                                @foreach ($package->featureList() as $feature)
                                    <li><x-icon name="check-circle" /> <span>{{ $feature }}</span></li>
                                @endforeach
                            </ul>
                            <a class="btn {{ $package->is_popular ? 'btn--gold' : 'btn--ghost' }}" href="{{ route('packages.show', $package) }}">تفاصيل الباقة</a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($honor->isNotEmpty())
        <section class="section--tight">
            <div class="wrap wrap--wide">
                <div class="unit-head"><span class="unit-dot unit-dot--gold"></span><h2 style="font-size:1.05rem;margin:0">لوحة الشرف</h2></div>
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

    <section class="section--tight">
        <div class="wrap wrap--wide">
            <div class="card center">
                <h3>محتاج مساعدة في {{ $grade->name }}؟</h3>
                <p>كلم المستر على الواتساب وهيرد عليك بنفسه.</p>
                <a class="btn btn--wa" href="{{ \App\Support\Site::whatsapp('السلام عليكم يا مستر، محتاج مساعدة في '.$grade->name) }}" target="_blank" rel="noopener">
                    <x-icon name="whatsapp" /> تواصل واتساب
                </a>
            </div>
        </div>
    </section>
@endsection
