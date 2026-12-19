@extends('layouts.dashboard')
@section('title', 'كورساتي')
@section('heading', 'كورساتي')

@section('content')
    @if (!$grade)
        <div class="empty">
            <div class="empty__icon"><x-icon name="graduation" /></div>
            <strong>حسابك مش مربوط بصف</strong>
            حدّث صفك من صفحة <a href="{{ route('student.profile') }}" style="color:var(--primary)">حسابي</a>.
        </div>
    @else
        <div class="page__head">
            <div>
                <h1>{{ $grade->name }}</h1>
                <p>{{ $progress['done'] }} من {{ $progress['total'] }} درس مكتمل · {{ $progress['percent'] }}%</p>
            </div>
            <div class="chip chip--cyan"><x-icon name="user" /> {{ $siteSettings['teacher_name'] ?? '' }}</div>
        </div>

        <div class="progress" style="height:10px"><div class="progress__bar" data-progress="{{ $progress['percent'] }}"></div></div>

        @foreach ($subjects as $subject)
            @php($sp = \App\Support\Learning::forSubject(auth()->user(), $subject))
            <div class="panel">
                <div class="panel__head">
                    <div class="flex items-center gap-3">
                        <div class="icon-box" style="width:38px;height:38px;margin:0"><x-icon :name="$subject->icon" /></div>
                        <div>
                            <h2>{{ $subject->name }}</h2>
                            <span class="tiny muted">{{ $sp['done'] }} / {{ $sp['total'] }} درس · {{ $sp['percent'] }}%</span>
                        </div>
                    </div>
                    <a class="link-arrow" href="{{ route('subjects.show', $subject) }}">صفحة المادة <x-icon name="arrow-left" /></a>
                </div>
                <div class="panel__body" style="display:grid;gap:8px">
                    @foreach ($subject->units as $unit)
                        <div class="unit-head" style="margin:8px 0 2px">
                            <span class="unit-dot unit-dot--{{ $unit->color }}"></span>
                            <h3 style="font-size:.9rem;margin:0;color:var(--text-2)">{{ $unit->name }}</h3>
                        </div>
                        @foreach ($unit->lessons as $lesson)
                            @php($done = in_array($lesson->id, $completed))
                            <a class="lesson-row {{ $done ? 'is-done' : '' }}" href="{{ route('lessons.show', $lesson) }}">
                                <span class="lesson-row__index">@if ($done)<x-icon name="check" style="width:14px;height:14px" />@else{{ $lesson->position }}@endif</span>
                                <div>
                                    <p class="lesson-row__title">{{ $lesson->title }}</p>
                                    <div class="lesson-row__meta"><span>{{ $lesson->hasVideo() ? 'فيديو متاح' : 'فيديو قريب' }}</span></div>
                                </div>
                                <span class="lesson-row__go"><x-icon name="chevron-left" /></span>
                            </a>
                        @endforeach
                    @endforeach
                </div>
            </div>
        @endforeach
    @endif
@endsection
