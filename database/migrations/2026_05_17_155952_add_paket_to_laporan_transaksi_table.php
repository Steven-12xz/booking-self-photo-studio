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
        Schema::table('laporan_transaksi', function (Blueprint $table) {
            if (!Schema::hasColumn('laporan_transaksi', 'paket')) {
                $table->string('paket')->nullable()->after('tanggal');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laporan_transaksi', function (Blueprint $table) {
            if (Schema::hasColumn('laporan_transaksi', 'paket')) {
                $table->dropColumn('paket');
            }
        });
    }
};
