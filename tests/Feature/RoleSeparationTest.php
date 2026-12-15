<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleSeparationTest extends TestCase
{
    /**
     * Test that guests cannot access the admin panel.
     */
    public function test_guest_cannot_access_admin_panel(): void
    {
        $response = $this->get(route('admin.index'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test that ordinary students (siswa) are denied from accessing the admin panel.
     */
    public function test_student_cannot_access_admin_panel(): void
    {
        $student = User::firstOrCreate(
            ['email' => 'siswa_test@piketdigital.test'],
            [
                'name' => 'Siswa Test',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_SISWA,
            ]
        );

        $response = $this->actingAs($student)->get(route('admin.index'));

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('toast.type', 'error');
    }

    /**
     * Test that administrators can access the admin panel.
     */
    public function test_admin_can_access_admin_panel(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin_test@piketdigital.test'],
            [
                'name' => 'Admin Test',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        $response = $this->actingAs($admin)->get(route('admin.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.index');
    }

    /**
     * Test that students can view the student schedule dashboard.
     */
    public function test_student_can_view_dashboard(): void
    {
        $student = User::firstOrCreate(
            ['email' => 'siswa_test2@piketdigital.test'],
            [
                'name' => 'Siswa Test 2',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_SISWA,
            ]
        );

        $response = $this->actingAs($student)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
        $response->assertSee('Selamat Datang, Siswa Test 2!');
        $response->assertSee('Akun Siswa');
    }

    /**
     * Test that students cannot generate schedules.
     */
    public function test_student_cannot_generate_schedules(): void
    {
        $student = User::firstOrCreate(
            ['email' => 'siswa_test3@piketdigital.test'],
            [
                'name' => 'Siswa Test 3',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_SISWA,
            ]
        );

        $response = $this->actingAs($student)->post(route('schedules.generate'));

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('toast.type', 'error');
    }

    /**
     * Test that students cannot create members.
     */
    public function test_student_cannot_create_members(): void
    {
        $student = User::firstOrCreate(
            ['email' => 'siswa_test4@piketdigital.test'],
            [
                'name' => 'Siswa Test 4',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_SISWA,
            ]
        );

        $response = $this->actingAs($student)->post(route('members.store'), [
            'name' => 'Illegal Member Add',
            'position' => 'Anggota',
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('toast.type', 'error');
    }
}
