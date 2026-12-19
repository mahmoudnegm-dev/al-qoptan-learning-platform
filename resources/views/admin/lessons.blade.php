@extends('layouts.admin')
@section('title', 'الدروس')
@section('heading', 'الدروس والموارد')

@section('content')
    <div class="panel">
        <div class="panel__head">
            <h2>اختر الصف</h2>
            <div class="seg">
                @foreach ($grades as $item)
                    <a href="{{ route('admin.lessons.index', ['grade' => $item->slug]) }}" class="{{ $grade?->id === $item->id ? 'is-active' : '' }}">{{ $item->name }}</a>
                @endforeach
            </div>
        </div>
    </div>

    @if ($grade)
        @foreach ($grade->units as $unit)
            <div class="panel">
                <div class="panel__head">
                    <div class="flex items-center gap-3">
                        <span class="unit-dot unit-dot--{{ $unit->color }}"></span>
                        <h2>{{ $unit->name }}</h2>
                    </div>
                    <span class="chip">{{ $unit->lessons->count() }} دروس</span>
                </div>
                <div class="panel__body" style="display:grid;gap:12px">
                    @foreach ($unit->lessons as $lesson)
                        <details class="faq-item" style="padding:0">
                            <summary style="padding:12px 14px">
                                <span class="flex items-center gap-2">
                                    <span class="lesson-row__index" style="width:26px;height:26px;font-size:.7rem">{{ $lesson->position }}</span>
                                    <span>{{ $lesson->title }}</span>
                                    @if (!$lesson->video_url)<span class="chip chip--rose" style="padding:1px 7px;font-size:.66rem">بدون فيديو</span>@endif
                                    @if ($lesson->resources->count())<span class="chip" style="padding:1px 7px;font-size:.66rem">{{ $lesson->resources->count() }} موارد</span>@endif
                                </span>
                            </summary>
                            <div class="faq-item__body">
                                <form method="POST" action="{{ route('admin.lessons.update', $lesson) }}" data-loading>
                                    @csrf @method('PUT')
                                    <input type="hidden" name="unit_id" value="{{ $unit->id }}">
                                    <div class="row row--2">
                                        <div class="field"><label>عنوان الدرس</label><input class="input" name="title" value="{{ $lesson->title }}" required maxlength="160"></div>
                                        <div class="field"><label>المدة (دقيقة)</label><input class="input" name="duration_minutes" type="number" min="0" max="600" value="{{ $lesson->duration_minutes }}"></div>
                                    </div>
                                    <div class="field"><label>الوصف</label><textarea class="input" name="description" maxlength="400" style="min-height:70px">{{ $lesson->description }}</textarea></div>
                                    <div class="field"><label>أهداف الدرس (كل هدف في سطر)</label><textarea class="input" name="objectives" style="min-height:70px">{{ $lesson->objectives }}</textarea></div>
                                    <div class="row row--2">
                                        <div class="field"><label>لينك فيديو الشرح (يوتيوب)</label><input class="input" name="video_url" value="{{ $lesson->video_url }}" dir="ltr" placeholder="https://www.youtube.com/watch?v=..."></div>
                                        <div class="field"><label>صورة الدرس</label><input class="input" name="image" value="{{ $lesson->image }}" dir="ltr" placeholder="img/lessons/01-location.jpg"></div>
                                    </div>
                                    <div class="row row--2">
                                        <div class="field"><label>لينك بنك الأسئلة</label><input class="input" name="bank_url" value="{{ $lesson->bank_url }}" dir="ltr"></div>
                                        <div class="field"><label>لينك نموذج الإجابة</label><input class="input" name="answer_url" value="{{ $lesson->answer_url }}" dir="ltr"></div>
                                    </div>
                                    <div class="flex gap-4 mb-3">
                                        <label class="check"><input type="hidden" name="is_free" value="0"><input type="checkbox" name="is_free" value="1" @checked($lesson->is_free)> متاح لكل الطلبة</label>
                                        <label class="check"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" @checked($lesson->is_published)> منشور</label>
                                    </div>
                                    <div class="flex gap-2">
                                        <button class="btn btn--primary btn--sm" type="submit">حفظ الدرس</button>
                                    </div>
                                </form>

                                <div style="border-top:1px solid var(--line);margin-top:12px;padding-top:12px">
                                    <div class="label">موارد إضافية</div>
                                    @foreach ($lesson->resources as $resource)
                                        <div class="flex between items-center gap-2" style="padding:6px 0">
                                            <span class="small">{{ $resource->title }} <span class="tiny muted ltr">({{ $resource->type }})</span></span>
                                            <form method="POST" action="{{ route('admin.resources.destroy', $resource) }}">
                                                @csrf @method('DELETE')
                                                <button class="btn btn--danger btn--sm" type="submit">حذف</button>
                                            </form>
                                        </div>
                                    @endforeach
                                    <form method="POST" action="{{ route('admin.lessons.resources.store', $lesson) }}" class="flex gap-2 wrap-flex mt-2" data-loading>
                                        @csrf
                                        <input class="input" name="title" placeholder="اسم المورد" required style="flex:1;min-width:150px">
                                        <select class="input" name="type" style="width:120px">
                                            <option value="file">ملف</option><option value="pdf">PDF</option><option value="video">فيديو</option><option value="link">لينك</option>
                                        </select>
                                        <input class="input" name="url" placeholder="https://" required dir="ltr" style="flex:1;min-width:180px">
                                        <button class="btn btn--ghost btn--sm" type="submit"><x-icon name="plus" /> إضافة</button>
                                    </form>
                                </div>

                                <form method="POST" action="{{ route('admin.lessons.destroy', $lesson) }}" data-confirm="هتحذف الدرس؟" style="margin-top:12px">
                                    @csrf @method('DELETE')
                                    <button class="btn btn--danger btn--sm" type="submit"><x-icon name="trash" /> حذف الدرس</button>
                                </form>
                            </div>
                        </details>
                    @endforeach

                    <form method="POST" action="{{ route('admin.lessons.store') }}" data-loading style="border-top:1px solid var(--line);padding-top:14px">
                        @csrf
                        <input type="hidden" name="unit_id" value="{{ $unit->id }}">
                        <div class="flex gap-2 wrap-flex">
                            <input class="input" name="title" placeholder="عنوان درس جديد" required style="flex:1;min-width:200px">
                            <button class="btn btn--primary btn--sm" type="submit"><x-icon name="plus" /> إضافة درس</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    @endif
@endsection
