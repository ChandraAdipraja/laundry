<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi;

class Pembayaran extends Model
{
    use HasFactory;
    protected $table = 'pembayaran';
    protected $fillable = [
        'jenis_pembayaran',
        // tambahkan kolom-kolom lain yang ingin Anda masukkan secara massal
    ];

    public function transaksi() {
        return $this->hasMany(Transaksi::class);
    }
}
