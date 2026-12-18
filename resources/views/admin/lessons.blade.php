@extends('layouts.admin')
@section('title', 'الدروس')

@section('content')
    <div class="admin-top">
        <div>
            <h1>الدروس</h1>
            <p class="mb-0 muted" style="font-size:.82rem">ضيف لينك فيديو الشرح وبنك الأسئلة ونموذج الإجابة لكل درس.</p>
        </div>
    </div>

    <div class="panel">
        <h2>اختر الصف</h2>
        <div class="flex gap-2 wrap">
            @foreach ($grades as $g)
                <a class="btn btn--sm {{ $grade && $grade->id === $g->id ? 'btn--primary' : 'btn--ghost' }}"
                   href="{{ route('admin.lessons.index', ['grade' => $g->slug]) }}">{{ $g->name }}</a>
            @endforeach
        </div>
    </div>

    @if (!$grade)
        <div class="empty"><strong>مفيش صفوف</strong></div>
    @else
        @foreach ($grade->units as $unit)
            <div class="panel">
                <h2>{{ $unit->name }}</h2>

                @foreach ($unit->lessons as $lesson)
                    <details style="border:1px solid var(--line);border-radius:12px;padding:10px 14px;margin-bottom:10px">
                        <summary style="cursor:pointer;font-weight:700;font-size:.9rem">
                            {{ str_pad($lesson->position, 2, '0', STR_PAD_LEFT) }} — {{ $lesson->title }}
                            @if (!$lesson->video_url)
                                <span class="tag tag--off" style="margin-inline-start:8px">من غير فيديو</span>
                            @endif
                        </summary>

                        <form method="POST" action="{{ route('admin.lessons.update', $lesson) }}" class="mt-2">
                            @csrf @method('PUT')
                            <input type="hidden" name="unit_id" value="{{ $unit->id }}">
                            <div class="row">
                                <div class="field" style="grid-column:span 8"><label for="l{{ $lesson->id }}-title">عنوان الدرس</label>
                                    <input class="input" id="l{{ $lesson->id }}-title" name="title" value="{{ $lesson->title }}" required></div>
                                <div class="field" style="grid-column:span 4"><label for="l{{ $lesson->id }}-image">صورة (مسار)</label>
                                    <input class="input" id="l{{ $lesson->id }}-image" name="image" value="{{ $lesson->image }}"></div>
                                <div class="field" style="grid-column:span 12"><label for="l{{ $lesson->id }}-desc">الوصف</label>
                                    <textarea class="input" id="l{{ $lesson->id }}-desc" name="description" rows="2">{{ $lesson->description }}</textarea></div>
                                <div class="field" style="grid-column:span 4"><label for="l{{ $lesson->id }}-video">لينك فيديو الشرح</label>
                                    <input class="input" id="l{{ $lesson->id }}-video" name="video_url" value="{{ $lesson->video_url }}" placeholder="https://" dir="ltr"></div>
                                <div class="field" style="grid-column:span 4"><label for="l{{ $lesson->id }}-bank">لينك بنك الأسئلة</label>
                                    <input class="input" id="l{{ $lesson->id }}-bank" name="bank_url" value="{{ $lesson->bank_url }}" placeholder="https://" dir="ltr"></div>
                                <div class="field" style="grid-column:span 4"><label for="l{{ $lesson->id }}-answer">لينك نموذج الإجابة</label>
                                    <input class="input" id="l{{ $lesson->id }}-answer" name="answer_url" value="{{ $lesson->answer_url }}" placeholder="https://" dir="ltr"></div>
                            </div>
                            <div class="flex gap-2 wrap items-center">
                                <button class="btn btn--primary btn--sm" type="submit">حفظ الدرس</button>
                            </div>
                        </form>
                        <form class="inline-form mt-2" method="POST" action="{{ route('admin.lessons.destroy', $lesson) }}" data-confirm="حذف الدرس؟">
                            @csrf @method('DELETE')
                            <button class="btn btn--danger btn--sm" type="submit">حذف الدرس</button>
                        </form>
                    </details>
                @endforeach

                @if ($unit->lessons->isEmpty())
                    <div class="empty" style="margin-bottom:12px"><strong>الوحدة فاضية</strong>ضيف أول درس من الفورم تحت.</div>
                @endif

                <details style="border:1px dashed var(--line-strong);border-radius:12px;padding:10px 14px">
                    <summary style="cursor:pointer;font-weight:700;font-size:.88rem;color:var(--cyan)">+ إضافة درس للوحدة</summary>
                    <form method="POST" action="{{ route('admin.lessons.store') }}" class="mt-2">
                        @csrf
                        <input type="hidden" name="unit_id" value="{{ $unit->id }}">
                        <div class="row">
                            <div class="field" style="grid-column:span 8"><label for="new{{ $unit->id }}-title">عنوان الدرس</label>
                                <input class="input" id="new{{ $unit->id }}-title" name="title" required></div>
                            <div class="field" style="grid-column:span 4"><label for="new{{ $unit->id }}-image">صورة (مسار)</label>
                                <input class="input" id="new{{ $unit->id }}-image" name="image" placeholder="img/lessons/01-location.jpg"></div>
                            <div class="field" style="grid-column:span 12"><label for="new{{ $unit->id }}-desc">الوصف</label>
                                <textarea class="input" id="new{{ $unit->id }}-desc" name="description" rows="2"></textarea></div>
                            <div class="field" style="grid-column:span 4"><label for="new{{ $unit->id }}-video">لينك فيديو الشرح</label>
                                <input class="input" id="new{{ $unit->id }}-video" name="video_url" dir="ltr" placeholder="https://"></div>
                            <div class="field" style="grid-column:span 4"><label for="new{{ $unit->id }}-bank">لينك بنك الأسئلة</label>
                                <input class="input" id="new{{ $unit->id }}-bank" name="bank_url" dir="ltr" placeholder="https://"></div>
                            <div class="field" style="grid-column:span 4"><label for="new{{ $unit->id }}-answer">لينك نموذج الإجابة</label>
                                <input class="input" id="new{{ $unit->id }}-answer" name="answer_url" dir="ltr" placeholder="https://"></div>
                        </div>
                        <button class="btn btn--primary btn--sm" type="submit">إضافة الدرس</button>
                    </form>
                </details>
            </div>
        @endforeach
    @endif
@endsection
