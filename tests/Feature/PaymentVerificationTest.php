<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PaymentVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_then_admin_verify()
    {
        // Create fake order
        $order = Order::create([
            'user_id' => 1,
            'total' => 100000,
            'alamat' => 'Solo',
            'metode_bayar' => 'Transfer'
        ]);

        // Upload payment
        $upload = $this->postJson('/api/payment/upload', [
            'order_id' => $order->id,
            'bukti' => 'dummy.jpg'
        ]);

        $upload->assertStatus(200);

        // Admin verify
        $verify = $this->postJson('/api/admin/verify/'.$order->id);

        $verify->assertStatus(200)
               ->assertJson(['message' => 'Pembayaran diverifikasi']);
    }
}
