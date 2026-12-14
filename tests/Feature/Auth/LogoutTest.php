<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status');
        $this->assertGuest();
    }

    public function test_guest_cannot_access_logout_route(): void
    {
        $this->post('/logout')->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_logout_form_on_dashboard_contains_csrf_token(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('action="'.route('logout').'"', false);
        $response->assertSee('name="_token"', false);
    }

    public function test_session_is_invalidated_after_logout(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($user)->get('/dashboard');
        $sessionBefore = session()->getId();

        $this->post('/logout')->assertRedirect(route('login'));

        $this->assertNotSame($sessionBefore, session()->getId());
        $this->assertGuest();
    }
}
