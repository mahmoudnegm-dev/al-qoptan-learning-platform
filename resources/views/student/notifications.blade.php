@extends('layouts.dashboard')
@section('title', 'الإشعارات')
@section('heading', 'الإشعارات')

@section('content')
    <div class="panel">
        <div class="panel__head">
            <h2>كل الإشعارات</h2>
            <form method="POST" action="{{ route('student.notifications.read') }}">
                @csrf
                <button class="btn btn--ghost btn--sm" type="submit">علّم الكل كمقروء</button>
            </form>
        </div>
        <div class="panel__body" style="display:grid;gap:10px">
            @forelse ($notifications as $notice)
                <div class="announce" style="{{ $notice->read_at ? 'opacity:.65' : '' }}">
                    <span class="announce__icon"><x-icon name="bell" /></span>
                    <div style="flex:1">
                        <p class="announce__title">{{ $notice->data['title'] ?? '' }}</p>
                        <p class="announce__body">{{ $notice->data['body'] ?? '' }}</p>
                        <div class="flex between items-center mt-1">
                            <span class="announce__time">{{ $notice->created_at->diffForHumans() }}</span>
                            @if (!empty($notice->data['url']))
                                <a class="link-arrow" href="{{ $notice->data['url'] }}">افتح</a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty">
                    <div class="empty__icon"><x-icon name="bell" /></div>
                    <strong>مفيش إشعارات</strong>
                    أول ما يحصل جديد على حسابك هتلاقيه هنا.
                </div>
            @endforelse
            @if ($notifications->hasPages())
                <div class="mt-3">{{ $notifications->links() }}</div>
            @endif
        </div>
    </div>
@endsection
