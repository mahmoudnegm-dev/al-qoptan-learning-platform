@extends('layouts.dashboard')
@section('title', 'نتائجي')
@section('heading', 'نتائجي')

@section('content')
    <div class="grid grid--2" style="align-items:start">
        <div class="panel">
            <div class="panel__head"><h2>درجات الواجبات</h2><span class="chip">{{ $submissions->count() }}</span></div>
            <div class="panel__body panel__body--flush">
                @if ($submissions->isEmpty())
                    <div class="empty" style="border:0;border-radius:0">لسه مسلمتش واجبات.</div>
                @else
                    <div class="table-wrap">
                        <table class="table">
                            <thead><tr><th>الواجب</th><th>الدرجة</th><th>الحالة</th></tr></thead>
                            <tbody>
                            @foreach ($submissions as $submission)
                                <tr>
                                    <td>
                                        <div style="font-weight:600">{{ $submission->assignment?->title }}</div>
                                        <div class="tiny muted">{{ $submission->submitted_at?->format('d/m/Y') }}</div>
                                    </td>
                                    <td>{{ $submission->score !== null ? $submission->score.' / '.$submission->assignment?->max_score : '—' }}</td>
                                    <td><span class="chip {{ $submission->graded_at ? 'chip--green' : 'chip--gold' }}">{{ $submission->graded_at ? 'متصحح' : 'قيد التصحيح' }}</span></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>نتائج الاختبارات</h2><span class="chip">{{ $attempts->count() }}</span></div>
            <div class="panel__body panel__body--flush">
                @if ($attempts->isEmpty())
                    <div class="empty" style="border:0;border-radius:0">لسه معمولش اختبارات.</div>
                @else
                    <div class="table-wrap">
                        <table class="table">
                            <thead><tr><th>الاختبار</th><th>النتيجة</th><th></th></tr></thead>
                            <tbody>
                            @foreach ($attempts as $attempt)
                                <tr>
                                    <td>
                                        <div style="font-weight:600">{{ $attempt->quiz?->title }}</div>
                                        <div class="tiny muted">{{ $attempt->finished_at?->format('d/m/Y H:i') }}</div>
                                    </td>
                                    <td><span class="chip {{ $attempt->percent() >= ($attempt->quiz?->pass_score ?? 50) ? 'chip--green' : 'chip--rose' }}">{{ $attempt->percent() }}%</span></td>
                                    <td><a class="btn btn--ghost btn--sm" href="{{ route('student.quizzes.result', [$attempt->quiz_id, $attempt->id]) }}">مراجعة</a></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
