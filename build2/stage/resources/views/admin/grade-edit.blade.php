@extends('layouts.admin')
@section('title', 'تعديل ' . $grade->name)
@section('heading', 'تعديل الصف')

@section('content')
    <a class="link-arrow" href="{{ route('admin.grades.index') }}"><x-icon name="chevron-right" /> رجوع للصفوف</a>

    <div class="grid grid--2" style="align-items:start">
        <div class="panel">
            <div class="panel__head"><h2>بيانات الصف</h2></div>
            <div class="panel__body">
                <form method="POST" action="{{ route('admin.grades.update', $grade) }}" data-loading>
                    @csrf @method('PUT')
                    <div class="field">
                        <label for="name">اسم الصف</label>
                        <input class="input" id="name" name="name" value="{{ old('name', $grade->name) }}" required maxlength="80">
                        @error('name') <div class="field__error">{{ $message }}</div> @enderror
                    </div>
                    <div class="row row--2">
                        <div class="field">
                            <label for="badge">الشارة</label>
                            <input class="input" id="badge" name="badge" value="{{ old('badge', $grade->badge) }}" maxlength="80" placeholder="مثال: المرحلة الإعدادية - الترم الأول">
                        </div>
                        <div class="field">
                            <label for="position">الترتيب</label>
                            <input class="input" id="position" name="position" type="number" min="0" max="999" value="{{ old('position', $grade->position) }}">
                        </div>
                    </div>
                    <div class="field">
                        <label for="tagline">الوصف المختصر</label>
                        <input class="input" id="tagline" name="tagline" value="{{ old('tagline', $grade->tagline) }}" maxlength="300">
                    </div>
                    <div class="field">
                        <label for="intro">مقدمة المنهج</label>
                        <textarea class="input" id="intro" name="intro" maxlength="300">{{ old('intro', $grade->intro) }}</textarea>
                    </div>
                    <div class="field">
                        <label for="image">مسار صورة الغلاف</label>
                        <input class="input" id="image" name="image" value="{{ old('image', $grade->image) }}" maxlength="255" dir="ltr" placeholder="img/lessons/01-location.jpg">
                        <div class="field__hint">لو سيبتها فاضية، المنصة بتستخدم غلاف المنهج الافتراضي للصف.</div>
                    </div>
                    <button class="btn btn--primary btn--block" type="submit">حفظ بيانات الصف</button>
                </form>
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>الوحدات ({{ $grade->units->count() }})</h2></div>
            <div class="panel__body" style="display:grid;gap:10px">
                @foreach ($grade->units as $unit)
                    <div style="padding:10px 12px;border:1px solid var(--line);border-radius:12px">
                        <form method="POST" action="{{ route('admin.units.update', $unit) }}" class="flex gap-2 items-center wrap-flex" data-loading>
                            @csrf @method('PUT')
                            <span class="unit-dot unit-dot--{{ $unit->color }}"></span>
                            <input class="input" name="name" value="{{ $unit->name }}" style="flex:1;min-width:140px" required>
                            <select class="input" name="color" style="width:110px">
                                @foreach (['blue' => 'أزرق', 'gold' => 'ذهبي', 'green' => 'أخضر'] as $key => $label)
                                    <option value="{{ $key }}" @selected($unit->color === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <input class="input" name="position" type="number" value="{{ $unit->position }}" style="width:80px" aria-label="الترتيب">
                            <button class="btn btn--ghost btn--sm" type="submit">حفظ</button>
                            <span class="tiny muted">{{ $unit->lessons->count() }} دروس</span>
                        </form>
                        <form method="POST" action="{{ route('admin.units.destroy', $unit) }}" data-confirm="هتحذف الوحدة وكل دروسها؟" style="margin-top:6px">
                            @csrf @method('DELETE')
                            <button class="btn btn--danger btn--sm" type="submit"><x-icon name="trash" /> حذف الوحدة</button>
                        </form>
                    </div>
                @endforeach

                <form method="POST" action="{{ route('admin.grades.units.store', $grade) }}" data-loading style="border-top:1px solid var(--line);padding-top:14px;margin-top:6px">
                    @csrf
                    <div class="field"><label for="u-name">إضافة وحدة جديدة</label>
                        <input class="input" id="u-name" name="name" required maxlength="120" placeholder="اسم الوحدة">
                    </div>
                    <div class="flex gap-2">
                        <select class="input" name="color" style="width:140px">
                            <option value="blue">أزرق</option><option value="gold">ذهبي</option><option value="green">أخضر</option>
                        </select>
                        <button class="btn btn--primary" type="submit"><x-icon name="plus" /> إضافة</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
