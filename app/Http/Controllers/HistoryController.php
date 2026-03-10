<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Service;
use App\Models\Pembayaran;

class HistoryController extends Controller
{
    public function index(){
        $transaksi = Transaksi::select(
            'transaksi.*',
            'service.jenis_layanan as nama_jenis_layanan',
            'pembayaran.jenis_pembayaran as nama_jenis_pembayaran'
        )
        ->join('service', 'transaksi.jenis_layanan', '=', 'service.id')
        ->join('pembayaran', 'transaksi.jenis_pembayaran', '=', 'pembayaran.id')
        ->get();

        return view('history', ['transaksi' => $transaksi]);
    }

    public function detail($id){
        $transaksi = Transaksi::all();
        return response()->json(['transaksi'=>$transaksi]);
    }

    public function search(Request $request)
    {
        $searchTerm = $request->input('searchTerm');
        if ($searchTerm != '') {
            // Menggunakan first() untuk mendapatkan satu entri pertama yang cocok
            $transaksi = Transaksi::where('id', 'like', '%' . $searchTerm . '%')
                                ->get();
        } else {
            $transaksi = Transaksi::all();
        }

        return response()->json($transaksi);
    }

    
}
