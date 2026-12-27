<?php

namespace Tests\Feature;

use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_the_public_portal(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Program studi')->assertSee('Paket wisata edukasi');
    }

    public function test_public_package_catalog_only_shows_published_packages(): void
    {
        TourPackage::create($this->packageData(['title' => 'Paket Terbit', 'slug' => 'paket-terbit', 'is_published' => true]));
        TourPackage::create($this->packageData(['title' => 'Paket Draft', 'slug' => 'paket-draft', 'is_published' => false]));

        $this->get(route('packages.index'))
            ->assertOk()
            ->assertSee('Paket Terbit')
            ->assertDontSee('Paket Draft');
    }

    public function test_published_package_can_be_viewed_using_its_slug(): void
    {
        $package = TourPackage::create($this->packageData(['slug' => 'jelajah-budaya']));

        $this->get(route('packages.show', $package))->assertOk()->assertSee('Jelajah Budaya');
    }

    public function test_editor_is_forbidden_from_user_management(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_admin_can_create_a_published_tour_package(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.packages.store'), [
            'title' => 'Belajar Budaya Pesisir',
            'category' => 'Budaya',
            'duration_days' => 2,
            'price' => 650000,
            'location' => 'Bali',
            'summary' => 'Mengenal kehidupan dan budaya masyarakat pesisir.',
            'description' => 'Kegiatan belajar budaya bersama komunitas pesisir.',
            'highlights' => ['Belajar bersama warga'],
            'is_published' => '1',
        ])->assertRedirect(route('admin.packages.index'));

        $this->assertDatabaseHas('tour_packages', [
            'slug' => 'belajar-budaya-pesisir',
            'is_published' => true,
            'user_id' => $admin->id,
        ]);
    }

    public function test_editor_can_create_a_tour_package(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)->post(route('admin.packages.store'), $this->packageData([
            'title' => 'Paket Editor',
            'slug' => null,
            'is_published' => '1',
        ]))->assertRedirect(route('admin.packages.index'));

        $this->assertDatabaseHas('tour_packages', [
            'slug' => 'paket-editor',
            'user_id' => $editor->id,
        ]);
    }

    public function test_package_validation_rejects_invalid_duration(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->from(route('admin.packages.create'))->post(route('admin.packages.store'), [
            'title' => 'Paket Validasi',
            'category' => 'Budaya',
            'duration_days' => 0,
            'price' => 650000,
            'location' => 'Bali',
            'summary' => 'Ringkasan paket validasi.',
            'description' => 'Deskripsi paket validasi.',
            'highlights' => ['Satu poin'],
        ])->assertRedirect(route('admin.packages.create'))->assertSessionHasErrors('duration_days');
    }

    public function test_guest_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create(['role' => 'editor', 'password' => 'password123']);

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    /**
     * @return array<string, mixed>
     */
    private function packageData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Jelajah Budaya',
            'slug' => 'jelajah-budaya',
            'category' => 'Budaya',
            'duration_days' => 2,
            'price' => 500000,
            'location' => 'Yogyakarta',
            'summary' => 'Pengalaman belajar budaya lokal.',
            'description' => 'Belajar bersama masyarakat dan pemandu lokal.',
            'highlights' => ['Kunjungan budaya'],
            'gallery_images' => [],
            'is_featured' => false,
            'is_published' => true,
            'published_at' => now(),
        ], $overrides);
    }
}
