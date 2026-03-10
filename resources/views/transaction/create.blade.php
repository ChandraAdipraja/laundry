<!-- resources/views/transaksi/create.blade.php -->

@extends('layouts.navbar')

@section('content')
<!-- resources/views/transaksi/create.blade.php -->

<div class="max-w-screen-xl mx-auto mt-8">
    <form action="{{ route('transaksi.store') }}" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        @csrf

        <div class="mb-4">
            <label for="nama" class="block text-gray-700 text-sm font-bold mb-2">Nama:</label>
            <input type="text" name="nama" id="nama" placeholder="Nama" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            <p id="nama-error" class="text-red-500 text-xs italic hidden">Nama tidak boleh kosong</p>
        </div>

        <div class="mb-4">
            <label for="alamat" class="block text-gray-700 text-sm font-bold mb-2">Alamat:</label>
            <textarea type="text" name="alamat" id="alamat" placeholder="Alamat" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" rows="4" cols="50"></textarea>
            <p id="alamat-error" class="text-red-500 text-xs italic hidden">Nama tidak boleh kosong</p>
        </div>

        <div class="mb-4">
            <label for="ukuran_pakaian" class="block text-gray-700 text-sm font-bold mb-2">Ukuran Pakaian (kg):</label>
            <input type="number" name="ukuran_pakaian" id="ukuran_pakaian" placeholder="Ukuran Pakaian" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            <p id="ukuran-pakaian-error" class="text-red-500 text-xs italic hidden">Nama tidak boleh kosong</p>
        </div>

        <div class="mb-4">
            <label for="jenis_layanan" class="block text-gray-700 text-sm font-bold mb-2">Jenis Layanan:</label>
            <select id="jenis_layanan" name="jenis_layanan" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                @foreach($service as $layanan)
                <option value="{{ $layanan->id }}">{{ $layanan->jenis_layanan }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="jenis_pembayaran" class="block text-gray-700 text-sm font-bold mb-2">Jenis Pembayaran:</label>
            <select id="jenis_pembayaran" name="jenis_pembayaran" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                @foreach($pembayaran as $pembayaran)
                <option value="{{ $pembayaran->id }}">{{ $pembayaran->jenis_pembayaran }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="tgl_order" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Order:</label>
            <input type="date" name="tgl_order" id="tgl_order" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            <p id="tgl-order-error" class="text-red-500 text-xs italic hidden">Nama tidak boleh kosong</p>
        </div>

        <div class="mb-4">
            <label for="tgl_selesai" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Selesai:</label>
            <input type="date" name="tgl_selesai" id="tgl_selesai" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <div class="mb-4">
            <label for="status_pembayaran" class="block text-gray-700 text-sm font-bold mb-2">Status Pembayaran:</label>
            <select id="status_pembayaran" name="status_pembayaran" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value="Belum Lunas">Belum Lunas</option>
                <option value="Lunas">Lunas</option>
            </select>
        </div>

        <div class="mb-4">
            <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Status:</label>
            <select id="status" name="status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value="baru">Baru</option>
                <option value="proses">Proses</option>
                <option value="selesai">Selesai</option>
                <option value="telah diambil">Telah Diambil</option>
            </select>
        </div>

        <div class="flex items-center justify-between">
            <button id="add-button" type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Tambah
            </button>
            <a href="{{ route('transaksi') }}" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addButton = document.getElementById('add-button');
        addButton.addEventListener('click', function(event) {
            const namaInput = document.getElementById('nama');
            const alamatInput = document.getElementById('alamat');
            const ukuranPakaianInput = document.getElementById('ukuran_pakaian');  
            const tglOrderInput = document.getElementById('tgl_order');  
            const namaError = document.getElementById('nama-error');
            const alamatError = document.getElementById('alamat-error');
            const ukuranPakaianError = document.getElementById('ukuran-pakaian-error');
            const tglOrderError = document.getElementById('tgl-order-error');

            let isError = false;

            if (!namaInput.value.trim()) {
                isError = true;
                namaError.classList.remove('hidden');
                namaError.textContent = 'Nama tidak boleh kosong';
            } else {
                namaError.classList.add('hidden');
                namaError.textContent = '';
            }

            if (!alamatInput.value.trim()) {
                isError = true;
                alamatError.classList.remove('hidden');
                alamatError.textContent = 'Alamat tidak boleh kosong';
            } else {
                alamatError.classList.add('hidden');
                alamatError.textContent = '';
            }

            if (!ukuranPakaianInput.value.trim()) {
                isError = true;
                ukuranPakaianError.classList.remove('hidden');
                ukuranPakaianError.textContent = 'Ukuran pakaian tidak boleh kosong';
            } else {
                ukuranPakaianError.classList.add('hidden');
                ukuranPakaianError.textContent = '';
            }

            if (!tglOrderInput.value.trim()) {
                isError = true;
                tglOrderError.classList.remove('hidden');
                tglOrderError.textContent = 'Tanggal Order Tidak Boleh Kosong';
            } else {
                tglOrderError.classList.add('hidden');
                tglOrderError.textContent = '';
            }

            if (isError) {
                event.preventDefault();
            }
        });
    });
</script>


