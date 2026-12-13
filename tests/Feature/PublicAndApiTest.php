<?php

namespace Tests\Feature;

use App\Mail\NewContactSubmissionMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicAndApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_and_seo_endpoints_return_success(): void
    {
        $this->get('/')->assertOk();
        $this->get('/details')->assertOk();
        $this->get('/robots.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=utf-8');
        $this->get('/sitemap.xml')->assertOk();
    }

    public function test_admin_requires_authentication(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/login')->assertOk();
    }

    public function test_public_api_content_endpoints_return_expected_structure(): void
    {
        $this->getJson('/api/features')
            ->assertOk()
            ->assertJsonStructure(['success', 'features', 'sections'])
            ->assertJson(['success' => true]);

        $this->getJson('/api/site-content')
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->getJson('/api/feature-cards')
            ->assertOk()
            ->assertJsonStructure(['success', 'cards'])
            ->assertJson(['success' => true]);
    }

    public function test_contact_api_validates_and_persists_submission(): void
    {
        Mail::fake();

        $this->postJson('/api/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'subject' => '',
            'message' => '',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);

        $this->postJson('/api/contact', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'subject' => 'Website Inquiry',
            'message' => 'Hello, I would like to discuss a new project.',
        ])->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('contact_submissions', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'subject' => 'Website Inquiry',
        ]);

        Mail::assertSent(NewContactSubmissionMail::class);
    }
}
