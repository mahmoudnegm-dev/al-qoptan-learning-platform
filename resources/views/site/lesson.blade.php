@extends('layouts.app')

@section('title', $lesson->title . ' — ' . ($lesson->unit->grade->name ?? ''))
@section('description', $lesson->description)

@section('content')
    @php($user = auth()->user())
    <section class="page-hero" style="padding-bottom:var(--sp-4)">
        <div class="wrap wrap--wide">
            <nav class="breadcrumb">
                <a href="{{ route('home') }}">الرئيسية</a><span class="sep">/</span>
                <a href="{{ route('grade.show', $lesson->unit->grade) }}">{{ $lesson->unit->grade->name }}</a><span class="sep">/</span>
                @if ($lesson->unit->subject)
                    <a href="{{ route('subjects.show', $lesson->unit->subject) }}">{{ $lesson->unit->subject->name }}</a><span class="sep">/</span>
                @endif
                <span aria-current="page">{{ $lesson->title }}</span>
            </nav>
            <div class="flex between items-start wrap-flex gap-3">
                <div>
                    <span class="eyebrow">{{ $lesson->unit->name }}</span>
                    <h1 style="font-size:clamp(1.5rem,3vw,2.1rem)">{{ $lesson->title }}</h1>
                    <div class="flex wrap-flex gap-2">
                        <span class="chip"><x-icon name="graduation" /> {{ $lesson->unit->grade->name }}</span>
                        <span class="chip"><x-icon name="layers" /> الدرس {{ $siblings['index'] ?? '—' }} من {{ $siblings['total'] ?? '—' }}</span>
                        @if ($lesson->duration_minutes)<span class="chip"><x-icon name="clock" /> {{ $lesson->duration_minutes }} دقيقة</span>@endif
                        @if ($done)<span class="chip chip--green"><x-icon name="check-circle" /> مكتمل</span>@endif
                    </div>
                </div>
                @auth
                    <form method="POST" action="{{ route('student.lesson.toggle', $lesson) }}" data-loading>
                        @csrf
                        <button class="btn {{ $done ? 'btn--ghost' : 'btn--primary' }}" type="submit">
                            <x-icon name="{{ $done ? 'refresh' : 'check' }}" />
                            {{ $done ? 'إلغاء الإتمام' : 'علّمه كمكتمل' }}
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </section>

    <section class="section--tight">
        <div class="wrap wrap--wide">
            <div class="lesson-layout">
                <div style="display:grid;gap:var(--sp-4)">
                    {{-- player --}}
                    @if (!$canAccess)
                        <div class="player player--empty">
                            <div class="player__locked">
                                <div>
                                    <x-icon name="lock" />
                                    <h3 class="mt-3">الدرس ده للمشتركين</h3>
                                    <p class="small" style="max-width:44ch;margin-inline:auto">فعّل باقتك عشان تفتح كل دروس صفك، أو كلم المستر على الواتساب.</p>
                                    <div class="flex gap-2 wrap-flex" style="justify-content:center">
                                        <a class="btn btn--gold btn--sm" href="{{ route('packages.index') }}">شوف الباقات</a>
                                        <a class="btn btn--wa btn--sm" href="{{ \App\Support\Site::whatsapp('عايز أفعّل باقتي') }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> واتساب</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif ($lesson->hasVideo())
                        <div class="player" id="lesson-player"
                             data-lesson-id="{{ $lesson->id }}"
                             data-youtube="{{ $lesson->youtubeId() }}"
                             data-start="{{ (int) $resumePosition }}">
                            <div id="yt-player" style="width:100%;height:100%"></div>
                        </div>
                    @else
                        <div class="player player--empty">
                            <div class="player__locked">
                                <div>
                                    <x-icon name="video" />
                                    <h3 class="mt-3">فيديو الدرس لسه متضافش</h3>
                                    <p class="small" style="max-width:46ch;margin-inline:auto">المستر بيرفع شرح كل درس على حدة. لحد ما ينزل، تقدر تقرا وصف الدرس وموارده، وتعلّمه كمكتمل لما تخلص.</p>
                                    <div class="flex gap-2 wrap-flex" style="justify-content:center">
                                        <a class="btn btn--ghost btn--sm" href="{{ route('videos') }}">مكتبة الفيديو</a>
                                        @auth
                                            <form method="POST" action="{{ route('student.lesson.toggle', $lesson) }}">
                                                @csrf
                                                <button class="btn btn--primary btn--sm" type="submit">علّمه كمكتمل</button>
                                            </form>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- description --}}
                    <div class="card">
                        <h2 style="font-size:1.1rem">عن الدرس</h2>
                        <p>{{ $lesson->description ?: 'وصف الدرس هيتضاف قريب من المستر.' }}</p>

                        @if ($lesson->objectives)
                            <h3 style="font-size:.95rem;margin-top:var(--sp-4)">هتتعلم إيه؟</h3>
                            <ul style="display:grid;gap:8px">
                                @foreach (preg_split('/\r\n|\r|\n/', $lesson->objectives) as $line)
                                    @continue(trim($line) === '')
                                    <li class="flex gap-2 items-start small"><x-icon name="check-circle" style="width:16px;height:16px;color:var(--green);flex:none;margin-top:4px" /> <span>{{ trim($line) }}</span></li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    {{-- resources --}}
                    @if ($lesson->resources->isNotEmpty() || $lesson->bank_url || $lesson->answer_url)
                        <div class="card">
                            <h2 style="font-size:1.1rem">موارد الدرس</h2>
                            <div class="grid grid--2" style="gap:10px">
                                @if ($lesson->bank_url)
                                    <a class="resource" href="{{ $lesson->bank_url }}" target="_blank" rel="noopener"><x-icon name="clipboard" /><span>بنك الأسئلة</span></a>
                                @endif
                                @if ($lesson->answer_url)
                                    <a class="resource" href="{{ $lesson->answer_url }}" target="_blank" rel="noopener"><x-icon name="download" /><span>نموذج الإجابة</span></a>
                                @endif
                                @foreach ($lesson->resources as $resource)
                                    <a class="resource" href="{{ $resource->url }}" target="_blank" rel="noopener">
                                        <x-icon name="{{ $resource->type === 'pdf' ? 'file' : ($resource->type === 'video' ? 'video' : 'download') }}" />
                                        <span>{{ $resource->title }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- quizzes / assignments --}}
                    @if ($quizzes->isNotEmpty() || $assignments->isNotEmpty())
                        <div class="card">
                            <h2 style="font-size:1.1rem">اختبر نفسك</h2>
                            <div class="grid grid--2" style="gap:10px">
                                @foreach ($quizzes as $quiz)
                                    <a class="resource" href="{{ route('student.quizzes.show', $quiz) }}">
                                        <x-icon name="target" /><span>{{ $quiz->title }} · {{ $quiz->questions()->count() }} أسئلة</span>
                                    </a>
                                @endforeach
                                @foreach ($assignments as $assignment)
                                    <a class="resource" href="{{ route('student.assignments.show', $assignment) }}">
                                        <x-icon name="clipboard" /><span>{{ $assignment->title }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- prev / next --}}
                    <div class="lesson-nav">
                        @if ($siblings['prev'])
                            <a class="btn btn--ghost" href="{{ route('lessons.show', $siblings['prev']) }}"><x-icon name="chevron-right" /> الدرس السابق</a>
                        @else
                            <span></span>
                        @endif
                        @if ($siblings['next'])
                            <a class="btn btn--primary" href="{{ route('lessons.show', $siblings['next']) }}">الدرس التالي <x-icon name="chevron-left" /></a>
                        @endif
                    </div>
                </div>

                {{-- sidebar --}}
                <aside class="lesson-layout__side" style="display:grid;gap:var(--sp-4)">
                    @if ($progress)
                        <div class="card">
                            <div class="flex between items-center mb-2">
                                <span class="small muted">تقدمك في {{ $lesson->unit->grade->name }}</span>
                                <strong>{{ $progress['percent'] }}%</strong>
                            </div>
                            <div class="progress"><div class="progress__bar" data-progress="{{ $progress['percent'] }}"></div></div>
                            <p class="tiny muted mt-2 mb-0">{{ $progress['done'] }} من {{ $progress['total'] }} درس مكتمل</p>
                        </div>
                    @endif

                    <div class="panel">
                        <div class="panel__head">
                            <h3>{{ $lesson->unit->name }}</h3>
                        </div>
                        <div class="panel__body" style="display:grid;gap:6px;max-height:460px;overflow:auto">
                            @foreach ($lesson->unit->lessons as $item)
                                <a class="lesson-row {{ $item->id === $lesson->id ? 'is-done' : '' }}" href="{{ route('lessons.show', $item) }}" style="padding:9px 11px">
                                    <span class="lesson-row__index" style="width:28px;height:28px;font-size:.72rem">{{ $item->position }}</span>
                                    <div><p class="lesson-row__title" style="font-size:.84rem">{{ $item->title }}</p></div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="card">
                        <h3 style="font-size:.95rem">محتاج مساعدة؟</h3>
                        <p class="small">ابعت للمستر على الواتساب لو حاجة مش واضحة في الدرس.</p>
                        <a class="btn btn--wa btn--block btn--sm" href="{{ \App\Support\Site::whatsapp('سؤال في درس: '.$lesson->title) }}" target="_blank" rel="noopener">
                            <x-icon name="whatsapp" /> اسأل المستر
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
