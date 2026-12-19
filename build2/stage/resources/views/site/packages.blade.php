@extends('layouts.app')
@section('title', 'الباقات — ' . ($siteSettings['brand_full'] ?? ''))
@section('content')
    <section class="page-hero">
        <div class="wrap wrap--wide">
            <nav class="breadcrumb"><a href="{{ route('home') }}">الرئيسية</a><span class="sep">/</span><span aria-current="page">الباقات</span></nav>
            <span class="eyebrow eyebrow--gold"><x-icon name="wallet" style="width:14px;height:14px" /> الاشتراكات</span>
            <h1>باقات <span class="accent">{{ $siteSettings['brand'] ?? 'القبطان' }}</span></h1>
            <p>اختار الباقة اللي تناسبك، ابعت طلب اشتراك، والمستر بيكلمك لتأكيد الدفع والتفعيل.</p>
        </div>
    </section>

    <section class="section">
        <div class="wrap wrap--wide">
            <div class="grid grid--2" style="max-width:920px;margin-inline:auto" data-reveal-group>
                @forelse ($packages as $package)
                    <div class="package-card {{ $package->is_popular ? 'package-card--popular' : '' }}" data-reveal>
                        @if ($package->badge)<span class="package-card__flag">{{ $package->badge }}</span>@endif
                        <h3>{{ $package->title }}</h3>
                        @if ($package->description)<p class="small" style="margin:0">{{ $package->description }}</p>@endif
                        <div class="package-card__price">
                            <span class="package-card__amount">{{ number_format($package->price) }}</span>
                            <span class="package-card__cur">{{ $package->currency }}</span>
                        </div>
                        <div class="flex wrap-flex gap-2">
                            @if ($package->duration_label)<span class="chip chip--gold"><x-icon name="clock" /> {{ $package->duration_label }}</span>@endif
                            @if ($package->access_days)<span class="chip">{{ $package->access_days }} يوم وصول</span>@endif
                        </div>
                        <ul class="package-card__feats">
                            @foreach ($package->featureList() as $feature)
                                <li><x-icon name="check-circle" /> <span>{{ $feature }}</span></li>
                            @endforeach
                        </ul>
                        <a class="btn {{ $package->is_popular ? 'btn--gold' : 'btn--ghost' }}" href="{{ route('packages.show', $package) }}">تفاصيل الباقة والاشتراك</a>
                    </div>
                @empty
                    <div class="empty" style="grid-column:1/-1">
                        <div class="empty__icon"><x-icon name="wallet" /></div>
                        <strong>مفيش باقات متاحة حالياً</strong>
                        كلم المستر على الواتساب لمعرفة المتاح.
                    </div>
                @endforelse
            </div>

            <div class="grid grid--3 mt-6">
                @foreach ([
                    ['1', 'اختار الباقة', 'اضغط «اطلب الاشتراك» وسيب بياناتك. الطلب بيوصل للمستر فوراً.'],
                    ['2', 'تأكيد الدفع', 'المستر بيكلمك على الموبايل أو الواتساب لتأكيد الدفع (في المقر أو تحويل).'],
                    ['3', 'تفعيل الوصول', 'بعد التأكيد بيتفعّل الاشتراك على حسابك وتظهرلك كل دروس صفك.'],
                ] as $step)
                    <div class="step">
                        <div class="step__n">{{ $step[0] }}</div>
                        <h3>{{ $step[1] }}</h3>
                        <p>{{ $step[2] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="alert alert--warn mt-5">
                <x-icon name="info" />
                <div>مفيش دفع إلكتروني على المنصة. الاشتراك بيتم بطلب من الموقع وتأكيد من المستر، عشان تحافظ على بياناتك.</div>
            </div>
        </div>
    </section>
@endsection
