<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_then_search_product()
    {
        // Create product sample
        Product::create([
            'nama' => 'Sepatu Nike',
            'stok' => 10,
            'harga' => 400000
        ]);

        // Register
        $this->postJson('/api/register', [
            'nama' => 'test',
            'email' => 'test@test.com',
            'password' => 'password'
        ]);

        // Login
        $login = $this->postJson('/api/login', [
            'email' => 'test@test.com',
            'password' => 'password'
        ]);

        $token = $login['token'];

        // Search
        $search = $this->withHeader('Authorization', "Bearer $token")
                       ->get('/api/products/search?q=sepatu');

        $search->assertStatus(200)
               ->assertJsonFragment(['nama' => 'Sepatu Nike']);
    }
}
