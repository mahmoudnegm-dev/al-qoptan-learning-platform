@extends('layouts.dashboard')
@section('title', 'نظرة عامة')
@section('heading', 'نظرة عامة')

@section('content')
    @php($user = auth()->user())

    {{-- welcome --}}
    <div class="panel" style="background:radial-gradient(90% 140% at 100% 0%, rgba(62,224,230,.12), transparent 60%), linear-gradient(180deg, rgba(14,27,48,.95), rgba(8,15,28,.98))">
        <div class="panel__body">
            <div class="flex between items-center wrap-flex gap-4">
                <div>
                    <span class="eyebrow">{{ $grade?->stage?->name ?? 'لوحة الطالب' }}</span>
                    <h2 style="margin:0 0 6px">أهلاً يا {{ $user->name }}</h2>
                    <p class="small mb-0">
                        @if ($grade)
                            {{ $grade->name }} · {{ $grade->subjects->count() }} مواد · {{ $progress['total'] }} درس
                        @else
                            حسابك مش مربوط بصف. حدّث بياناتك من «حسابي».
                        @endif
                    </p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="ring" style="--val:{{ $progress['percent'] }}"><span class="ring__label">{{ $progress['percent'] }}%</span></div>
                    <div>
                        <div class="small muted">نسبة إنجازك</div>
                        <div style="font-weight:700">{{ $progress['done'] }} من {{ $progress['total'] }} درس</div>
                        @if ($resume)
                            <a class="btn btn--primary btn--sm mt-2" href="{{ route('lessons.show', $resume) }}">كمّل من حيث وقفت <x-icon name="arrow-left" /></a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- kpis --}}
    <div class="grid grid--4">
        <div class="kpi">
            <span class="kpi__icon"><x-icon name="check-circle" /></span>
            <div class="kpi__value">{{ $progress['done'] }}</div>
            <div class="kpi__label">درس مكتمل</div>
        </div>
        <div class="kpi">
            <span class="kpi__icon"><x-icon name="clipboard" /></span>
            <div class="kpi__value">{{ $assignments->count() }}</div>
            <div class="kpi__label">واجب متاح</div>
        </div>
        <div class="kpi">
            <span class="kpi__icon"><x-icon name="target" /></span>
            <div class="kpi__value">{{ $quizzes->count() }}</div>
            <div class="kpi__label">اختبار متاح</div>
        </div>
        <div class="kpi">
            <span class="kpi__icon"><x-icon name="card" /></span>
            <div class="kpi__value">{{ $enrollments->where('status', 'active')->count() }}</div>
            <div class="kpi__label">باقة مفعّلة</div>
        </div>
    </div>

    <div class="grid" style="grid-template-columns:1fr;gap:var(--sp-4)">
        {{-- subjects progress --}}
        <div class="panel">
            <div class="panel__head">
                <h2>تقدمك في المواد</h2>
                <a class="link-arrow" href="{{ route('student.courses') }}">كل الدروس <x-icon name="arrow-left" /></a>
            </div>
            <div class="panel__body" style="display:grid;gap:14px">
                @forelse ($grade?->subjects ?? [] as $subject)
                    @php($sp = \App\Support\Learning::forSubject($user, $subject))
                    <div>
                        <div class="flex between items-center mb-2">
                            <div class="flex items-center gap-2">
                                <x-icon :name="$subject->icon" style="width:16px;height:16px;color:var(--primary)" />
                                <a href="{{ route('subjects.show', $subject) }}" style="font-weight:700;font-size:.88rem">{{ $subject->name }}</a>
                            </div>
                            <span class="tiny muted">{{ $sp['done'] }} / {{ $sp['total'] }} · {{ $sp['percent'] }}%</span>
                        </div>
                        <div class="progress"><div class="progress__bar" data-progress="{{ $sp['percent'] }}"></div></div>
                    </div>
                @empty
                    <div class="empty" style="padding:20px">المواد هتظهر هنا أول ما صفك يتضاف.</div>
                @endforelse
            </div>
        </div>

        <div class="grid grid--2" style="align-items:start">
            {{-- next lessons --}}
            <div class="panel">
                <div class="panel__head"><h2>كمّل من هنا</h2></div>
                <div class="panel__body" style="display:grid;gap:8px">
                    @forelse ($nextLessons as $lesson)
                        <a class="lesson-row" href="{{ route('lessons.show', $lesson) }}">
                            <span class="lesson-row__index">{{ str_pad($lesson->position, 2, '0', STR_PAD_LEFT) }}</span>
                            <div><p class="lesson-row__title">{{ $lesson->title }}</p><div class="lesson-row__meta"><span>{{ $lesson->unit->name }}</span></div></div>
                            <span class="lesson-row__go"><x-icon name="chevron-left" /></span>
                        </a>
                    @empty
                        <div class="empty" style="padding:20px">
                            @if ($progress['total'] > 0)
                                <strong>خلصت كل دروس صفك </strong> شوف الاختبارات والواجبات.
                            @else
                                <strong>مفيش دروس لسه</strong> المستر هينزل الدروس قريب.
                            @endif
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- announcements --}}
            <div class="panel">
                <div class="panel__head"><h2>إعلانات المستر</h2></div>
                <div class="panel__body" style="display:grid;gap:10px">
                    @forelse ($announcements as $announcement)
                        <div class="announce">
                            <span class="announce__icon"><x-icon name="bell" /></span>
                            <div>
                                <p class="announce__title">{{ $announcement->title }}</p>
                                <p class="announce__body">{{ \Illuminate\Support\Str::limit($announcement->body, 120) }}</p>
                                <span class="announce__time">{{ $announcement->published_at?->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="empty" style="padding:20px">مفيش إعلانات جديدة.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="grid grid--2" style="align-items:start">
            {{-- assignments --}}
            <div class="panel">
                <div class="panel__head">
                    <h2>واجبات مستحقة</h2>
                    <a class="link-arrow" href="{{ route('student.assignments.index') }}">الكل <x-icon name="arrow-left" /></a>
                </div>
                <div class="panel__body" style="display:grid;gap:8px">
                    @forelse ($assignments as $assignment)
                        @php($submitted = in_array($assignment->id, $submittedIds))
                        <a class="lesson-row" href="{{ route('student.assignments.show', $assignment) }}" style="grid-template-columns:1fr auto">
                            <div>
                                <p class="lesson-row__title">{{ $assignment->title }}</p>
                                <div class="lesson-row__meta">
                                    @if ($assignment->subject)<span>{{ $assignment->subject->name }}</span>@endif
                                    @if ($assignment->due_at)<span>آخر ميعاد {{ $assignment->due_at->format('d/m') }}</span>@endif
                                </div>
                            </div>
                            <span class="chip {{ $submitted ? 'chip--green' : ($assignment->isOverdue() ? 'chip--rose' : '') }}">
                                {{ $submitted ? 'اتسلّم' : ($assignment->isOverdue() ? 'متأخر' : 'لسه') }}
                            </span>
                        </a>
                    @empty
                        <div class="empty" style="padding:20px">مفيش واجبات متاحة حالياً.</div>
                    @endforelse
                </div>
            </div>

            {{-- enrollment + notifications --}}
            <div class="panel">
                <div class="panel__head">
                    <h2>اشتراكاتك</h2>
                    <a class="link-arrow" href="{{ route('packages.index') }}">الباقات <x-icon name="arrow-left" /></a>
                </div>
                <div class="panel__body" style="display:grid;gap:10px">
                    @forelse ($enrollments as $enrollment)
                        <div class="flex between items-center gap-2" style="padding:10px 12px;border:1px solid var(--line);border-radius:12px">
                            <div>
                                <div style="font-weight:700;font-size:.86rem">{{ $enrollment->package?->title ?? 'باقة' }}</div>
                                <div class="tiny muted">{{ $enrollment->created_at->format('Y-m-d') }}</div>
                            </div>
                            <span class="chip {{ $enrollment->status === 'active' ? 'chip--green' : ($enrollment->status === 'pending' ? 'chip--gold' : 'chip--rose') }}">
                                {{ $enrollment->statusLabel() }}
                            </span>
                        </div>
                    @empty
                        <div class="empty" style="padding:20px">
                            <strong>مفيش اشتراك مفعّل</strong>
                            <a class="btn btn--gold btn--sm mt-3" href="{{ route('packages.index') }}">شوف الباقات</a>
                        </div>
                    @endforelse

                    @if ($notifications->isNotEmpty())
                        <div class="panel__head" style="padding:10px 0;border:0;border-top:1px solid var(--line);margin-top:6px">
                            <h2 style="font-size:.86rem">آخر الإشعارات</h2>
                            <a class="link-arrow" href="{{ route('student.notifications') }}">الكل</a>
                        </div>
                        @foreach ($notifications as $notice)
                            <div style="padding:8px 0;border-bottom:1px solid var(--line)">
                                <div style="font-weight:600;font-size:.84rem">{{ $notice->data['title'] ?? '' }}</div>
                                <div class="tiny muted">{{ $notice->created_at->diffForHumans() }}</div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        @if ($schedule->isNotEmpty())
            <div class="panel">
                <div class="panel__head"><h2>مواعيد مجموعتك</h2></div>
                <div class="panel__body" style="display:grid;gap:8px">
                    @foreach ($schedule as $slot)
                        <div class="lesson-row" style="grid-template-columns:1fr auto">
                            <div>
                                <p class="lesson-row__title">{{ $slot->title }}</p>
                                <div class="lesson-row__meta">
                                    @if ($slot->day)<span>{{ $slot->day }}</span>@endif
                                    @if ($slot->time)<span>{{ $slot->time }}</span>@endif
                                    @if ($slot->place)<span>{{ $slot->place }}</span>@endif
                                </div>
                            </div>
                            <x-icon name="calendar" style="width:16px;height:16px;color:var(--text-3)" />
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
