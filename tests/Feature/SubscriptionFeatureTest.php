<?php

namespace Tests\Feature;

use App\Enums\DeliveryType;
use App\Enums\UserRole;
use App\Models\Cart;
use App\Models\Category;
use App\Models\DeliveryZone;
use App\Models\Product;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Services\CheckoutCalculator;
use App\Services\StoreContext;
use App\Services\SubscriptionService;
use Database\Seeders\SubscriptionPlanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SubscriptionFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_subscriptions_page_lists_monthly_and_yearly_plans(): void
    {
        $this->seed(SubscriptionPlanSeeder::class);

        $this->get(route('subscriptions.index'))
            ->assertOk()
            ->assertSee('QuickPass Monthly')
            ->assertSee('QuickPass Plus Monthly')
            ->assertSee('QuickPass Yearly')
            ->assertSee('QuickPass Plus Yearly')
            ->assertSee('Monthly')
            ->assertSee('Yearly')
            ->assertSee('Free delivery');
    }

    public function test_unverified_customer_cannot_subscribe(): void
    {
        $plan = $this->plan();
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->post(route('subscriptions.subscribe', $plan))
            ->assertRedirect(route('verification.notice'));

        $this->assertDatabaseCount('subscriptions', 0);
        $this->assertFalse($user->fresh()->is_quickpass_member);
    }

    public function test_verified_customer_can_subscribe_and_quickpass_flags_are_mirrored(): void
    {
        $plan = $this->plan();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('subscriptions.subscribe', $plan), ['auto_renew' => 1])
            ->assertRedirect(route('account.index').'#subscription')
            ->assertSessionHas('success');

        $subscription = Subscription::query()->withoutGlobalScope('store')->firstOrFail();

        $this->assertSame($user->id, $subscription->user_id);
        $this->assertSame($plan->id, $subscription->subscription_plan_id);
        $this->assertSame(app(StoreContext::class)->id(), $subscription->store_id);
        $this->assertSame('active', $subscription->status);
        $this->assertSame('card', $subscription->payment_method);
        $this->assertTrue($subscription->auto_renew);
        $this->assertEquals(149.0, (float) $subscription->price_paid);
        $this->assertTrue($subscription->ends_at->between(now()->addDays(29), now()->addDays(31)));

        $user->refresh();
        $this->assertTrue($user->is_quickpass_member);
        $this->assertTrue($user->isActiveQuickPass());
        $this->assertNotNull($user->quickpass_expires_at);

        $this->actingAs($user)
            ->get(route('account.index'))
            ->assertOk()
            ->assertSee('QuickPass Test')
            ->assertSee('Active');
    }

    public function test_subscribing_to_a_new_plan_expires_the_previous_plan(): void
    {
        $monthly = $this->plan();
        $yearly = $this->plan([
            'name' => 'QuickPass Test Yearly',
            'slug' => 'quickpass-test-yearly',
            'billing_cycle' => 'yearly',
            'price' => 1490.00,
            'duration_days' => 365,
            'discount_percent' => 15.00,
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('subscriptions.subscribe', $monthly))
            ->assertRedirect();

        $this->actingAs($user)
            ->post(route('subscriptions.subscribe', $yearly))
            ->assertRedirect();

        $subscriptions = Subscription::query()
            ->withoutGlobalScope('store')
            ->where('user_id', $user->id)
            ->orderBy('id')
            ->get();

        $this->assertCount(2, $subscriptions);
        $this->assertSame('expired', $subscriptions[0]->status);
        $this->assertSame('active', $subscriptions[1]->status);
        $this->assertSame($yearly->id, $subscriptions[1]->subscription_plan_id);
        $this->assertTrue($user->fresh()->quickpass_expires_at->greaterThan(now()->addDays(300)));
    }

    public function test_subscriber_checkout_applies_discount_and_free_delivery(): void
    {
        Notification::fake();

        $plan = $this->plan();
        $user = User::factory()->create();
        $zone = $this->zone();
        $category = Category::query()->create(['name' => 'Bakery', 'is_active' => true]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Butter Croissant Box',
            'price' => 100,
            'stock_quantity' => 10,
        ]);

        $address = $user->addresses()->create([
            'delivery_zone_id' => $zone->id,
            'label' => 'Home',
            'street' => '9 Road 231',
            'building' => '12',
            'is_default' => true,
        ]);

        $subscription = app(SubscriptionService::class)->activate($user, $plan);

        $this->actingAs($user)->post(route('cart.add', $product), ['quantity' => 2]);

        $this->actingAs($user)
            ->post(route('checkout.store'), [
                'address_id' => $address->id,
                'delivery_zone_id' => $zone->id,
                'delivery_type' => 'quick_now',
                'payment_method' => 'cod',
                'tip_amount' => 0,
            ])
            ->assertRedirect();

        $order = $user->orders()->firstOrFail();

        $this->assertEquals(200.0, (float) $order->subtotal);
        $this->assertEquals(20.0, (float) $order->subscription_discount_amount);
        $this->assertEquals(0.0, (float) $order->delivery_fee);
        $this->assertEquals(180.0, (float) $order->total);
        $this->assertSame($subscription->id, $order->subscription_id);
    }

    public function test_cancelled_subscription_keeps_benefits_until_period_end_then_expires(): void
    {
        $plan = $this->plan();
        $user = User::factory()->create();
        $zone = $this->zone();
        $category = Category::query()->create(['name' => 'Bakery', 'is_active' => true]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 100,
            'stock_quantity' => 10,
        ]);

        $subscription = app(SubscriptionService::class)->activate($user, $plan);

        $this->actingAs($user)
            ->post(route('subscriptions.cancel', $subscription))
            ->assertRedirect(route('account.index').'#subscription')
            ->assertSessionHas('success');

        $subscription->refresh();
        $this->assertSame('cancelled', $subscription->status);
        $this->assertNotNull($subscription->cancelled_at);
        $this->assertFalse($subscription->auto_renew);
        $this->assertTrue($subscription->providesBenefits());
        $this->assertSame($subscription->id, $user->activeSubscription()?->id);

        $this->actingAs($user)->post(route('cart.add', $product), ['quantity' => 2]);
        $cart = Cart::query()->where('user_id', $user->id)->firstOrFail();
        $calculator = app(CheckoutCalculator::class);

        $activeSummary = $calculator->calculate($cart, DeliveryType::QuickNow, $zone, null, $user);
        $this->assertEquals(20.0, $activeSummary['subscription_discount_amount']);
        $this->assertEquals(0.0, $activeSummary['delivery_fee']);
        $this->assertEquals(180.0, $activeSummary['total']);

        $subscription->update(['ends_at' => now()->subDay()]);
        $user->refresh();

        $this->assertNull($user->activeSubscription());

        $expiredSummary = $calculator->calculate($cart, DeliveryType::QuickNow, $zone, null, $user);
        $this->assertEquals(0.0, $expiredSummary['subscription_discount_amount']);
        $this->assertEquals(20.0, $expiredSummary['delivery_fee']);
        $this->assertEquals(220.0, $expiredSummary['total']);
    }

    public function test_customer_cannot_cancel_another_users_subscription(): void
    {
        $plan = $this->plan();
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $subscription = app(SubscriptionService::class)->activate($owner, $plan);

        $this->actingAs($other)
            ->post(route('subscriptions.cancel', $subscription))
            ->assertForbidden();

        $this->assertSame('active', $subscription->fresh()->status);
    }

    public function test_admin_subscriptions_page_lists_plans_and_active_subscribers(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $plan = $this->plan();
        $subscriber = User::factory()->create(['name' => 'Mariam Subscriber']);
        app(SubscriptionService::class)->activate($subscriber, $plan);

        $this->actingAs($admin)
            ->get(route('admin.subscriptions.index'))
            ->assertOk()
            ->assertSee('QuickPass subscriptions')
            ->assertSee('QuickPass Test')
            ->assertSee('Mariam Subscriber')
            ->assertSee('Subscription plans')
            ->assertSee('data-theme-toggle', false);
    }

    private function plan(array $overrides = []): SubscriptionPlan
    {
        return SubscriptionPlan::query()->create(array_merge([
            'name' => 'QuickPass Test',
            'slug' => 'quickpass-test',
            'billing_cycle' => 'monthly',
            'price' => 149.00,
            'duration_days' => 30,
            'discount_percent' => 10.00,
            'free_delivery' => true,
            'perks' => ['Free delivery', '10% off'],
            'is_active' => true,
            'is_popular' => false,
            'sort_order' => 1,
        ], $overrides));
    }

    private function zone(): DeliveryZone
    {
        return DeliveryZone::query()->create([
            'name' => 'Maadi',
            'city' => 'Cairo',
            'hub_name' => 'QuickHub Degla',
            'hub_code' => 'QH-SUB-01',
            'delivery_fee' => 20,
            'min_order_amount' => 0,
            'free_delivery_threshold' => 450,
            'eta_minutes' => 20,
            'is_active' => true,
        ]);
    }
}
