@extends('layouts.dashboard')
@section('title', $quiz->title)
@section('heading', 'اختبار')

@section('content')
    <div class="flex between items-center wrap-flex gap-3">
        <div>
            <h1 style="margin:0 0 4px">{{ $quiz->title }}</h1>
            <p class="small mb-0">{{ $quiz->description }}</p>
        </div>
        <div class="card" style="padding:10px 16px" data-quiz-timer="{{ $quiz->duration_minutes }}">
            <div class="tiny muted">الوقت المتبقي</div>
            <div style="font-weight:800;font-size:1.2rem" data-quiz-left>{{ $quiz->duration_minutes }}:00</div>
        </div>
    </div>

    @if ($attempt)
        <div class="alert alert--ok">
            <x-icon name="check-circle" />
            <div>أفضل نتيجة عندك: <strong>{{ $attempt->percent() }}%</strong> ({{ $attempt->score }} / {{ $attempt->max_score }}). تقدر تعيد الاختبار لتحسين نتيجتك.</div>
        </div>
    @endif

    @if ($quiz->questions->isEmpty())
        <div class="empty">
            <div class="empty__icon"><x-icon name="target" /></div>
            <strong>الأسئلة لسه متضافتش</strong>
            المستر بيضيف أسئلة الاختبار قريب.
        </div>
    @else
        <form id="quiz-form" method="POST" action="{{ route('student.quizzes.submit', $quiz) }}" data-loading>
            @csrf
            @foreach ($quiz->questions as $i => $question)
                <div class="panel mb-4">
                    <div class="panel__head">
                        <h2 style="font-size:.95rem">سؤال {{ $i + 1 }} من {{ $quiz->questions->count() }}</h2>
                        <span class="chip">{{ $question->points }} نقطة</span>
                    </div>
                    <div class="panel__body">
                        <p style="font-weight:600;color:var(--text)">{{ $question->question }}</p>
                        <div style="display:grid;gap:8px">
                            @foreach ($question->options as $index => $option)
                                <label class="check" style="padding:10px 12px;border:1px solid var(--line);border-radius:12px;cursor:pointer">
                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $index }}" required>
                                    <span>{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
            <button class="btn btn--primary btn--lg btn--block" type="submit"><x-icon name="send" /> سلّم الاختبار</button>
        </form>
    @endif
@endsection
