@extends('layouts.admin')
@section('title', $title)
@section('heading', $title)

@section('content')
    <div class="grid" style="grid-template-columns:1fr;gap:var(--sp-4);align-items:start">
        <div class="panel">
            <div class="panel__head"><h2>{{ $title }} ({{ $items->count() }})</h2></div>
            <div class="panel__body panel__body--flush">
                @if ($items->isEmpty())
                    <div class="empty" style="border:0;border-radius:0">مفيش عناصر لسه — ضيف أول واحد من الفورم تحت.</div>
                @else
                    <div class="table-wrap">
                        <table class="table">
                            <thead><tr>
                                @foreach ($columns as $column)<th>{{ $column['label'] }}</th>@endforeach
                                <th></th>
                            </tr></thead>
                            <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    @foreach ($columns as $column)
                                        @php($value = data_get($item, $column['key']))
                                        <td>
                                            @if (is_bool($value))
                                                <span class="chip {{ $value ? 'chip--green' : '' }}">{{ $value ? 'أيوه' : 'لأ' }}</span>
                                            @else
                                                {{ \Illuminate\Support\Str::limit((string) $value, 60) }}
                                            @endif
                                        </td>
                                    @endforeach
                                    <td>
                                        <div class="flex gap-1">
                                            <a class="btn btn--ghost btn--sm" href="{{ route($routeName.'.index', ['edit' => $item->id]) }}">تعديل</a>
                                            <form method="POST" action="{{ route($routeName.'.destroy', $item->id) }}" data-confirm="متأكد من الحذف؟">
                                                @csrf @method('DELETE')
                                                <button class="btn btn--danger btn--sm" type="submit"><x-icon name="trash" /></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>{{ $editing ? 'تعديل' : 'إضافة' }}</h2></div>
            <div class="panel__body">
                <form method="POST" action="{{ $editing ? route($routeName.'.update', $editing->id) : route($routeName.'.store') }}" data-loading>
                    @csrf
                    @if ($editing) @method('PUT') @endif
                    <div class="row row--2">
                        @foreach ($fields as $field)
                            @php($value = old($field['name'], $editing?->{$field['name']}))
                            <div class="field" style="grid-column: span {{ $field['col'] ?? 12 }} / span {{ $field['col'] ?? 12 }}">
                                <label for="f-{{ $field['name'] }}">{{ $field['label'] }}</label>
                                @if (($field['type'] ?? 'text') === 'textarea')
                                    <textarea class="input" id="f-{{ $field['name'] }}" name="{{ $field['name'] }}" style="min-height:90px">{{ $value }}</textarea>
                                @elseif (($field['type'] ?? 'text') === 'checkbox')
                                    <label class="check"><input type="hidden" name="{{ $field['name'] }}" value="0"><input type="checkbox" id="f-{{ $field['name'] }}" name="{{ $field['name'] }}" value="1" @checked($value)> {{ $field['label'] }}</label>
                                @else
                                    <input class="input" id="f-{{ $field['name'] }}" name="{{ $field['name'] }}" type="{{ $field['type'] ?? 'text' }}" value="{{ $value }}" @if (!empty($field['required'])) required @endif>
                                @endif
                                @if (!empty($field['hint']))<div class="field__hint">{{ $field['hint'] }}</div>@endif
                                @error($field['name'])<div class="field__error">{{ $message }}</div>@enderror
                            </div>
                        @endforeach
                    </div>
                    <div class="flex gap-2">
                        <button class="btn btn--primary" type="submit">{{ $editing ? 'حفظ التعديل' : 'إضافة' }}</button>
                        @if ($editing)<a class="btn btn--ghost" href="{{ route($routeName.'.index') }}">إلغاء</a>@endif
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
