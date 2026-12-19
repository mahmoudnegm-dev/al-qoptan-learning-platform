<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Grade;
use App\Models\Lesson;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User
    {
        return User::where('role', 'admin')->firstOrFail();
    }

    private function student(): User
    {
        return User::create([
            'name' => 'طالب', 'phone' => '01011112222', 'password' => 'secret123',
            'role' => 'student', 'grade_slug' => '3-prep', 'grade_label' => 'الصف الثالث الإعدادي',
        ]);
    }

    public function test_guests_cannot_reach_the_panel(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_a_student_gets_403(): void
    {
        $this->actingAs($this->student())->get('/admin')->assertForbidden();
    }

    public function test_every_panel_screen_renders_for_the_teacher(): void
    {
        $admin = $this->admin();
        $grade = Grade::firstOrFail();

        foreach ([
            '/admin', '/admin/grades', '/admin/grades/'.$grade->slug.'/edit',
            '/admin/lessons', '/admin/videos', '/admin/packages', '/admin/schedule',
            '/admin/honor', '/admin/testimonials', '/admin/bookings', '/admin/settings',
        ] as $path) {
            $this->actingAs($admin)->get($path)->assertOk();
        }
    }

    public function test_a_video_can_be_created_updated_and_deleted(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/videos', [
            'title' => 'فيديو تجربة',
            'grade_label' => 'الصف الأول الثانوي',
            'youtube_id' => 'abcdefghijk',
            'position' => 9,
            'is_featured' => 1,
        ])->assertRedirect();

        $video = Video::where('youtube_id', 'abcdefghijk')->firstOrFail();
        $this->assertTrue($video->is_featured);

        $this->actingAs($admin)->put('/admin/videos/'.$video->id, [
            'title' => 'فيديو معدل',
            'grade_label' => 'الصف الأول الثانوي',
            'youtube_id' => 'abcdefghijk',
            'position' => 9,
            'is_featured' => 0,
        ])->assertRedirect();

        $this->assertSame('فيديو معدل', $video->fresh()->title);
        $this->assertFalse($video->fresh()->is_featured);

        $this->actingAs($admin)->delete('/admin/videos/'.$video->id)->assertRedirect();
        $this->assertNull($video->fresh());
    }

    public function test_a_video_needs_a_valid_youtube_id(): void
    {
        $this->actingAs($this->admin())->post('/admin/videos', [
            'title' => 'فيديو غلط',
            'youtube_id' => 'not a valid id!',
        ])->assertSessionHasErrors('youtube_id');
    }

    public function test_the_teacher_can_fill_a_lesson_link_from_the_panel(): void
    {
        $admin = $this->admin();
        $lesson = Lesson::firstOrFail();
        $this->assertNull($lesson->video_url);

        $this->actingAs($admin)->put('/admin/lessons/'.$lesson->id, [
            'unit_id' => $lesson->unit_id,
            'title' => $lesson->title,
            'description' => $lesson->description,
            'video_url' => 'https://www.youtube.com/watch?v=dnzr35bAfjc',
            'bank_url' => 'https://example.com/bank',
            'answer_url' => 'https://example.com/answers',
        ])->assertRedirect();

        $lesson->refresh();
        $this->assertSame('https://www.youtube.com/watch?v=dnzr35bAfjc', $lesson->video_url);
        $this->assertSame('https://example.com/bank', $lesson->bank_url);

        // The lesson page now embeds the real video instead of linking out to a dead button.
        $this->get('/lessons/'.$lesson->id)
            ->assertSee('id="yt-player"', false)
            ->assertSee('data-youtube="dnzr35bAfjc"', false);
    }

    public function test_a_lesson_rejects_a_broken_url(): void
    {
        $admin = $this->admin();
        $lesson = Lesson::firstOrFail();

        $this->actingAs($admin)->put('/admin/lessons/'.$lesson->id, [
            'unit_id' => $lesson->unit_id,
            'title' => $lesson->title,
            'video_url' => 'javascript:alert(1)',
        ])->assertSessionHasErrors('video_url');
    }

    public function test_a_booking_status_can_be_advanced(): void
    {
        $booking = Booking::create([
            'name' => 'طالب', 'phone' => '01012345678',
            'grade_label' => 'الصف الثالث الإعدادي', 'status' => 'new',
        ]);

        $this->actingAs($this->admin())
            ->put('/admin/bookings/'.$booking->id, ['status' => 'contacted'])
            ->assertRedirect();

        $this->assertSame('contacted', $booking->fresh()->status);
    }

    public function test_a_testimonial_can_be_approved_and_hidden(): void
    {
        $testimonial = Testimonial::create([
            'name' => 'طالب', 'grade_label' => 'الصف الثالث الإعدادي', 'body' => 'تجربة رائعة جدا',
        ]);
        $admin = $this->admin();

        $this->actingAs($admin)->put('/admin/testimonials/'.$testimonial->id.'/toggle')->assertRedirect();
        $this->assertTrue($testimonial->fresh()->is_approved);

        $this->actingAs($admin)->put('/admin/testimonials/'.$testimonial->id.'/toggle')->assertRedirect();
        $this->assertFalse($testimonial->fresh()->is_approved);
    }

    public function test_site_settings_are_saved_and_show_up_on_the_public_page(): void
    {
        $this->actingAs($this->admin())->put('/admin/settings', [
            'phone' => '01000000000',
            'whatsapp' => '201000000000',
            'tagline' => 'عنوان جديد للتجربة',
        ])->assertRedirect();

        $this->assertSame('01000000000', Setting::get('phone'));

        $this->get('/')->assertSee('عنوان جديد للتجربة', false);
    }

    public function test_a_unit_can_be_added_to_a_grade(): void
    {
        $grade = Grade::firstOrFail();
        $before = $grade->units()->count();

        $this->actingAs($this->admin())
            ->post('/admin/grades/'.$grade->slug.'/units', ['name' => 'وحدة رابعة', 'color' => 'green'])
            ->assertRedirect();

        $this->assertSame($before + 1, $grade->units()->count());
    }

    public function test_deleting_a_unit_removes_its_lessons(): void
    {
        $grade = Grade::firstOrFail();
        $unit = $grade->units()->firstOrFail();
        $lessonIds = $unit->lessons()->pluck('id')->all();

        $this->actingAs($this->admin())->delete('/admin/units/'.$unit->id)->assertRedirect();

        $this->assertDatabaseMissing('units', ['id' => $unit->id]);
        foreach ($lessonIds as $id) {
            $this->assertDatabaseMissing('lessons', ['id' => $id]);
        }
    }
}
