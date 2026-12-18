@extends('layouts.admin')
@section('title', 'تعديل ' . $grade->name)

@section('content')
    <div class="admin-top">
        <div>
            <h1>{{ $grade->name }}</h1>
            <p class="mb-0 muted" style="font-size:.82rem">{{ $grade->stage->name }}</p>
        </div>
        <div class="flex gap-2">
            <a class="btn btn--ghost btn--sm" href="{{ route('grade.show', $grade->slug) }}" target="_blank" rel="noopener">معاينة</a>
            <a class="btn btn--ghost btn--sm" href="{{ route('admin.grades.index') }}">رجوع</a>
        </div>
    </div>

    <div class="panel">
        <h2>بيانات الصف</h2>
        <form method="POST" action="{{ route('admin.grades.update', $grade) }}">
            @csrf @method('PUT')
            <div class="row">
                <div class="field" style="grid-column:span 6"><label for="g-name">اسم الصف</label>
                    <input class="input" id="g-name" name="name" value="{{ old('name', $grade->name) }}" required></div>
                <div class="field" style="grid-column:span 6"><label for="g-badge">الشارة</label>
                    <input class="input" id="g-badge" name="badge" value="{{ old('badge', $grade->badge) }}"></div>
                <div class="field" style="grid-column:span 12"><label for="g-tagline">الجملة التعريفية</label>
                    <textarea class="input" id="g-tagline" name="tagline" rows="2">{{ old('tagline', $grade->tagline) }}</textarea></div>
                <div class="field" style="grid-column:span 12"><label for="g-intro">وصف مختصر تحت العنوان</label>
                    <input class="input" id="g-intro" name="intro" value="{{ old('intro', $grade->intro) }}"></div>
                <div class="field" style="grid-column:span 6"><label for="g-image">صورة الصف (مسار داخل الموقع)</label>
                    <input class="input" id="g-image" name="image" value="{{ old('image', $grade->image) }}" placeholder="img/lessons/01-location.jpg"></div>
                <div class="field" style="grid-column:span 3"><label for="g-position">الترتيب</label>
                    <input class="input" id="g-position" name="position" type="number" min="0" value="{{ old('position', $grade->position) }}"></div>
            </div>
            <button class="btn btn--primary" type="submit">حفظ بيانات الصف</button>
        </form>
    </div>

    <div class="panel">
        <h2>الوحدات والدروس</h2>
        @foreach ($grade->units as $unit)
            <div class="slot" style="margin-bottom:10px;align-items:flex-start">
                <form method="POST" action="{{ route('admin.units.update', $unit) }}" style="flex:1 1 100%">
                    @csrf @method('PUT')
                    <div class="row">
                        <div class="field" style="grid-column:span 6;margin-bottom:8px">
                            <label for="u{{ $unit->id }}-name">اسم الوحدة</label>
                            <input class="input" id="u{{ $unit->id }}-name" name="name" value="{{ $unit->name }}" required>
                        </div>
                        <div class="field" style="grid-column:span 3;margin-bottom:8px">
                            <label for="u{{ $unit->id }}-color">اللون</label>
                            <select class="input" id="u{{ $unit->id }}-color" name="color">
                                @foreach (['blue' => 'أزرق', 'gold' => 'ذهبي', 'green' => 'أخضر'] as $value => $label)
                                    <option value="{{ $value }}" @selected($unit->color === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field" style="grid-column:span 3;margin-bottom:8px">
                            <label for="u{{ $unit->id }}-pos">الترتيب</label>
                            <input class="input" id="u{{ $unit->id }}-pos" name="position" type="number" min="0" value="{{ $unit->position }}">
                        </div>
                    </div>
                    <div class="flex gap-2 wrap items-center">
                        <button class="btn btn--primary btn--sm" type="submit">حفظ الوحدة</button>
                        <span class="muted" style="font-size:.78rem">{{ $unit->lessons->count() }} دروس</span>
                    </div>
                </form>
                <form class="inline-form" method="POST" action="{{ route('admin.units.destroy', $unit) }}" data-confirm="حذف الوحدة هيمسح دروسها كلها. متأكد؟">
                    @csrf @method('DELETE')
                    <button class="btn btn--danger btn--sm" type="submit">حذف الوحدة</button>
                </form>
            </div>
        @endforeach

        <form method="POST" action="{{ route('admin.grades.units.store', $grade) }}" class="mt-3">
            @csrf
            <div class="row">
                <div class="field" style="grid-column:span 6"><label for="new-unit-name">وحدة جديدة</label>
                    <input class="input" id="new-unit-name" name="name" required placeholder="اسم الوحدة"></div>
                <div class="field" style="grid-column:span 3"><label for="new-unit-color">اللون</label>
                    <select class="input" id="new-unit-color" name="color">
                        <option value="blue">أزرق</option><option value="gold">ذهبي</option><option value="green">أخضر</option>
                    </select></div>
                <div class="field" style="grid-column:span 3;display:flex;align-items:flex-end">
                    <button class="btn btn--primary btn--block" type="submit">إضافة وحدة</button>
                </div>
            </div>
        </form>
    </div>
@endsection
