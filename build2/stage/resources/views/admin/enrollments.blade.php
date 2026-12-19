@extends('layouts.admin')
@section('title', 'الاشتراكات')
@section('heading', 'طلبات الاشتراك')

@section('content')
    <div class="panel">
        <div class="panel__head">
            <h2>الطلبات</h2>
            <div class="seg">
                @foreach (['pending' => 'قيد المراجعة', 'active' => 'مفعّل', 'expired' => 'منتهي', 'rejected' => 'مرفوض', 'all' => 'الكل'] as $key => $label)
                    <a href="{{ route('admin.enrollments.index', ['status' => $key]) }}" class="{{ $status === $key ? 'is-active' : '' }}">{{ $label }} ({{ $counts[$key] ?? 0 }})</a>
                @endforeach
            </div>
        </div>
        <div class="panel__body panel__body--flush">
            @if ($enrollments->isEmpty())
                <div class="empty" style="border:0;border-radius:0">مفيش طلبات في القسم ده.</div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>الطالب</th><th>الباقة</th><th>الصف</th><th>المبلغ</th><th>التاريخ</th><th>الحالة</th><th>تنفيذ</th></tr></thead>
                        <tbody>
                        @foreach ($enrollments as $enrollment)
                            <tr>
                                <td>
                                    <div style="font-weight:600">{{ $enrollment->user?->name }}</div>
                                    <div class="tiny muted" dir="ltr">{{ $enrollment->user?->phone }}</div>
                                </td>
                                <td>{{ $enrollment->package?->title ?? '—' }}</td>
                                <td class="muted">{{ $enrollment->grade?->name ?? '—' }}</td>
                                <td>{{ number_format($enrollment->amount) }} ج.م</td>
                                <td class="muted">{{ $enrollment->created_at->format('d/m/Y') }}</td>
                                <td><span class="chip {{ $enrollment->status === 'active' ? 'chip--green' : ($enrollment->status === 'pending' ? 'chip--gold' : 'chip--rose') }}">{{ $enrollment->statusLabel() }}</span></td>
                                <td>
                                    <form method="POST" action="{{ route('admin.enrollments.update', $enrollment) }}" class="flex gap-1 items-center">
                                        @csrf @method('PUT')
                                        <select class="input" name="status" style="padding:4px 8px;font-size:.78rem;width:120px" onchange="this.form.submit()">
                                            @foreach (\App\Models\Enrollment::STATUSES as $key => $label)
                                                <option value="{{ $key }}" @selected($enrollment->status === $key)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="alert alert--warn">
        <x-icon name="info" />
        <div>تفعيل الاشتراك بيبعت للطالب إشعار على المنصة وبيفتحله دروس صفك المدفوعة. التأكيد المالي بيتم بينك وبينه بره المنصة.</div>
    </div>
@endsection
