<?php

namespace Tests\Feature;

use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    private ProgramStudi $programStudi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->programStudi = ProgramStudi::query()->create([
            'kode' => 'TI',
            'nama' => 'Teknik Informatika',
            'singkatan' => 'TI',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);
    }

    public function test_guest_can_register_and_is_logged_in_as_mahasiswa(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Mahasiswa Baru',
            'email' => 'mahasiswa.baru@example.com',
            'nim_nip' => '1122334455',
            'program_studi_id' => $this->programStudi->id,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'mahasiswa.baru@example.com')->firstOrFail();

        $this->assertSame('mahasiswa', $user->role);
        $this->assertSame($this->programStudi->id, $user->program_studi_id);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'sudah.ada@example.com']);

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Pengguna Baru',
                'email' => 'sudah.ada@example.com',
                'program_studi_id' => $this->programStudi->id,
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertSame(1, User::query()->count());
    }

    public function test_registration_rejects_weak_or_unconfirmed_password(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Pengguna Baru',
            'email' => 'pengguna.baru@example.com',
            'program_studi_id' => $this->programStudi->id,
            'password' => '123',
            'password_confirmation' => '456',
        ])->assertSessionHasErrors('password');

        $this->assertGuest();
        $this->assertSame(0, User::query()->count());
    }

    public function test_public_registration_cannot_escalate_role(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Penyusup',
            'email' => 'penyusup@example.com',
            'program_studi_id' => $this->programStudi->id,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'admin',
        ])->assertRedirect(route('dashboard'));

        $user = User::query()->where('email', 'penyusup@example.com')->firstOrFail();

        $this->assertSame('mahasiswa', $user->role);
    }

    public function test_authenticated_user_cannot_access_register_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('register'))
            ->assertRedirect(route('dashboard'));
    }
}
