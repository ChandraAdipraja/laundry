<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;
use App\Models\Service;
use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\Pdf;

class TransaksiController extends Controller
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
    // Periksa apakah pengguna terautentikasi
    if (Auth::check()) {
        // Mendapatkan peran pengguna yang sedang masuk
        $role = Auth::user()->role;

        // Periksa apakah role kosong
        if ($role === null) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        // Menampilkan halaman dashboard dengan logika sesuai peran pengguna
        return view('transaction.index', ['role' => $role, 'transaksi' => $transaksi]);

    } else {
        // Jika pengguna tidak terautentikasi, arahkan kembali ke halaman login
        return redirect()->route('login')->with('error', 'Unauthorized access');
    }
    }

    public function create(){
        $service = Service::all();
        $pembayaran = Pembayaran::all();

        return view('transaction.create', compact('service', 'pembayaran'));
    }

    public function store(Request $request)
    {
        $jenis_layanan = Service::findOrFail($request->jenis_layanan);
        $harga_per_kg = $jenis_layanan->harga;

        $total_kg_pakaian = $request->ukuran_pakaian * 6000;
        $total_harga = $harga_per_kg + $total_kg_pakaian;
        // Validasi input
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255|',
            'ukuran_pakaian' => 'required|numeric',
            'jenis_layanan' => 'required|exists:service,id',
            'jenis_pembayaran' => 'required|exists:pembayaran,id',
            'tgl_order' => 'required|date',
            'tgl_selesai' => 'nullable|date',
            'status_pembayaran' => 'required|in:Belum Lunas,Lunas',
            'status' => 'required|in:baru,proses,selesai,telah diambil',
            // tambahkan validasi sesuai kebutuhan
        ]);

        // Simpan data petugas baru ke dalam database
        Transaksi::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'ukuran_pakaian' => $request->ukuran_pakaian, 
            'jenis_layanan' => $request->jenis_layanan,
            'jenis_pembayaran' => $request->jenis_pembayaran,
            'tgl_order' => $request->tgl_order, 
            'tgl_selesai' => $request->tgl_selesai, 
            'status_pembayaran' => $request->status_pembayaran, 
            'status' => $request->status, 
            'total_kg_pakaian' => $total_kg_pakaian,
            'total_harga' => $total_harga,
            // tambahkan atribut lain jika ada
        ]);
        // Redirect ke halaman yang sesuai atau berikan pesan sukses
        return redirect()->route('transaksi')->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function edit($id)
    {
        // Mengambil data petugas berdasarkan ID
        $transaksi = Transaksi::findOrFail($id);

        // Mengirim data petugas ke view untuk diedit
        return view('transaction.edit', ['transaksi' => $transaksi]);
    }

    public function update(Request $request, $id)
    {
        // Cari transaksi berdasarkan ID
        $transaksi = Transaksi::findOrFail($id);

        // Validasi input
        $request->validate([
            'tgl_selesai' => 'nullable|date',
            'status_pembayaran' => 'required|in:Belum Lunas,Lunas',
            'status' => 'required|in:baru,proses,selesai,telah diambil',
        ]);

        // Perbarui tanggal selesai dan status
        // Periksa apakah tgl_selesai diisi atau tidak
        if ($request->filled('tgl_selesai')) {
            // Jika diisi, perbarui tgl_selesai
            $transaksi->tgl_selesai = $request->tgl_selesai;
        }

        // Perbarui status
        $transaksi->status_pembayaran = $request->status_pembayaran;
        $transaksi->status = $request->status;

        // Simpan perubahan
        $transaksi->save();

        // Redirect ke halaman yang sesuai atau berikan pesan sukses
        return redirect()->route('transaksi')->with('success', 'Transaksi berhasil diperbarui');
    }

    public function detail($id)
    {   
        //menggabungkan dua tabel yaitu transaksi dan service, dan transaksi dan pembayaran
        $transaksi = Transaksi::select(
            'transaksi.*',
            'service.jenis_layanan as nama_jenis_layanan',
            'service.harga as harga',
            'pembayaran.jenis_pembayaran as nama_jenis_pembayaran'
        )
        ->join('service', 'transaksi.jenis_layanan', '=', 'service.id')
        ->join('pembayaran', 'transaksi.jenis_pembayaran', '=', 'pembayaran.id')
        ->where('transaksi.id', $id)
        ->first();
    
        if (!$transaksi) {
            abort(404); // Tampilkan halaman 404 jika transaksi tidak ditemukan
        }
        
        if (request('output') == 'pdf') {
            $pdf = Pdf::loadView('transaction.detail_transaksi', [
                'transaksi' => $transaksi,
            ]);
            
            $namaFile = "Invoice Laundry " . $transaksi->id . ' ' . $transaksi->nama . '.pdf';
            return $pdf->download($namaFile);
        }
        
        return view('transaction.detail_transaksi', ['transaksi' => $transaksi]);
    }
    

    public function destroy($id)
    {
        // Temukan data petugas berdasarkan ID
        $transaksi = Transaksi::findOrFail($id);

        // Hapus data petugas
        $transaksi->delete();

        // Redirect kembali ke halaman index petugas dengan pesan sukses
        return redirect()->route('transaksi')->with('success', 'Transaksi berhasil dihapus');
    }
}
