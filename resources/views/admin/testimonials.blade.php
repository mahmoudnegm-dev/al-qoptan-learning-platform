@extends('layouts.admin')
@section('title', 'آراء الطلبة')

@section('content')
    <div class="admin-top">
        <h1>آراء الطلبة</h1>
        <span class="muted" style="font-size:.82rem">{{ $pending->count() }} مستني · {{ $approved->count() }} منشور</span>
    </div>

    <div class="panel">
        <h2>مستنية المراجعة</h2>
        @if ($pending->isEmpty())
            <div class="empty"><strong>مفيش حاجة مستنية</strong>كل الآراء اتراجعت.</div>
        @else
            @foreach ($pending as $item)
                <div class="slot" style="align-items:flex-start;margin-bottom:10px">
                    <div style="flex:1 1 100%">
                        <span class="slot__title">{{ $item->name }}</span>
                        <span class="slot__chip">{{ $item->grade_label }}</span>
                        <p style="margin:8px 0 0;font-size:.88rem">{{ $item->body }}</p>
                        <span class="muted" style="font-size:.75rem">{{ $item->created_at->format('Y-m-d H:i') }}</span>
                    </div>
                    <div class="flex gap-2">
                        <form class="inline-form" method="POST" action="{{ route('admin.testimonials.toggle', $item) }}">
                            @csrf @method('PUT')
                            <button class="btn btn--primary btn--sm" type="submit">انشر</button>
                        </form>
                        <form class="inline-form" method="POST" action="{{ route('admin.testimonials.destroy', $item) }}" data-confirm="حذف الانطباع؟">
                            @csrf @method('DELETE')
                            <button class="btn btn--danger btn--sm" type="submit">حذف</button>
                        </form>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <div class="panel">
        <h2>المنشور على الموقع</h2>
        @if ($approved->isEmpty())
            <div class="empty"><strong>مفيش آراء منشورة</strong></div>
        @else
            @foreach ($approved as $item)
                <div class="slot" style="align-items:flex-start;margin-bottom:10px">
                    <div style="flex:1 1 100%">
                        <span class="slot__title">{{ $item->name }}</span>
                        <span class="slot__chip">{{ $item->grade_label }}</span>
                        <p style="margin:8px 0 0;font-size:.88rem">{{ $item->body }}</p>
                    </div>
                    <div class="flex gap-2">
                        <form class="inline-form" method="POST" action="{{ route('admin.testimonials.toggle', $item) }}">
                            @csrf @method('PUT')
                            <button class="btn btn--ghost btn--sm" type="submit">اخفيه</button>
                        </form>
                        <form class="inline-form" method="POST" action="{{ route('admin.testimonials.destroy', $item) }}" data-confirm="حذف الانطباع؟">
                            @csrf @method('DELETE')
                            <button class="btn btn--danger btn--sm" type="submit">حذف</button>
                        </form>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
@endsection
