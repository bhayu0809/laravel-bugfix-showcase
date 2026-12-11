<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTotalTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_total_counts_item_quantity(): void
    {
        $order = Order::factory()->create();
        OrderItem::factory()->for($order)->create(['unit_price_cents' => 1500, 'quantity' => 3]);
        OrderItem::factory()->for($order)->create(['unit_price_cents' => 1000, 'quantity' => 1]);

        $this->assertSame(5500, $order->fresh()->totalCents());
    }

    public function test_orders_page_shows_the_correct_total(): void
    {
        $order = Order::factory()->create();
        OrderItem::factory()->for($order)->create(['unit_price_cents' => 1500, 'quantity' => 3]);

        $this->get('/orders')->assertOk()->assertSee('$45.00');
    }
}
