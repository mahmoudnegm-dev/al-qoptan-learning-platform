@extends('layouts.admin')
@section('title', 'تقييمات المواد')
@section('heading', 'تقييمات المواد')

@section('content')
    <div class="grid grid--2" style="align-items:start">
        <div class="panel">
            <div class="panel__head"><h2>قيد المراجعة ({{ $pending->count() }})</h2></div>
            <div class="panel__body" style="display:grid;gap:10px">
                @forelse ($pending as $review)
                    <div style="padding:12px;border:1px solid var(--line);border-radius:12px">
                        <div class="flex between items-center mb-1">
                            <strong class="small">{{ $review->user?->name }}</strong>
                            <span class="stars">@for ($i=1;$i<=5;$i++)<x-icon name="star" class="{{ $i <= $review->rating ? '' : 'off' }}" />@endfor</span>
                        </div>
                        <div class="tiny muted mb-2">{{ $review->subject?->name }} · {{ $review->subject?->grade?->name }}</div>
                        <p class="small" style="margin:0">{{ $review->comment ?: 'بدون تعليق' }}</p>
                        <div class="flex gap-2 mt-3">
                            <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">@csrf @method('PUT')<button class="btn btn--primary btn--sm" type="submit">انشر</button></form>
                            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm="هتحذف التقييم؟">@csrf @method('DELETE')<button class="btn btn--danger btn--sm" type="submit">حذف</button></form>
                        </div>
                    </div>
                @empty
                    <div class="empty" style="padding:24px">مفيش تقييمات قيد المراجعة.</div>
                @endforelse
            </div>
        </div>
        <div class="panel">
            <div class="panel__head"><h2>منشورة ({{ $approved->count() }})</h2></div>
            <div class="panel__body" style="display:grid;gap:10px">
                @forelse ($approved as $review)
                    <div style="padding:12px;border:1px solid var(--line);border-radius:12px">
                        <div class="flex between items-center mb-1">
                            <strong class="small">{{ $review->user?->name }}</strong>
                            <span class="chip chip--green">{{ $review->rating }} / 5</span>
                        </div>
                        <div class="tiny muted mb-2">{{ $review->subject?->name }}</div>
                        <p class="small" style="margin:0">{{ $review->comment ?: 'بدون تعليق' }}</p>
                        <div class="flex gap-2 mt-3">
                            <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">@csrf @method('PUT')<button class="btn btn--ghost btn--sm" type="submit">إخفاء</button></form>
                            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm="هتحذف التقييم؟">@csrf @method('DELETE')<button class="btn btn--danger btn--sm" type="submit"><x-icon name="trash" /></button></form>
                        </div>
                    </div>
                @empty
                    <div class="empty" style="padding:24px">مفيش تقييمات منشورة.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
