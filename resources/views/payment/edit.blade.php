<!-- resources/views/petugas/edit.blade.php -->

@extends('layouts.navbar')

@section('content')
    <div class="max-w-screen-xl mx-auto mt-8">
        <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
            <h2 class="text-2xl font-semibold text-center mb-4">Edit Jenis Pembayaran</h2>
            <form method="POST" action="{{ route('pembayaran.update', $pembayaran->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="jenis_pembayaran">
                        Jenis Pembayaran
                    </label>
                    <input id="jenis_pembayaran" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" name="jenis_pembayaran" value="{{ $pembayaran->jenis_pembayaran }}" required autofocus>
                    @error('jenis_pembayaran')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex items-center justify-between">
                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Simpan
                    </button>
                    <a href="{{ route('petugas') }}" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
