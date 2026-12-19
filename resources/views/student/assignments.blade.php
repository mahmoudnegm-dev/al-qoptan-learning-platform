@extends('layouts.dashboard')
@section('title', 'الواجبات')
@section('heading', 'الواجبات')

@section('content')
    @if ($assignments->isEmpty())
        <div class="empty">
            <div class="empty__icon"><x-icon name="clipboard" /></div>
            <strong>مفيش واجبات متاحة</strong>
            المستر بينزل الواجبات هنا، وهتوصلك إشعار أول ما ينزل واجب.
        </div>
    @else
        <div class="panel">
            <div class="panel__head"><h2>واجبات صفك</h2><span class="chip">{{ $assignments->count() }} واجب</span></div>
            <div class="panel__body panel__body--flush">
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>الواجب</th><th>المادة</th><th>آخر ميعاد</th><th>الدرجة</th><th>الحالة</th><th></th></tr></thead>
                        <tbody>
                        @foreach ($assignments as $assignment)
                            @php($sub = $submissions[$assignment->id] ?? null)
                            <tr>
                                <td style="font-weight:600">{{ $assignment->title }}</td>
                                <td class="muted">{{ $assignment->subject?->name ?? '—' }}</td>
                                <td class="muted">{{ $assignment->due_at?->format('d/m/Y') ?? '—' }}</td>
                                <td class="muted">{{ $sub?->score !== null ? $sub->score.' / '.$assignment->max_score : '— / '.$assignment->max_score }}</td>
                                <td>
                                    @if ($sub?->graded_at)
                                        <span class="chip chip--green">متصحح</span>
                                    @elseif ($sub)
                                        <span class="chip chip--gold">مستلم</span>
                                    @elseif ($assignment->isOverdue())
                                        <span class="chip chip--rose">متأخر</span>
                                    @else
                                        <span class="chip">مطلوب</span>
                                    @endif
                                </td>
                                <td><a class="btn btn--ghost btn--sm" href="{{ route('student.assignments.show', $assignment) }}">افتح</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection
