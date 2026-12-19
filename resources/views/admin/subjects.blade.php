@extends('layouts.admin')
@section('title', 'المواد')
@section('heading', 'المواد')

@section('content')
    <div class="grid" style="grid-template-columns:1fr;gap:var(--sp-4);align-items:start">
        <div class="panel">
            <div class="panel__head"><h2>كل المواد ({{ $subjects->count() }})</h2></div>
            <div class="panel__body panel__body--flush">
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>المادة</th><th>الصف</th><th>الوحدات</th><th>الدروس</th><th></th></tr></thead>
                        <tbody>
                        @foreach ($subjects as $subject)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <span class="icon-box" style="width:30px;height:30px;margin:0"><x-icon :name="$subject->icon" style="width:15px;height:15px" /></span>
                                        <span style="font-weight:600">{{ $subject->name }}</span>
                                    </div>
                                </td>
                                <td class="muted">{{ $subject->grade?->name }}</td>
                                <td>{{ $subject->units_count }}</td>
                                <td>{{ $subject->lessonsCount() }}</td>
                                <td>
                                    <div class="flex gap-1">
                                        <a class="btn btn--ghost btn--sm" href="{{ route('admin.subjects.index', ['edit' => $subject->id]) }}">تعديل</a>
                                        <a class="btn btn--ghost btn--sm" href="{{ route('subjects.show', $subject) }}" target="_blank">عرض</a>
                                        <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}" data-confirm="هتحذف المادة ووحداتها ودروسها؟">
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
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>{{ $editing ? 'تعديل: '.$editing->name : 'إضافة مادة' }}</h2></div>
            <div class="panel__body">
                <form method="POST" action="{{ $editing ? route('admin.subjects.update', $editing) : route('admin.subjects.store') }}" data-loading>
                    @csrf
                    @if ($editing) @method('PUT') @endif
                    <div class="row row--2">
                        <div class="field">
                            <label for="grade_id">الصف</label>
                            <select class="input" id="grade_id" name="grade_id" required>
                                @foreach ($grades as $grade)
                                    <option value="{{ $grade->id }}" @selected(old('grade_id', $editing?->grade_id) == $grade->id)>{{ $grade->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="name">اسم المادة</label>
                            <input class="input" id="name" name="name" value="{{ old('name', $editing?->name) }}" required maxlength="120">
                        </div>
                    </div>
                    <div class="field">
                        <label for="description">الوصف</label>
                        <textarea class="input" id="description" name="description" maxlength="500">{{ old('description', $editing?->description) }}</textarea>
                    </div>
                    <div class="row row--2">
                        <div class="field">
                            <label for="icon">الأيقونة</label>
                            <select class="input" id="icon" name="icon">
                                @foreach (['book', 'globe', 'map', 'scroll', 'compass', 'graduation', 'layers'] as $icon)
                                    <option value="{{ $icon }}" @selected(old('icon', $editing?->icon) === $icon)>{{ $icon }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="color">اللون</label>
                            <select class="input" id="color" name="color">
                                @foreach (['cyan' => 'سماوي', 'gold' => 'ذهبي', 'green' => 'أخضر', 'rose' => 'وردي'] as $key => $label)
                                    <option value="{{ $key }}" @selected(old('color', $editing?->color) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button class="btn btn--primary" type="submit">{{ $editing ? 'حفظ التعديل' : 'إضافة المادة' }}</button>
                        @if ($editing)<a class="btn btn--ghost" href="{{ route('admin.subjects.index') }}">إلغاء</a>@endif
                    </div>
                </form>
                <p class="tiny muted mt-3 mb-0">الوحدات بتتربط بالمادة من صفحة الصف. أي وحدة جديدة بتتضاف على الصف تلقائياً لأول مادة فيه.</p>
            </div>
        </div>
    </div>
@endsection
