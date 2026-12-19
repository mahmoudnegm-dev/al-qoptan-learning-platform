@extends('layouts.dashboard')
@section('title', 'حسابي')
@section('heading', 'حسابي')

@section('content')
    <div class="grid grid--2" style="align-items:start">
        <div class="panel">
            <div class="panel__head"><h2>بياناتك</h2></div>
            <div class="panel__body">
                <div class="flex items-center gap-3 mb-4">
                    <span class="avatar avatar--lg">{{ $user->initials() }}</span>
                    <div>
                        <div style="font-weight:700">{{ $user->name }}</div>
                        <div class="small muted">{{ $user->grade_label }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('student.profile.update') }}" data-loading>
                    @csrf @method('PUT')
                    <div class="field">
                        <label for="name">الاسم بالكامل</label>
                        <input class="input" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="field__error">{{ $message }}</div> @enderror
                    </div>
                    <div class="row row--2">
                        <div class="field">
                            <label for="phone">رقم الموبايل</label>
                            <input class="input" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required dir="ltr" inputmode="tel">
                            @error('phone') <div class="field__error">{{ $message }}</div> @enderror
                        </div>
                        <div class="field">
                            <label for="grade_slug">الصف الدراسي</label>
                            <select class="input" id="grade_slug" name="grade_slug" required>
                                @foreach ($grades as $grade)
                                    <option value="{{ $grade->slug }}" @selected(old('grade_slug', $user->grade_slug) === $grade->slug)>{{ $grade->name }}</option>
                                @endforeach
                            </select>
                            @error('grade_slug') <div class="field__error">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="field">
                        <label for="email">الإيميل (اختياري)</label>
                        <input class="input" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" dir="ltr">
                        @error('email') <div class="field__error">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label for="bio">نبذة عنك (اختياري)</label>
                        <textarea class="input" id="bio" name="bio" maxlength="300" placeholder="مثال: طالب في الثالث الإعدادي وبحب الجغرافيا">{{ old('bio', $user->bio) }}</textarea>
                    </div>
                    <button class="btn btn--primary btn--block" type="submit">حفظ البيانات</button>
                </form>
            </div>
        </div>

        <div style="display:grid;gap:var(--sp-4)">
            <div class="panel">
                <div class="panel__head"><h2>تغيير الباسورد</h2></div>
                <div class="panel__body">
                    <form method="POST" action="{{ route('student.profile.password') }}" data-loading>
                        @csrf @method('PUT')
                        <div class="field">
                            <label for="current_password">الباسورد الحالي</label>
                            <input class="input" id="current_password" name="current_password" type="password" required>
                            @error('current_password') <div class="field__error">{{ $message }}</div> @enderror
                        </div>
                        <div class="field">
                            <label for="new_password">الباسورد الجديد</label>
                            <input class="input" id="new_password" name="password" type="password" required minlength="6">
                            @error('password') <div class="field__error">{{ $message }}</div> @enderror
                        </div>
                        <div class="field">
                            <label for="password_confirmation">تأكيد الباسورد</label>
                            <input class="input" id="password_confirmation" name="password_confirmation" type="password" required>
                        </div>
                        <button class="btn btn--ghost btn--block" type="submit">تغيير الباسورد</button>
                    </form>
                </div>
            </div>

            <div class="panel">
                <div class="panel__head"><h2>الحساب</h2></div>
                <div class="panel__body">
                    <div class="flex between items-center mb-3">
                        <span class="small muted">عضو منذ</span>
                        <span class="small">{{ $user->created_at->format('Y-m-d') }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn--danger btn--block" type="submit"><x-icon name="logout" /> تسجيل الخروج</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
