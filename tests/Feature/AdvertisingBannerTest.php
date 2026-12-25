<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Banner;
use App\Models\User;
use Database\Seeders\MarketingSeeder;
use Database\Seeders\StoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdvertisingBannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_shows_only_live_banners_for_each_placement_in_sort_order(): void
    {
        $this->makeBanner('Live Hero Campaign', 'hero', 5, [
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
        ]);
        $this->makeBanner('Scheduled Hero Campaign', 'hero', 0, [
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDays(3),
        ]);
        $this->makeBanner('Expired Hero Campaign', 'hero', 0, [
            'starts_at' => now()->subDays(4),
            'ends_at' => now()->subDay(),
        ]);
        $this->makeBanner('Hidden Hero Campaign', 'hero', 0, ['is_active' => false]);

        $this->makeBanner('Promo Later Campaign', 'promo', 20, ['starts_at' => now()->subDay()]);
        $this->makeBanner('Promo Earlier Campaign', 'promo', 10, ['ends_at' => now()->addDay()]);
        $this->makeBanner('Promo Expired Campaign', 'promo', 1, ['ends_at' => now()->subMinute()]);

        $this->makeBanner('Shop Banner Live', 'shop', 2, [
            'badge_text' => 'Fresh picks',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addWeek(),
        ]);
        $this->makeBanner('Shop Banner Scheduled', 'shop', 0, ['starts_at' => now()->addDay()]);
        $this->makeBanner('Shop Banner Expired', 'shop', 0, ['ends_at' => now()->subHour()]);

        $this->makeBanner('Offers Banner Live', 'offers', 1, [
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addWeek(),
        ]);
        $this->makeBanner('Offers Banner Hidden', 'offers', 0, ['is_active' => false]);
        $this->makeBanner('Offers Banner Scheduled', 'offers', 0, ['starts_at' => now()->addDay()]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Live Hero Campaign')
            ->assertDontSee('Scheduled Hero Campaign')
            ->assertDontSee('Expired Hero Campaign')
            ->assertDontSee('Hidden Hero Campaign')
            ->assertSeeInOrder(['Promo Earlier Campaign', 'Promo Later Campaign'])
            ->assertDontSee('Promo Expired Campaign');

        $this->get(route('shop.index'))
            ->assertOk()
            ->assertSee('Shop Banner Live')
            ->assertSee('Fresh picks')
            ->assertDontSee('Shop Banner Scheduled')
            ->assertDontSee('Shop Banner Expired')
            ->assertDontSee('Offers Banner Live');

        $this->get(route('offers.index'))
            ->assertOk()
            ->assertSee('Offers Banner Live')
            ->assertDontSee('Offers Banner Hidden')
            ->assertDontSee('Offers Banner Scheduled')
            ->assertDontSee('Shop Banner Live');
    }

    public function test_admin_can_create_banner_with_placement_schedule_and_image(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin, 'is_active' => true]);
        $disk = (string) config('quickman.uploads.disk', 'public');
        Storage::fake($disk);

        $this->actingAs($admin)
            ->post(route('admin.banners.store'), [
                'title' => 'Spring Market Campaign',
                'subtitle' => 'Fresh produce boxes for the season.',
                'badge_text' => 'Seasonal',
                'cta_label' => 'Shop the market',
                'cta_url' => '/shop',
                'placement' => 'shop',
                'bg_gradient' => 'linear-gradient(125deg, #14532D 0%, #1F6F50 60%, #34A36B 100%)',
                'sort_order' => 5,
                'starts_at' => now()->addHour()->format('Y-m-d\TH:i'),
                'ends_at' => now()->addDays(5)->format('Y-m-d\TH:i'),
                'is_active' => 1,
                'image' => UploadedFile::fake()->create('campaign.jpg', 120, 'image/jpeg'),
            ])
            ->assertRedirect(route('admin.banners.index'));

        $banner = Banner::query()->where('title', 'Spring Market Campaign')->firstOrFail();

        $this->assertSame('shop', $banner->placement);
        $this->assertSame(5, $banner->sort_order);
        $this->assertTrue($banner->is_active);
        $this->assertNotNull($banner->starts_at);
        $this->assertNotNull($banner->ends_at);
        $this->assertStringStartsWith('banners/', $banner->image_path);
        Storage::disk($disk)->assertExists($banner->image_path);

        $this->actingAs($admin)
            ->get(route('admin.banners.index'))
            ->assertOk()
            ->assertSee('Spring Market Campaign')
            ->assertSee('Shop banner')
            ->assertSee('Scheduled');

        $this->actingAs($admin)
            ->get(route('admin.banners.edit', $banner))
            ->assertOk()
            ->assertSee('Spring Market Campaign')
            ->assertSee('Save changes');
    }

    public function test_admin_can_update_banner_and_replace_or_remove_its_image(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin, 'is_active' => true]);
        $disk = (string) config('quickman.uploads.disk', 'public');
        Storage::fake($disk);
        Storage::disk($disk)->put('banners/old-campaign.jpg', 'old-image');

        $banner = $this->makeBanner('Original Banner', 'promo', 1, [
            'image_path' => 'banners/old-campaign.jpg',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.banners.update', $banner), [
                'title' => 'Updated Offers Banner',
                'subtitle' => 'Now on the offers page.',
                'badge_text' => 'Fresh offer',
                'cta_label' => 'View offers',
                'cta_url' => '/offers',
                'placement' => 'offers',
                'bg_gradient' => 'linear-gradient(125deg, #0F3D33 0%, #0F766E 70%, #149487 100%)',
                'sort_order' => 3,
                'starts_at' => now()->subHour()->format('Y-m-d\TH:i'),
                'ends_at' => now()->addDays(5)->format('Y-m-d\TH:i'),
                'is_active' => 1,
                'image' => UploadedFile::fake()->create('replacement.jpg', 100, 'image/jpeg'),
            ])
            ->assertRedirect(route('admin.banners.index'));

        $banner->refresh();

        $this->assertSame('Updated Offers Banner', $banner->title);
        $this->assertSame('offers', $banner->placement);
        $this->assertSame(3, $banner->sort_order);
        $this->assertStringStartsWith('banners/', $banner->image_path);
        $this->assertNotSame('banners/old-campaign.jpg', $banner->image_path);
        Storage::disk($disk)->assertMissing('banners/old-campaign.jpg');
        Storage::disk($disk)->assertExists($banner->image_path);

        $replacementPath = $banner->image_path;

        $this->actingAs($admin)
            ->put(route('admin.banners.update', $banner), [
                'title' => $banner->title,
                'subtitle' => $banner->subtitle,
                'badge_text' => $banner->badge_text,
                'cta_label' => $banner->cta_label,
                'cta_url' => $banner->cta_url,
                'placement' => 'offers',
                'bg_gradient' => $banner->bg_gradient,
                'sort_order' => 3,
                'starts_at' => $banner->starts_at->format('Y-m-d\TH:i'),
                'ends_at' => $banner->ends_at->format('Y-m-d\TH:i'),
                'is_active' => 1,
                'remove_image' => 1,
            ])
            ->assertRedirect(route('admin.banners.index'));

        $this->assertNull($banner->fresh()->image_path);
        Storage::disk($disk)->assertMissing($replacementPath);
    }

    public function test_admin_can_toggle_and_delete_banner_with_its_image(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin, 'is_active' => true]);
        $disk = (string) config('quickman.uploads.disk', 'public');
        Storage::fake($disk);
        Storage::disk($disk)->put('banners/delete-me.jpg', 'image');

        $banner = $this->makeBanner('Toggle Campaign', 'promo', 1, [
            'image_path' => 'banners/delete-me.jpg',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.banners.toggle', $banner))
            ->assertRedirect();

        $this->assertFalse($banner->fresh()->is_active);

        $this->actingAs($admin)
            ->post(route('admin.banners.toggle', $banner))
            ->assertRedirect();

        $this->assertTrue($banner->fresh()->is_active);

        $this->actingAs($admin)
            ->delete(route('admin.banners.destroy', $banner))
            ->assertRedirect();

        $this->assertDatabaseMissing('banners', ['id' => $banner->id]);
        Storage::disk($disk)->assertMissing('banners/delete-me.jpg');
    }

    public function test_banner_validation_rejects_invalid_placement_dates_and_files(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin, 'is_active' => true]);

        $this->actingAs($admin)
            ->post(route('admin.banners.store'), [
                'title' => 'Invalid Banner',
                'cta_label' => 'Shop',
                'cta_url' => '/shop',
                'placement' => 'sidebar',
                'starts_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
                'ends_at' => now()->addDay()->format('Y-m-d\TH:i'),
                'image' => UploadedFile::fake()->create('notes.pdf', 50, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['placement', 'ends_at', 'image']);

        $this->assertDatabaseCount('banners', 0);
    }

    public function test_marketing_seeder_publishes_live_banners_across_placements(): void
    {
        $this->seed(StoreSeeder::class);
        $this->seed(MarketingSeeder::class);

        foreach (array_keys(Banner::PLACEMENTS) as $placement) {
            $this->assertTrue(
                Banner::query()->live()->placement($placement)->exists(),
                "Expected at least one live banner for the {$placement} placement."
            );
        }

        $this->assertTrue(Banner::query()->where('placement', 'promo')->whereNotNull('starts_at')->exists());
        $this->assertTrue(Banner::query()->where('placement', 'shop')->whereNotNull('image_path')->exists());

        $this->get(route('home'))->assertOk()->assertSee('Fresh groceries and bakery');
        $this->get(route('shop.index'))->assertOk()->assertSee('Fresh from the farm');
        $this->get(route('offers.index'))->assertOk()->assertSee('Grouped offers, priced to save.');
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function makeBanner(string $title, string $placement, int $sortOrder, array $attributes = []): Banner
    {
        return Banner::query()->create(array_merge([
            'title' => $title,
            'subtitle' => $title.' subtitle',
            'badge_text' => 'Featured',
            'cta_label' => 'Shop now',
            'cta_url' => '/shop',
            'bg_gradient' => 'linear-gradient(125deg, #0F3D33 0%, #0F766E 70%, #149487 100%)',
            'placement' => $placement,
            'sort_order' => $sortOrder,
            'is_active' => true,
        ], $attributes));
    }
}
