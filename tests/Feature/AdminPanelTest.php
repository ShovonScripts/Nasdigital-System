<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_admin_pages_render_without_errors(): void
    {
        $admin = User::factory()->create([
            'name' => 'Test Admin',
            'email' => 'admin-test@nasdigital.uk',
            'is_admin' => true,
        ]);

        $routes = [
            'admin.dashboard',
            'admin.features.edit',
            'admin.features.pills',
            'admin.features.cards.index',
            'admin.features.cards.create',
            'admin.site-content.hero',
            'admin.site-content.socials',
            'admin.site-content.coffee',
            'admin.site-content.links.index',
            'admin.site-content.links.create',
            'admin.site-settings.edit',
            'admin.knowledge.index',
            'admin.knowledge.create',
            'admin.contacts.index',
            'admin.visitors.index',
            'admin.conversations.index',
            'admin.human-requests.index',
        ];

        foreach ($routes as $name) {
            $this->actingAs($admin)
                ->get(route($name))
                ->assertOk();
        }
    }
}
