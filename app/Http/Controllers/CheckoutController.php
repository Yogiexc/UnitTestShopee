<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    // POST /api/checkout
    public function store(Request $request)
    {
        $request->validate([
            'total' => 'required|numeric',
            'alamat' => 'required|string',
            'metode_bayar' => 'required|string'
        ]);

        $user = $request->user();

        // Simple transaction: create order, optionally clear cart
        $order = DB::transaction(function () use ($request, $user) {
            $order = Order::create([
                'user_id' => $user->id,
                'total' => $request->total,
                'alamat' => $request->alamat,
                'metode_bayar' => $request->metode_bayar,
                'status' => 'pending'
            ]);

            // Optionally move cart items -> order_details (we skip details to keep simple)
            // Clear cart
            Cart::where('user_id', $user->id)->delete();

            return $order;
        });

        return response()->json(['order_id' => $order->id]);
    }
}
