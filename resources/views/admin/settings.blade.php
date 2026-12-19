@extends('layouts.admin')
@section('title', 'إعدادات الموقع')
@section('heading', 'إعدادات الموقع')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" data-loading>
        @csrf @method('PUT')
        @foreach ($groups as $group => $keys)
            <div class="panel mb-4">
                <div class="panel__head"><h2>{{ $group }}</h2></div>
                <div class="panel__body">
                    <div class="row row--2">
                        @foreach ($keys as $key)
                            <div class="field" style="grid-column: span {{ in_array($key, ['about_body','hero_subtitle','map_embed','feature_1_body','feature_2_body','feature_3_body']) ? 12 : 6 }} / span {{ in_array($key, ['about_body','hero_subtitle','map_embed','feature_1_body','feature_2_body','feature_3_body']) ? 12 : 6 }}">
                                <label for="s-{{ $key }}">{{ $labels[$key] ?? $key }}</label>
                                @if (in_array($key, ['about_body','hero_subtitle','feature_1_body','feature_2_body','feature_3_body','map_embed']))
                                    <textarea class="input" id="s-{{ $key }}" name="{{ $key }}" style="min-height:80px">{{ $values[$key] ?? '' }}</textarea>
                                @else
                                    <input class="input" id="s-{{ $key }}" name="{{ $key }}" value="{{ $values[$key] ?? '' }}">
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
        <button class="btn btn--primary btn--lg" type="submit">حفظ كل الإعدادات</button>
    </form>
@endsection
