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
        Schema::create('vouchers', function (Blueprint $table) {

            $table->id();

            $table->string('nama_voucher');

            $table->string('kode_voucher')->unique();

            $table->string('paket');

            $table->enum('jenis_diskon', [
                'persen',
                'nominal',
                'cashback'
            ]);

            $table->integer('nilai_diskon');

            $table->date('tanggal_mulai')->nullable();

            $table->date('tanggal_berakhir')->nullable();

            $table->enum('status', [
                'Aktif',
                'Nonaktif'
            ])->default('Aktif');

            $table->text('keterangan')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};