@extends('layouts.dashboard')
@section('title', 'الاختبارات')
@section('heading', 'الاختبارات')

@section('content')
    @if ($quizzes->isEmpty())
        <div class="empty">
            <div class="empty__icon"><x-icon name="target" /></div>
            <strong>مفيش اختبارات متاحة</strong>
            المستر بينزل الاختبارات هنا، ونتيجتك بتظهر على طول بعد التسليم.
        </div>
    @else
        <div class="grid grid--3">
            @foreach ($quizzes as $quiz)
                @php($best = ($attempts[$quiz->id] ?? collect())->sortByDesc('score')->first())
                <div class="card card--hover">
                    <div class="flex between items-start mb-2">
                        <div class="icon-box" style="margin:0"><x-icon name="target" /></div>
                        @if ($best)
                            <span class="chip {{ $best->percent() >= $quiz->pass_score ? 'chip--green' : 'chip--rose' }}">{{ $best->percent() }}%</span>
                        @else
                            <span class="chip">جديد</span>
                        @endif
                    </div>
                    <h3 style="font-size:1rem">{{ $quiz->title }}</h3>
                    <p class="small">{{ \Illuminate\Support\Str::limit($quiz->description, 80) }}</p>
                    <div class="flex wrap-flex gap-2 mb-3">
                        <span class="chip"><x-icon name="list-check" /> {{ $quiz->questions_count }} سؤال</span>
                        <span class="chip"><x-icon name="clock" /> {{ $quiz->duration_minutes }} دقيقة</span>
                    </div>
                    <a class="btn btn--primary btn--block btn--sm" href="{{ route('student.quizzes.show', $quiz) }}">
                        {{ $best ? 'أعد المحاولة' : 'ابدأ الاختبار' }}
                    </a>
                </div>
            @endforeach
        </div>
    @endif
@endsection
