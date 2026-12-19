@extends('layouts.admin')
@section('title', 'استعادة الباسورد')
@section('heading', 'طلبات استعادة الباسورد')

@section('content')
    <div class="panel">
        <div class="panel__head"><h2>الطلبات ({{ $requests->count() }})</h2></div>
        <div class="panel__body" style="display:grid;gap:10px">
            @forelse ($requests as $request)
                <div style="padding:12px;border:1px solid var(--line);border-radius:12px">
                    <div class="flex between items-center mb-2 wrap-flex gap-2">
                        <div>
                            <div style="font-weight:600;font-size:.88rem">{{ $request->user?->name ?? 'رقم غير مسجل' }}</div>
                            <div class="tiny muted" dir="ltr">{{ $request->phone }}</div>
                        </div>
                        <span class="chip {{ $request->status === 'pending' ? 'chip--gold' : 'chip--green' }}">{{ ['pending' => 'قيد التنفيذ', 'done' => 'تم', 'dismissed' => 'مقفول'][$request->status] ?? $request->status }}</span>
                    </div>
                    @if ($request->status === 'pending' && $request->user)
                        <form method="POST" action="{{ route('admin.reset-requests.handle', $request) }}" class="flex gap-2 items-end wrap-flex" data-loading>
                            @csrf @method('PUT')
                            <div class="field" style="flex:1;min-width:150px;margin:0">
                                <label>باسورد جديد</label>
                                <input class="input" name="password" type="text" minlength="6" required dir="ltr">
                            </div>
                            <div class="field" style="flex:1;min-width:120px;margin:0">
                                <label>تأكيد</label>
                                <input class="input" name="password_confirmation" type="text" required dir="ltr">
                            </div>
                            <button class="btn btn--primary btn--sm" type="submit">تعيين</button>
                            <a class="btn btn--wa btn--sm" href="https://wa.me/2{{ ltrim($request->phone, '0') }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /></a>
                        </form>
                        <form method="POST" action="{{ route('admin.reset-requests.dismiss', $request) }}" class="mt-2">
                            @csrf @method('PUT')
                            <button class="btn btn--ghost btn--sm" type="submit">إغلاق الطلب</button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="empty" style="padding:24px">مفيش طلبات استعادة.</div>
            @endforelse
        </div>
    </div>
@endsection
