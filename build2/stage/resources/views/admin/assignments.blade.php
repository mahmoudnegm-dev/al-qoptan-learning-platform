@extends('layouts.admin')
@section('title', 'الواجبات')
@section('heading', 'الواجبات')

@section('content')
    <div class="grid" style="grid-template-columns:1fr;gap:var(--sp-4);align-items:start">
        <div class="panel">
            <div class="panel__head"><h2>الواجبات ({{ $assignments->count() }})</h2></div>
            <div class="panel__body panel__body--flush">
                @if ($assignments->isEmpty())
                    <div class="empty" style="border:0;border-radius:0">مفيش واجبات لسه.</div>
                @else
                    <div class="table-wrap">
                        <table class="table">
                            <thead><tr><th>الواجب</th><th>المادة</th><th>آخر ميعاد</th><th>تسليمات</th><th>منشور</th><th></th></tr></thead>
                            <tbody>
                            @foreach ($assignments as $assignment)
                                <tr>
                                    <td style="font-weight:600">{{ $assignment->title }}</td>
                                    <td class="muted">{{ $assignment->subject?->name ?? '—' }}</td>
                                    <td class="muted">{{ $assignment->due_at?->format('d/m/Y') ?? '—' }}</td>
                                    <td><a class="btn btn--ghost btn--sm" href="{{ route('admin.assignments.submissions', $assignment) }}">{{ $assignment->submissions_count }} تسليم</a></td>
                                    <td><span class="chip {{ $assignment->is_published ? 'chip--green' : '' }}">{{ $assignment->is_published ? 'منشور' : 'مخفي' }}</span></td>
                                    <td>
                                        <div class="flex gap-1">
                                            <a class="btn btn--ghost btn--sm" href="{{ route('admin.assignments.index', ['edit' => $assignment->id]) }}">تعديل</a>
                                            <form method="POST" action="{{ route('admin.assignments.destroy', $assignment) }}" data-confirm="هتحذف الواجب وتسليماته؟">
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
            <div class="panel__head"><h2>{{ $editing ? 'تعديل الواجب' : 'واجب جديد' }}</h2></div>
            <div class="panel__body">
                <form method="POST" action="{{ $editing ? route('admin.assignments.update', $editing) : route('admin.assignments.store') }}" data-loading>
                    @csrf
                    @if ($editing) @method('PUT') @endif
                    <div class="row row--2">
                        <div class="field" style="grid-column:span 8 / span 8">
                            <label for="title">عنوان الواجب</label>
                            <input class="input" id="title" name="title" value="{{ old('title', $editing?->title) }}" required maxlength="160">
                        </div>
                        <div class="field" style="grid-column:span 4 / span 4">
                            <label for="max_score">الدرجة النهائية</label>
                            <input class="input" id="max_score" name="max_score" type="number" min="1" max="100" value="{{ old('max_score', $editing?->max_score ?? 10) }}">
                        </div>
                    </div>
                    <div class="field">
                        <label for="instructions">التعليمات</label>
                        <textarea class="input" id="instructions" name="instructions" maxlength="3000" style="min-height:110px">{{ old('instructions', $editing?->instructions) }}</textarea>
                    </div>
                    <div class="row row--2">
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
                            <label for="due_at">آخر ميعاد</label>
                            <input class="input" id="due_at" name="due_at" type="datetime-local" value="{{ old('due_at', $editing?->due_at?->format('Y-m-d\TH:i')) }}">
                        </div>
                    </div>
                    <label class="check mb-3"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $editing?->is_published ?? true))> منشور للطلاب</label>
                    <div class="flex gap-2">
                        <button class="btn btn--primary" type="submit">{{ $editing ? 'حفظ' : 'إضافة الواجب' }}</button>
                        @if ($editing)<a class="btn btn--ghost" href="{{ route('admin.assignments.index') }}">إلغاء</a>@endif
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
