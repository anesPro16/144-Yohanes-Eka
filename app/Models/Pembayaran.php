<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $connection = 'mysql';

    protected $fillable = [
        'jumlah_bayar',
        'sisa_angsuran',
        'waktu_bayar',
        'metode_bayar',
        'status',
    ];

    protected $table = 'pembayaran';
}
