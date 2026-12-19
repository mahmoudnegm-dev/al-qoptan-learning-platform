@extends('layouts.admin')
@section('title', 'الصفوف')
@section('heading', 'الصفوف والوحدات')

@section('content')
    @foreach ($grades as $grade)
        <div class="panel">
            <div class="panel__head">
                <div class="flex items-center gap-3">
                    <img src="{{ $grade->coverUrl() }}" alt="" width="44" height="44" style="border-radius:10px;object-fit:cover">
                    <div>
                        <h2>{{ $grade->name }}</h2>
                        <span class="tiny muted">{{ $grade->stage?->name }} · {{ $grade->units->count() }} وحدات · {{ $grade->units->flatMap->lessons->count() }} درس</span>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a class="btn btn--ghost btn--sm" href="{{ route('grade.show', $grade) }}" target="_blank">عرض</a>
                    <a class="btn btn--primary btn--sm" href="{{ route('admin.grades.edit', $grade) }}"><x-icon name="edit" /> تعديل</a>
                </div>
            </div>
        </div>
    @endforeach
@endsection
