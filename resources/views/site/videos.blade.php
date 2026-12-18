@extends('layouts.app')

@section('title', 'فيديوهات الشرح — ' . ($siteSettings['brand_full'] ?? ''))

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <nav class="breadcrumb"><a href="{{ route('home') }}">الرئيسية</a><span>/</span><span>الفيديوهات</span></nav>
            <h1>فيديوهات الشرح</h1>
            <p style="max-width:56ch">كل فيديوهات قناة {{ $siteSettings['teacher_name'] ?? '' }} على يوتيوب.</p>
        </div>
    </section>

    <section class="section">
        <div class="wrap">
            @if ($videos->isEmpty())
                <div class="empty"><strong>مفيش فيديوهات لسه</strong>المستر لسه مضافش فيديوهات على المنصة.</div>
            @else
                <div class="grid grid--3">
                    @foreach ($videos as $video)
                        <article class="card video-card">
                            <div class="video-frame" data-video="{{ $video->youtube_id }}" data-video-title="{{ $video->title }}">
                                <img class="video-poster" src="{{ $video->posterUrl() }}" alt="{{ $video->title }}" loading="lazy" width="480" height="270">
                                <button class="video-play" type="button" data-video-play aria-label="شغّل {{ $video->title }}">
                                    <span><x-icon name="play" /></span>
                                </button>
                            </div>
                            <div class="video-body">
                                <h3>{{ $video->title }}</h3>
                                <p>{{ $video->grade_label }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            <div class="center mt-4">
                <a class="btn btn--gold" href="{{ $siteSettings['youtube'] ?? '#' }}" target="_blank" rel="noopener">
                    <x-icon name="youtube" style="width:18px;height:18px" /> اشترك في القناة
                </a>
            </div>
        </div>
    </section>
@endsection
