<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Petugas extends Model
{
    use HasFactory;
    protected $fillable = [
        'name', 'username', 'password', 'role'
        // tambahkan atribut lain jika diperlukan
    ];
}
