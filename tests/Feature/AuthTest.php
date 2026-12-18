<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_a_student_can_register_with_name_phone_and_grade(): void
    {
        $response = $this->post('/register', [
            'name' => 'طالب جديد',
            'phone' => '01011112222',
            'grade_slug' => '2-prep',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticated();

        $user = User::where('phone', '01011112222')->firstOrFail();
        $this->assertSame('student', $user->role);
        $this->assertSame('الصف الثاني الإعدادي', $user->grade_label);
        $this->assertNotSame('secret123', $user->password, 'The password must be hashed.');
    }

    public function test_the_same_phone_cannot_register_twice(): void
    {
        User::create([
            'name' => 'موجود', 'phone' => '01011112222', 'password' => 'secret123',
            'role' => 'student', 'grade_slug' => '2-prep', 'grade_label' => 'الصف الثاني الإعدادي',
        ]);

        $this->post('/register', [
            'name' => 'طالب جديد',
            'phone' => '01011112222',
            'grade_slug' => '2-prep',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertSessionHasErrors('phone');
    }

    public function test_registration_requires_a_matching_confirmation(): void
    {
        $this->post('/register', [
            'name' => 'طالب جديد',
            'phone' => '01011112222',
            'grade_slug' => '2-prep',
            'password' => 'secret123',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors('password');
    }

    public function test_a_student_can_log_in_and_out(): void
    {
        $user = User::create([
            'name' => 'طالب', 'phone' => '01011112222', 'password' => 'secret123',
            'role' => 'student', 'grade_slug' => '2-prep', 'grade_label' => 'الصف الثاني الإعدادي',
        ]);

        $this->post('/login', ['phone' => '01011112222', 'password' => 'secret123'])
            ->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_a_wrong_password_is_rejected(): void
    {
        User::create([
            'name' => 'طالب', 'phone' => '01011112222', 'password' => 'secret123',
            'role' => 'student', 'grade_slug' => '2-prep', 'grade_label' => 'الصف الثاني الإعدادي',
        ]);

        $this->post('/login', ['phone' => '01011112222', 'password' => 'wrong-one'])
            ->assertSessionHasErrors('phone');
        $this->assertGuest();
    }

    public function test_the_admin_logs_into_the_dashboard(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $admin->update(['password' => 'admin-pass-123']);

        $this->post('/login', ['phone' => $admin->phone, 'password' => 'admin-pass-123'])
            ->assertRedirect(route('admin.dashboard'));
    }
}
