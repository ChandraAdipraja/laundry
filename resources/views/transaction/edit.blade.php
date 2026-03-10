<!-- resources/views/transaksi/edit.blade.php -->

@extends('layouts.navbar')

@section('content')
<div class="max-w-screen-xl mx-auto mt-8">
    <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="tgl_selesai" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Selesai:</label>
            <input type="date" name="tgl_selesai" id="tgl_selesai" value="{{ $transaksi->tgl_selesai }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <div class="mb-4">
            <label for="status_pembayaran" class="block text-gray-700 text-sm font-bold mb-2">Status Pembayaran:</label>
            <select id="status_pembayaran" name="status_pembayaran" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value="Belum Lunas" {{ $transaksi->status_pembayaran == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                <option value="Lunas" {{ $transaksi->status_pembayaran == 'Lunas' ? 'selected' : '' }}>Lunas</option>
            </select>
        </div>

        <div class="mb-4">
            <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Status:</label>
            <select id="status" name="status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value="baru" {{ $transaksi->status == 'baru' ? 'selected' : '' }}>Baru</option>
                <option value="proses" {{ $transaksi->status == 'proses' ? 'selected' : '' }}>Proses</option>
                <option value="selesai" {{ $transaksi->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="telah diambil" {{ $transaksi->status == 'telah diambil' ? 'selected' : '' }}>Telah Diambil</option>
            </select>
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Simpan
            </button>
            <a href="{{ route('transaksi') }}" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
