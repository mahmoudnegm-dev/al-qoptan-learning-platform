<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Site;
use App\Http\Controllers\Student;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site
|--------------------------------------------------------------------------
*/
Route::get('/', [Site\HomeController::class, 'home'])->name('home');
Route::get('/videos', [Site\HomeController::class, 'videos'])->name('videos');
Route::get('/grades/{grade}', [Site\GradeController::class, 'show'])->name('grade.show');
Route::post('/booking', [Site\BookingController::class, 'store'])->name('booking.store')->middleware('throttle:12,1');
Route::post('/testimonials', [Site\TestimonialController::class, 'store'])->name('testimonials.store')->middleware('throttle:12,1');

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store')->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store')->middleware('throttle:10,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Student area
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [Student\DashboardController::class, 'index'])->name('student.dashboard');
    Route::post('/lessons/{lesson}/toggle', [Student\DashboardController::class, 'toggleLesson'])->name('student.lesson.toggle');
});

/*
|--------------------------------------------------------------------------
| Admin dashboard (the teacher's content panel, no code needed)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Grades & units
    Route::get('/grades', [Admin\GradeController::class, 'index'])->name('grades.index');
    Route::get('/grades/{grade}/edit', [Admin\GradeController::class, 'edit'])->name('grades.edit');
    Route::put('/grades/{grade}', [Admin\GradeController::class, 'update'])->name('grades.update');
    Route::post('/grades/{grade}/units', [Admin\GradeController::class, 'storeUnit'])->name('grades.units.store');
    Route::put('/units/{unit}', [Admin\GradeController::class, 'updateUnit'])->name('units.update');
    Route::delete('/units/{unit}', [Admin\GradeController::class, 'destroyUnit'])->name('units.destroy');

    // Lessons
    Route::get('/lessons', [Admin\LessonController::class, 'index'])->name('lessons.index');
    Route::post('/lessons', [Admin\LessonController::class, 'store'])->name('lessons.store');
    Route::put('/lessons/{lesson}', [Admin\LessonController::class, 'update'])->name('lessons.update');
    Route::delete('/lessons/{lesson}', [Admin\LessonController::class, 'destroy'])->name('lessons.destroy');

    // Simple content types share one CRUD screen.
    foreach ([
        'videos' => Admin\VideoController::class,
        'packages' => Admin\PackageController::class,
        'honor' => Admin\HonorController::class,
        'schedule' => Admin\ScheduleController::class,
    ] as $segment => $controller) {
        Route::get("/{$segment}", [$controller, 'index'])->name("{$segment}.index");
        Route::post("/{$segment}", [$controller, 'store'])->name("{$segment}.store");
        Route::put("/{$segment}/{id}", [$controller, 'update'])->name("{$segment}.update");
        Route::delete("/{$segment}/{id}", [$controller, 'destroy'])->name("{$segment}.destroy");
    }

    // Testimonials moderation
    Route::get('/testimonials', [Admin\TestimonialController::class, 'index'])->name('testimonials.index');
    Route::put('/testimonials/{testimonial}/toggle', [Admin\TestimonialController::class, 'toggle'])->name('testimonials.toggle');
    Route::delete('/testimonials/{testimonial}', [Admin\TestimonialController::class, 'destroy'])->name('testimonials.destroy');

    // Bookings
    Route::get('/bookings', [Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::put('/bookings/{booking}', [Admin\BookingController::class, 'update'])->name('bookings.update');
    Route::delete('/bookings/{booking}', [Admin\BookingController::class, 'destroy'])->name('bookings.destroy');

    // Site settings
    Route::get('/settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');
});
