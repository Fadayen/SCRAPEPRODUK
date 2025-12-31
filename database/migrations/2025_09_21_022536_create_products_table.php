<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->integer('harga');
            $table->string('toko');
            $table->string('lokasi');
            $table->integer('terjual')->default(0);

            // Tambahan
            $table->float('rating')->nullable();       // rating produk
            $table->integer('ulasan')->default(0);     // jumlah ulasan
            $table->string('kategori')->nullable();    // kategori produk
            $table->string('gambar')->nullable();      // URL gambar produk

            $table->timestamp('scraped_at')->nullable(); // waktu scraping
            $table->timestamps(); // created_at & updated_at bawaan Laravel
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
