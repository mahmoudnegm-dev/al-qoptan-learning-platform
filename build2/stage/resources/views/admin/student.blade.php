@extends('layouts.admin')
@section('title', $student->name)
@section('heading', 'ملف الطالب')

@section('content')
    <a class="link-arrow" href="{{ route('admin.students.index') }}"><x-icon name="chevron-right" /> رجوع للطلاب</a>

    <div class="grid grid--2" style="align-items:start">
        <div class="panel">
            <div class="panel__head"><h2>{{ $student->name }}</h2><span class="chip">{{ $student->grade_label }}</span></div>
            <div class="panel__body">
                <div class="flex items-center gap-3 mb-4">
                    <span class="avatar avatar--lg">{{ $student->initials() }}</span>
                    <div>
                        <div dir="ltr" style="font-weight:600">{{ $student->phone }}</div>
                        <div class="tiny muted">سجّل {{ $student->created_at->format('Y-m-d') }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.students.grade', $student) }}" class="flex gap-2 items-end wrap-flex mb-4" data-loading>
                    @csrf @method('PUT')
                    <div class="field" style="flex:1;margin:0">
                        <label>الصف</label>
                        <select class="input" name="grade_slug">
                            @foreach (\App\Models\Grade::orderBy('position')->get() as $grade)
                                <option value="{{ $grade->slug }}" @selected($student->grade_slug === $grade->slug)>{{ $grade->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn--ghost btn--sm" type="submit">تحديث الصف</button>
                </form>

                <form method="POST" action="{{ route('admin.students.password', $student) }}" data-loading>
                    @csrf @method('PUT')
                    <div class="label">تعيين باسورد جديد</div>
                    <div class="flex gap-2 wrap-flex">
                        <input class="input" name="password" type="text" placeholder="باسورد جديد (6+)" required minlength="6" style="flex:1;min-width:150px" dir="ltr">
                        <input class="input" name="password_confirmation" type="text" placeholder="تأكيد" required style="flex:1;min-width:120px" dir="ltr">
                        <button class="btn btn--primary btn--sm" type="submit">تعيين</button>
                    </div>
                    <p class="tiny muted mt-2 mb-0">الباسورد بيظهر هنا لحظياً — بلّغه للطالب على الواتساب، ومبيتخزنش كنص عادي في قاعدة البيانات.</p>
                </form>
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>اشتراكاته</h2></div>
            <div class="panel__body" style="display:grid;gap:8px">
                @forelse ($student->enrollments as $enrollment)
                    <div class="flex between items-center" style="padding:10px;border:1px solid var(--line);border-radius:12px">
                        <div>
                            <div style="font-weight:600;font-size:.86rem">{{ $enrollment->package?->title ?? 'باقة' }}</div>
                            <div class="tiny muted">{{ $enrollment->created_at->format('Y-m-d') }} · {{ number_format($enrollment->amount) }} ج.م</div>
                        </div>
                        <span class="chip {{ $enrollment->status === 'active' ? 'chip--green' : ($enrollment->status === 'pending' ? 'chip--gold' : 'chip--rose') }}">{{ $enrollment->statusLabel() }}</span>
                    </div>
                @empty
                    <div class="empty" style="padding:20px">مفيش اشتراكات.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid grid--2" style="align-items:start">
        <div class="panel">
            <div class="panel__head"><h2>آخر دروس خلصها</h2></div>
            <div class="panel__body" style="display:grid;gap:8px">
                @forelse ($completed as $lesson)
                    <div class="lesson-row" style="grid-template-columns:1fr auto">
                        <div><p class="lesson-row__title">{{ $lesson->title }}</p><div class="lesson-row__meta"><span>{{ $lesson->unit?->name }}</span></div></div>
                        <span class="chip chip--green"><x-icon name="check" /></span>
                    </div>
                @empty
                    <div class="empty" style="padding:20px">لسه مخلصش دروس.</div>
                @endforelse
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>الواجبات والاختبارات</h2></div>
            <div class="panel__body" style="display:grid;gap:8px">
                @foreach ($student->submissions as $submission)
                    <div class="flex between items-center" style="padding:8px 0;border-bottom:1px solid var(--line)">
                        <span class="small">{{ $submission->assignment?->title }}</span>
                        <span class="chip {{ $submission->graded_at ? 'chip--green' : 'chip--gold' }}">{{ $submission->score ?? '—' }} / {{ $submission->assignment?->max_score }}</span>
                    </div>
                @endforeach
                @foreach ($student->quizAttempts as $attempt)
                    <div class="flex between items-center" style="padding:8px 0;border-bottom:1px solid var(--line)">
                        <span class="small">{{ $attempt->quiz?->title }}</span>
                        <span class="chip">{{ $attempt->percent() }}%</span>
                    </div>
                @endforeach
                @if ($student->submissions->isEmpty() && $student->quizAttempts->isEmpty())
                    <div class="empty" style="padding:20px">مفيش تسليمات.</div>
                @endif
            </div>
        </div>
    </div>
@endsection
