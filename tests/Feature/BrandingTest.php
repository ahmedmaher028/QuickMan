<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_brand_assets_exist_and_are_referenced_across_layouts(): void
    {
        foreach ([
            'public/favicon.svg',
            'public/assets/images/quickman-mark.svg',
            'public/assets/images/quickman-logo.svg',
            'public/assets/images/quickman-logo-light.svg',
        ] as $asset) {
            $this->assertFileExists(base_path($asset));
        }

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('favicon.svg')
            ->assertSee('assets/images/quickman-mark.svg');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('assets/images/quickman-mark.svg');

        $admin = User::factory()->create(['role' => UserRole::Admin, 'is_active' => true]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('assets/images/quickman-mark.svg');
    }
}
