<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $connection = 'mysql';

    protected $fillable = [
        'name',
        'email',
        'no_telepon',
        'alamat',
    ];

    protected $hidden = [
        'password',
    ];

    protected $table = 'pengguna';
}
