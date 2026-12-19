@extends('layouts.app')

@section('title', $subject->name . ' — ' . $subject->grade->name)
@section('description', $subject->description)

@section('content')
    @php($user = auth()->user())

    <section class="page-hero">
        <div class="wrap wrap--wide">
            <nav class="breadcrumb" aria-label="مسار التنقل">
                <a href="{{ route('home') }}">الرئيسية</a><span class="sep">/</span>
                <a href="{{ route('courses.index') }}">المواد</a><span class="sep">/</span>
                <a href="{{ route('grade.show', $subject->grade) }}">{{ $subject->grade->name }}</a><span class="sep">/</span>
                <span aria-current="page">{{ $subject->name }}</span>
            </nav>

            <div class="flex between items-end wrap-flex gap-4">
                <div style="max-width:64ch">
                    <span class="eyebrow"><x-icon :name="$subject->icon" style="width:14px;height:14px" /> {{ $subject->grade->stage->name ?? '' }}</span>
                    <h1>{{ $subject->name }} — {{ $subject->grade->name }}</h1>
                    <p>{{ $subject->description }}</p>
                    <div class="flex wrap-flex gap-2 mt-3">
                        <span class="chip"><x-icon name="layers" /> {{ $units->count() }} وحدات</span>
                        <span class="chip"><x-icon name="video" /> {{ $progress['total'] }} درس</span>
                        <span class="chip chip--gold"><x-icon name="user" /> {{ $siteSettings['teacher_name'] ?? '' }}</span>
                        @if ($subject->averageRating())
                            <span class="chip chip--green"><x-icon name="star" /> {{ $subject->averageRating() }} / 5</span>
                        @endif
                    </div>
                </div>

                <div class="card" style="min-width:260px">
                    @auth
                        <div class="flex between items-center mb-2">
                            <span class="small muted">تقدمك في المادة</span>
                            <strong>{{ $progress['percent'] }}%</strong>
                        </div>
                        <div class="progress"><div class="progress__bar" data-progress="{{ $progress['percent'] }}"></div></div>
                        <p class="tiny muted mt-2 mb-3">{{ $progress['done'] }} من {{ $progress['total'] }} درس مكتمل</p>
                        @php($next = collect($units)->flatMap->lessons->first(fn ($l) => !in_array($l->id, $completed)))
                        @if ($next)
                            <a class="btn btn--primary btn--block btn--sm" href="{{ route('lessons.show', $next) }}">كمّل من الدرس التالي <x-icon name="arrow-left" /></a>
                        @else
                            <span class="btn btn--ghost btn--block btn--sm is-off">خلصت كل دروس المادة </span>
                        @endif
                    @else
                        <h3 style="font-size:1rem">سجّل عشان تتابع تقدمك</h3>
                        <p class="small">الحساب مجاني، وتقدمك في كل درس بيتحفظ على المنصة.</p>
                        <a class="btn btn--primary btn--block btn--sm" href="{{ route('register') }}">اعمل حساب مجاني</a>
                        <a class="btn btn--ghost btn--block btn--sm mt-2" href="{{ route('login') }}">عندي حساب</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <section class="section--tight">
        <div class="wrap wrap--wide">
            <div class="grid" style="grid-template-columns:1fr;gap:var(--sp-5)">
                @forelse ($units as $unit)
                    <div class="panel">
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
                                            <span>{{ $lesson->hasVideo() ? 'فيديو شرح متاح' : 'الفيديو هيتضاف قريب' }}</span>
                                            @if ($lesson->duration_minutes)<span>{{ $lesson->duration_minutes }} دقيقة</span>@endif
                                            @if (!$lesson->is_free)<span class="chip chip--gold" style="padding:1px 8px">للمشتركين</span>@endif
                                        </div>
                                    </div>
                                    <span class="lesson-row__go"><x-icon name="chevron-left" /></span>
                                </a>
                            @endforeach
                            @if ($unit->lessons->isEmpty())
                                <div class="empty" style="padding:20px">الدروس هتتضاف قريب.</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty">
                        <div class="empty__icon"><x-icon name="book" /></div>
                        <strong>الوحدات لسه متضافتش</strong>
                        المستر لسه مضافش وحدات المادة دي على المنصة.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- reviews --}}
    <section class="section section--alt">
        <div class="wrap wrap--wide">
            <div class="grid grid--2" style="align-items:start">
                <div>
                    <span class="eyebrow">تقييمات الطلبة</span>
                    <h2>رأي الطلبة في المادة</h2>
                    @if ($reviews->isEmpty())
                        <div class="empty" style="margin-top:var(--sp-4)">
                            <div class="empty__icon"><x-icon name="star" /></div>
                            <strong>لسه مفيش تقييمات منشورة</strong>
                            أول ما طالب يقيّم المادة ويوافق المستر، هتظهر هنا.
                        </div>
                    @else
                        <div class="grid" style="gap:12px">
                            @foreach ($reviews as $review)
                                <article class="card">
                                    <div class="flex between items-center mb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="avatar avatar--sm">{{ $review->user?->initials() ?? 'ط' }}</span>
                                            <div>
                                                <div style="font-weight:700;font-size:.86rem">{{ $review->user?->name }}</div>
                                                <div class="tiny muted">{{ $review->created_at->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                        <span class="stars">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <x-icon name="star" class="{{ $i <= $review->rating ? '' : 'off' }}" />
                                            @endfor
                                        </span>
                                    </div>
                                    <p class="small mb-0">{{ $review->comment }}</p>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="card">
                    <h3>قيّم المادة</h3>
                    @auth
                        @if ($myReview)
                            <p class="small">تقييمك الحالي: <strong>{{ $myReview->rating }} / 5</strong> — {{ $myReview->is_approved ? 'منشور' : 'قيد المراجعة' }}. تقدر تحدّثه في أي وقت.</p>
                        @else
                            <p class="small">تقييمك بيساعد غيرك، وهينشر بعد مراجعة المستر.</p>
                        @endif
                        <form method="POST" action="{{ route('student.reviews.store', $subject) }}" data-loading>
                            @csrf
                            <div class="field">
                                <label for="rating">التقييم</label>
                                <select class="input" id="rating" name="rating" required>
                                    @for ($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}" @selected($myReview?->rating === $i)>{{ $i }} نجوم</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="field">
                                <label for="comment">تعليقك (اختياري)</label>
                                <textarea class="input" id="comment" name="comment" maxlength="600" placeholder="إيه اللي عجبك في المادة؟">{{ $myReview?->comment }}</textarea>
                            </div>
                            <button class="btn btn--primary btn--block" type="submit">إرسال التقييم</button>
                        </form>
                    @else
                        <p class="small">سجّل دخولك الأول عشان تقدر تقيّم المادة.</p>
                        <a class="btn btn--primary btn--block" href="{{ route('login') }}">تسجيل الدخول</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="section--tight">
            <div class="wrap wrap--wide">
                <h2 style="font-size:1.2rem">مواد تانية في {{ $subject->grade->name }}</h2>
                <div class="grid grid--3 mt-3">
                    @foreach ($related as $item)
                        <a class="subject-card subject-card--{{ $item->color }}" href="{{ route('subjects.show', $item) }}">
                            <div class="subject-card__top">
                                <div class="icon-box" style="margin:0"><x-icon :name="$item->icon" /></div>
                                <span class="chip">{{ $item->grade->name }}</span>
                            </div>
                            <h3 class="subject-card__title">{{ $item->name }}</h3>
                            <div class="subject-card__foot">
                                <div class="subject-card__meta"><span><x-icon name="video" /> {{ $item->lessonsCount() }} درس</span></div>
                                <x-icon name="arrow-left" style="width:16px;height:16px;color:var(--primary)" />
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
