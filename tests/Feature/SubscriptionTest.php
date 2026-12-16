<?php

namespace Tests\Feature;

use App\Models\Subscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_start_a_food_basket_subscription_via_whatsapp(): void
    {
        Subscription::create([
            'name' => 'Family Basket',
            'description' => 'A basket for families.',
            'price' => 70000,
            'delivery_frequency' => 'Monthly',
            'features' => ['Fresh produce'],
        ]);

        $this->get(route('subscriptions.index'))
            ->assertOk()
            ->assertSee('Subscribe via WhatsApp')
            ->assertDontSee('Login to Subscribe')
            ->assertSee('₦70,000')
            ->assertSee('2348102984114', false);
    }
}
