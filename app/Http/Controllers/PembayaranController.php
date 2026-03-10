<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;

class PembayaranController extends Controller
{
    public function index(){
        $pembayaran = Pembayaran::all();
        return view('payment.index', ['pembayaran' => $pembayaran]);
    }

    public function create(){
        return view('payment.create');
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'jenis_pembayaran' => 'required|string|unique:pembayaran|max:255',
            // tambahkan validasi sesuai kebutuhan
        ]);

        // Simpan data petugas baru ke dalam database
        Pembayaran::create([
            'jenis_pembayaran' => $request->jenis_pembayaran,
            // tambahkan atribut lain jika ada
        ]);

        // Redirect ke halaman yang sesuai atau berikan pesan sukses
        return redirect()->route('pembayaran')->with('success', 'Jenis Pembayaran baru berhasil ditambahkan');
    }

    public function edit($id)
    {
        // Mengambil data petugas berdasarkan ID
        $pembayaran = Pembayaran::findOrFail($id);

        // Mengirim data petugas ke view untuk diedit
        return view('payment.edit', ['pembayaran' => $pembayaran]);
    }

    public function update(Request $request, $id)
    {
        // Validasi data yang diterima dari form
        $request->validate([
            'jenis_pembayaran' => 'required|string|unique:pembayaran|max:255',
            // Tambahkan validasi sesuai kebutuhan
        ]);

        // Temukan data petugas berdasarkan ID
        $pembayaran = Pembayaran::findOrFail($id);

        // Update data petugas berdasarkan data yang diterima dari form
        $pembayaran->update([
            'jenis_pembayaran' => $request->jenis_pembayaran,
            // Tambahkan atribut lain jika diperlukan
        ]);

        // Redirect ke halaman index petugas dengan pesan sukses
        return redirect()->route('pembayaran')->with('success', 'Data Jenis Pembayaran berhasil diperbarui');
    }

    public function destroy($id)
    {
        // Temukan data petugas berdasarkan ID
        $pembayaran = Pembayaran::findOrFail($id);

        // Hapus data petugas
        $pembayaran->delete();

        // Redirect kembali ke halaman index petugas dengan pesan sukses
        return redirect()->route('pembayaran')->with('success', 'Data jenis pembayaran berhasil dihapus');
    }
}
