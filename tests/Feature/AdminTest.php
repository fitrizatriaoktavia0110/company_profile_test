<?php

namespace Tests\Feature;

use App\Models\NavItem;
use App\Models\Page;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::create([
            'name' => $role.' Uji',
            'email' => strtolower(str_replace(' ', '.', $role)).'@example.test',
            'password' => 'rahasia123',
            'role' => $role,
            'is_active' => true,
        ]);
    }

    public function test_login_succeeds_with_active_user(): void
    {
        $user = $this->user('Editor');

        $this->post('/login', ['email' => $user->email, 'password' => 'rahasia123'])
            ->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_is_rate_limited_after_six_attempts(): void
    {
        $user = $this->user('Editor');

        for ($i = 0; $i < 6; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertRedirect();
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'rahasia123'])
            ->assertStatus(429);
    }

    public function test_editor_cannot_access_hr_modules(): void
    {
        $editor = $this->user('Editor');

        $this->actingAs($editor)->get('/admin')->assertOk();
        $this->actingAs($editor)->get('/admin/services')->assertOk();
        $this->actingAs($editor)->get('/admin/settings')->assertOk();
        $this->actingAs($editor)->get('/admin/careers')->assertForbidden();
        $this->actingAs($editor)->get('/admin/messages')->assertForbidden();
    }

    public function test_hr_manager_cannot_access_editor_modules(): void
    {
        $hr = $this->user('HR Manager');

        $this->actingAs($hr)->get('/admin')->assertOk();
        $this->actingAs($hr)->get('/admin/careers')->assertOk();
        $this->actingAs($hr)->get('/admin/messages')->assertOk();
        $this->actingAs($hr)->get('/admin/services')->assertForbidden();
        $this->actingAs($hr)->get('/admin/settings')->assertForbidden();
    }

    public function test_super_admin_can_access_every_module(): void
    {
        $superAdmin = $this->user('Super Admin');

        foreach (['/admin', '/admin/services', '/admin/settings', '/admin/careers', '/admin/messages'] as $uri) {
            $this->actingAs($superAdmin)->get($uri)->assertOk();
        }
    }

    public function test_service_crud_manages_uploaded_thumbnail_file(): void
    {
        Storage::fake('public');
        $editor = $this->user('Editor');

        $this->actingAs($editor)->post('/admin/services', [
            'title' => 'Layanan Uji',
            'thumbnail' => UploadedFile::fake()->image('thumb.jpg'),
        ])->assertRedirect(route('admin.services.index'));

        $service = Service::where('slug', 'layanan-uji')->firstOrFail();
        Storage::disk('public')->assertExists($service->thumbnail);
        $firstThumb = $service->thumbnail;

        $this->actingAs($editor)->put("/admin/services/{$service->id}", [
            'title' => 'Layanan Uji',
            'thumbnail' => UploadedFile::fake()->image('thumb-baru.jpg'),
        ])->assertRedirect(route('admin.services.index'));

        Storage::disk('public')->assertMissing($firstThumb);
        $service->refresh();
        Storage::disk('public')->assertExists($service->thumbnail);
        $secondThumb = $service->thumbnail;

        $this->actingAs($editor)->delete("/admin/services/{$service->id}")
            ->assertRedirect(route('admin.services.index'));

        Storage::disk('public')->assertMissing($secondThumb);
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_career_store_records_creator(): void
    {
        $hr = $this->user('HR Manager');

        $this->actingAs($hr)->post('/admin/careers', [
            'title' => 'QA Engineer',
            'location' => 'Medan',
            'employment_type' => 'Full-time',
            'description' => 'Deskripsi pekerjaan.',
            'requirements' => 'Syarat pekerjaan.',
        ])->assertRedirect(route('admin.careers.index'));

        $this->assertDatabaseHas('careers', ['slug' => 'qa-engineer', 'created_by' => $hr->id]);
    }

    public function test_page_slug_is_normalized_and_reserved_slugs_are_rejected(): void
    {
        $editor = $this->user('Editor');

        $this->actingAs($editor)->post('/admin/pages', ['title' => 'Profil Baru', 'slug' => 'Profil_Baru'])
            ->assertRedirect();

        $this->assertDatabaseHas('pages', ['slug' => 'profil-baru']);

        $this->actingAs($editor)->post('/admin/pages', ['title' => 'Palsu', 'slug' => 'tentang'])
            ->assertSessionHasErrors('slug');

        $this->assertDatabaseCount('pages', 1);
    }

    public function test_unpublished_builtin_page_renders_with_fallbacks(): void
    {
        Page::create(['title' => 'Beranda', 'slug' => 'beranda', 'is_published' => false]);

        $this->get('/')->assertOk();
    }

    public function test_settings_update_keeps_a_single_row(): void
    {
        $superAdmin = $this->user('Super Admin');

        $this->actingAs($superAdmin)->put('/admin/settings', ['site_name' => 'Durio Uji'])->assertRedirect();
        $this->actingAs($superAdmin)->put('/admin/settings', ['site_name' => 'Durio Uji 2'])->assertRedirect();

        $this->assertDatabaseCount('site_settings', 1);
        $this->assertDatabaseHas('site_settings', ['id' => 1, 'site_name' => 'Durio Uji 2']);
    }

    public function test_nav_parent_must_be_top_level_without_children(): void
    {
        $editor = $this->user('Editor');
        $parent = NavItem::create(['label' => 'Layanan', 'url' => '/layanan', 'target' => '_self', 'sort_order' => 1, 'is_active' => true]);
        $child = NavItem::create(['label' => 'Sub', 'url' => '/sub', 'parent_id' => $parent->id, 'target' => '_self', 'sort_order' => 1, 'is_active' => true]);

        $this->actingAs($editor)->post('/admin/navbar', [
            'label' => 'Cucu', 'url' => '/cucu', 'parent_id' => $child->id, 'target' => '_self',
        ])->assertSessionHasErrors('parent_id');

        $this->actingAs($editor)->put("/admin/navbar/{$parent->id}", [
            'label' => 'Layanan', 'url' => '/layanan', 'parent_id' => $child->id, 'target' => '_self',
        ])->assertSessionHasErrors('parent_id');

        $this->assertDatabaseMissing('nav_items', ['label' => 'Cucu']);
    }

    public function test_builtin_page_keeps_its_reserved_slug_on_update(): void
    {
        $editor = $this->user('Editor');
        $page = Page::create(['title' => 'Tentang Kami', 'slug' => 'tentang', 'is_published' => true]);

        $this->actingAs($editor)->put("/admin/pages/{$page->id}", [
            'title' => 'Tentang Kami', 'slug' => 'tentang', 'is_published' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertDatabaseHas('pages', ['id' => $page->id, 'slug' => 'tentang']);
    }

    public function test_custom_page_renders_storage_media_urls(): void
    {
        $page = Page::create([
            'title' => 'Media Uji', 'slug' => 'media-uji', 'is_published' => true, 'banner_image' => 'pages/banner.jpg',
        ]);
        $page->sections()->create(['section_key' => 'galeri', 'media_url' => 'sections/foto.jpg', 'sort_order' => 1, 'is_active' => true]);

        $this->get('/media-uji')->assertOk()
            ->assertSee('storage/pages/banner.jpg', false)
            ->assertSee('storage/sections/foto.jpg', false);
    }
}
