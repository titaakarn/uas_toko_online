<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EcommerceApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_mobile_api_supports_auth_catalog_and_checkout_with_invoice(): void
    {
        $user = User::create([
            'name' => 'Customer Test',
            'email' => 'customer@test.com',
            'password' => Hash::make('secret123'),
            'role' => 'customer',
        ]);

        $category = Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
            'description' => 'Produk elektronik',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Headphone Test',
            'slug' => 'headphone-test',
            'description' => 'Headphone untuk testing',
            'price' => 150000,
            'stock' => 5,
            'image_path' => 'https://example.com/headphone.jpg',
        ]);

        $login = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'secret123',
        ])->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure(['data' => ['access_token', 'user']]);

        $token = $login->json('data.access_token');

        $this->getJson('/api/products?search=Headphone&category_id=' . $category->id)
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.0.id', $product->id)
            ->assertJsonPath('data.0.image_url', 'https://example.com/headphone.jpg');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/orders', [
                'shipping_address' => 'Jl. Testing No. 1',
                'payment_method' => 'COD',
                'items' => [
                    [
                        'product_id' => $product->id,
                        'quantity' => 2,
                    ],
                ],
            ])
            ->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure(['data' => ['order_id', 'invoice_number', 'total_price', 'status']]);

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'invoice_number' => 'INV-' . now()->format('Ymd') . '-00001',
            'total_price' => 300000,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 3,
        ]);
    }
}
