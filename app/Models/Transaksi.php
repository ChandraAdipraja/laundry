<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pembayaran;
use App\Models\Service;

class Transaksi extends Model
{
    use HasFactory;
    protected $table = 'transaksi';
    protected $fillable = [
        'nama','alamat','ukuran_pakaian','jenis_layanan','jenis_pembayaran','tgl_order','tgl_selesai','status_pembayaran','total_kg_pakaian','total_harga','status'
        // tambahkan kolom-kolom lain yang ingin Anda masukkan secara massal
    ];
    
    public function layanan() {
        return $this->belongsTo(Service::class, 'jenis_layanan');
    }

    public function pembayaran() {
        return $this->belongsTo(Pembayaran::class, 'jenis_pembayaran');
    }
    
}
