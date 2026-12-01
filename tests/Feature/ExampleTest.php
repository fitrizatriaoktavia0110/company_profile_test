<?php

namespace Tests\Feature;

use Database\Seeders\InitialContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(InitialContentSeeder::class);
    }

    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Take your business to the next level.')
            ->assertSee('Simply Information Plantation (SIP)');
    }

    public function test_about_page_renders_company_profile_and_culture_content(): void
    {
        $response = $this->get('/tentang');

        $response->assertOk()
            ->assertSee('Profil Perusahaan')
            ->assertSee('Corporate Culture')
            ->assertSee('assets/images/planet.png');
    }

    public function test_services_page_renders_service_content(): void
    {
        $response = $this->get('/layanan');

        $response->assertOk()
            ->assertSee('Our Services / Layanan Kami')
            ->assertSee('ERP Developer');
    }

    public function test_portfolio_page_renders_product_content(): void
    {
        $response = $this->get('/portofolio');

        $response->assertOk()
            ->assertSee('OUR PRODUCTS')
            ->assertSee('Simply Information Plantation (SIP)')
            ->assertSee('PT. Herfinta F &amp; P', false);
    }

    public function test_career_page_renders_career_content(): void
    {
        $response = $this->get('/karir');

        $response->assertOk()
            ->assertSee('Karir &amp; Kolaborasi', false)
            ->assertSee('Bergabunglah bersama tim rekayasa perangkat lunak')
            ->assertSee('Software Engineer')
            ->assertSee('assets/images/top-down-team.png');
    }

    public function test_contact_page_renders_contact_details_and_form(): void
    {
        $response = $this->get('/kontak');

        $response->assertOk()
            ->assertSee('Contact Us')
            ->assertSee('Kirim Pesan')
            ->assertSee('Kunjungi Kami');
    }

    public function test_contact_form_stores_message_as_unread(): void
    {
        $response = $this->from('/kontak')->post('/kontak', [
            'sender_name' => 'Budi Santoso',
            'sender_email' => 'budi@example.com',
            'message' => 'Saya ingin berkonsultasi mengenai ERP perkebunan.',
        ]);

        $response->assertRedirect('/kontak')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'sender_name' => 'Budi Santoso',
            'sender_email' => 'budi@example.com',
            'status' => 'unread',
        ]);
    }

    public function test_contact_form_rejects_invalid_input(): void
    {
        $response = $this->from('/kontak')->post('/kontak', [
            'sender_name' => '',
            'sender_email' => 'bukan-email',
            'message' => '',
        ]);

        $response->assertRedirect('/kontak')
            ->assertSessionHasErrors(['sender_name', 'sender_email', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_custom_page_renders_sections_from_database(): void
    {
        $page = \App\Models\Page::create([
            'title' => 'Halaman Uji',
            'slug' => 'halaman-uji',
            'is_published' => true,
        ]);
        $page->sections()->create([
            'section_key' => 'profil',
            'title' => 'Sejarah Singkat',
            'content' => "Baris pertama\nBaris kedua",
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->get('/halaman-uji');

        $response->assertOk()
            ->assertSee('Halaman Uji')
            ->assertSee('Sejarah Singkat')
            ->assertSee('Baris pertama');
    }

    public function test_unpublished_custom_page_returns_not_found(): void
    {
        \App\Models\Page::create([
            'title' => 'Halaman Draft',
            'slug' => 'halaman-draft',
            'is_published' => false,
        ]);

        $this->get('/halaman-draft')->assertNotFound();
    }
}
