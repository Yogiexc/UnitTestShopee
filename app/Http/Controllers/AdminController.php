<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // POST /api/admin/verify/{order_id}
    public function verifyPayment($order_id)
    {
        $order = Order::findOrFail($order_id);
        $order->status = 'verified';
        $order->save();

        return response()->json(['message' => 'Pembayaran diverifikasi']);
    }
}
