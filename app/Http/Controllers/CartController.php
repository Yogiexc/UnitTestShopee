<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // POST /api/cart/add
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1'
        ]);

        $user = $request->user();

        // Jika sudah ada item di cart user & product sama, update qty
        $existing = Cart::where('user_id', $user->id)
                        ->where('product_id', $request->product_id)
                        ->first();

        if ($existing) {
            $existing->qty += $request->qty;
            $existing->save();
            return response()->json(['message' => 'Quantity cart diupdate']);
        }

        Cart::create([
            'user_id' => $user->id,
            'product_id' => $request->product_id,
            'qty' => $request->qty
        ]);

        return response()->json(['message' => 'Produk ditambahkan ke keranjang']);
    }

    // GET /api/cart
    public function view(Request $request)
    {
        $user = $request->user();
        $items = Cart::with('product')->where('user_id', $user->id)->get();
        return response()->json($items);
    }
}
