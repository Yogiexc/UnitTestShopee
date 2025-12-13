<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // GET /api/products/search?q=...
    public function search(Request $request)
    {
        $q = $request->query('q', '');
        $products = Product::where('nama', 'like', "%{$q}%")->get();

        return response()->json($products);
    }

    // Optional: GET /api/products/{id}
    public function show($id)
    {
        $p = Product::findOrFail($id);
        return response()->json($p);
    }
}
