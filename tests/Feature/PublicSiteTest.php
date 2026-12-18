<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Grade;
use App\Models\Testimonial;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_home_page_renders_the_real_content(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('مستر محمد كمال العطار', false);
        $response->assertSee('كفر الزيات', false);
        $response->assertSee('كورس الترم الأول الشامل', false);
        $response->assertSee('بااقة الامتحانات النهائية', false);
        $response->assertSee('أحمد محمد علي', false);
    }

    public function test_home_page_lists_every_grade(): void
    {
        $response = $this->get('/');

        foreach (Grade::all() as $grade) {
            $response->assertSee($grade->name, false);
        }
    }

    public function test_home_page_shows_the_featured_videos(): void
    {
        $response = $this->get('/');

        $response->assertSee('dnzr35bAfjc', false);
        $response->assertSee('jq3t1Cvtygw', false);
    }

    public function test_videos_page_lists_all_five_real_videos(): void
    {
        $response = $this->get('/videos');

        foreach (['dnzr35bAfjc', 'jq3t1Cvtygw', 'dN5yI1nXZbc', 'GJIYqjomNjo', 'JAMtGq7NDhE'] as $id) {
            $response->assertSee($id, false);
        }
    }

    public function test_videos_page_renders(): void
    {
        $this->get('/videos')
            ->assertOk()
            ->assertSee(Video::first()->title, false);
    }

    public function test_grade_page_lists_units_and_lessons(): void
    {
        $grade = Grade::where('slug', '3-prep')->firstOrFail();

        $response = $this->get('/grades/'.$grade->slug);

        $response->assertOk();
        $response->assertSee('الصف الثالث الإعدادي', false);
        $response->assertSee('الوحدة الأولى: رموز بلدي', false);
        $response->assertSee('أدوات تحديد الموقع', false);
    }

    public function test_unknown_grade_is_a_404(): void
    {
        $this->get('/grades/does-not-exist')->assertNotFound();
    }

    public function test_booking_is_stored(): void
    {
        $response = $this->post('/booking', [
            'name' => 'محمد أحمد',
            'phone' => '01012345678',
            'grade_label' => 'الصف الثالث الإعدادي',
            'preferred_time' => 'السبت',
            'note' => 'محتاج أعرف المواعيد',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('bookings', [
            'name' => 'محمد أحمد',
            'phone' => '01012345678',
            'status' => 'new',
        ]);
    }

    public function test_booking_rejects_a_bad_phone_number(): void
    {
        $this->post('/booking', [
            'name' => 'محمد أحمد',
            'phone' => '12345',
            'grade_label' => 'الصف الثالث الإعدادي',
        ])->assertSessionHasErrors('phone');

        $this->assertSame(0, Booking::count());
    }

    public function test_booking_rejects_a_too_short_name(): void
    {
        $this->post('/booking', [
            'name' => 'م',
            'phone' => '01012345678',
            'grade_label' => 'الصف الثالث الإعدادي',
        ])->assertSessionHasErrors('name');
    }

    public function test_testimonial_is_stored_but_not_published_until_approved(): void
    {
        $this->post('/testimonials', [
            'name' => 'سارة محمود',
            'grade_label' => 'الصف الأول الثانوي',
            'body' => 'الشرح ممتاز وبسيط جداً يا مستر',
        ])->assertRedirect();

        $testimonial = Testimonial::firstOrFail();
        $this->assertFalse($testimonial->is_approved);
        $this->get('/')->assertDontSee('الشرح ممتاز وبسيط جداً يا مستر', false);

        $testimonial->update(['is_approved' => true]);
        $this->get('/')->assertSee('الشرح ممتاز وبسيط جداً يا مستر', false);
    }
}
