<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ScrapeController extends Controller
{
    public function import(Request $request)
    {
        foreach($request->products as $p){
            Product::updateOrCreate(
                ['sku' => $p['sku']],
                [
                    'name' => $p['name'],
                    'price' => $p['price'],
                    'scraped_at' => now()
                ]
            );
        }

        return response()->json(['status' => 'success']);
    }
}
