<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Category;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Notifications\OrderConfirmationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_place_a_cash_on_delivery_order(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $zone = $this->createZone();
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

        $this->actingAs($user)->post(route('cart.add', $product), ['quantity' => 2]);

        $this->actingAs($user)
            ->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('Checkout');

        $this->actingAs($user)
            ->post(route('checkout.store'), [
                'address_id' => $address->id,
                'delivery_zone_id' => $zone->id,
                'delivery_type' => 'quick_now',
                'payment_method' => 'cod',
                'tip_amount' => 0,
            ])
            ->assertRedirect();

        $order = Order::query()->firstOrFail();

        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame(PaymentMethod::CashOnDelivery, $order->payment_method);
        $this->assertEquals(220.0, (float) $order->total);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'line_total' => 200,
        ]);
        $this->assertSame(8, $product->fresh()->stock_quantity);
        $this->assertDatabaseCount('cart_items', 0);

        Notification::assertSentTo($user, OrderConfirmationNotification::class);
    }

    public function test_checkout_requires_delivery_and_payment_details(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('checkout.store'), [])
            ->assertSessionHasErrors(['address_id', 'delivery_zone_id', 'delivery_type', 'payment_method']);
    }

    public function test_customer_can_view_only_their_own_orders(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $zone = $this->createZone();

        $order = Order::factory()->create([
            'user_id' => $owner->id,
            'delivery_zone_id' => $zone->id,
            'status' => OrderStatus::Confirmed,
        ]);

        $this->actingAs($owner)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee($order->order_number);

        $this->actingAs($other)
            ->get(route('orders.show', $order))
            ->assertForbidden();
    }

    private function createZone(): DeliveryZone
    {
        return DeliveryZone::query()->create([
            'name' => 'Maadi',
            'city' => 'Cairo',
            'hub_name' => 'QuickHub Degla',
            'hub_code' => 'QH-TEST-01',
            'delivery_fee' => 20,
            'min_order_amount' => 0,
            'free_delivery_threshold' => 450,
            'eta_minutes' => 20,
            'is_active' => true,
        ]);
    }
}
