@extends('layouts.dashboard')
@section('title', 'نتيجة الاختبار')
@section('heading', 'نتيجة الاختبار')

@section('content')
    @php($percent = $attempt->percent())
    <div class="panel">
        <div class="panel__body center">
            <div class="ring" style="--val:{{ $percent }};--size:120px;margin-inline:auto">
                <span class="ring__label" style="font-size:1.2rem">{{ $percent }}%</span>
            </div>
            <h1 class="mt-3">{{ $percent >= $quiz->pass_score ? 'مبروك! نجحت ' : 'محاولة كويسة، تقدر أحسن' }}</h1>
            <p>نتيجتك {{ $attempt->score }} من {{ $attempt->max_score }} — درجة النجاح {{ $quiz->pass_score }}%.</p>
            <div class="flex gap-2 wrap-flex" style="justify-content:center">
                <a class="btn btn--ghost" href="{{ route('student.quizzes.show', $quiz) }}">أعد المحاولة</a>
                <a class="btn btn--primary" href="{{ route('student.results') }}">كل نتائجي <x-icon name="arrow-left" /></a>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel__head"><h2>مراجعة الأسئلة</h2></div>
        <div class="panel__body" style="display:grid;gap:14px">
            @foreach ($quiz->questions as $i => $question)
                @php($row = $attempt->answers[$question->id] ?? null)
                <div style="padding:12px;border:1px solid {{ ($row['ok'] ?? false) ? 'rgba(61,220,151,.35)' : 'rgba(255,124,140,.35)' }};border-radius:12px">
                    <div class="flex between items-start gap-2">
                        <p style="font-weight:600;color:var(--text);margin:0">{{ $i + 1 }}. {{ $question->question }}</p>
                        <span class="chip {{ ($row['ok'] ?? false) ? 'chip--green' : 'chip--rose' }}">{{ ($row['ok'] ?? false) ? 'صح' : 'غلط' }}</span>
                    </div>
                    <div class="small muted mt-2">
                        إجابتك: {{ isset($row['given']) && $row['given'] !== null ? ($question->options[$row['given']] ?? '—') : 'مفيش إجابة' }}
                    </div>
                    @unless ($row['ok'] ?? false)
                        <div class="small mt-1" style="color:var(--green)">الإجابة الصحيحة: {{ $question->options[$question->correct_index] ?? '—' }}</div>
                    @endunless
                </div>
            @endforeach
        </div>
    </div>
@endsection
