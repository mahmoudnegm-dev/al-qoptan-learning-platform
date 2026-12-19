@extends('layouts.admin')
@section('title', 'الإعلانات')
@section('heading', 'الإعلانات')

@section('content')
    <div class="grid grid--2" style="align-items:start">
        <div class="panel">
            <div class="panel__head"><h2>المنشور ({{ $announcements->count() }})</h2></div>
            <div class="panel__body" style="display:grid;gap:10px">
                @forelse ($announcements as $announcement)
                    <div class="announce">
                        <span class="announce__icon"><x-icon name="bell" /></span>
                        <div style="flex:1">
                            <p class="announce__title">{{ $announcement->title }} @if ($announcement->is_pinned)<span class="chip chip--gold" style="padding:1px 7px;font-size:.64rem">مثبت</span>@endif</p>
                            <p class="announce__body">{{ $announcement->body }}</p>
                            <div class="flex between items-center mt-1">
                                <span class="announce__time">{{ $announcement->grade?->name ?? 'كل الصفوف' }} · {{ $announcement->published_at?->format('d/m/Y') }}</span>
                                <div class="flex gap-1">
                                    <a class="btn btn--ghost btn--sm" href="{{ route('admin.announcements.index', ['edit' => $announcement->id]) }}">تعديل</a>
                                    <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" data-confirm="هتحذف الإعلان؟">
                                        @csrf @method('DELETE')
                                        <button class="btn btn--danger btn--sm" type="submit"><x-icon name="trash" /></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty" style="padding:24px">مفيش إعلانات.</div>
                @endforelse
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>{{ $editing ? 'تعديل الإعلان' : 'إعلان جديد' }}</h2></div>
            <div class="panel__body">
                <form method="POST" action="{{ $editing ? route('admin.announcements.update', $editing) : route('admin.announcements.store') }}" data-loading>
                    @csrf
                    @if ($editing) @method('PUT') @endif
                    <div class="field">
                        <label for="title">العنوان</label>
                        <input class="input" id="title" name="title" value="{{ old('title', $editing?->title) }}" required maxlength="150">
                    </div>
                    <div class="field">
                        <label for="body">النص</label>
                        <textarea class="input" id="body" name="body" required maxlength="2000" style="min-height:120px">{{ old('body', $editing?->body) }}</textarea>
                    </div>
                    <div class="field">
                        <label for="grade_id">الصف</label>
                        <select class="input" id="grade_id" name="grade_id">
                            <option value="">كل الصفوف</option>
                            @foreach ($grades as $grade)
                                <option value="{{ $grade->id }}" @selected(old('grade_id', $editing?->grade_id) == $grade->id)>{{ $grade->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <label class="check mb-3"><input type="hidden" name="is_pinned" value="0"><input type="checkbox" name="is_pinned" value="1" @checked($editing?->is_pinned)> ثبّت الإعلان في الأول</label>
                    <div class="flex gap-2">
                        <button class="btn btn--primary" type="submit">{{ $editing ? 'حفظ' : 'نشر الإعلان' }}</button>
                        @if ($editing)<a class="btn btn--ghost" href="{{ route('admin.announcements.index') }}">إلغاء</a>@endif
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
