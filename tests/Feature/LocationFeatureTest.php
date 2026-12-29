<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\City;
use App\Models\DeliveryZone;
use App\Models\Governorate;
use App\Models\Store;
use App\Services\StoreContext;
use Database\Seeders\LocationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocationFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_location_seeder_keeps_only_the_four_supported_governorates(): void
    {
        Governorate::query()->create([
            'name' => 'Dakahlia',
            'slug' => 'dakahlia',
            'code' => 'DAK',
            'is_active' => true,
        ]);

        $this->seed(LocationSeeder::class);
        $this->seed(LocationSeeder::class);

        $this->assertSame(
            ['Alexandria', 'Cairo', 'Giza', 'Menofia'],
            Governorate::query()->orderBy('name')->pluck('name')->all()
        );
        $this->assertDatabaseMissing('governorates', ['slug' => 'dakahlia']);
        $this->assertSame(30, City::query()->count());
        $this->assertTrue(City::query()->where('name', 'Shibin El Kom')->exists());
    }

    public function test_location_data_endpoint_returns_four_governorates_with_cities_and_zones(): void
    {
        $this->seed(LocationSeeder::class);

        $cairo = Governorate::query()->where('slug', 'cairo')->firstOrFail();
        $maadi = City::query()->where('governorate_id', $cairo->id)->where('slug', 'maadi')->firstOrFail();

        $zone = $this->zone([
            'governorate_id' => $cairo->id,
            'city_id' => $maadi->id,
            'city' => $maadi->name,
        ]);

        $response = $this->getJson(route('location.data'))->assertOk();
        $governorates = collect($response->json('governorates'));

        $this->assertCount(4, $governorates);
        $this->assertEqualsCanonicalizing(
            ['Cairo', 'Alexandria', 'Giza', 'Menofia'],
            $governorates->pluck('name')->all()
        );

        $cairoData = $governorates->firstWhere('slug', 'cairo');
        $maadiData = collect($cairoData['cities'])->firstWhere('slug', 'maadi');
        $this->assertNotNull($maadiData);
        $this->assertSame($zone->id, $maadiData['zones'][0]['id']);
        $this->assertSame('QuickHub Test', $maadiData['zones'][0]['hub']);

        $this->getJson(route('location.governorates'))
            ->assertOk()
            ->assertJsonCount(4, 'governorates');
    }

    public function test_setting_location_persists_session_and_updates_cart_zone(): void
    {
        $this->seed(LocationSeeder::class);

        $cairo = Governorate::query()->where('slug', 'cairo')->firstOrFail();
        $maadi = City::query()->where('governorate_id', $cairo->id)->where('slug', 'maadi')->firstOrFail();
        $zone = $this->zone([
            'governorate_id' => $cairo->id,
            'city_id' => $maadi->id,
            'city' => $maadi->name,
        ]);

        $this->post(route('location.set'), [
            'governorate_id' => $cairo->id,
            'city_id' => $maadi->id,
            'delivery_zone_id' => $zone->id,
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame($cairo->id, session('quickman_governorate_id'));
        $this->assertSame($maadi->id, session('quickman_city_id'));
        $this->assertSame($zone->id, session('quickman_delivery_zone_id'));

        $cart = Cart::query()->firstOrFail();
        $this->assertSame($zone->id, $cart->delivery_zone_id);

        $this->getJson(route('location.data'))
            ->assertOk()
            ->assertJsonPath('selected.governorate_id', $cairo->id)
            ->assertJsonPath('selected.city_id', $maadi->id)
            ->assertJsonPath('selected.delivery_zone_id', $zone->id);
    }

    public function test_setting_location_can_resolve_a_zone_from_the_selected_city(): void
    {
        $this->seed(LocationSeeder::class);

        $cairo = Governorate::query()->where('slug', 'cairo')->firstOrFail();
        $maadi = City::query()->where('governorate_id', $cairo->id)->where('slug', 'maadi')->firstOrFail();
        $zone = $this->zone([
            'governorate_id' => $cairo->id,
            'city_id' => $maadi->id,
            'city' => $maadi->name,
        ]);

        $this->post(route('location.set'), [
            'governorate_id' => $cairo->id,
            'city_id' => $maadi->id,
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame($zone->id, session('quickman_delivery_zone_id'));
        $this->assertSame($zone->id, Cart::query()->firstOrFail()->delivery_zone_id);
    }

    public function test_city_must_belong_to_the_selected_governorate(): void
    {
        $this->seed(LocationSeeder::class);

        $cairo = Governorate::query()->where('slug', 'cairo')->firstOrFail();
        $alexandria = Governorate::query()->where('slug', 'alexandria')->firstOrFail();
        $smouha = City::query()->where('governorate_id', $alexandria->id)->where('slug', 'smouha')->firstOrFail();

        $this->from(route('home'))
            ->post(route('location.set'), [
                'governorate_id' => $cairo->id,
                'city_id' => $smouha->id,
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors('city_id');

        $this->assertNull(session('quickman_governorate_id'));
        $this->assertNull(session('quickman_city_id'));
    }

    public function test_zone_must_belong_to_the_current_store_and_selected_governorate(): void
    {
        $this->seed(LocationSeeder::class);

        $cairo = Governorate::query()->where('slug', 'cairo')->firstOrFail();
        $alexandria = Governorate::query()->where('slug', 'alexandria')->firstOrFail();
        $maadi = City::query()->where('governorate_id', $cairo->id)->where('slug', 'maadi')->firstOrFail();

        $foreignStore = Store::factory()->create();
        $foreignZone = $this->zone([
            'store_id' => $foreignStore->id,
            'governorate_id' => $cairo->id,
            'city_id' => $maadi->id,
            'city' => $maadi->name,
            'hub_code' => 'QH-FOREIGN-01',
        ]);

        $this->from(route('home'))
            ->post(route('location.set'), [
                'governorate_id' => $cairo->id,
                'city_id' => $maadi->id,
                'delivery_zone_id' => $foreignZone->id,
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors('delivery_zone_id');

        $localZone = $this->zone([
            'governorate_id' => $alexandria->id,
            'city_id' => null,
            'city' => 'Alexandria',
            'hub_code' => 'QH-LOCAL-02',
        ]);

        $this->from(route('home'))
            ->post(route('location.set'), [
                'governorate_id' => $cairo->id,
                'delivery_zone_id' => $localZone->id,
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors('delivery_zone_id');

        $this->assertNull(session('quickman_delivery_zone_id'));
    }

    public function test_home_and_join_page_present_the_four_governorates_and_removed_staff_sign_in_link(): void
    {
        $this->seed(LocationSeeder::class);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Cairo')
            ->assertSee('Alexandria')
            ->assertSee('Giza')
            ->assertSee('Menofia')
            ->assertSee(route('subscriptions.index'), false)
            ->assertSee(route('join.store'), false)
            ->assertSee(route('join.rider'), false)
            ->assertDontSee('Staff sign in')
            ->assertDontSee('Dakahlia')
            ->assertDontSee('Mansoura');

        $this->get(route('join.store'))
            ->assertOk()
            ->assertSee('Cairo')
            ->assertSee('Alexandria')
            ->assertSee('Giza')
            ->assertSee('Menofia')
            ->assertDontSee('Dakahlia')
            ->assertDontSee('7 governorates');
    }

    private function zone(array $overrides = []): DeliveryZone
    {
        return DeliveryZone::query()->create(array_merge([
            'store_id' => app(StoreContext::class)->id(),
            'name' => 'Maadi',
            'city' => 'Maadi',
            'hub_name' => 'QuickHub Test',
            'hub_code' => 'QH-LOC-'.fake()->unique()->numerify('###'),
            'delivery_fee' => 20,
            'min_order_amount' => 0,
            'free_delivery_threshold' => 450,
            'eta_minutes' => 20,
            'is_active' => true,
        ], $overrides));
    }
}
