<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            // Dibuat aplikasi, supaya kiriman ulang tidak tercatat dua kali
            $table->uuid('kode')->unique();
            $table->decimal('total', 15, 2);
            $table->decimal('dibayar', 15, 2);
            $table->timestamp('dibatalkan_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            // Salinan saat dijual, supaya riwayat tidak berubah bersama produknya
            $table->string('nama');
            $table->decimal('harga', 15, 2);
            $table->unsignedInteger('jumlah');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
    }
};
