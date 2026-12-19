@extends('layouts.app')

@section('title', ($siteSettings['brand_full'] ?? 'منصة القبطان') . ' — ' . ($siteSettings['teacher_name'] ?? ''))
@section('description', $siteSettings['hero_subtitle'] ?? '')

@section('content')

    {{-- ===================== HERO ===================== --}}
    <section class="hero">
        <div class="wrap wrap--wide hero__grid">
            <div class="hero__copy">
                <span class="eyebrow"><x-icon name="shield" style="width:14px;height:14px" /> المنصة التعليمية الرسمية</span>
                <h1><span class="line-1">{{ $siteSettings['tagline'] ?? 'التاريخ والجغرافيا في جيبك' }}</span> <span class="line-2">مع {{ $siteSettings['brand'] ?? 'القبطان' }}</span></h1>
                <p class="hero__sub">{{ $siteSettings['hero_subtitle'] ?? '' }}</p>

                <div class="hero__cta">
                    <a class="btn btn--primary btn--lg" href="{{ route('courses.index') }}">
                        ابدأ رحلتك الآن <x-icon name="arrow-left" />
                    </a>
                    <a class="btn btn--ghost btn--lg" href="{{ route('packages.index') }}">
                        <x-icon name="wallet" /> شوف الباقات
                    </a>
                </div>

                <div class="hero__badges">
                    <span class="chip chip--cyan"><x-icon name="layers" /> {{ $gradesCount }} صفوف دراسية</span>
                    <span class="chip"><x-icon name="video" /> {{ $videos->count() }} فيديو شرح</span>
                    <span class="chip"><x-icon name="graduation" /> {{ $siteSettings['teacher_title'] ?? '' }}</span>
                    <span class="chip chip--gold"><x-icon name="pin" /> {{ $siteSettings['teacher_place'] ?? '' }}</span>
                </div>
            </div>

            <div class="hero__stage">
                <div class="hero__canvas" id="globe-canvas" aria-hidden="true"></div>
                <span class="hero__ring" aria-hidden="true"></span>
                <span class="hero__halo" aria-hidden="true"></span>
                <img class="hero__photo" src="{{ asset('img/people/teacher.webp') }}"
                     alt="{{ $siteSettings['teacher_name'] ?? 'المستر' }}" width="448" height="820" fetchpriority="high">

                <div class="float-card float-card--a">
                    <span class="float-card__icon"><x-icon name="play" /></span>
                    <span><strong>شرح منظم</strong> وحدة ورا وحدة</span>
                </div>
                <div class="float-card float-card--b">
                    <span class="float-card__icon float-card__icon--gold"><x-icon name="trophy" /></span>
                    <span><strong>تقدمك محفوظ</strong> كمّل من حيث وقفت</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== STATS ===================== --}}
    @php($stats = \App\Support\Site::stats())
    <section class="section--tight">
        <div class="wrap wrap--wide">
            <div class="stats">
                @foreach ($stats as $stat)
                    <div class="stat">
                        <div class="stat__value">
                            <span data-count="{{ preg_replace('/\D+/', '', $stat['value']) }}"
                                  data-suffix="{{ preg_replace('/\d+/', '', $stat['value']) }}">{{ $stat['value'] }}</span>
                        </div>
                        <div class="stat__label">{{ $stat['label'] }}</div>
                    </div>
                @endforeach
                <div class="stat">
                    <div class="stat__value"><span data-count="{{ $lessonsCount }}">{{ $lessonsCount }}</span></div>
                    <div class="stat__label">درس منظم على المنصة</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== ANNOUNCEMENTS ===================== --}}
    @if ($announcements->isNotEmpty())
        <section class="section--tight">
            <div class="wrap wrap--wide">
                <div class="grid grid--3" data-reveal-group>
                    @foreach ($announcements as $announcement)
                        <div class="announce" data-reveal>
                            <span class="announce__icon"><x-icon name="bell" /></span>
                            <div>
                                <p class="announce__title">{{ $announcement->title }}</p>
                                <p class="announce__body">{{ \Illuminate\Support\Str::limit($announcement->body, 110) }}</p>
                                <span class="announce__time">{{ $announcement->published_at?->diffForHumans() }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===================== ABOUT / WHY ===================== --}}
    <section class="section" id="about">
        <div class="wrap wrap--wide">
            <div class="section-top">
                <div class="section-head">
                    <span class="eyebrow">عن المستر</span>
                    <h2>{{ $siteSettings['about_title'] ?? 'ليه تختار منصة القبطان؟' }}</h2>
                    <p>{{ $siteSettings['about_body'] ?? '' }}</p>
                </div>
                <a class="link-arrow" href="{{ route('about') }}">اعرف أكتر عن المستر <x-icon name="arrow-left" /></a>
            </div>

            <div class="grid grid--3" data-reveal-group>
                @foreach (\App\Support\Site::features() as $feature)
                    <article class="feature" data-reveal>
                        <div class="icon-box {{ $loop->index === 1 ? 'icon-box--gold' : ($loop->index === 2 ? 'icon-box--green' : '') }}">
                            <x-icon :name="$feature['icon']" />
                        </div>
                        <h3>{{ $feature['title'] }}</h3>
                        <p>{{ $feature['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== STAGES / GRADES ===================== --}}
    <section class="section section--alt" id="stages">
        <div class="wrap wrap--wide">
            <div class="section-top">
                <div class="section-head">
                    <span class="eyebrow">المسارات التعليمية</span>
                    <h2>اختر صفك وابدأ من مكانك</h2>
                    <p>كل صف له صفحته: المواد، الوحدات، الدروس، الفيديوهات، والموارد القابلة للتحميل.</p>
                </div>
                <a class="link-arrow" href="{{ route('grades.index') }}">كل الصفوف <x-icon name="arrow-left" /></a>
            </div>

            @foreach ($navStages as $stage)
                <div class="stage-block" style="margin-bottom:var(--sp-6)">
                    <div class="unit-head" style="margin-bottom:var(--sp-4)">
                        <span class="unit-dot unit-dot--{{ $loop->index === 1 ? 'gold' : ($loop->index === 2 ? 'green' : 'blue') }}"></span>
                        <h3 style="margin:0;font-size:1rem;color:var(--text-2)">{{ $stage->name }}</h3>
                        <span class="chip">{{ $stage->grades->count() }} صفوف</span>
                    </div>
                    <div class="grid grid--3" data-reveal-group>
                        @foreach ($stage->grades as $grade)
                            <a class="grade-card" href="{{ route('grade.show', $grade->slug) }}" data-reveal>
                                <img class="grade-card__img" src="{{ $grade->coverUrl() }}" alt="{{ $grade->name }}" loading="lazy" width="480" height="320">
                                <span class="grade-card__arrow"><x-icon name="arrow-left" style="width:15px;height:15px" /></span>
                                <div class="grade-card__body">
                                    <span class="chip chip--cyan" style="align-self:flex-start">{{ $grade->units_count }} وحدات</span>
                                    <h3 class="grade-card__name">{{ $grade->name }}</h3>
                                    <div class="grade-card__meta">
                                        <span>{{ $grade->lessons_count }} درس</span>
                                        <span class="divider-dot"></span>
                                        <span>الترم الأول</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ===================== SUBJECTS ===================== --}}
    <section class="section">
        <div class="wrap wrap--wide">
            <div class="section-top">
                <div class="section-head">
                    <span class="eyebrow">المواد والمناهج</span>
                    <h2>منهج مرتب من أول درس لآخر سؤال</h2>
                    <p>كل مادة مقسّمة وحدات، وكل وحدة دروس، وكل درس له شرح وموارده واختباره.</p>
                </div>
                <a class="link-arrow" href="{{ route('courses.index') }}">كل المواد <x-icon name="arrow-left" /></a>
            </div>

            <div class="grid grid--3" data-reveal-group>
                @foreach ($subjects->take(3) as $subject)
                    <a class="subject-card subject-card--{{ $subject->color }}" href="{{ route('subjects.show', $subject) }}" data-reveal>
                        <div class="subject-card__top">
                            <div class="icon-box {{ $subject->color === 'gold' ? 'icon-box--gold' : ($subject->color === 'green' ? 'icon-box--green' : '') }}" style="margin:0">
                                <x-icon :name="$subject->icon" />
                            </div>
                            <span class="chip">{{ $subject->grade->name }}</span>
                        </div>
                        <div>
                            <h3 class="subject-card__title">{{ $subject->name }}</h3>
                            <span class="subject-card__grade">{{ $subject->grade->stage->name ?? '' }}</span>
                        </div>
                        <p class="subject-card__desc">{{ $subject->description }}</p>
                        <div class="subject-card__foot">
                            <div class="subject-card__meta">
                                <span><x-icon name="layers" /> {{ $subject->units()->count() }} وحدات</span>
                                <span><x-icon name="video" /> {{ $subject->lessonsCount() }} درس</span>
                            </div>
                            <x-icon name="arrow-left" style="width:16px;height:16px;color:var(--primary)" />
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== HOW IT WORKS ===================== --}}
    <section class="section section--alt">
        <div class="wrap wrap--wide">
            <div class="section-head section-head--center">
                <span class="eyebrow">إزاي المنصة بتشتغل</span>
                <h2>أربع خطوات من التسجيل للدرجة النهائية</h2>
            </div>
            <div class="steps" data-reveal-group>
                @foreach ([
                    ['user', 'سجّل حسابك', 'باسمك ورقم موبايلك وصفك الدراسي في أقل من دقيقة.'],
                    ['book', 'اختار صفك ومادتك', 'المنهج مقسّم وحدات ودروس بالترتيب، من غير ما تدور.'],
                    ['play', 'اتفرج وذاكر', 'شرح بالفيديو وملخصات وبنك أسئلة، وتقدمك بيتحفظ أول بأول.'],
                    ['trophy', 'اختبر نفسك', 'واجبات واختبارات إلكترونية ونتايج بتظهرلك على لوحتك.'],
                ] as $i => $step)
                    <div class="step" data-reveal>
                        <div class="step__n">0{{ $i + 1 }}</div>
                        <h3>{{ $step[1] }}</h3>
                        <p>{{ $step[2] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== VIDEOS ===================== --}}
    <section class="section" id="videos">
        <div class="wrap wrap--wide">
            <div class="section-top">
                <div class="section-head">
                    <span class="eyebrow">مكتبة الفيديو</span>
                    <h2>آخر الشروحات على القناة</h2>
                    <p>فيديوهات حقيقية من قناة {{ $siteSettings['teacher_name'] ?? '' }} على يوتيوب.</p>
                </div>
                <a class="link-arrow" href="{{ route('videos') }}">كل الفيديوهات <x-icon name="arrow-left" /></a>
            </div>

            <div class="grid grid--3" data-reveal-group>
                @foreach ($videos->take(3) as $video)
                    <article class="video-card" data-reveal>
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

            <div class="center mt-5">
                <a class="btn btn--gold" href="{{ $siteSettings['youtube'] ?? '#' }}" target="_blank" rel="noopener">
                    <x-icon name="youtube" /> اشترك في القناة
                </a>
            </div>
        </div>
    </section>

    {{-- ===================== PACKAGES ===================== --}}
    <section class="section section--alt" id="packages">
        <div class="wrap wrap--wide">
            <div class="section-head section-head--center">
                <span class="eyebrow eyebrow--gold">عضوية نخبة القبطان</span>
                <h2>الباقات المتاحة</h2>
                <p>الاشتراك بيتم بطلب من المنصة والمستر بيكلمك لتأكيد الدفع والتفعيل — مفيش دفع أونلاين على الموقع.</p>
            </div>

            <div class="grid grid--2" data-reveal-group style="max-width:860px;margin-inline:auto">
                @foreach ($packages as $package)
                    <div class="package-card {{ $package->is_popular ? 'package-card--popular' : '' }}" data-reveal>
                        @if ($package->badge)
                            <span class="package-card__flag">{{ $package->badge }}</span>
                        @endif
                        <h3>{{ $package->title }}</h3>
                        @if ($package->description)
                            <p class="small" style="margin:0">{{ $package->description }}</p>
                        @endif
                        <div class="package-card__price">
                            <span class="package-card__amount">{{ number_format($package->price) }}</span>
                            <span class="package-card__cur">{{ $package->currency }}</span>
                        </div>
                        <ul class="package-card__feats">
                            @foreach ($package->featureList() as $feature)
                                <li><x-icon name="check-circle" /> <span>{{ $feature }}</span></li>
                            @endforeach
                        </ul>
                        <a class="btn {{ $package->is_popular ? 'btn--gold' : 'btn--ghost' }}" href="{{ route('packages.show', $package) }}">
                            تفاصيل الباقة والاشتراك
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== HONOR ===================== --}}
    @if ($honor->isNotEmpty())
        <section class="section">
            <div class="wrap wrap--wide">
                <div class="section-top">
                    <div class="section-head">
                        <span class="eyebrow eyebrow--gold">لوحة الشرف</span>
                        <h2>قادة المستقبل</h2>
                        <p>أوائل الطلبة في الاختبارات.</p>
                    </div>
                </div>
                <div class="grid grid--3" data-reveal-group>
                    @foreach ($honor as $student)
                        <div class="honor-card {{ $loop->first ? 'honor-card--first' : '' }}" data-reveal>
                            <div class="avatar">{{ $student->initials() }}</div>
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
    <section class="section section--alt">
        <div class="wrap wrap--wide">
            <div class="section-head section-head--center">
                <span class="eyebrow">آراء الطلبة</span>
                <h2>كلام الطلبة عن القبطان</h2>
                @if ($reviewsCount > 0)
                    <p>تقييمات المواد على المنصة: {{ number_format($reviewsAvg, 1) }} من 5 ({{ $reviewsCount }} تقييم)</p>
                @endif
            </div>

            @if ($testimonials->isNotEmpty())
                <div class="grid grid--3 mb-4" data-reveal-group>
                    @foreach ($testimonials as $testimonial)
                        <article class="quote" data-reveal>
                            <p class="quote__body">{{ $testimonial->body }}</p>
                            <div class="quote__who">
                                <div class="avatar">{{ mb_substr($testimonial->name, 0, 1) }}</div>
                                <div>
                                    <div class="quote__name">{{ $testimonial->name }}</div>
                                    <div class="quote__grade">{{ $testimonial->grade_label }}</div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty" style="max-width:640px;margin-inline:auto">
                    <div class="empty__icon"><x-icon name="chat" /></div>
                    <strong>لسه مفيش آراء منشورة</strong>
                    أول ما طالب يكتب انطباعه ويوافق المستر عليه، هيظهر هنا.
                </div>
            @endif

            <div class="card" style="max-width:640px;margin-inline:auto">
                <h3>اكتب انطباعك</h3>
                <p class="small">انطباعك هيظهر بعد مراجعة المستر.</p>
                <form method="POST" action="{{ route('testimonials.store') }}" data-loading>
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
                </form>
            </div>
        </div>
    </section>

    {{-- ===================== FAQ TEASER + CTA ===================== --}}
    <section class="section">
        <div class="wrap wrap--wide">
            <div class="grid grid--2" style="align-items:start">
                <div>
                    <span class="eyebrow">أسئلة شائعة</span>
                    <h2>أسئلة بتتكرر كتير</h2>
                    <p>لو سؤالك مش هنا، ابعتلنا على الواتساب وهنرد عليك.</p>
                    <a class="btn btn--ghost" href="{{ route('faq') }}">كل الأسئلة الشائعة <x-icon name="arrow-left" /></a>
                </div>
                <div>
                    @foreach ([
                        ['الاشتراك بيدفع أونلاين؟', 'لأ. الاشتراك بيتم بطلب من المنصة، والمستر بيكلمك لتأكيد الدفع والتفعيل. مفيش أي دفع إلكتروني على الموقع.'],
                        ['المنهج كامل على المنصة؟', 'المنصة فيها وحدات ودروس كل صف بالترتيب. الفيديوهات والملخصات بتتضاف من المستر لكل درس.'],
                        ['بتفرق معايا إزاي عن اليوتيوب؟', 'هنا المنهج مرتب ومرقّم، وتقدمك محفوظ، وعندك واجبات واختبارات ونتايج في مكان واحد.'],
                    ] as $faq)
                        <details class="faq-item">
                            <summary>{{ $faq[0] }}</summary>
                            <div class="faq-item__body">{{ $faq[1] }}</div>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="section--tight">
        <div class="wrap wrap--wide">
            <div class="cta-band">
                <span class="eyebrow">جاهز تبدأ؟</span>
                <h2>سجّل دلوقتي وابدأ أول درس في دقايق</h2>
                <p>التسجيل مجاني، وبيفتحلك دروس صفك وتقدمك وواجباتك ونتايجك في مكان واحد.</p>
                <div class="cta-band__actions">
                    <a class="btn btn--primary btn--lg" href="{{ route('register') }}">اعمل حساب مجاني <x-icon name="arrow-left" /></a>
                    <a class="btn btn--wa btn--lg" href="{{ \App\Support\Site::whatsapp('السلام عليكم يا مستر، عايز أعرف تفاصيل الاشتراك') }}" target="_blank" rel="noopener">
                        <x-icon name="whatsapp" /> كلّم المستر
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection
