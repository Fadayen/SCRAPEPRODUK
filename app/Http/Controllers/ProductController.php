<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
{
    $products = Product::paginate(10);

    $totalTerjual = $products->sum('terjual');

    // Asumsi produk sudah dijual selama 1 tahun (12 bulan)
    $bulanAktif = 12;
    $mingguAktif = 52;
    $hariAktif = 365;

    $rataHarian = round($totalTerjual / $hariAktif);
    $rataMingguan = round($totalTerjual / $mingguAktif);
    $rataBulanan = round($totalTerjual / $bulanAktif);

    return view('products.index', compact(
        'products',
        'totalTerjual',
        'rataHarian',
        'rataMingguan',
        'rataBulanan'
    ));
}


}
