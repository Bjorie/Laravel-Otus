<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Basket>
 */
class BasketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

    $product = Product::factory();
    $data_product = $product->make();

        return [
            //
            'order_id' => Order::factory(),
            'price' => $this->faker->numberBetween(1, 65535),
            'product_id' => $product,
            'name' => $data_product['name'],
            'price_with_discount' => $this->faker->numberBetween(1, 65535),
            'quantity' =>  $this->faker->numberBetween(1, 65535)

        ];
    }
}
