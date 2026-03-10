<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;
use App\Models\User;

class DashboardController extends Controller
{

    public function index(Request $request){
        // Periksa apakah pengguna terautentikasi
        if (Auth::check()) {
            // Mendapatkan peran pengguna yang sedang masuk
            $role = Auth::user()->role;
        
            // Periksa apakah role kosong
            if ($role === null) {
                return redirect()->route('login')->with('error', 'Unauthorized access');
            }
        
            // Ambil jumlah pegawai (diasumsikan role petugas memiliki id 2)
            $employeesCount = User::where('role', 'petugas')->count();
        
            // Ambil jumlah pesanan berdasarkan rentang waktu yang dipilih
            $orderCounts = $this->getOrderCounts($request);
        
            // Ambil total pendapatan dari semua pesanan
            $totalRevenue = $this->getTotalRevenue($request);
        
            // Menampilkan halaman dashboard dengan logika sesuai peran pengguna
            return view('dashboard', [
                'role' => $role,
                'employeesCount' => $employeesCount,
                'orderCounts' => $orderCounts,
                'totalRevenue' => $totalRevenue,
            ]);
        } else {
            // Jika pengguna tidak terautentikasi, arahkan kembali ke halaman login
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }
        
    }
    
    private function getOrderCounts(Request $request)
    {
        $ordersCompleted = Transaksi::where('status','selesai')->count();
        $ordersProcessing = Transaksi::where('status','proses')->count();
        $ordersNew = Transaksi::where('status','baru')->count();
        $ordersTaken = Transaksi::where('status','telah diambil')->count();
        
        $orderCounts = [
            'selesai'=> $ordersCompleted,
            'proses'=> $ordersProcessing,
            'baru'=> $ordersNew,
            'telah diambil'=> $ordersTaken,
        ];

        return $orderCounts;
    }

    // Fungsi untuk mengambil total pendapatan dari semua pesanan
    private function getTotalRevenue(Request $request)
    {
        // Hitung total pendapatan dari semua pesanan
        return Transaksi::sum('total_harga');
    }
}
