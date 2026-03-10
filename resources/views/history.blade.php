@extends('layouts.navbar')
@section('content')
<head>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<style>
    #detailModal {
        z-index: 1000; /* Atur nilai sesuai kebutuhan Anda */
    }
</style>
<div class="max-w-screen-xl mx-auto p-4"> 
    <form id="searchForm">   
        <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Search</label>
        <div class="relative">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                </svg>
            </div>
            <input type="text" id="search-navbar" class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Cari Orderan Anda,Input Nomor Orderan">
            <button type="submit" class="text-white absolute end-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Search</button>
        </div>
    </form>
    
    <div class="grid grid-cols-4 gap-4" id="searchResults">
        @foreach($transaksi as $item)
        <div id="cardContainer" class="max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
            <h6 class="mb-2 text-2xl font-semibold tracking-tight text-gray-900 dark:text-white">Nomor Order : {{$item -> id}}</h6>
            <a href="#">
                <h5 class="mb-3 text-xl font-medium font-sans tracking-tight text-gray-900 dark:text-white">{{$item -> nama}}</h5>
            </a>
            <p class=" font-normal text-gray-700 dark:text-gray-400">
                Alamat : @if (strlen($item->alamat) > 20)
                            {{ substr($item->alamat, 0, 20) . '...' }}
                        @else
                            {{ $item->alamat }}
                        @endif
            </p>
            <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">STATUS : {{$item->status}}</p>
            <button class="btn-show-modal inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" onclick="showDetailModal({{$item->id}})">
    Detail
    <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
    </svg>
</button>
        </div>
        <div class="fixed z-10 inset-0 overflow-y-auto" id="detailModal{{$item->id}}" style="display: none;">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>

        <!-- This element is to trick the browser into centering the modal contents. -->
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                            Detail Transaksi 
                        </h3>
                        <div class="mt-2">
                            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                                <div class="px-4 py-5 sm:px-6">
                                    <p class="text-sm mb-4 font-medium text-gray-900">Nomor Order: {{$item->id}}</p>
                                    <p class="text-sm mb-4 font-medium text-gray-900">Nama: {{$item->nama}}</p>
                                    <p class="text-sm mb-4 font-medium text-gray-900">Alamat: {{$item->alamat}}</p>
                                    <p class="text-sm mb-4 font-medium text-gray-900">Ukuran Pakaian: {{$item->ukuran_pakaian}} (kg)</p>
                                    <p class="text-sm mb-4 font-medium text-gray-900">Jenis Layanan: {{$item->nama_jenis_layanan}}</p>
                                    <p class="text-sm mb-4 font-medium text-gray-900">Jenis Pembayaran: {{$item->nama_jenis_pembayaran}}</p>
                                    <p class="text-sm mb-4 font-medium text-gray-900">Status Pembayaran: {{$item->status_pembayaran}}</p>
                                    <p class="text-sm mb-4 font-medium text-gray-900">Total Harga: {{$item->total_harga}}</p>
                                    <p class="text-sm mb-4 font-medium text-gray-900">Tanggal Order: {{\Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $item->tgl_order)->format('d F Y')}}</p>
                                    <p class="text-sm mb-4 font-medium text-gray-900">
                                        Tanggal Selesai: 
                                        @if ($item->tgl_selesai)
                                            {{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $item->tgl_selesai)->format('d F Y') }}
                                        @else
                                            Belum Tentu
                                        @endif
                                    </p>
                                    <p class="text-sm mb-4 font-medium text-gray-900">Status: {{$item->status}}</p>
                                    <!-- Tambahkan informasi detail transaksi lainnya sesuai kebutuhan -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm" onclick="hideDetailModal({{$item->id}})">Tutup</button>
            </div>
        </div>
    </div>
</div>
        @endforeach
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#search-navbar').on('input', function() {
        $('#searchResults').empty();
        let searchTerm = $(this).val();
        $.ajax({
            type: 'GET',
            url: '/history/search',
            data: { searchTerm: searchTerm },
            success: function(response) {
                let result = '';
                $.each(response, function(history, transaksi) {
                    result += `
                    <div id="cardContainer${transaksi.id}" class="max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
                        <h6 class="mb-2 text-2xl font-semibold tracking-tight text-gray-900 dark:text-white">Nomor Order : ${transaksi.id}</h6>
                        <a href="#">
                            <h5 class="mb-3 text-xl font-medium font-sans tracking-tight text-gray-900 dark:text-white">${transaksi.nama}</h5>
                        </a>
                        <p class=" font-normal text-gray-700 dark:text-gray-400">Alamat : ${transaksi.alamat}</p>
                        <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">STATUS : ${transaksi.status}</p>
                        <button class="btn-show-modal inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" data-item-id="${transaksi.id}">
                            Detail
                            <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                            </svg>
                        </button>
                    </div>
                    `;
                });
                $('#searchResults').html(result);
            }
        });
    });

    // Menangani klik tombol detail menggunakan event delegation
    $('#searchResults').on('click', '.btn-show-modal', function() {
        let itemId = $(this).data('item-id');
        showDetailModal(itemId);
    });
});

function showDetailModal(itemId) {
    // Tampilkan modal dengan menggunakan ID transaksi
    console.log('Modal ditampilkan untuk ID transaksi: ' + itemId);
    $('#detailModal' + itemId).show();
}

function hideDetailModal(itemId) {
    // Sembunyikan modal dengan menggunakan ID transaksi
    $('#detailModal' + itemId).hide();
}
</script>
@endsection