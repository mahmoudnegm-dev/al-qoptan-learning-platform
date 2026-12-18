@extends('layouts.admin')
@section('title', 'إعدادات الموقع')

@section('content')
    <div class="admin-top">
        <div>
            <h1>إعدادات الموقع</h1>
            <p class="mb-0 muted" style="font-size:.82rem">كل نص أو رقم ظاهر على الموقع بيتغير من هنا.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf @method('PUT')

        @foreach ($groups as $groupTitle => $keys)
            <div class="panel">
                <h2>{{ $groupTitle }}</h2>
                <div class="row">
                    @foreach ($keys as $key)
                        <div class="field" style="grid-column:span {{ str_contains($key, 'body') || str_contains($key, 'map_embed') || $key === 'hero_subtitle' ? 12 : 6 }}">
                            <label for="s-{{ $key }}">{{ $labels[$key] ?? $key }}</label>
                            @if (str_contains($key, 'body') || str_contains($key, 'map_embed') || $key === 'hero_subtitle')
                                <textarea class="input" id="s-{{ $key }}" name="{{ $key }}" rows="3" dir="{{ str_contains($key, 'map_embed') ? 'ltr' : 'auto' }}">{{ $values[$key] ?? '' }}</textarea>
                            @else
                                <input class="input" id="s-{{ $key }}" name="{{ $key }}" value="{{ $values[$key] ?? '' }}"
                                       dir="{{ in_array($key, ['phone', 'whatsapp', 'facebook', 'youtube']) ? 'ltr' : 'auto' }}">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <button class="btn btn--primary" type="submit">حفظ الإعدادات</button>
    </form>
@endsection
