<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanelNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_navigation_only_contains_admin_menus(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $links = $this->navLinks($admin);

        $this->assertSame(
            ['Dashboard', 'Favorit', 'Riwayat', 'Admin', 'Pengguna', 'Dokumen'],
            array_column($links, 'text')
        );
        $this->assertSame(
            [
                route('dashboard'),
                route('bookmarks.index'),
                route('history.index'),
                route('admin.dashboard'),
                route('admin.users.index'),
                route('documents.index'),
            ],
            array_column($links, 'href')
        );
    }

    public function test_dosen_navigation_contains_dashboard_and_area_dosen(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen']);

        $links = $this->navLinks($dosen);

        $this->assertSame(
            ['Dashboard', 'Favorit', 'Riwayat', 'Area Dosen', 'Dokumen'],
            array_column($links, 'text')
        );
        $this->assertSame(
            [
                route('dashboard'),
                route('bookmarks.index'),
                route('history.index'),
                route('dosen.dashboard'),
                route('documents.index'),
            ],
            array_column($links, 'href')
        );
    }

    public function test_mahasiswa_navigation_contains_dashboard_and_area_mahasiswa(): void
    {
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $links = $this->navLinks($mahasiswa);

        $this->assertSame(
            ['Dashboard', 'Favorit', 'Riwayat', 'Area Mahasiswa', 'Dokumen'],
            array_column($links, 'text')
        );
        $this->assertSame(
            [
                route('dashboard'),
                route('bookmarks.index'),
                route('history.index'),
                route('mahasiswa.dashboard'),
                route('documents.index'),
            ],
            array_column($links, 'href')
        );
    }

    public function test_staff_navigation_only_contains_dashboard(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $links = $this->navLinks($staff);

        $this->assertSame(['Dashboard', 'Favorit', 'Riwayat'], array_column($links, 'text'));
        $this->assertSame(
            [route('dashboard'), route('bookmarks.index'), route('history.index')],
            array_column($links, 'href')
        );
    }

    public function test_active_menu_matches_current_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->assertSame(
            ['Dashboard'],
            $this->activeTexts($this->navLinks($admin, route('dashboard')))
        );

        $this->assertSame(
            ['Admin'],
            $this->activeTexts($this->navLinks($admin, route('admin.dashboard')))
        );

        $this->assertSame(
            ['Pengguna'],
            $this->activeTexts($this->navLinks($admin, route('admin.users.index')))
        );

        $this->assertSame(
            ['Admin'],
            $this->activeTexts($this->navLinks($admin, route('admin.documents.moderation.index')))
        );

        $this->assertSame(
            ['Dokumen'],
            $this->activeTexts($this->navLinks($admin, route('documents.index')))
        );

        $dosen = User::factory()->create(['role' => 'dosen']);

        $this->assertSame(
            ['Area Dosen'],
            $this->activeTexts($this->navLinks($dosen, route('dosen.dashboard')))
        );

        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $this->assertSame(
            ['Area Mahasiswa'],
            $this->activeTexts($this->navLinks($mahasiswa, route('mahasiswa.dashboard')))
        );

        $staff = User::factory()->create(['role' => 'staff']);

        $this->assertSame(
            ['Dashboard'],
            $this->activeTexts($this->navLinks($staff, route('dashboard')))
        );
    }

    public function test_active_menu_exposes_aria_current(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $links = $this->navLinks($admin, route('admin.users.index'));
        $active = array_values(array_filter($links, fn (array $link): bool => $link['active']));

        $this->assertCount(1, $active);
        $this->assertSame('Pengguna', $active[0]['text']);
        $this->assertSame('page', $active[0]['current']);
    }

    public function test_admin_retains_url_access_to_area_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('dosen.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('mahasiswa.dashboard'))->assertOk();
    }

    public function test_area_pages_use_page_context_instead_of_role_label(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('dosen.dashboard'))
            ->assertOk()
            ->assertSee('<span class="panel-eyebrow">Ruang Akademik</span>', false)
            ->assertDontSee('<span class="panel-eyebrow">Admin</span>', false);

        $this->actingAs($admin)
            ->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSee('<span class="panel-eyebrow">Ruang Akademik</span>', false)
            ->assertDontSee('<span class="panel-eyebrow">Admin</span>', false);

        $dosen = User::factory()->create(['role' => 'dosen']);

        $this->actingAs($dosen)
            ->get(route('dosen.dashboard'))
            ->assertOk()
            ->assertSee('<span class="panel-eyebrow">Ruang Akademik</span>', false);

        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSee('<span class="panel-eyebrow">Ruang Akademik</span>', false);
    }

    /**
     * Ambil tautan di dalam <nav class="panel-nav"> dari halaman tertentu.
     *
     * @return array<int, array{text: string, href: string, active: bool, current: string}>
     */
    private function navLinks(User $user, ?string $url = null): array
    {
        $response = $this->actingAs($user)->get($url ?? route('dashboard'));
        $response->assertOk();

        $dom = new \DOMDocument;
        libxml_use_internal_errors(true);
        $dom->loadHTML($response->getContent());
        libxml_clear_errors();

        $xpath = new \DOMXPath($dom);
        $nodes = $xpath->query(
            '//nav[contains(concat(" ", normalize-space(@class), " "), " panel-nav ")]//a'
        );

        $links = [];

        foreach ($nodes as $node) {
            $links[] = [
                'text' => trim($node->textContent),
                'href' => $node->getAttribute('href'),
                'active' => str_contains(' '.$node->getAttribute('class').' ', ' active '),
                'current' => $node->getAttribute('aria-current'),
            ];
        }

        return $links;
    }

    /**
     * @param  array<int, array{text: string, href: string, active: bool, current: string}>  $links
     * @return array<int, string>
     */
    private function activeTexts(array $links): array
    {
        return array_values(array_map(
            fn (array $link): string => $link['text'],
            array_filter($links, fn (array $link): bool => $link['active'])
        ));
    }
}
