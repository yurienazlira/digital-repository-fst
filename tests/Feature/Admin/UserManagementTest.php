<?php

namespace Tests\Feature\Admin;

use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function prodi(string $kode = 'TI', string $nama = 'Teknik Informatika'): ProgramStudi
    {
        return ProgramStudi::query()->create([
            'kode' => $kode,
            'nama' => $nama,
            'singkatan' => $kode,
            'jenjang' => 'S1',
            'is_active' => true,
        ]);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
        $this->get(route('admin.users.create'))->assertRedirect(route('login'));
    }

    public function test_non_admin_roles_cannot_access_user_management(): void
    {
        foreach (['dosen', 'mahasiswa', 'staff'] as $role) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.users.create'))->assertForbidden();
            $this->actingAs($user)->post(route('admin.users.store'), [])->assertForbidden();
        }
    }

    public function test_admin_can_see_user_list_with_role_and_prodi(): void
    {
        $admin = $this->admin();
        $prodi = $this->prodi();

        $dosen = User::factory()->create([
            'name' => 'Dosen Uji Coba',
            'email' => 'dosen.uji@example.com',
            'role' => 'dosen',
            'nim_nip' => '1987654321',
            'program_studi_id' => $prodi->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Manajemen Pengguna')
            ->assertSee($dosen->name)
            ->assertSee($dosen->email)
            ->assertSee('1987654321')
            ->assertSee('Teknik Informatika')
            ->assertSee('Dosen');
    }

    public function test_admin_can_search_users_by_name_email_and_nim(): void
    {
        $admin = $this->admin();

        $budi = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'role' => 'mahasiswa',
            'nim_nip' => '111222333',
        ]);

        $siti = User::factory()->create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'role' => 'mahasiswa',
            'nim_nip' => '444555666',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['q' => 'Budi']))
            ->assertOk()
            ->assertSee($budi->name)
            ->assertDontSee($siti->email);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['q' => 'siti@example.com']))
            ->assertOk()
            ->assertSee($siti->name)
            ->assertDontSee($budi->email);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['q' => '444555666']))
            ->assertOk()
            ->assertSee($siti->name)
            ->assertDontSee($budi->email);
    }

    public function test_admin_can_filter_users_by_role(): void
    {
        $admin = $this->admin();

        $dosen = User::factory()->create([
            'name' => 'Dosen Filter',
            'role' => 'dosen',
        ]);

        $mahasiswa = User::factory()->create([
            'name' => 'Mahasiswa Filter',
            'role' => 'mahasiswa',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['role' => 'dosen']))
            ->assertOk()
            ->assertSee($dosen->name)
            ->assertDontSee($mahasiswa->name);
    }

    public function test_admin_can_create_user_with_hashed_password(): void
    {
        $admin = $this->admin();
        $prodi = $this->prodi();

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Pengguna Baru',
            'email' => 'pengguna.baru@example.com',
            'role' => 'dosen',
            'nim_nip' => '1999000111',
            'program_studi_id' => $prodi->id,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('users', [
            'name' => 'Pengguna Baru',
            'email' => 'pengguna.baru@example.com',
            'role' => 'dosen',
            'nim_nip' => '1999000111',
            'program_studi_id' => $prodi->id,
        ]);

        $user = User::query()->where('email', 'pengguna.baru@example.com')->firstOrFail();

        $this->assertNotSame('rahasia123', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_create_user_validates_required_fields(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post(route('admin.users.store'), []);

        $response->assertSessionHasErrors(['name', 'email', 'role', 'password']);
    }

    public function test_create_user_rejects_duplicate_email_and_invalid_role(): void
    {
        $admin = $this->admin();
        User::factory()->create(['email' => 'sudah.ada@example.com']);

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Duplikat',
            'email' => 'sudah.ada@example.com',
            'role' => 'superadmin',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertSessionHasErrors(['email', 'role']);
    }

    public function test_create_user_rejects_unconfirmed_password_and_invalid_prodi(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Password Salah',
            'email' => 'password.salah@example.com',
            'role' => 'mahasiswa',
            'program_studi_id' => 999999,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia456',
        ]);

        $response->assertSessionHasErrors(['password', 'program_studi_id']);
    }

    public function test_admin_can_open_edit_form_with_existing_values(): void
    {
        $admin = $this->admin();
        $prodi = $this->prodi();

        $user = User::factory()->create([
            'name' => 'Pengguna Edit',
            'email' => 'pengguna.edit@example.com',
            'role' => 'mahasiswa',
            'nim_nip' => '1234567890',
            'program_studi_id' => $prodi->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.edit', $user))
            ->assertOk()
            ->assertSee('Edit Pengguna')
            ->assertSee($user->name)
            ->assertSee($user->email)
            ->assertSee('1234567890');
    }

    public function test_admin_can_update_user_without_changing_password(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@example.com',
            'role' => 'mahasiswa',
            'password' => 'passwordlama',
        ]);

        $oldHash = $user->password;

        $response = $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Nama Baru',
            'email' => 'lama@example.com',
            'role' => 'dosen',
            'nim_nip' => '222333444',
            'program_studi_id' => '',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect(route('admin.users.index'));

        $user->refresh();

        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('dosen', $user->role);
        $this->assertSame($oldHash, $user->password);
        $this->assertTrue(Hash::check('passwordlama', $user->password));
    }

    public function test_admin_can_change_user_password_securely(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create([
            'role' => 'mahasiswa',
            'password' => 'passwordlama',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'role' => 'mahasiswa',
            'password' => 'passwordbaru',
            'password_confirmation' => 'passwordbaru',
        ]);

        $response->assertRedirect(route('admin.users.index'));

        $user->refresh();

        $this->assertNotSame('passwordbaru', $user->password);
        $this->assertTrue(Hash::check('passwordbaru', $user->password));
        $this->assertFalse(Hash::check('passwordlama', $user->password));
    }

    public function test_update_validates_duplicate_email_but_ignores_own_email(): void
    {
        $admin = $this->admin();
        User::factory()->create(['email' => 'terpakai@example.com']);
        $user = User::factory()->create([
            'email' => 'milik.sendiri@example.com',
            'role' => 'mahasiswa',
        ]);

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => $user->name,
            'email' => 'milik.sendiri@example.com',
            'role' => 'mahasiswa',
        ])->assertRedirect(route('admin.users.index'));

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => $user->name,
            'email' => 'terpakai@example.com',
            'role' => 'mahasiswa',
        ])->assertSessionHasErrors('email');
    }

    public function test_last_admin_cannot_be_demoted(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'mahasiswa',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertSame('admin', $admin->fresh()->role);
    }

    public function test_admin_can_be_demoted_when_another_admin_exists(): void
    {
        $actor = $this->admin();
        $target = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($actor)->put(route('admin.users.update', $target), [
            'name' => $target->name,
            'email' => $target->email,
            'role' => 'dosen',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertSame('dosen', $target->fresh()->role);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $admin));

        $response->assertSessionHasErrors('user');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_can_delete_another_non_admin_user(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $user));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('status');
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_can_delete_another_admin_when_more_than_one_exists(): void
    {
        $actor = $this->admin();
        $target = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($actor)->delete(route('admin.users.destroy', $target));

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $target->id]);
        $this->assertSame(1, User::query()->where('role', 'admin')->count());
    }

    public function test_user_list_is_paginated(): void
    {
        $admin = $this->admin();
        User::factory()->count(13)->create(['role' => 'mahasiswa']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Halaman 1 dari 2');
    }

    public function test_admin_can_create_staff_account(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Staff Perpustakaan',
            'email' => 'staff@example.com',
            'role' => 'staff',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'staff@example.com',
            'role' => 'staff',
        ]);
    }
}
