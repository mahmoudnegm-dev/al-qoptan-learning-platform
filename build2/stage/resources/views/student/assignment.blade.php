@extends('layouts.dashboard')
@section('title', $assignment->title)
@section('heading', 'تفاصيل الواجب')

@section('content')
    <a class="link-arrow" href="{{ route('student.assignments.index') }}"><x-icon name="chevron-right" /> رجوع للواجبات</a>

    <div class="grid grid--2" style="align-items:start">
        <div class="panel">
            <div class="panel__head">
                <h2>{{ $assignment->title }}</h2>
                <span class="chip">{{ $assignment->max_score }} درجة</span>
            </div>
            <div class="panel__body">
                <div class="flex wrap-flex gap-2 mb-3">
                    @if ($assignment->subject)<span class="chip">{{ $assignment->subject->name }}</span>@endif
                    @if ($assignment->due_at)<span class="chip {{ $assignment->isOverdue() ? 'chip--rose' : 'chip--gold' }}"><x-icon name="clock" /> {{ $assignment->due_at->format('d/m/Y H:i') }}</span>@endif
                </div>
                <p style="white-space:pre-line">{{ $assignment->instructions ?: 'مفيش تعليمات إضافية.' }}</p>

                @if ($submission?->graded_at)
                    <div class="alert alert--ok mt-4"><x-icon name="check-circle" /><div>الدرجة: <strong>{{ $submission->score }} / {{ $assignment->max_score }}</strong>@if ($submission->feedback) — {{ $submission->feedback }}@endif</div></div>
                @endif
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>تسليم الواجب</h2></div>
            <div class="panel__body">
                @if ($submission?->graded_at)
                    <div class="alert alert--ok"><x-icon name="check-circle" /><div>اتصحح خلاص، مش هينفع تعدّل الإجابة.</div></div>
                    <div class="card mt-3" style="background:rgba(148,181,236,.04)">
                        <div class="small muted mb-2">إجابتك:</div>
                        <p class="small mb-0" style="white-space:pre-line">{{ $submission->content }}</p>
                    </div>
                @else
                    <form method="POST" action="{{ route('student.assignments.submit', $assignment) }}" data-loading>
                        @csrf
                        <div class="field">
                            <label for="content">إجابتك</label>
                            <textarea class="input" id="content" name="content" required minlength="10" maxlength="5000" style="min-height:180px" placeholder="اكتب إجابتك هنا...">{{ old('content', $submission?->content) }}</textarea>
                            @error('content') <div class="field__error">{{ $message }}</div> @enderror
                        </div>
                        <div class="field">
                            <label for="link">لينك (اختياري)</label>
                            <input class="input" id="link" name="link" type="url" value="{{ old('link', $submission?->link) }}" placeholder="https://" dir="ltr">
                            @error('link') <div class="field__error">{{ $message }}</div> @enderror
                        </div>
                        <button class="btn btn--primary btn--block" type="submit">
                            <x-icon name="send" /> {{ $submission ? 'حدّث التسليم' : 'سلّم الواجب' }}
                        </button>
                        @if ($submission)
                            <p class="tiny muted mt-2 mb-0">اتسلّم {{ $submission->submitted_at?->diffForHumans() }} — تقدر تعدّله لحد ما المستر يصححه.</p>
                        @endif
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
