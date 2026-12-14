<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Lang;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_locale_is_indonesian(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Beranda')
            ->assertSee('Statistik');

        $this->assertSame('id', app()->getLocale());
    }

    public function test_user_can_switch_to_english_and_it_persists_in_session(): void
    {
        $this->from('/')
            ->post(route('locale.update', 'en'))
            ->assertRedirect('/')
            ->assertSessionHas('locale', 'en');

        $this->get('/')
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Home')
            ->assertSee('Statistics');
    }

    public function test_authenticated_user_locale_persists_across_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('locale.update', 'en'))
            ->assertSessionHas('locale', 'en');

        $this->actingAs($user)
            ->get(route('repository.statistics'))
            ->assertOk()
            ->assertSee('Repository Statistics')
            ->assertSee('Total Documents');
    }

    public function test_user_can_switch_back_to_indonesian(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get('/')
            ->assertOk()
            ->assertSee('<html lang="en">', false);

        $this->withSession(['locale' => 'en'])
            ->post(route('locale.update', 'id'))
            ->assertSessionHas('locale', 'id');

        $this->withSession(['locale' => 'id'])
            ->get('/')
            ->assertOk()
            ->assertSee('<html lang="id">', false)
            ->assertSee('Beranda');
    }

    public function test_unsupported_locale_returns_not_found(): void
    {
        $this->post(route('locale.update', 'fr'))->assertNotFound();
    }

    public function test_all_translation_keys_used_in_views_exist_in_both_locales(): void
    {
        $files = File::allFiles(resource_path('views'));

        $keys = collect($files)
            ->flatMap(function ($file): array {
                preg_match_all(
                    "/__\\('(ui\\.[A-Za-z0-9_.]+)'\\)/",
                    File::get($file->getPathname()),
                    $matches
                );

                return $matches[1];
            })
            ->unique()
            ->values();

        $missing = [];

        foreach (['id', 'en'] as $locale) {
            foreach ($keys as $key) {
                if (! Lang::has($key, $locale)) {
                    $missing[] = $locale.': '.$key;
                }
            }
        }

        $this->assertSame([], $missing, 'Missing translation keys: '.implode(', ', $missing));
    }
}
