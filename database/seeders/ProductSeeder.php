<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use League\Csv\Reader;
use Carbon\Carbon;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ Baca file CSV dari storage/app/public
        $csvPath = storage_path('app/public/scrapeproduk.csv');
        $csv = Reader::createFromPath($csvPath, 'r');
        $csv->setHeaderOffset(0); // baris pertama jadi header


        foreach ($csv as $row) {
            // Skip baris kosong
            if (empty($row['nama'])) {
                continue;
            }

            // ✅ Bersihkan harga: "Rp77.500" -> 77500
            $harga = 0;
            if (!empty($row['harga'])) {
                $harga = (int) preg_replace('/\D/', '', $row['harga']);
            }

            // ✅ Bersihkan terjual: "Terjual 3 rb+" -> 3000
            $terjual = 0;
            if (!empty($row['terjual'])) {
                $terjualStr = strtolower($row['terjual']);
                $terjualStr = str_replace(['terjual', '+'], '', $terjualStr);
                $terjualStr = trim($terjualStr);

                if (str_contains($terjualStr, 'rb')) {
                    $terjual = (int) preg_replace('/\D/', '', $terjualStr) * 1000;
                } else {
                    $terjual = (int) preg_replace('/\D/', '', $terjualStr);
                }
            }

            // ✅ Bersihkan rating: "(4.7 rating)" -> 4.7
            $rating = null;
            if (!empty($row['rating'])) {
                preg_match('/([\d.,]+)/', $row['rating'], $matches);
                $rating = isset($matches[1]) ? (float) str_replace(',', '.', $matches[1]) : null;
            }

            // ✅ Bersihkan ulasan: "4739 rating • 1467 ulasan" -> 1467
            $ulasan = 0;
            if (!empty($row['ulasan'])) {
                preg_match('/(\d+)/', $row['ulasan'], $matches);
                $ulasan = isset($matches[1]) ? (int) $matches[1] : 0;
            }

            // ✅ Simpan ke database
            Product::create([
    'nama'       => $row['nama'] ?? null,
    'harga'      => $harga,
    'toko'       => $row['toko'] ?? null,
    'lokasi'     => $row['lokasi'] ?? null,
    'terjual'    => $terjual,
    'rating'     => $rating,
    'ulasan'     => $ulasan,
    'kategori'   => $row['kategori'] ?? null,
    'gambar'     => $row['gambar-src'] ?? null,
    'link'       => $row['web-scraper-start-url'] ?? null, // ✅ tambahin link produk
    'scraped_at' => Carbon::now(), // waktu scraping
            ]);
        }
    }
}
