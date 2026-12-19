@extends('layouts.admin')
@section('title', 'آراء الطلبة')
@section('heading', 'آراء الطلبة')

@section('content')
    <div class="grid grid--2" style="align-items:start">
        <div class="panel">
            <div class="panel__head"><h2>قيد المراجعة ({{ $pending->count() }})</h2></div>
            <div class="panel__body" style="display:grid;gap:10px">
                @forelse ($pending as $testimonial)
                    <div style="padding:12px;border:1px solid var(--line);border-radius:12px">
                        <div class="flex between items-center mb-2">
                            <strong class="small">{{ $testimonial->name }}</strong>
                            <span class="chip">{{ $testimonial->grade_label }}</span>
                        </div>
                        <p class="small" style="margin:0">{{ $testimonial->body }}</p>
                        <div class="flex gap-2 mt-3">
                            <form method="POST" action="{{ route('admin.testimonials.toggle', $testimonial) }}">
                                @csrf @method('PUT')
                                <button class="btn btn--primary btn--sm" type="submit"><x-icon name="check" /> انشر</button>
                            </form>
                            <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" data-confirm="هتحذف الرأي؟">
                                @csrf @method('DELETE')
                                <button class="btn btn--danger btn--sm" type="submit"><x-icon name="trash" /> حذف</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="empty" style="padding:24px">مفيش آراء قيد المراجعة.</div>
                @endforelse
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>منشورة ({{ $approved->count() }})</h2></div>
            <div class="panel__body" style="display:grid;gap:10px">
                @forelse ($approved as $testimonial)
                    <div style="padding:12px;border:1px solid var(--line);border-radius:12px">
                        <div class="flex between items-center mb-2">
                            <strong class="small">{{ $testimonial->name }}</strong>
                            <span class="chip chip--green">منشور</span>
                        </div>
                        <p class="small" style="margin:0">{{ $testimonial->body }}</p>
                        <div class="flex gap-2 mt-3">
                            <form method="POST" action="{{ route('admin.testimonials.toggle', $testimonial) }}">
                                @csrf @method('PUT')
                                <button class="btn btn--ghost btn--sm" type="submit">إخفاء</button>
                            </form>
                            <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" data-confirm="هتحذف الرأي؟">
                                @csrf @method('DELETE')
                                <button class="btn btn--danger btn--sm" type="submit"><x-icon name="trash" /></button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="empty" style="padding:24px">مفيش آراء منشورة.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
