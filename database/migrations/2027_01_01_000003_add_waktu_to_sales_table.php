<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            // Saat dijual di kasir, bisa jauh sebelum created_at bila dikirim belakangan
            $table->dateTime('waktu')->nullable()->index()->after('dibayar');
        });

        DB::table('sales')->update(['waktu' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropIndex(['waktu']);
            $table->dropColumn('waktu');
        });
    }
};
