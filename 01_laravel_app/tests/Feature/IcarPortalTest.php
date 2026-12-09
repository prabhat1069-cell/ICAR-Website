<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\SeedVariety;
use App\Models\CitizenGrievance;

class IcarPortalTest extends TestCase
{
    /**
     * Test home page returns 200 and enforces CERT-In security headers.
     */
    public function test_home_page_loads_with_security_headers(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'geolocation=(), camera=(), microphone=()');
        $response->assertSee('National Mission on High Yielding Seeds');
        $response->assertSee('Collaborating ICAR Centres &amp; SAUs', false);
        $response->assertSee('class="home-page"', false);
        $response->assertSee('Popular portal sections');
        $response->assertSee('News &amp; Highlights', false);
        $response->assertSee('assets/images/india-crop-map-ref.jpg');
    }

    /**
     * Test About Mission page.
     */
    public function test_about_page_loads(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
        $response->assertSee('About the National Mission on High Yielding Seeds');
        $response->assertSee('Seed Multiplication Chain');
        $response->assertSee('ICAR-IIMR, Ludhiana');
    }

    /**
     * Test Variety Database registry and search filter.
     */
    public function test_variety_database_page_and_filtering(): void
    {
        $response = $this->get('/varieties');
        $response->assertStatus(200);
        $response->assertSee('National Seed Variety Database &amp; Registry', false);
        $response->assertSee('Pusa Vivek QPM 9');

        // Test search filter query
        $filterResponse = $this->get('/varieties?category=biofortified_vitA');
        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('Pusa Vivek QPM 9');
    }

    /**
     * Test Variety detail view.
     */
    public function test_variety_detail_page(): void
    {
        $variety = SeedVariety::first();
        $this->assertNotNull($variety);

        $response = $this->get('/varieties/' . $variety->id);
        $response->assertStatus(200);
        $response->assertSee($variety->variety_name);
        $response->assertSee($variety->yield_potential);
    }

    /**
     * Test Research and Innovation page.
     */
    public function test_research_page_loads(): void
    {
        $response = $this->get('/research');

        $response->assertStatus(200);
        $response->assertSee('Cutting-Edge Seed Research &amp; Technological Innovation', false);
        $response->assertSee('Speed Breeding');
        $response->assertSee('All India Coordinated Research Projects');
    }

    /**
     * Test Official Documents repository.
     */
    public function test_documents_page_loads(): void
    {
        $response = $this->get('/documents');

        $response->assertStatus(200);
        $response->assertSee('Official Document Repository &amp; Circulars', false);
        $response->assertSee('SHA-256');
    }

    /**
     * Test Statistics Dashboard.
     */
    public function test_dashboard_page_loads(): void
    {
        $response = $this->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('National Mission Statistics &amp; Performance Dashboard', false);
        $response->assertSee('Notified Maize Varieties');
        $response->assertSee('Switch to Accessible Tables');
    }

    /**
     * Test Grievance form loading and submission.
     */
    public function test_grievance_page_and_submission(): void
    {
        $response = $this->get('/grievance');
        $response->assertStatus(200);
        $response->assertSee('Citizen Grievance &amp; Farmer Redressal Portal', false);

        // Submit new grievance
        $postData = [
            'complainant_name' => 'Harpreet Singh',
            'contact_info' => 'harpreet.farmer@gmail.com',
            'state_region' => 'Punjab',
            'category' => 'Seed Quality / Germination Failure',
            'subject' => 'Trial lot germination test query',
            'detailed_description' => 'Tested 100 seeds from batch PB-26-889. Only 65 germinated after 7 days.',
        ];

        $postResponse = $this->post('/grievance', $postData);
        $postResponse->assertSessionHas('success');
        $postResponse->assertRedirect();

        $this->assertDatabaseHas('citizen_grievances', [
            'complainant_name' => 'Harpreet Singh',
            'state_region' => 'Punjab',
            'category' => 'Seed Quality / Germination Failure',
        ]);
    }

    /**
     * Test Policies page renders all 8 GIGW 3.0 policies.
     */
    public function test_policies_page_loads(): void
    {
        $response = $this->get('/policies');

        $response->assertStatus(200);
        $response->assertSee('1. Accessibility Statement');
        $response->assertSee('2. Copyright Policy');
        $response->assertSee('3. Privacy Policy');
        $response->assertSee('4. Hyperlinking Policy');
        $response->assertSee('5. Terms of Use');
        $response->assertSee('6. Content Archival Policy');
        $response->assertSee('7. Content Review Policy');
        $response->assertSee('8. Cybersecurity Policy');
    }

    /**
     * Test HTML Sitemap and XML Sitemap.
     */
    public function test_sitemap_html_and_xml(): void
    {
        $htmlResponse = $this->get('/sitemap');
        $htmlResponse->assertStatus(200);
        $htmlResponse->assertSee('Website Hierarchical Sitemap');

        $xmlResponse = $this->get('/sitemap.xml');
        $xmlResponse->assertStatus(200);
        $xmlResponse->assertHeader('Content-Type', 'text/xml; charset=UTF-8');
        $xmlResponse->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false);
        $xmlResponse->assertSee('<urlset', false);
    }

    /**
     * Test JSON API endpoints.
     */
    public function test_api_endpoints(): void
    {
        $varietiesApi = $this->getJson('/api/varieties');
        $varietiesApi->assertStatus(200);
        $varietiesApi->assertJsonStructure([
            '*' => ['id', 'code', 'variety', 'category', 'season', 'yieldPotential', 'maturityDays']
        ]);

        $centresApi = $this->getJson('/api/centres');
        $centresApi->assertStatus(200);

        $noticesApi = $this->getJson('/api/notices');
        $noticesApi->assertStatus(200);

        $statsApi = $this->getJson('/api/stats');
        $statsApi->assertStatus(200);
        $statsApi->assertJsonStructure([
            'totalVarieties',
            'biofortified',
            'participatingInstitutes',
            'kvkCentres',
        ]);
    }
}

