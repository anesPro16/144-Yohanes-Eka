<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjaman extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $connection = 'mysql';

    protected $fillable = [
        'alasan_pinjam',
        'jumlah_pinjam',
        'waktu_pinjam',
        'jangka_waktu',
    ];

    protected $table = 'pinjaman';
}
