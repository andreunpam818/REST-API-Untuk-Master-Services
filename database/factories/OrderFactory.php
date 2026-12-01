<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_number' => fake()->unique()->bothify('ORD-####'),
            'customer_id' => Customer::factory(),
            'service_id' => Service::factory(),
            'total_price' => fake()->randomFloat(2, 1000, 999999),
            'order_date' => fake()->date(),
            'status' => fake()->randomElement(array_keys(Order::STATUSES)),
        ];
    }
}
