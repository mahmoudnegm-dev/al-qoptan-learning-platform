@extends('layouts.admin')
@section('title', 'تسليمات: ' . $assignment->title)
@section('heading', 'تصحيح التسليمات')

@section('content')
    <a class="link-arrow" href="{{ route('admin.assignments.index') }}"><x-icon name="chevron-right" /> رجوع للواجبات</a>

    <div class="panel">
        <div class="panel__head">
            <h2>{{ $assignment->title }}</h2>
            <span class="chip">{{ $submissions->count() }} تسليم · الدرجة من {{ $assignment->max_score }}</span>
        </div>
        <div class="panel__body" style="display:grid;gap:12px">
            @forelse ($submissions as $submission)
                <div style="padding:14px;border:1px solid var(--line);border-radius:14px">
                    <div class="flex between items-center mb-2 wrap-flex gap-2">
                        <div class="flex items-center gap-2">
                            <span class="avatar avatar--sm">{{ $submission->user?->initials() }}</span>
                            <div>
                                <div style="font-weight:600;font-size:.88rem">{{ $submission->user?->name }}</div>
                                <div class="tiny muted">{{ $submission->submitted_at?->format('d/m/Y H:i') }}</div>
                            </div>
                        </div>
                        <span class="chip {{ $submission->graded_at ? 'chip--green' : 'chip--gold' }}">{{ $submission->graded_at ? 'متصحح' : 'محتاج تصحيح' }}</span>
                    </div>
                    <p class="small" style="white-space:pre-line;background:rgba(148,181,236,.04);padding:10px;border-radius:10px">{{ $submission->content }}</p>
                    @if ($submission->link)<a class="link-arrow small" href="{{ $submission->link }}" target="_blank" rel="noopener">لينك التسليم</a>@endif
                    <form method="POST" action="{{ route('admin.submissions.grade', $submission) }}" class="flex gap-2 items-end wrap-flex mt-3" data-loading>
                        @csrf @method('PUT')
                        <div class="field" style="width:110px;margin:0">
                            <label>الدرجة</label>
                            <input class="input" name="score" type="number" min="0" max="{{ $assignment->max_score }}" value="{{ $submission->score }}" required>
                        </div>
                        <div class="field" style="flex:1;min-width:200px;margin:0">
                            <label>ملاحظات</label>
                            <input class="input" name="feedback" value="{{ $submission->feedback }}" maxlength="1000">
                        </div>
                        <button class="btn btn--primary btn--sm" type="submit">حفظ الدرجة</button>
                    </form>
                </div>
            @empty
                <div class="empty" style="padding:24px">مفيش تسليمات لسه على الواجب ده.</div>
            @endforelse
        </div>
    </div>
@endsection
