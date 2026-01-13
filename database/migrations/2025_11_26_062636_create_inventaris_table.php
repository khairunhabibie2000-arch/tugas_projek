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
        Schema::create('inventaris', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk');
            $table->string('sku')->unique();
            $table->string('kategori');
            $table->integer('jumlah');
            $table->integer('stok_min');
            $table->decimal('harga', 12, 2);
            $table->string('supplier');
            $table->enum('status', ['Tersedia', 'Stok Rendah'])->default('Tersedia');
            $table->timestamp('terakhir_diperbarui')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventaris');
    }
};
