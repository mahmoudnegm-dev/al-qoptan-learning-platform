<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentAreaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function student(): User
    {
        return User::create([
            'name' => 'طالب', 'phone' => '01011112222', 'password' => 'secret123',
            'role' => 'student', 'grade_slug' => '3-prep', 'grade_label' => 'الصف الثالث الإعدادي',
        ]);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_the_dashboard_shows_the_students_own_grade(): void
    {
        $response = $this->actingAs($this->student())->get('/dashboard');

        $response->assertOk();
        $response->assertSee('الصف الثالث الإعدادي', false);
        $response->assertSee('أدوات تحديد الموقع', false);
        $response->assertSee('0%', false);
    }

    public function test_a_lesson_can_be_marked_done_and_undone(): void
    {
        $user = $this->student();
        $lesson = Lesson::firstOrFail();

        $this->actingAs($user)->post('/lessons/'.$lesson->id.'/toggle');
        $this->assertDatabaseHas('lesson_progress', ['user_id' => $user->id, 'lesson_id' => $lesson->id]);

        $this->actingAs($user)->post('/lessons/'.$lesson->id.'/toggle');
        $this->assertDatabaseMissing('lesson_progress', ['user_id' => $user->id, 'lesson_id' => $lesson->id]);
    }

    public function test_progress_percentage_is_computed_from_completed_lessons(): void
    {
        $user = $this->student();
        $grade = Grade::where('slug', '3-prep')->with('units.lessons')->firstOrFail();
        $lessons = $grade->units->flatMap->lessons;

        foreach ($lessons->take(3) as $lesson) {
            $user->completedLessons()->attach($lesson->id);
        }

        $percent = (int) round(3 / $lessons->count() * 100);

        $this->actingAs($user)->get('/dashboard')
            ->assertSee($percent.'%', false);
    }
}
