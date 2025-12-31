<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ScrapeWebhookController extends Controller
{
    public function store(Request $request)
    {
        // request dari web scraper dalam bentuk array
        $data = $request->all();

        // simpan ke DB
        $product = Product::create([
            'name'      => $data['name'] ?? null,
            'price'     => $data['price'] ?? null,
            'sold'      => $data['sold'] ?? null,
            'rating'    => $data['rating'] ?? null,
            'review'    => $data['review'] ?? null,
            'shop'      => $data['shop'] ?? null,
            'location'  => $data['location'] ?? null,
            'category'  => $data['category'] ?? null,
            'image'     => $data['image'] ?? null,
            'product_url' => $data['product_url'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'product' => $product,
        ]);
    }
}
