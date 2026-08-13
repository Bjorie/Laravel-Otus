<?php

namespace Tests\Feature\Api;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_get_products(): void
    {
        $response = $this->getJson('/api/products');

        $response->assertUnauthorized();
    }

    public function test_authenticated_user_can_get_products_list(): void
    {
        $user = User::factory()->create();

        Product::create([
            'name' => 'Keyboard',
            'price' => 99.90,
        ]);

        $token = $user
            ->createToken('test-token')
            ->plainTextToken;

        $response = $this
            ->withHeader(
                'Authorization',
                'Bearer '.$token
            )
            ->getJson('/api/products');

        $response
            ->assertOk()
            ->assertJsonPath(
                'data.0.name',
                'Keyboard'
            );
    }

    public function test_authenticated_user_can_show_product(): void
    {
        $user = User::factory()->create();

        $product = Product::create([
            'name' => 'Mouse',
            'price' => 49.90,
        ]);

        $token = $user
            ->createToken('test-token')
            ->plainTextToken;

        $response = $this
            ->withHeader(
                'Authorization',
                'Bearer '.$token
            )
            ->getJson(
                '/api/products/'.$product->id
            );

        $response
            ->assertOk()
            ->assertJsonPath(
                'data.name',
                'Mouse'
            );
    }

    public function test_authenticated_user_can_create_product(): void
    {
        $user = User::factory()->create();

        $token = $user
            ->createToken('test-token')
            ->plainTextToken;

        $response = $this
            ->withHeader(
                'Authorization',
                'Bearer '.$token
            )
            ->postJson('/api/products', [
                'name' => 'Monitor',
                'price' => 299.99,
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath(
                'data.name',
                'Monitor'
            );

        $this->assertDatabaseHas('products', [
            'name' => 'Monitor',
        ]);
    }

    public function test_product_creation_requires_valid_data(): void
    {
        $user = User::factory()->create();

        $token = $user
            ->createToken('test-token')
            ->plainTextToken;

        $response = $this
            ->withHeader(
                'Authorization',
                'Bearer '.$token
            )
            ->postJson('/api/products', [
                'name' => '',
                'price' => -10,
            ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'name',
                'price',
            ]);
    }

    public function test_authenticated_user_can_update_product(): void
    {
        $user = User::factory()->create();

        $product = Product::create([
            'name' => 'Old name',
            'price' => 100,
        ]);

        $token = $user
            ->createToken('test-token')
            ->plainTextToken;

        $response = $this
            ->withHeader(
                'Authorization',
                'Bearer '.$token
            )
            ->putJson(
                '/api/products/'.$product->id,
                [
                    'name' => 'New name',
                    'price' => 150,
                ]
            );

        $response
            ->assertOk()
            ->assertJsonPath(
                'data.name',
                'New name'
            );

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'New name',
        ]);
    }

    public function test_authenticated_user_can_delete_product(): void
    {
        $user = User::factory()->create();

        $product = Product::create([
            'name' => 'Delete me',
            'price' => 10,
        ]);

        $token = $user
            ->createToken('test-token')
            ->plainTextToken;

        $response = $this
            ->withHeader(
                'Authorization',
                'Bearer '.$token
            )
            ->deleteJson(
                '/api/products/'.$product->id
            );

        $response->assertOk();

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }
}