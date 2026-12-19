@extends('layouts.app')
@section('title', $package->title . ' — الباقات')
@section('content')
    <section class="page-hero">
        <div class="wrap wrap--wide">
            <nav class="breadcrumb">
                <a href="{{ route('home') }}">الرئيسية</a><span class="sep">/</span>
                <a href="{{ route('packages.index') }}">الباقات</a><span class="sep">/</span>
                <span aria-current="page">{{ $package->title }}</span>
            </nav>
            <div class="flex between items-end wrap-flex gap-4">
                <div>
                    @if ($package->badge)<span class="eyebrow eyebrow--gold">{{ $package->badge }}</span>@endif
                    <h1>{{ $package->title }}</h1>
                    <p style="max-width:60ch">{{ $package->description }}</p>
                </div>
                <div class="package-card__price">
                    <span class="package-card__amount">{{ number_format($package->price) }}</span>
                    <span class="package-card__cur">{{ $package->currency }}</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section--tight">
        <div class="wrap wrap--wide">
            <div class="grid grid--2" style="align-items:start">
                <div class="card">
                    <h2 style="font-size:1.15rem">الباقة بتشمل إيه؟</h2>
                    <ul class="package-card__feats">
                        @foreach ($package->featureList() as $feature)
                            <li><x-icon name="check-circle" /> <span>{{ $feature }}</span></li>
                        @endforeach
                    </ul>
                    <div class="flex wrap-flex gap-2 mt-3">
                        @if ($package->duration_label)<span class="chip chip--gold"><x-icon name="clock" /> {{ $package->duration_label }}</span>@endif
                        @if ($package->access_days)<span class="chip">{{ $package->access_days }} يوم وصول</span>@endif
                        @if ($package->gradeSlugs())
                            <span class="chip">{{ \App\Models\Grade::whereIn('slug', $package->gradeSlugs())->pluck('name')->join(' · ') }}</span>
                        @else
                            <span class="chip">لكل الصفوف</span>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <h2 style="font-size:1.15rem">اشترك في الباقة</h2>
                    @auth
                        @if ($myEnrollment && $myEnrollment->status === 'active')
                            <div class="alert alert--ok mb-3"><x-icon name="check-circle" /><div>الباقة مفعّلة على حسابك لحد {{ $myEnrollment->expires_at?->format('Y-m-d') ?? 'آخر السنة' }}.</div></div>
                            <a class="btn btn--primary btn--block" href="{{ route('student.dashboard') }}">روح للوحتك</a>
                        @elseif ($myEnrollment && $myEnrollment->status === 'pending')
                            <div class="alert alert--warn mb-3"><x-icon name="clock" /><div>طلبك وصل وقيد المراجعة. المستر هيكلمك على {{ auth()->user()->phone }} لتأكيد الدفع.</div></div>
                            <a class="btn btn--ghost btn--block" href="{{ route('student.dashboard') }}">متابعة حالة الطلب</a>
                        @else
                            <p class="small">الطلب بيوصل للمستر على طول، وبيكلمك لتأكيد الدفع (في المقر أو تحويل) وبعدها بيتفعّل الاشتراك.</p>
                            <form method="POST" action="{{ route('student.enroll', $package) }}" data-loading>
                                @csrf
                                <div class="field">
                                    <label for="note">ملاحظة للمستر (اختياري)</label>
                                    <textarea class="input" id="note" name="note" maxlength="300" placeholder="مثال: أنا في الصف الثالث الإعدادي وعايز أبدأ الأسبوع الجاي"></textarea>
                                </div>
                                <button class="btn btn--gold btn--block" type="submit"><x-icon name="send" /> اطلب الاشتراك</button>
                            </form>
                        @endif
                    @else
                        <p class="small">سجّل حسابك الأول (مجاناً) وبعدها ابعت طلب الاشتراك في الباقة.</p>
                        <a class="btn btn--primary btn--block" href="{{ route('register') }}">اعمل حساب واشترك</a>
                        <a class="btn btn--ghost btn--block mt-2" href="{{ route('login') }}">عندي حساب — دخول</a>
                    @endauth

                    <div class="alert alert--warn mt-4 mb-0">
                        <x-icon name="info" />
                        <div>مفيش دفع أونلاين على المنصة. التأكيد والدفع بيتم مع المستر مباشرة.</div>
                    </div>
                </div>
            </div>

            @if ($others->isNotEmpty())
                <h2 style="font-size:1.15rem;margin-top:var(--sp-6)">باقات تانية</h2>
                <div class="grid grid--2 mt-3" style="max-width:820px">
                    @foreach ($others as $other)
                        <a class="card card--hover" href="{{ route('packages.show', $other) }}">
                            <div class="flex between items-center">
                                <h3 style="margin:0;font-size:1rem">{{ $other->title }}</h3>
                                <span class="chip chip--gold">{{ number_format($other->price) }} {{ $other->currency }}</span>
                            </div>
                            <p class="small mt-2 mb-0">{{ \Illuminate\Support\Str::limit($other->description, 90) }}</p>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
