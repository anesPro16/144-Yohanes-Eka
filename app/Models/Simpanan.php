<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Simpanan extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $connection = 'mysql';

    protected $fillable = [
        'jumlah_simpan',
        'waktu_simpan',
        'saldo',
    ];

    protected $table = 'simpanan';
}
