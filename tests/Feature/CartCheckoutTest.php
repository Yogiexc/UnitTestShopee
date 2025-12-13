<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CartCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_to_checkout_flow()
    {
        // Create sample product
        Product::create([
            'nama' => 'Sandal',
            'stok' => 5,
            'harga' => 100000
        ]);

        // Register
        $this->postJson('/api/register', [
            'nama' => 'Bryan',
            'email' => 'bryan@test.com',
            'password' => 'password'
        ]);

        // Login
        $login = $this->postJson('/api/login', [
            'email' => 'bryan@test.com',
            'password' => 'password'
        ]);

        $token = $login['token'];

        // Add to cart
        $cart = $this->withHeader('Authorization', "Bearer $token")
                     ->postJson('/api/cart/add', [
                        'product_id' => 1,
                        'qty' => 2
                     ]);

        $cart->assertStatus(200);

        // Checkout
        $checkout = $this->withHeader('Authorization', "Bearer $token")
                         ->postJson('/api/checkout', [
                            'total' => 200000,
                            'alamat' => 'Solo',
                            'metode_bayar' => 'Transfer'
                         ]);

        $checkout->assertStatus(200)
                 ->assertJsonStructure(['order_id']);
    }
}
