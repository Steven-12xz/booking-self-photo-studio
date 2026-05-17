<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanTransaksi extends Model
{
    protected $table = 'laporan_transaksi';

    protected $fillable = [
        'tanggal',
        'paket',
        'metode',
        'jumlah',
        'status',
    ];
}
