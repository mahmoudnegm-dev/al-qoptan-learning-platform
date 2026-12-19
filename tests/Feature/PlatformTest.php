<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\Lesson;
use App\Models\Package;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The learning platform itself: classes, subjects, lessons, quizzes, enrollment. */
class PlatformTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function student(string $phone = '01011112222', string $gradeSlug = '3-prep'): User
    {
        $grade = Grade::where('slug', $gradeSlug)->firstOrFail();

        return User::create([
            'name' => 'طالب تجربة', 'phone' => $phone, 'password' => 'secret123',
            'role' => 'student', 'grade_slug' => $grade->slug, 'grade_label' => $grade->name,
        ]);
    }

    public function test_every_public_learning_page_renders(): void
    {
        $grade = Grade::firstOrFail();
        $subject = Subject::firstOrFail();
        $lesson = Lesson::firstOrFail();

        foreach (['/', '/about', '/faq', '/contact', '/grades', '/grades/'.$grade->slug,
            '/courses', '/subjects/'.$subject->slug, '/lessons/'.$lesson->id,
            '/videos', '/packages', '/packages/'.Package::firstOrFail()->id] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_the_seeded_curriculum_is_connected(): void
    {
        $this->assertSame(9, Subject::count());
        $this->assertSame(0, \App\Models\Unit::whereNull('subject_id')->count());

        $subject = Subject::firstOrFail();
        $this->assertSame(3, $subject->units()->count());
        $this->assertSame(9, $subject->lessons()->count());
    }

    public function test_a_student_can_mark_a_lesson_done_and_their_position_is_saved(): void
    {
        $student = $this->student();
        $lesson = Lesson::firstOrFail();

        $this->actingAs($student)->post('/lessons/'.$lesson->id.'/progress', ['position' => 90])
            ->assertOk();

        $this->assertDatabaseHas('lesson_views', [
            'user_id' => $student->id, 'lesson_id' => $lesson->id, 'position' => 90,
        ]);

        $this->actingAs($student)->post('/lessons/'.$lesson->id.'/toggle')->assertRedirect();
        $this->assertTrue($student->fresh()->completedLessons->contains($lesson->id));
    }

    public function test_a_paid_lesson_is_locked_until_the_package_is_active(): void
    {
        $student = $this->student();
        $lesson = Lesson::firstOrFail();
        $lesson->update(['is_free' => false]);

        $this->actingAs($student)->get('/lessons/'.$lesson->id)
            ->assertOk()
            ->assertSee('الدرس ده للمشتركين');

        $package = Package::firstOrFail();
        Enrollment::create([
            'user_id' => $student->id, 'package_id' => $package->id, 'grade_id' => $lesson->unit->grade_id,
            'status' => 'active', 'amount' => $package->price, 'approved_at' => now(),
        ]);

        $this->assertTrue($student->fresh()->canAccessLesson($lesson));
    }

    public function test_a_student_requests_a_package_and_the_teacher_activates_it(): void
    {
        $student = $this->student();
        $package = Package::firstOrFail();

        $this->actingAs($student)->post('/packages/'.$package->id.'/enroll', ['note' => 'محتاج أبدأ'])
            ->assertRedirect();

        $enrollment = Enrollment::where('user_id', $student->id)->firstOrFail();
        $this->assertSame('pending', $enrollment->status);
        $this->assertSame(1, $student->notifications()->count());

        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->put('/admin/enrollments/'.$enrollment->id, ['status' => 'active'])
            ->assertRedirect();

        $this->assertSame('active', $enrollment->fresh()->status);
        $this->assertNotNull($enrollment->fresh()->expires_at);
    }

    public function test_a_quiz_is_graded_automatically(): void
    {
        $student = $this->student();
        $subject = Subject::firstOrFail();

        $quiz = Quiz::create([
            'subject_id' => $subject->id, 'title' => 'اختبار تجربة',
            'duration_minutes' => 5, 'pass_score' => 50, 'is_published' => true,
        ]);
        $q1 = QuizQuestion::create(['quiz_id' => $quiz->id, 'question' => 'س1', 'options' => ['أ', 'ب'], 'correct_index' => 0, 'points' => 2, 'position' => 1]);
        $q2 = QuizQuestion::create(['quiz_id' => $quiz->id, 'question' => 'س2', 'options' => ['أ', 'ب'], 'correct_index' => 1, 'points' => 3, 'position' => 2]);

        $this->actingAs($student)->post('/my/quizzes/'.$quiz->id, [
            'answers' => [$q1->id => 0, $q2->id => 0],
        ])->assertRedirect();

        $attempt = $quiz->attempts()->firstOrFail();
        $this->assertSame(2, $attempt->score);
        $this->assertSame(5, $attempt->max_score);
        $this->assertSame(40, $attempt->percent());
    }

    public function test_an_assignment_is_submitted_and_graded(): void
    {
        $student = $this->student();
        $subject = Subject::firstOrFail();

        $assignment = Assignment::create([
            'subject_id' => $subject->id, 'grade_id' => $subject->grade_id,
            'title' => 'واجب تجربة', 'instructions' => 'اكتب إجابتك', 'max_score' => 10, 'is_published' => true,
        ]);

        $this->actingAs($student)->post('/my/assignments/'.$assignment->id, [
            'content' => 'دي إجابة كاملة للواجب التجريبي.',
        ])->assertRedirect();

        $submission = $assignment->submissions()->firstOrFail();
        $this->assertSame($student->id, $submission->user_id);

        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->put('/admin/submissions/'.$submission->id.'/grade', [
            'score' => 8, 'feedback' => 'كويس',
        ])->assertRedirect();

        $this->assertSame(8, $submission->fresh()->score);
        $this->assertSame(1, $student->notifications()->count());
    }

    public function test_student_area_is_private_and_answers_are_owned(): void
    {
        $student = $this->student();
        $other = $this->student('01099998888', '1-prep');

        foreach (['/dashboard', '/my/courses', '/my/assignments', '/my/quizzes', '/my/results', '/my/profile'] as $path) {
            $this->get($path)->assertRedirect(route('login'));
        }

        $subject = Subject::firstOrFail();
        $quiz = Quiz::create(['subject_id' => $subject->id, 'title' => 'اختبار', 'duration_minutes' => 5, 'pass_score' => 50, 'is_published' => true]);
        QuizQuestion::create(['quiz_id' => $quiz->id, 'question' => 'س', 'options' => ['أ', 'ب'], 'correct_index' => 0, 'points' => 1, 'position' => 1]);

        $this->actingAs($student)->post('/my/quizzes/'.$quiz->id, ['answers' => []])->assertRedirect();
        $attempt = $quiz->attempts()->firstOrFail();

        // Another student cannot read someone else's attempt.
        $this->actingAs($other)->get('/my/quizzes/'.$quiz->id.'/result/'.$attempt->id)->assertNotFound();
    }

    public function test_a_student_cannot_reach_the_teacher_panel(): void
    {
        $this->actingAs($this->student())->get('/admin/students')->assertForbidden();
    }
}
