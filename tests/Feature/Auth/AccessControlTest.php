<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_protected_pages(): void
    {
        foreach (['/dashboard', '/admin', '/dosen', '/mahasiswa'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_mahasiswa_can_access_dashboard_and_mahasiswa_area_only(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($user)->get('/dashboard')->assertOk();
        $this->actingAs($user)->get('/mahasiswa')->assertOk();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/dosen')->assertForbidden();
    }

    public function test_dosen_can_access_dashboard_and_dosen_area_only(): void
    {
        $user = User::factory()->create(['role' => 'dosen']);

        $this->actingAs($user)->get('/dashboard')->assertOk();
        $this->actingAs($user)->get('/dosen')->assertOk();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/mahasiswa')->assertForbidden();
    }

    public function test_admin_can_access_all_authenticated_areas(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)->get('/dashboard')->assertOk();
        $this->actingAs($user)->get('/admin')->assertOk();
        $this->actingAs($user)->get('/dosen')->assertOk();
        $this->actingAs($user)->get('/mahasiswa')->assertOk();
    }

    public function test_staff_can_only_access_general_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'staff']);

        $this->actingAs($user)->get('/dashboard')->assertOk();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/dosen')->assertForbidden();
        $this->actingAs($user)->get('/mahasiswa')->assertForbidden();
    }

    public function test_dashboard_shows_user_role(): void
    {
        $user = User::factory()->create([
            'name' => 'Mahasiswa Uji',
            'role' => 'mahasiswa',
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Mahasiswa Uji')
            ->assertSee('Mahasiswa');
    }
}
