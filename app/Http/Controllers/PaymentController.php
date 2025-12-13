<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // POST /api/payment/upload
    public function upload(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png|max:2048'
        ]);

        $order = Order::findOrFail($request->order_id);

        $path = null;
        if ($request->hasFile('bukti')) {
            $path = $request->file('bukti')->store('bukti', 'public');
        } else if ($request->has('bukti')) {
            // fallback: jika nilai string dikirim (dummy), simpan string
            $path = $request->bukti;
        }

        $payment = Payment::create([
            'order_id' => $order->id,
            'bukti' => $path
        ]);

        // update order status to paid (optional)
        $order->status = 'paid';
        $order->save();

        return response()->json(['message' => 'Bukti pembayaran diupload', 'payment' => $payment]);
    }
}
