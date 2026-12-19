@extends('layouts.admin')
@section('title', 'الاختبارات')
@section('heading', 'الاختبارات')

@section('content')
    <div class="grid" style="grid-template-columns:1fr;gap:var(--sp-4);align-items:start">
        <div class="panel">
            <div class="panel__head"><h2>الاختبارات ({{ $quizzes->count() }})</h2></div>
            <div class="panel__body panel__body--flush">
                @if ($quizzes->isEmpty())
                    <div class="empty" style="border:0;border-radius:0">مفيش اختبارات لسه.</div>
                @else
                    <div class="table-wrap">
                        <table class="table">
                            <thead><tr><th>الاختبار</th><th>المادة</th><th>أسئلة</th><th>محاولات</th><th>منشور</th><th></th></tr></thead>
                            <tbody>
                            @foreach ($quizzes as $quiz)
                                <tr>
                                    <td style="font-weight:600">{{ $quiz->title }}</td>
                                    <td class="muted">{{ $quiz->subject?->name ?? '—' }}</td>
                                    <td>{{ $quiz->questions_count }}</td>
                                    <td>{{ $quiz->attempts_count }}</td>
                                    <td><span class="chip {{ $quiz->is_published ? 'chip--green' : '' }}">{{ $quiz->is_published ? 'منشور' : 'مخفي' }}</span></td>
                                    <td>
                                        <div class="flex gap-1">
                                            <a class="btn btn--primary btn--sm" href="{{ route('admin.quizzes.questions', $quiz) }}">الأسئلة</a>
                                            <a class="btn btn--ghost btn--sm" href="{{ route('admin.quizzes.index', ['edit' => $quiz->id]) }}">تعديل</a>
                                            <form method="POST" action="{{ route('admin.quizzes.destroy', $quiz) }}" data-confirm="هتحذف الاختبار وأسئلته؟">
                                                @csrf @method('DELETE')
                                                <button class="btn btn--danger btn--sm" type="submit"><x-icon name="trash" /></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>{{ $editing ? 'تعديل الاختبار' : 'اختبار جديد' }}</h2></div>
            <div class="panel__body">
                <form method="POST" action="{{ $editing ? route('admin.quizzes.update', $editing) : route('admin.quizzes.store') }}" data-loading>
                    @csrf
                    @if ($editing) @method('PUT') @endif
                    <div class="field">
                        <label for="title">عنوان الاختبار</label>
                        <input class="input" id="title" name="title" value="{{ old('title', $editing?->title) }}" required maxlength="160">
                    </div>
                    <div class="field">
                        <label for="description">الوصف</label>
                        <textarea class="input" id="description" name="description" maxlength="500" style="min-height:70px">{{ old('description', $editing?->description) }}</textarea>
                    </div>
                    <div class="row row--3">
                        <div class="field">
                            <label for="subject_id">المادة</label>
                            <select class="input" id="subject_id" name="subject_id">
                                <option value="">— بدون —</option>
                                @foreach ($subjects as $subject)
                                    <option value="{{ $subject->id }}" @selected(old('subject_id', $editing?->subject_id) == $subject->id)>{{ $subject->grade?->name }} — {{ $subject->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="duration_minutes">المدة (دقيقة)</label>
                            <input class="input" id="duration_minutes" name="duration_minutes" type="number" min="1" max="180" value="{{ old('duration_minutes', $editing?->duration_minutes ?? 10) }}">
                        </div>
                        <div class="field">
                            <label for="pass_score">درجة النجاح %</label>
                            <input class="input" id="pass_score" name="pass_score" type="number" min="1" max="100" value="{{ old('pass_score', $editing?->pass_score ?? 50) }}">
                        </div>
                    </div>
                    <label class="check mb-3"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $editing?->is_published ?? true))> منشور للطلاب</label>
                    <div class="flex gap-2">
                        <button class="btn btn--primary" type="submit">{{ $editing ? 'حفظ' : 'إنشاء وإضافة أسئلة' }}</button>
                        @if ($editing)<a class="btn btn--ghost" href="{{ route('admin.quizzes.index') }}">إلغاء</a>@endif
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
