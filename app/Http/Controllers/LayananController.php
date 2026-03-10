<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class LayananController extends Controller
{
    public function index(){
        $service = Service::all();
        return view('service.index',['service'=>$service]);
    }

    public function create(){
        return view('service.create');
    }

    public function store(Request $request){
        // Validasi input
        $request->validate([
            'jenis_layanan' => 'required|string|unique:service|max:255',
            'harga' => 'required|integer|max:100000',
            // tambahkan validasi sesuai kebutuhan
        ]);

        // Simpan data petugas baru ke dalam database
        Service::create([
            'jenis_layanan' => $request->jenis_layanan,
            'harga' => $request->harga,
            // tambahkan atribut lain jika ada
        ]);

        // Redirect ke halaman yang sesuai atau berikan pesan sukses
        return redirect()->route('layanan')->with('success', 'Jenis Layanan baru berhasil ditambahkan');
    }

    public function edit($id)
    {
        // Mengambil data petugas berdasarkan ID
        $service = Service::findOrFail($id);

        // Mengirim data petugas ke view untuk diedit
        return view('service.edit', ['service' => $service]);
    }

    public function update(Request $request, $id)
    {
        // Validasi data yang diterima dari form
        $request->validate([
            'jenis_layanan' => 'required|string|unique:service|max:255',
            'harga' => 'required|integer|max:100000',
            // Tambahkan validasi sesuai kebutuhan
        ]);

        // Temukan data petugas berdasarkan ID
        $service = Service::findOrFail($id);

        // Update data petugas berdasarkan data yang diterima dari form
        $service->update([
            'jenis_layanan' => $request->jenis_layanan,
            'harga' => $request->harga,
            // Tambahkan atribut lain jika diperlukan
        ]);

        // Redirect ke halaman index petugas dengan pesan sukses
        return redirect()->route('layanan')->with('success', 'Data Jenis Layanan berhasil diperbarui');
    }

    public function destroy($id)
    {
        // Temukan data petugas berdasarkan ID
        $service = Service::findOrFail($id);

        // Hapus data petugas
        $service->delete();

        // Redirect kembali ke halaman index petugas dengan pesan sukses
        return redirect()->route('layanan')->with('success', 'Data Jenis Layanan berhasil dihapus');
    }
}
