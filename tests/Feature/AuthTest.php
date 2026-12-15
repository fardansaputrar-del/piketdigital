<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    /**
     * Test that login page renders successfully.
     */
    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
        $response->assertSee('Selamat Datang Kembali', false);
    }

    /**
     * Test that an existing user can log in with valid credentials.
     */
    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::create([
            'name' => 'Test User Login',
            'email' => 'testuserlogin@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => 'testuserlogin@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test that login fails with incorrect password.
     */
    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        User::create([
            'name' => 'Wrong Password User',
            'email' => 'wrongpass@example.com',
            'password' => Hash::make('correctpassword'),
        ]);

        $response = $this->from(route('login'))->post(route('login.submit'), [
            'email' => 'wrongpass@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Test that registration page renders successfully.
     */
    public function test_register_page_renders_successfully(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertViewIs('auth.register');
        $response->assertSee('Buat Akun Baru', false);
    }

    /**
     * Test that a new user can register successfully.
     */
    public function test_user_can_register_successfully(): void
    {
        $response = $this->post(route('register.submit'), [
            'name' => 'Siswa Baru Piket',
            'email' => 'siswabaru@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'name' => 'Siswa Baru Piket',
            'email' => 'siswabaru@example.com',
        ]);
        $this->assertAuthenticated();
    }

    /**
     * Test registration fails when email is already taken.
     */
    public function test_user_cannot_register_with_duplicate_email(): void
    {
        User::create([
            'name' => 'Existing User',
            'email' => 'duplicate@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->from(route('register'))->post(route('register.submit'), [
            'name' => 'Another User',
            'email' => 'duplicate@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('email');
    }

    /**
     * Test registration fails when passwords don't match.
     */
    public function test_user_cannot_register_with_mismatched_password(): void
    {
        $response = $this->from(route('register'))->post(route('register.submit'), [
            'name' => 'Mismatched User',
            'email' => 'mismatch@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password999',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('password');
    }

    /**
     * Test that an authenticated user can logout.
     */
    public function test_user_can_logout(): void
    {
        $user = User::create([
            'name' => 'Logout User',
            'email' => 'logoutuser@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    /**
     * Test that authenticated users are redirected away from login and register.
     */
    public function test_authenticated_user_redirected_from_guest_pages(): void
    {
        $user = User::create([
            'name' => 'Guest Redirect User',
            'email' => 'guestredirect@example.com',
            'password' => Hash::make('password123'),
        ]);

        $loginResponse = $this->actingAs($user)->get(route('login'));
        $loginResponse->assertRedirect(route('dashboard'));

        $registerResponse = $this->actingAs($user)->get(route('register'));
        $registerResponse->assertRedirect(route('dashboard'));
    }
}
