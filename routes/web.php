<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Site;
use App\Http\Controllers\Student;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site
|--------------------------------------------------------------------------
*/
Route::get('/', [Site\HomeController::class, 'home'])->name('home');
Route::get('/about', [Site\HomeController::class, 'about'])->name('about');
Route::get('/faq', [Site\HomeController::class, 'faq'])->name('faq');
Route::get('/contact', [Site\HomeController::class, 'contact'])->name('contact');

Route::get('/grades', [Site\GradeController::class, 'index'])->name('grades.index');
Route::get('/grades/{grade}', [Site\GradeController::class, 'show'])->name('grade.show');

Route::get('/courses', [Site\CourseController::class, 'index'])->name('courses.index');
Route::get('/subjects/{subject}', [Site\CourseController::class, 'show'])->name('subjects.show');

Route::get('/lessons/{lesson}', [Site\LessonController::class, 'show'])->name('lessons.show');
Route::get('/videos', [Site\VideoController::class, 'index'])->name('videos');

Route::get('/packages', [Site\PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{package}', [Site\PackageController::class, 'show'])->name('packages.show');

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

    Route::get('/forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'store'])->name('password.email')->middleware('throttle:6,1');
    Route::get('/forgot-password/sent', [PasswordResetController::class, 'sent'])->name('password.sent');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Student area
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [Student\DashboardController::class, 'index'])->name('student.dashboard');
    Route::get('/my/courses', [Student\DashboardController::class, 'courses'])->name('student.courses');

    Route::post('/lessons/{lesson}/toggle', [Student\DashboardController::class, 'toggleLesson'])->name('student.lesson.toggle');
    Route::post('/lessons/{lesson}/progress', [Student\DashboardController::class, 'progress'])->name('student.lesson.progress');

    Route::get('/my/assignments', [Student\AssignmentController::class, 'index'])->name('student.assignments.index');
    Route::get('/my/assignments/{assignment}', [Student\AssignmentController::class, 'show'])->name('student.assignments.show');
    Route::post('/my/assignments/{assignment}', [Student\AssignmentController::class, 'submit'])->name('student.assignments.submit');

    Route::get('/my/quizzes', [Student\QuizController::class, 'index'])->name('student.quizzes.index');
    Route::get('/my/quizzes/{quiz}', [Student\QuizController::class, 'show'])->name('student.quizzes.show');
    Route::post('/my/quizzes/{quiz}', [Student\QuizController::class, 'submit'])->name('student.quizzes.submit');
    Route::get('/my/quizzes/{quiz}/result/{attempt}', [Student\QuizController::class, 'result'])->name('student.quizzes.result');

    Route::get('/my/results', [Student\ResultsController::class, 'index'])->name('student.results');
    Route::get('/my/notifications', [Student\NotificationController::class, 'index'])->name('student.notifications');
    Route::post('/my/notifications/read', [Student\NotificationController::class, 'markAll'])->name('student.notifications.read');

    Route::get('/my/profile', [Student\ProfileController::class, 'edit'])->name('student.profile');
    Route::put('/my/profile', [Student\ProfileController::class, 'update'])->name('student.profile.update');
    Route::put('/my/password', [Student\ProfileController::class, 'password'])->name('student.profile.password');

    Route::post('/packages/{package}/enroll', [Student\EnrollmentController::class, 'store'])->name('student.enroll');
    Route::post('/subjects/{subject}/reviews', [Student\ReviewController::class, 'store'])->name('student.reviews.store');
});

/*
|--------------------------------------------------------------------------
| Teacher dashboard (the captain's panel)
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

    // Subjects
    Route::get('/subjects', [Admin\SubjectController::class, 'index'])->name('subjects.index');
    Route::post('/subjects', [Admin\SubjectController::class, 'store'])->name('subjects.store');
    Route::put('/subjects/{subject}', [Admin\SubjectController::class, 'update'])->name('subjects.update');
    Route::delete('/subjects/{subject}', [Admin\SubjectController::class, 'destroy'])->name('subjects.destroy');

    // Lessons & resources
    Route::get('/lessons', [Admin\LessonController::class, 'index'])->name('lessons.index');
    Route::post('/lessons', [Admin\LessonController::class, 'store'])->name('lessons.store');
    Route::put('/lessons/{lesson}', [Admin\LessonController::class, 'update'])->name('lessons.update');
    Route::delete('/lessons/{lesson}', [Admin\LessonController::class, 'destroy'])->name('lessons.destroy');
    Route::post('/lessons/{lesson}/resources', [Admin\LessonController::class, 'storeResource'])->name('lessons.resources.store');
    Route::delete('/resources/{resource}', [Admin\LessonController::class, 'destroyResource'])->name('resources.destroy');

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

    // Students & enrollment
    Route::get('/students', [Admin\StudentController::class, 'index'])->name('students.index');
    Route::get('/students/{user}', [Admin\StudentController::class, 'show'])->name('students.show');
    Route::put('/students/{user}/password', [Admin\StudentController::class, 'resetPassword'])->name('students.password');
    Route::put('/students/{user}/grade', [Admin\StudentController::class, 'updateGrade'])->name('students.grade');

    Route::get('/enrollments', [Admin\EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::put('/enrollments/{enrollment}', [Admin\EnrollmentController::class, 'update'])->name('enrollments.update');

    // Teaching
    Route::get('/assignments', [Admin\AssignmentController::class, 'index'])->name('assignments.index');
    Route::post('/assignments', [Admin\AssignmentController::class, 'store'])->name('assignments.store');
    Route::put('/assignments/{assignment}', [Admin\AssignmentController::class, 'update'])->name('assignments.update');
    Route::delete('/assignments/{assignment}', [Admin\AssignmentController::class, 'destroy'])->name('assignments.destroy');
    Route::get('/assignments/{assignment}/submissions', [Admin\AssignmentController::class, 'submissions'])->name('assignments.submissions');
    Route::get('/submissions', [Admin\ResultsController::class, 'index'])->name('submissions.index');
    Route::put('/submissions/{submission}/grade', [Admin\AssignmentController::class, 'grade'])->name('submissions.grade');

    Route::get('/quizzes', [Admin\QuizController::class, 'index'])->name('quizzes.index');
    Route::post('/quizzes', [Admin\QuizController::class, 'store'])->name('quizzes.store');
    Route::put('/quizzes/{quiz}', [Admin\QuizController::class, 'update'])->name('quizzes.update');
    Route::delete('/quizzes/{quiz}', [Admin\QuizController::class, 'destroy'])->name('quizzes.destroy');
    Route::get('/quizzes/{quiz}/questions', [Admin\QuizController::class, 'questions'])->name('quizzes.questions');
    Route::post('/quizzes/{quiz}/questions', [Admin\QuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
    Route::put('/questions/{question}', [Admin\QuizController::class, 'updateQuestion'])->name('questions.update');
    Route::delete('/questions/{question}', [Admin\QuizController::class, 'destroyQuestion'])->name('questions.destroy');

    Route::get('/announcements', [Admin\AnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements', [Admin\AnnouncementController::class, 'store'])->name('announcements.store');
    Route::put('/announcements/{announcement}', [Admin\AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/announcements/{announcement}', [Admin\AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    // Engagement
    Route::get('/reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::put('/reviews/{review}/toggle', [Admin\ReviewController::class, 'toggle'])->name('reviews.toggle');
    Route::delete('/reviews/{review}', [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('/reset-requests', [Admin\ResetRequestController::class, 'index'])->name('reset-requests.index');
    Route::put('/reset-requests/{resetRequest}', [Admin\ResetRequestController::class, 'handle'])->name('reset-requests.handle');
    Route::put('/reset-requests/{resetRequest}/dismiss', [Admin\ResetRequestController::class, 'dismiss'])->name('reset-requests.dismiss');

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

// Local-only helper used while reviewing the design in a browser. Never
// registered in production (APP_ENV=production).
if (app()->environment('local')) {
    Route::get('/__preview/{phone}', function (string $phone, \Illuminate\Http\Request $request) {
        $user = \App\Models\User::where('phone', $phone)->firstOrFail();
        \Illuminate\Support\Facades\Auth::login($user);

        $to = (string) $request->query('to');

        return $to !== ''
            ? redirect($to)
            : redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'student.dashboard');
    });
}
