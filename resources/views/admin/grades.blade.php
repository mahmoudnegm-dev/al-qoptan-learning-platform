@extends('layouts.admin')
@section('title', 'الصفوف والوحدات')

@section('content')
    <div class="admin-top"><h1>الصفوف والوحدات</h1></div>

    @foreach ($grades as $grade)
        <div class="panel">
            <div class="flex between items-center wrap gap-2">
                <div>
                    <h2 class="mb-0">{{ $grade->name }}</h2>
                    <span class="muted" style="font-size:.8rem">{{ $grade->stage->name }} · {{ $grade->units->count() }} وحدات · {{ $grade->units->sum(fn ($u) => $u->lessons->count()) }} دروس</span>
                </div>
                <div class="flex gap-2">
                    <a class="btn btn--ghost btn--sm" href="{{ route('grade.show', $grade->slug) }}" target="_blank" rel="noopener">معاينة</a>
                    <a class="btn btn--primary btn--sm" href="{{ route('admin.grades.edit', $grade) }}">تعديل</a>
                </div>
            </div>
        </div>
    @endforeach
@endsection
