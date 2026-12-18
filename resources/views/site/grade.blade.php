@extends('layouts.app')

@section('title', $grade->name . ' — ' . ($siteSettings['brand_full'] ?? ''))
@section('description', $grade->intro ?? '')

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <nav class="breadcrumb" aria-label="مسار التنقل">
                <a href="{{ route('home') }}">الرئيسية</a>
                <span>/</span>
                <span>{{ $grade->stage->name }}</span>
                <span>/</span>
                <span>{{ $grade->name }}</span>
            </nav>

            <div class="flex between items-center wrap gap-3">
                <div>
                    @if ($grade->badge)
                        <span class="eyebrow">{{ $grade->badge }}</span>
                    @endif
                    <h1>أهلاً بك في رحلة <span class="accent">{{ $grade->name }}</span></h1>
                    <p style="max-width:56ch">{{ $grade->tagline }}</p>
                </div>
                <a class="btn btn--primary" href="#lessons">
                    <x-icon name="book" style="width:17px;height:17px" /> ابدأ المغامرة
                </a>
            </div>

            <div class="grid grid--4 mt-4">
                <div class="kpi">
                    <div class="kpi__value">{{ $grade->units->count() }}</div>
                    <div class="kpi__label">وحدات</div>
                </div>
                <div class="kpi">
                    <div class="kpi__value">{{ $lessonCount }}</div>
                    <div class="kpi__label">دروس</div>
                </div>
                <div class="kpi">
                    <div class="kpi__value">{{ $readyCount }}</div>
                    <div class="kpi__label">دروس متاحة الآن</div>
                </div>
                <div class="kpi">
                    <div class="kpi__value">{{ $grade->stage->name }}</div>
                    <div class="kpi__label">المرحلة</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== LESSONS ===================== --}}
    <section class="section" id="lessons">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">خريطة التفوق</span>
                <h2>الشرح الوافي لمنهج الدراسات</h2>
                <p>{{ $grade->intro }}</p>
            </div>

            @foreach ($grade->units as $unit)
                <div class="unit-block">
                    <div class="unit-head">
                        <span class="unit-dot unit-dot--{{ $unit->color }}"></span>
                        <h2>{{ $unit->name }}</h2>
                    </div>

                    <div class="grid">
                        @foreach ($unit->lessons as $lesson)
                            <article class="lesson">
                                @if ($lesson->image)
                                    <img class="lesson__thumb" src="{{ asset($lesson->image) }}" alt="{{ $lesson->title }}" loading="lazy" width="300" height="200">
                                @endif
                                <div>
                                    <div class="flex between items-center gap-2">
                                        <span class="lesson__index">{{ str_pad($lesson->position, 2, '0', STR_PAD_LEFT) }}</span>
                                        @auth
                                            @if ($completed->contains($lesson->id))
                                                <span class="done-flag"><x-icon name="check-circle" style="width:14px;height:14px" /> تم</span>
                                            @endif
                                        @endauth
                                    </div>
                                    <h3 class="lesson__title">{{ $lesson->title }}</h3>
                                    <p class="lesson__desc">{{ $lesson->description }}</p>

                                    <div class="lesson__actions">
                                        @if ($lesson->video_url)
                                            <a class="btn btn--primary btn--sm" href="{{ $lesson->video_url }}" target="_blank" rel="noopener"><x-icon name="video" style="width:15px;height:15px" /> فيديو الشرح</a>
                                        @else
                                            <span class="btn btn--ghost btn--sm is-off" title="لسه متضافش">فيديو الشرح</span>
                                        @endif

                                        @if ($lesson->bank_url)
                                            <a class="btn btn--ghost btn--sm" href="{{ $lesson->bank_url }}" target="_blank" rel="noopener"><x-icon name="book" style="width:15px;height:15px" /> بنك الأسئلة</a>
                                        @else
                                            <span class="btn btn--ghost btn--sm is-off" title="لسه متضافش">بنك الأسئلة</span>
                                        @endif

                                        @if ($lesson->answer_url)
                                            <a class="btn btn--ghost btn--sm" href="{{ $lesson->answer_url }}" target="_blank" rel="noopener"><x-icon name="download" style="width:15px;height:15px" /> نموذج الإجابة</a>
                                        @else
                                            <span class="btn btn--ghost btn--sm is-off" title="لسه متضافش">نموذج الإجابة</span>
                                        @endif

                                        @auth
                                            @unless (auth()->user()->isAdmin())
                                                <form method="POST" action="{{ route('student.lesson.toggle', $lesson) }}" class="inline-form">
                                                    @csrf
                                                    <button class="btn btn--ghost btn--sm" type="submit">
                                                        <x-icon name="check" style="width:15px;height:15px" />
                                                        {{ $completed->contains($lesson->id) ? 'إلغاء الإتمام' : 'علّمه كمكتمل' }}
                                                    </button>
                                                </form>
                                            @endunless
                                        @endauth
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endforeach

            @if ($grade->units->isEmpty())
                <div class="empty">
                    <strong>الوحدات لسه متضافتش</strong>
                    المستر لسه مضافش وحدات {{ $grade->name }} على المنصة.
                </div>
            @endif
        </div>
    </section>

    {{-- ===================== PACKAGES ===================== --}}
    @if ($packages->isNotEmpty())
        <section class="section" id="packages">
            <div class="wrap">
                <div class="section-head">
                    <span class="eyebrow">عضوية نخبة القبطان</span>
                    <h2>الباكدجات المتاحة</h2>
                </div>
                <div class="grid grid--2">
                    @foreach ($packages as $package)
                        <div class="pack {{ $package->is_popular ? 'pack--popular' : '' }}">
                            @if ($package->badge)
                                <span class="pack__badge">{{ $package->badge }}</span>
                            @endif
                            <h3>{{ $package->title }}</h3>
                            <div class="pack__price">
                                <span class="pack__amount">{{ number_format($package->price) }}</span>
                                <span class="pack__cur">{{ $package->currency }}</span>
                            </div>
                            <ul class="pack__features">
                                @foreach ($package->featureList() as $feature)
                                    <li><x-icon name="check" /> <span>{{ $feature }}</span></li>
                                @endforeach
                            </ul>
                            <a class="btn {{ $package->is_popular ? 'btn--gold' : 'btn--primary' }}"
                               href="{{ $package->cta_url ?: \App\Support\Site::whatsapp('عايز أشترك في '.$package->title) }}"
                               target="_blank" rel="noopener">اشترك الآن في الرحلة</a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===================== HONOR ===================== --}}
    @if ($honor->isNotEmpty())
        <section class="section">
            <div class="wrap">
                <div class="section-head">
                    <span class="eyebrow">لوحة الشرف</span>
                    <h2>قادة المستقبل</h2>
                </div>
                <div class="honor">
                    @foreach ($honor as $student)
                        <div class="honor-card {{ $loop->first ? 'honor-card--first' : '' }}">
                            <div class="avatar-initials">{{ $student->initials() }}</div>
                            <div>
                                <div class="honor-card__name">{{ $student->name }}</div>
                                <div class="honor-card__meta">{{ $student->score }}</div>
                            </div>
                            @if ($student->rank)
                                <span class="honor-card__rank">{{ $student->rank }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section--tight">
        <div class="wrap">
            <div class="card center">
                <h3>محتاج مساعدة في {{ $grade->name }}؟</h3>
                <p>كلم المستر على الواتساب وهيرد عليك بنفسه.</p>
                <a class="btn btn--wa" href="{{ \App\Support\Site::whatsapp('السلام عليكم يا مستر، محتاج مساعدة في '.$grade->name) }}" target="_blank" rel="noopener">
                    <x-icon name="whatsapp" style="width:18px;height:18px" /> تواصل واتساب
                </a>
            </div>
        </div>
    </section>
@endsection
