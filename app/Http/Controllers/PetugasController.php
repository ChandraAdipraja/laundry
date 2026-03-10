<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class PetugasController extends Controller
{
    public function index(){
        $petugas = User::where('role', 'petugas')->get();
        return view('petugas.index', ['petugas' => $petugas]);
    }

    public function create(){
        return view('petugas.create');
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|min:4',
            // tambahkan validasi sesuai kebutuhan
        ]);

        // Simpan data petugas baru ke dalam database
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => bcrypt($request->password), // hashing password
            'role' => 'petugas', // tentukan peran sebagai petugas
            // tambahkan atribut lain jika ada
        ]);
        // Redirect ke halaman yang sesuai atau berikan pesan sukses
        return redirect()->route('petugas')->with('success', 'Petugas berhasil ditambahkan');
    }
    
    public function edit($id)
    {
        // Mengambil data petugas berdasarkan ID
        $petugas = User::findOrFail($id);

        // Mengirim data petugas ke view untuk diedit
        return view('petugas.edit', ['petugas' => $petugas]);
    }

    public function update(Request $request, $id)
    {
        // Validasi data yang diterima dari form
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            // Tambahkan validasi sesuai kebutuhan
        ]);

        // Temukan data petugas berdasarkan ID
        $petugas = User::findOrFail($id);

        // Update data petugas berdasarkan data yang diterima dari form
        $petugas->update([
            'name' => $request->name,
            'username' => $request->username,
            // Tambahkan atribut lain jika diperlukan
        ]);
        // Redirect ke halaman index petugas dengan pesan sukses
        return redirect()->route('petugas')->with('success', 'Data petugas berhasil diperbarui');
    }

    public function destroy($id)
    {
        // Temukan data petugas berdasarkan ID
        $petugas = User::findOrFail($id);

        // Hapus data petugas
        $petugas->delete();

        // Redirect kembali ke halaman index petugas dengan pesan sukses
        return redirect()->route('petugas')->with('success', 'Data petugas berhasil dihapus');
    }
}
