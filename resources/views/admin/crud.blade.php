@extends('layouts.admin')

@section('title', $title)

@section('content')
    <div class="admin-top">
        <h1>{{ $title }}</h1>
        <span class="muted" style="font-size:.82rem">{{ $items->count() }} عنصر</span>
    </div>

    <div class="panel">
        <h2>{{ $editing ? 'تعديل: ' . ($editing->title ?? $editing->name) : 'إضافة جديد' }}</h2>

        @if ($editing)
            <form method="POST" action="{{ route($routeName . '.update', $editing->id) }}">
                @csrf @method('PUT')
                @include('admin._fields', ['fields' => $fields, 'item' => $editing])
                <div class="flex gap-2 wrap">
                    <button class="btn btn--primary" type="submit">حفظ التعديل</button>
                    <a class="btn btn--ghost" href="{{ route($routeName . '.index') }}">إلغاء</a>
                </div>
            </form>
        @else
            <form method="POST" action="{{ route($routeName . '.store') }}">
                @csrf
                @include('admin._fields', ['fields' => $fields, 'item' => null])
                <button class="btn btn--primary" type="submit">إضافة</button>
            </form>
        @endif
    </div>

    <div class="panel">
        <h2>الموجود حالياً</h2>
        @if ($items->isEmpty())
            <div class="empty"><strong>مفيش حاجة لسه</strong>ابدأ بإضافة أول عنصر من الفورم فوق.</div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                    <tr>
                        @foreach ($columns as $column)
                            <th>{{ $column['label'] }}</th>
                        @endforeach
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($items as $item)
                        <tr>
                            @foreach ($columns as $column)
                                @php $value = data_get($item, $column['key']); @endphp
                                <td>
                                    @if (is_bool($value))
                                        <span class="tag {{ $value ? 'tag--on' : 'tag--off' }}">{{ $value ? 'نعم' : 'لأ' }}</span>
                                    @else
                                        {{ \Illuminate\Support\Str::limit((string) $value, 70) }}
                                    @endif
                                </td>
                            @endforeach
                            <td class="actions">
                                <a class="btn btn--ghost btn--sm" href="{{ route($routeName . '.index', ['edit' => $item->id]) }}">تعديل</a>
                                <form class="inline-form" method="POST" action="{{ route($routeName . '.destroy', $item->id) }}"
                                      data-confirm="متأكد إنك عايز تحذف؟">
                                    @csrf @method('DELETE')
                                    <button class="btn btn--danger btn--sm" type="submit">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
