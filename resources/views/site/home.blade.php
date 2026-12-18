@extends('layouts.app')

@section('title', ($siteSettings['brand_full'] ?? 'منصة القبطان') . ' — ' . ($siteSettings['teacher_name'] ?? ''))

@section('content')

    {{-- ===================== HERO ===================== --}}
    <section class="hero">
        <div class="wrap hero__grid">
            <div>
                <span class="eyebrow"><x-icon name="shield" style="width:14px;height:14px" /> المنصة التعليمية الرسمية</span>
                <h1>{{ $siteSettings['tagline'] ?? 'التاريخ والجغرافيا في جيبك' }}<br>
                    <span class="accent">مع {{ $siteSettings['brand'] ?? 'القبطان' }}</span>
                </h1>
                <p class="hero__sub">{{ $siteSettings['hero_subtitle'] ?? '' }}</p>

                <div class="hero__cta">
                    <a class="btn btn--primary" href="#stages">ابدأ رحلتك الآن <x-icon name="arrow-left" style="width:17px;height:17px" /></a>
                    <a class="btn btn--wa" href="{{ \App\Support\Site::whatsapp('السلام عليكم يا مستر، عايز أعرف تفاصيل الحجز') }}" target="_blank" rel="noopener">
                        <x-icon name="whatsapp" style="width:18px;height:18px" /> تواصل واتساب
                    </a>
                </div>

                <div class="hero__badges">
                    <span class="hero__badge">{{ $siteSettings['teacher_title'] ?? '' }}</span>
                    <span class="hero__badge">{{ $siteSettings['teacher_place'] ?? '' }}</span>
                    <span class="hero__badge">9 صفوف دراسية</span>
                    <span class="hero__badge">{{ $videos->count() }} فيديو شرح</span>
                </div>
            </div>

            <div class="hero__photo-wrap">
                <span class="hero__ring" aria-hidden="true"></span>
                <span class="hero__halo" aria-hidden="true"></span>
                <img class="hero__photo" src="{{ asset('img/people/teacher.webp') }}"
                     alt="{{ $siteSettings['teacher_name'] ?? 'المستر' }}" width="448" height="820" fetchpriority="high">
            </div>
        </div>
    </section>

    {{-- ===================== STATS ===================== --}}
    @if (count(\App\Support\Site::stats()))
        <section class="section--tight">
            <div class="wrap">
                <div class="stats">
                    @foreach (\App\Support\Site::stats() as $i => $stat)
                        <div class="stat">
                            <div class="stat__value">
                                <span data-count="{{ preg_replace('/\D+/', '', $stat['value']) }}"
                                      data-suffix="{{ preg_replace('/\d+/', '', $stat['value']) }}">{{ $stat['value'] }}</span>
                            </div>
                            <div class="stat__label">{{ $stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===================== ABOUT / WHY ===================== --}}
    <section class="section" id="about">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">عن المستر</span>
                <h2>{{ $siteSettings['about_title'] ?? '' }}</h2>
                <p>{{ $siteSettings['about_body'] ?? '' }}</p>
            </div>

            <div class="grid grid--3">
                @foreach (\App\Support\Site::features() as $feature)
                    <article class="card card--hover">
                        <div class="icon-box"><x-icon :name="$feature['icon']" /></div>
                        <h3>{{ $feature['title'] }}</h3>
                        <p class="mb-0" style="font-size:.87rem">{{ $feature['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== STAGES ===================== --}}
    <section class="section" id="stages">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">المسارات التعليمية</span>
                <h2>اختر صفك وابدأ من مكانك</h2>
                <p>كل صف له صفحته: الدروس، بنك الأسئلة، نماذج الإجابة، والباكدجات المتاحة.</p>
            </div>

            @foreach ($navStages as $stage)
                <div class="stage-block">
                    <h3 class="stage-block__title">{{ $stage->name }}</h3>
                    <div class="grid grade-grid">
                        @foreach ($stage->grades as $grade)
                            <a class="grade-card" href="{{ route('grade.show', $grade->slug) }}">
                                <span>
                                    <span class="grade-card__name">{{ $grade->name }}</span>
                                    <span class="grade-card__meta" style="display:block">{{ $grade->units_count }} وحدات · {{ $grade->lessons_count }} دروس</span>
                                </span>
                                <x-icon name="arrow" class="grade-card__arrow" style="width:18px;height:18px" />
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ===================== VIDEOS ===================== --}}
    <section class="section" id="videos">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">فيديوهات الشرح</span>
                <h2>آخر الشروحات على القناة</h2>
                <p>فيديوهات حقيقية من قناة {{ $siteSettings['teacher_name'] ?? '' }} على يوتيوب.</p>
            </div>

            <div class="grid grid--3">
                @foreach ($videos->take(3) as $video)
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

            <div class="center mt-4">
                <a class="btn btn--ghost" href="{{ route('videos') }}">كل الفيديوهات <x-icon name="arrow-left" style="width:16px;height:16px" /></a>
                <a class="btn btn--gold" href="{{ $siteSettings['youtube'] ?? '#' }}" target="_blank" rel="noopener">
                    <x-icon name="youtube" style="width:18px;height:18px" /> اشترك في القناة
                </a>
            </div>
        </div>
    </section>

    {{-- ===================== PACKAGES ===================== --}}
    <section class="section" id="packages">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">عضوية نخبة القبطان</span>
                <h2>الباكدجات المتاحة</h2>
                <p>انضم للمحتوى الحصري واضمن الدرجة النهائية مع المتابعة الخاصة.</p>
            </div>

            <div class="grid grid--2">
                @foreach ($packages as $package)
                    <div class="pack {{ $package->is_popular ? 'pack--popular' : '' }}">
                        @if ($package->badge)
                            <span class="pack__badge">{{ $package->badge }}</span>
                        @endif
                        <h3>{{ $package->title }}</h3>
                        <div class="pack__price">
                            <span class="pack__amount">{{ number_format($package->price) }}</span>
                            <span class="pack__cur">{{ $package->currency }}</span>
                        </div>
                        <ul class="pack__features">
                            @foreach ($package->featureList() as $feature)
                                <li><x-icon name="check" /> <span>{{ $feature }}</span></li>
                            @endforeach
                        </ul>
                        <a class="btn {{ $package->is_popular ? 'btn--gold' : 'btn--primary' }}"
                           href="{{ $package->cta_url ?: \App\Support\Site::whatsapp('عايز أشترك في '.$package->title) }}"
                           target="_blank" rel="noopener">
                            اشترك الآن في الرحلة
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== SCHEDULE ===================== --}}
    <section class="section" id="schedule">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">المواعيد</span>
                <h2>مواعيد المجموعات</h2>
                <p>جدول المجموعات المتاح للحجز في المقر.</p>
            </div>

            @if ($schedule->isEmpty())
                <div class="empty">
                    <strong>المواعيد هتتحدّث قريب</strong>
                    المستر لسه مضافش مواعيد المجموعات على المنصة. ابعتلنا على الواتساب ونقولك أقرب ميعاد متاح لصفك.
                    <div class="mt-3">
                        <a class="btn btn--wa btn--sm" href="{{ \App\Support\Site::whatsapp('عايز أعرف مواعيد مجموعات '.($siteSettings['teacher_name'] ?? '')) }}" target="_blank" rel="noopener">
                            <x-icon name="whatsapp" style="width:16px;height:16px" /> اسأل عن المواعيد
                        </a>
                    </div>
                </div>
            @else
                <div class="grid grid--2">
                    @foreach ($schedule as $slot)
                        <div class="slot">
                            <span class="slot__title">{{ $slot->title }}</span>
                            @if ($slot->grade_label)<span class="slot__chip">{{ $slot->grade_label }}</span>@endif
                            <span class="slot__meta">
                                @if ($slot->day)<span><x-icon name="calendar" style="width:13px;height:13px;display:inline-block;vertical-align:-2px" /> {{ $slot->day }}</span>@endif
                                @if ($slot->time)<span><x-icon name="clock" style="width:13px;height:13px;display:inline-block;vertical-align:-2px" /> {{ $slot->time }}</span>@endif
                                @if ($slot->place)<span><x-icon name="pin" style="width:13px;height:13px;display:inline-block;vertical-align:-2px" /> {{ $slot->place }}</span>@endif
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ===================== HONOR ===================== --}}
    @if ($honor->isNotEmpty())
        <section class="section" id="honor">
            <div class="wrap">
                <div class="section-head">
                    <span class="eyebrow">لوحة الشرف</span>
                    <h2>قادة المستقبل</h2>
                    <p>أوائل الطلبة في الاختبارات.</p>
                </div>
                <div class="honor">
                    @foreach ($honor as $student)
                        <div class="honor-card {{ $loop->first ? 'honor-card--first' : '' }}">
                            <div class="avatar-initials">{{ $student->initials() }}</div>
                            <div>
                                <div class="honor-card__name">{{ $student->name }}</div>
                                <div class="honor-card__meta">{{ $student->score }}{{ $student->grade_label ? ' · '.$student->grade_label : '' }}</div>
                            </div>
                            @if ($student->rank)
                                <span class="honor-card__rank">{{ $student->rank }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===================== TESTIMONIALS ===================== --}}
    <section class="section" id="testimonials">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">آراء الطلبة</span>
                <h2>انطباعك يهمنا</h2>
                <p>اكتب انطباعك عن المنصة، وبعد مراجعته هيظهر هنا لباقي الطلبة.</p>
            </div>

            @if ($testimonials->isNotEmpty())
                <div class="grid grid--3 mb-3">
                    @foreach ($testimonials as $testimonial)
                        <article class="card quote">
                            <p class="quote__body">{{ $testimonial->body }}</p>
                            <div class="quote__who">
                                <div class="avatar-initials" style="width:40px;height:40px;font-size:.85rem">{{ mb_substr($testimonial->name, 0, 1) }}</div>
                                <div>
                                    <div class="quote__name">{{ $testimonial->name }}</div>
                                    <div class="quote__grade">{{ $testimonial->grade_label }}</div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            <div class="card" style="max-width:620px;margin-inline:auto">
                <h3>اكتب انطباعك</h3>
                <form method="POST" action="{{ route('testimonials.store') }}">
                    @csrf
                    <div class="row row--2">
                        <div class="field">
                            <label for="t-name">اسمك بالكامل</label>
                            <input class="input" id="t-name" name="name" value="{{ old('name') }}" required maxlength="80" placeholder="اسمك بالكامل">
                            @error('name') <div class="field__error">{{ $message }}</div> @enderror
                        </div>
                        <div class="field">
                            <label for="t-grade">صفك الدراسي</label>
                            <select class="input" id="t-grade" name="grade_label" required>
                                <option value="" disabled {{ old('grade_label') ? '' : 'selected' }}>اختر الصف</option>
                                @foreach ($navStages as $stage)
                                    <optgroup label="{{ $stage->name }}">
                                        @foreach ($stage->grades as $grade)
                                            <option value="{{ $grade->name }}" @selected(old('grade_label') === $grade->name)>{{ $grade->name }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('grade_label') <div class="field__error">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="field">
                        <label for="t-body">انطباعك</label>
                        <textarea class="input" id="t-body" name="body" required maxlength="600" placeholder="اكتب انطباعك هنا يا بطل...">{{ old('body') }}</textarea>
                        @error('body') <div class="field__error">{{ $message }}</div> @enderror
                    </div>
                    <button class="btn btn--primary btn--block" type="submit">إرسال الانطباع</button>
                    <p class="field__hint center mt-2 mb-0">شكراً لثقتك في {{ $siteSettings['brand'] ?? 'القبطان' }}</p>
                </form>
            </div>
        </div>
    </section>

    {{-- ===================== BOOKING ===================== --}}
    <section class="section" id="booking">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">حجز</span>
                <h2>احجز مكانك في المجموعة</h2>
                <p>سيب بياناتك والمستر هيتواصل معاك لتأكيد الميعاد.</p>
            </div>

            <div class="grid grid--2">
                <div class="card">
                    <form method="POST" action="{{ route('booking.store') }}">
                        @csrf
                        <div class="field">
                            <label for="b-name">الاسم بالكامل</label>
                            <input class="input" id="b-name" name="name" value="{{ old('name') }}" required maxlength="80">
                            @error('name') <div class="field__error">{{ $message }}</div> @enderror
                        </div>
                        <div class="row row--2">
                            <div class="field">
                                <label for="b-phone">رقم الموبايل</label>
                                <input class="input" id="b-phone" name="phone" value="{{ old('phone') }}" required inputmode="tel"
                                       pattern="01[0-9]{9}" placeholder="01xxxxxxxxx" dir="ltr">
                                @error('phone') <div class="field__error">{{ $message }}</div> @enderror
                            </div>
                            <div class="field">
                                <label for="b-grade">الصف الدراسي</label>
                                <select class="input" id="b-grade" name="grade_label" required>
                                    <option value="" disabled {{ old('grade_label') ? '' : 'selected' }}>اختر الصف</option>
                                    @foreach ($navStages as $stage)
                                        <optgroup label="{{ $stage->name }}">
                                            @foreach ($stage->grades as $grade)
                                                <option value="{{ $grade->name }}" @selected(old('grade_label') === $grade->name)>{{ $grade->name }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                @error('grade_label') <div class="field__error">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="field">
                            <label for="b-time">الميعاد المفضل</label>
                            <input class="input" id="b-time" name="preferred_time" value="{{ old('preferred_time') }}" maxlength="80"
                                   placeholder="مثال: السبت بعد الضهر، أو أي ميعاد متاح">
                            @error('preferred_time') <div class="field__error">{{ $message }}</div> @enderror
                        </div>
                        <div class="field">
                            <label for="b-note">ملاحظات (اختياري)</label>
                            <textarea class="input" id="b-note" name="note" maxlength="500" style="min-height:80px">{{ old('note') }}</textarea>
                        </div>
                        <button class="btn btn--primary btn--block" type="submit">أرسل طلب الحجز</button>
                    </form>
                </div>

                <div class="card" id="location">
                    <h3>مقر المجموعات</h3>
                    <p style="font-size:.88rem">{{ $siteSettings['address'] ?? '' }}</p>
                    @if (!empty($siteSettings['map_embed']))
                        <div style="border-radius:14px;overflow:hidden;border:1px solid var(--line);aspect-ratio:4/3">
                            <iframe src="{{ $siteSettings['map_embed'] }}" style="width:100%;height:100%;border:0" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade" title="خريطة المقر"></iframe>
                        </div>
                    @endif
                    <div class="flex wrap gap-2 mt-3">
                        <a class="btn btn--wa btn--sm" href="{{ \App\Support\Site::whatsapp() }}" target="_blank" rel="noopener"><x-icon name="whatsapp" style="width:16px;height:16px" /> واتساب</a>
                        <a class="btn btn--ghost btn--sm" href="{{ \App\Support\Site::tel() }}"><x-icon name="phone" style="width:16px;height:16px" /> اتصل بنا</a>
                        @if (!empty($siteSettings['facebook']))
                            <a class="btn btn--ghost btn--sm" href="{{ $siteSettings['facebook'] }}" target="_blank" rel="noopener"><x-icon name="facebook" style="width:16px;height:16px" /> فيسبوك</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
