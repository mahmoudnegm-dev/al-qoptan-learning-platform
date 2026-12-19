@extends('layouts.admin')
@section('title', 'النتائج')
@section('heading', 'النتائج والتسليمات')

@section('content')
    <div class="grid grid--3">
        <div class="kpi"><div class="kpi__value">{{ $ungraded }}</div><div class="kpi__label">واجب محتاج تصحيح</div></div>
        <div class="kpi"><div class="kpi__value">{{ $submissions->count() }}</div><div class="kpi__label">آخر التسليمات</div></div>
        <div class="kpi"><div class="kpi__value">{{ $attempts->count() }}</div><div class="kpi__label">آخر محاولات الاختبارات</div></div>
    </div>

    <div class="panel">
        <div class="panel__head"><h2>آخر تسليمات الواجبات</h2></div>
        <div class="panel__body panel__body--flush">
            @if ($submissions->isEmpty())
                <div class="empty" style="border:0;border-radius:0">مفيش تسليمات.</div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>الطالب</th><th>الواجب</th><th>التاريخ</th><th>الدرجة</th><th></th></tr></thead>
                        <tbody>
                        @foreach ($submissions as $submission)
                            <tr>
                                <td>{{ $submission->user?->name }}</td>
                                <td class="muted">{{ $submission->assignment?->title }}</td>
                                <td class="muted">{{ $submission->submitted_at?->format('d/m/Y') }}</td>
                                <td>{{ $submission->score !== null ? $submission->score.' / '.$submission->assignment?->max_score : '—' }}</td>
                                <td><a class="btn btn--ghost btn--sm" href="{{ route('admin.assignments.submissions', $submission->assignment_id) }}">تصحيح</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="panel">
        <div class="panel__head"><h2>آخر محاولات الاختبارات</h2></div>
        <div class="panel__body panel__body--flush">
            @if ($attempts->isEmpty())
                <div class="empty" style="border:0;border-radius:0">مفيش محاولات.</div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>الطالب</th><th>الاختبار</th><th>النتيجة</th><th>التاريخ</th></tr></thead>
                        <tbody>
                        @foreach ($attempts as $attempt)
                            <tr>
                                <td>{{ $attempt->user?->name }}</td>
                                <td class="muted">{{ $attempt->quiz?->title }}</td>
                                <td><span class="chip {{ $attempt->percent() >= ($attempt->quiz?->pass_score ?? 50) ? 'chip--green' : 'chip--rose' }}">{{ $attempt->percent() }}%</span></td>
                                <td class="muted">{{ $attempt->finished_at?->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
