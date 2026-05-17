<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Softfile extends Model
{
    protected $table = 'softfiles';

    protected $fillable = [
        'kode',
        'nama',
        'paket',
        'metode',
        'status',
        'no_wa',
        'email',
        'link_file',
    ];

    /*
    |--------------------------------------------------------------------------
    | STATUS CHECK
    |--------------------------------------------------------------------------
    */

    public function isTerkirim()
    {
        return $this->status === 'Terkirim';
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUS
    |--------------------------------------------------------------------------
    */

    public function markAsTerkirim()
    {
        $this->status = 'Terkirim';

        $this->save();
    }

    /*
    |--------------------------------------------------------------------------
    | WHATSAPP URL
    |--------------------------------------------------------------------------
    */

    public function whatsappLink()
    {
        return 'https://wa.me/' . $this->no_wa .
            '?text=' .
            urlencode(
                'Halo ' . $this->nama .
                ', hasil foto Anda di Little Frame sudah siap. Download: ' .
                $this->link_file
            );
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS COLOR
    |--------------------------------------------------------------------------
    */

    public function statusColor()
    {
        return $this->status === 'Terkirim'
            ? 'bg-green-100 text-green-600'
            : 'bg-orange-100 text-orange-600';
    }
}