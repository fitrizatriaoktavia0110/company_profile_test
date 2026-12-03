<?php

namespace Tests\Feature;

use App\Models\NavItem;
use App\Models\Page;
use App\Models\PageMedia;
use App\Models\PageSection;
use App\Models\Service;
use App\Models\SiteSetting;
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

    public function test_site_setting_colors_render_on_public_home_and_reject_invalid_hex(): void
    {
        SiteSetting::updateOrCreate(['id' => 1], [
            'site_name' => 'Durio Warna',
            'primary_color' => '#112233',
            'secondary_color' => '#445566',
            'background_color' => '#fefefe',
        ]);

        $this->get('/')->assertOk()
            ->assertSee('--color-primary: #112233;', false)
            ->assertSee('--color-primary-container: #112233;', false)
            ->assertSee('--color-secondary-container: #445566;', false)
            ->assertSee('--color-surface: #fefefe;', false);

        $superAdmin = $this->user('Super Admin');
        $this->actingAs($superAdmin)
            ->put('/admin/settings', ['site_name' => 'Durio', 'primary_color' => '#12345'])
            ->assertSessionHasErrors('primary_color');
    }

    public function test_visual_editor_access_is_limited_to_editor_and_super_admin(): void
    {
        $this->actingAs($this->user('HR Manager'))->get('/admin/visual-editor')->assertForbidden();
        $this->actingAs($this->user('Editor'))->get('/admin/visual-editor')->assertOk();
        $this->actingAs($this->user('Super Admin'))->get('/admin/visual-editor')->assertOk();
    }

    public function test_visual_editor_media_upload_is_idempotent_and_publicly_served(): void
    {
        $page = Page::create(['title' => 'Beranda', 'slug' => 'beranda', 'is_published' => true]);
        $target = "media:{$page->id}:home.hero.photo";
        $editor = $this->user('Editor');
        $firstFile = UploadedFile::fake()->image('hero-awal.png');
        $secondFile = UploadedFile::fake()->image('hero-baru.png');

        $this->actingAs($this->user('HR Manager'))
            ->post('/admin/visual-editor/media', ['target' => $target, 'file' => $firstFile])
            ->assertForbidden();

        $this->actingAs($editor)
            ->post('/admin/visual-editor/media', ['target' => $target, 'file' => $firstFile])
            ->assertOk()
            ->assertJson(['saved' => true]);

        $this->actingAs($editor)
            ->post('/admin/visual-editor/media', ['target' => $target, 'file' => $secondFile])
            ->assertOk()
            ->assertJson(['saved' => true]);

        $this->assertDatabaseCount('page_media', 1);
        $media = PageMedia::firstOrFail();
        $this->assertSame(base64_encode(file_get_contents($secondFile->getRealPath())), $media->data);

        $this->get(route('media.show', ['page' => $page->id, 'key' => 'home.hero.photo']))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertContent(base64_decode($media->data));
    }

    public function test_visual_editor_media_endpoints_require_editor_authorization(): void
    {
        $this->postJson('/admin/visual-editor/media')->assertUnauthorized();
        $this->postJson('/admin/visual-editor/media/reset')->assertUnauthorized();

        $hrManager = $this->user('HR Manager');
        $this->actingAs($hrManager)->postJson('/admin/visual-editor/media')->assertForbidden();
        $this->actingAs($hrManager)->postJson('/admin/visual-editor/media/reset')->assertForbidden();
    }

    public function test_visual_editor_media_upload_rejects_invalid_target_and_file(): void
    {
        $page = Page::create(['title' => 'Beranda', 'slug' => 'beranda', 'is_published' => true]);

        $this->actingAs($this->user('Editor'))
            ->post('/admin/visual-editor/media', [
                'target' => "media:{$page->id}:home/hero",
                'file' => UploadedFile::fake()->create('notes.txt', 8, 'text/plain'),
            ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['target', 'file']);

        $this->assertDatabaseCount('page_media', 0);
    }

    public function test_public_home_renders_uploaded_media_and_temporary_migration_route_is_absent(): void
    {
        $page = Page::create(['title' => 'Beranda', 'slug' => 'beranda', 'is_published' => true]);
        $media = PageMedia::create([
            'page_id' => $page->id,
            'key' => 'home.hero.photo',
            'mime' => 'image/png',
            'data' => base64_encode('image-data'),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('src="'.route('media.show', ['page' => $page->id, 'key' => 'home.hero.photo']).'?v='.$media->updated_at->timestamp.'"', false)
            ->assertSee('data-media-target="media:'.$page->id.':home.hero.photo"', false);

        $this->get('/_setup/migrate')->assertNotFound();
    }

    public function test_visual_editor_media_reset_is_idempotent(): void
    {
        $page = Page::create(['title' => 'Beranda', 'slug' => 'beranda', 'is_published' => true]);
        PageMedia::create([
            'page_id' => $page->id,
            'key' => 'home.hero.photo',
            'mime' => 'image/png',
            'data' => base64_encode('image-data'),
        ]);

        $editor = $this->user('Editor');
        foreach ([1, 2] as $_) {
            $this->actingAs($editor)
                ->postJson('/admin/visual-editor/media/reset', ['page_id' => $page->id])
                ->assertOk()
                ->assertJson(['saved' => true]);
        }

        $this->assertDatabaseCount('page_media', 0);
    }

    public function test_visual_editor_save_persists_section_layout_and_theme(): void
    {
        $page = Page::create(['title' => 'Beranda', 'slug' => 'beranda', 'is_published' => true]);
        $section = PageSection::create([
            'page_id' => $page->id,
            'section_key' => 'cta',
            'title' => 'Judul Lama',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($this->user('Editor'))->post('/admin/visual-editor/save', [
            'page_id' => $page->id,
            'sections' => [[
                'id' => $section->id,
                'title' => 'Judul Baru',
                'subtitle' => 'Sub Baru',
                'sort_order' => 5,
                'is_active' => '1',
                'icon' => 'cloud',
                'layout_variant' => 'centered',
            ]],
            'primary_color' => '#112233',
            'border_radius' => 'rounded-2xl',
            'header_style' => 'static',
        ])->assertRedirect(route('admin.visual-editor.index', ['page' => 'beranda']));

        $section->refresh();
        $this->assertSame('Judul Baru', $section->title);
        $this->assertSame(5, $section->sort_order);
        $this->assertSame('cloud', $section->extra_data['icon']);
        $this->assertSame('centered', $section->extra_data['layout_variant']);

        $settings = SiteSetting::first();
        $this->assertSame('#112233', $settings->primary_color);
        $this->assertSame('rounded-2xl', $settings->border_radius);
        $this->assertSame('static', $settings->header_style);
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
