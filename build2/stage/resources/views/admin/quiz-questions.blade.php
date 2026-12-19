@extends('layouts.admin')
@section('title', 'أسئلة: ' . $quiz->title)
@section('heading', 'أسئلة الاختبار')

@section('content')
    <a class="link-arrow" href="{{ route('admin.quizzes.index') }}"><x-icon name="chevron-right" /> رجوع للاختبارات</a>

    <div class="panel">
        <div class="panel__head">
            <h2>{{ $quiz->title }}</h2>
            <span class="chip">{{ $quiz->questions->count() }} سؤال · {{ $quiz->totalPoints() }} نقطة</span>
        </div>
        <div class="panel__body" style="display:grid;gap:12px">
            @foreach ($quiz->questions as $i => $question)
                <div style="padding:12px;border:1px solid var(--line);border-radius:12px">
                    <div class="flex between items-center mb-2">
                        <strong class="small">{{ $i + 1 }}. {{ $question->question }}</strong>
                        <form method="POST" action="{{ route('admin.questions.destroy', $question) }}" data-confirm="هتحذف السؤال؟">
                            @csrf @method('DELETE')
                            <button class="btn btn--danger btn--sm" type="submit"><x-icon name="trash" /></button>
                        </form>
                    </div>
                    <div class="grid grid--2" style="gap:6px">
                        @foreach ($question->options as $index => $option)
                            <div class="chip {{ $index === $question->correct_index ? 'chip--green' : '' }}" style="justify-content:flex-start">{{ $option }}</div>
                        @endforeach
                    </div>
                </div>
            @endforeach
            @if ($quiz->questions->isEmpty())
                <div class="empty" style="padding:20px">مفيش أسئلة — ضيف أول سؤال من الفورم.</div>
            @endif
        </div>
    </div>

    <div class="panel">
        <div class="panel__head"><h2>إضافة سؤال</h2></div>
        <div class="panel__body">
            <form method="POST" action="{{ route('admin.quizzes.questions.store', $quiz) }}" data-loading>
                @csrf
                <div class="field">
                    <label for="question">السؤال</label>
                    <input class="input" id="question" name="question" required maxlength="500">
                </div>
                <div class="row row--2">
                    @for ($i = 0; $i < 4; $i++)
                        <div class="field">
                            <label for="opt{{ $i }}">الاختيار {{ $i + 1 }}</label>
                            <input class="input" id="opt{{ $i }}" name="options[]" @if ($i < 2) required @endif maxlength="200">
                        </div>
                    @endfor
                </div>
                <div class="row row--2">
                    <div class="field">
                        <label for="correct_index">رقم الإجابة الصحيحة</label>
                        <select class="input" id="correct_index" name="correct_index">
                            <option value="0">1</option><option value="1">2</option><option value="2">3</option><option value="3">4</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="points">النقاط</label>
                        <input class="input" id="points" name="points" type="number" min="1" max="10" value="1">
                    </div>
                </div>
                <button class="btn btn--primary" type="submit"><x-icon name="plus" /> إضافة السؤال</button>
            </form>
        </div>
    </div>
@endsection
