@extends('layouts.admin')
@section('title', 'الطلاب')
@section('heading', 'الطلاب')

@section('content')
    <form class="filter-bar" method="GET">
        <div class="grow">
            <label class="search-bar">
                <x-icon name="search" />
                <input type="search" name="q" value="{{ $q }}" placeholder="ابحث بالاسم أو رقم الموبايل...">
            </label>
        </div>
        <select class="input" name="grade" style="max-width:220px">
            <option value="all">كل الصفوف</option>
            @foreach ($grades as $grade)
                <option value="{{ $grade->slug }}" @selected($gradeSlug === $grade->slug)>{{ $grade->name }}</option>
            @endforeach
        </select>
        <button class="btn btn--primary btn--sm" type="submit">بحث</button>
    </form>

    <div class="panel">
        <div class="panel__head"><h2>الطلاب ({{ $students->total() }})</h2></div>
        <div class="panel__body panel__body--flush">
            @if ($students->isEmpty())
                <div class="empty" style="border:0;border-radius:0">مفيش طلاب مطابقين.</div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>الطالب</th><th>الموبايل</th><th>الصف</th><th>اشتراكات</th><th>تاريخ التسجيل</th><th></th></tr></thead>
                        <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <span class="avatar avatar--sm">{{ $student->initials() }}</span>
                                        <span style="font-weight:600">{{ $student->name }}</span>
                                    </div>
                                </td>
                                <td dir="ltr">{{ $student->phone }}</td>
                                <td class="muted">{{ $student->grade_label ?? '—' }}</td>
                                <td>{{ $student->enrollments_count }}</td>
                                <td class="muted">{{ $student->created_at->format('Y-m-d') }}</td>
                                <td><a class="btn btn--ghost btn--sm" href="{{ route('admin.students.show', $student) }}">ملف الطالب</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
        @if ($students->hasPages())<div class="panel__body">{{ $students->links() }}</div>@endif
    </div>
@endsection
