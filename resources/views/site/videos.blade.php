@extends('layouts.app')
@section('title', 'مكتبة الفيديو — ' . ($siteSettings['brand_full'] ?? ''))
@section('content')
    <section class="page-hero">
        <div class="wrap wrap--wide">
            <nav class="breadcrumb"><a href="{{ route('home') }}">الرئيسية</a><span class="sep">/</span><span aria-current="page">الفيديوهات</span></nav>
            <span class="eyebrow"><x-icon name="video" style="width:14px;height:14px" /> مكتبة الفيديو</span>
            <h1>شروحات القبطان على يوتيوب</h1>
            <p>كل الفيديوهات المنشورة على القناة، مرتبة على المنصة.</p>
        </div>
    </section>

    <section class="section--tight">
        <div class="wrap wrap--wide">
            <form class="filter-bar" method="GET">
                <div class="grow">
                    <label class="search-bar">
                        <x-icon name="search" />
                        <input type="search" name="q" value="{{ $q }}" placeholder="ابحث في الفيديوهات...">
                    </label>
                </div>
                <button class="btn btn--primary btn--sm" type="submit">بحث</button>
                @if ($q)<a class="btn btn--ghost btn--sm" href="{{ route('videos') }}">مسح</a>@endif
            </form>
        </div>
    </section>

    <section class="section--flush" style="padding-bottom:var(--sp-8)">
        <div class="wrap wrap--wide">
            @if ($videos->isEmpty())
                <div class="empty">
                    <div class="empty__icon"><x-icon name="video" /></div>
                    <strong>مفيش فيديوهات مطابقة</strong>
                    جرّب كلمة بحث تانية.
                </div>
            @else
                <div class="grid grid--3" data-reveal-group>
                    @foreach ($videos as $video)
                        <article class="video-card" data-reveal>
                            <div class="video-frame" data-video="{{ $video->youtube_id }}" data-video-title="{{ $video->title }}">
                                <img class="video-poster" src="{{ $video->posterUrl() }}" alt="{{ $video->title }}" loading="lazy" width="480" height="270">
                                <button class="video-play" type="button" data-video-play aria-label="شغّل {{ $video->title }}">
                                    <span><x-icon name="play" /></span>
                                </button>
                            </div>
                            <div class="video-body">
                                <h3>{{ $video->title }}</h3>
                                <p>{{ $video->grade_label }}</p>
                                <a class="link-arrow mt-2" href="{{ $video->watchUrl() }}" target="_blank" rel="noopener">شوفه على يوتيوب <x-icon name="arrow-left" /></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
