<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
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
            ->assertSee('Simply Information Plantation (SIP)');
    }

    public function test_career_page_renders_career_content(): void
    {
        $response = $this->get('/karir');

        $response->assertOk()
            ->assertSee('Karir & Kolaborasi')
            ->assertSee('Bergabunglah bersama tim rekayasa perangkat lunak')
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
}
