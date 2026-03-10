<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi;

class Service extends Model
{
    use HasFactory;
    protected $table = 'service';
    protected $fillable = [
        'jenis_layanan','harga'
    ];

    public function transaksi() {
        return $this->hasMany(Transaksi::class);
    }
}
