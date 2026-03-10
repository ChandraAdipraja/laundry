<style>
.show-alert {
  opacity: 1;
  transform: translateX(0);
  transition: opacity 0.5s ease-in-out, transform 0.5s ease-in-out;
}

.hide-alert {
  opacity: 0;
  transform: translateX(-100%);
  transition: opacity 0.5s ease-in-out, transform 0.5s ease-in-out;
}
</style>
@extends('layouts.navbar')
@section('content')
@if(session('success'))
<div id="success-alert" class="fixed top-0 left-0 z-[999] w-1/5 flex items-center justify-center mt-3 ml-3 p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
  <svg class="w-4 h-4 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 12">
    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5.917 5.724 10.5 15 1.5"/>
  </svg>
  <span class="sr-only">Info</span>
  <div class="ml-3">
    <span class="font-medium">Success</span> {{ session('success') }}
  </div>
</div>
@endif
@auth
@if(Auth::user()->role === 'Pimpinan')
<div class="grid grid-cols-2 justify-between gap-0 items-center mx-auto max-w-screen-xl text-center lg:py-16">
    <div class="p-3 ">
        <div class="max-w-sm p-6 bg-white border border-gray-200 border-l-sky-500 rounded-lg mx-auto shadow dark:bg-gray-800 dark:border-gray-700">
            <div class="flex justify-start gap-3">
                <svg class="w-7 h-7 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M16 19h4c.6 0 1-.4 1-1v-1a3 3 0 0 0-3-3h-2m-2.2-4A3 3 0 0 0 19 8a3 3 0 0 0-5.2-2M3 18v-1a3 3 0 0 1 3-3h4a3 3 0 0 1 3 3v1c0 .6-.4 1-1 1H4a1 1 0 0 1-1-1Zm8-10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                </svg>
                    <h5 class="mb-2 text-sm font-semibold tracking-tight text-gray-900 dark:text-white">Data Petugas</h5>
            </div>
            <p class="mb-3 text-4xl font-normal text-gray-500 dark:text-gray-400">{{$employeesCount}}</p>
        </div>
    </div>
    <div class="p-3 ">
        <div class="max-w-sm p-6 bg-white border border-gray-200 border-l-pink-500 mx-auto rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
            <div class="flex justify-start gap-3">
                <svg class="w-7 h-7 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M8 7V6c0-.6.4-1 1-1h11c.6 0 1 .4 1 1v7c0 .6-.4 1-1 1h-1M3 18v-7c0-.6.4-1 1-1h11c.6 0 1 .4 1 1v7c0 .6-.4 1-1 1H4a1 1 0 0 1-1-1Zm8-3.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z"/>
                </svg>
                    <h5 class="mb-2 text-sm font-semibold tracking-tight text-gray-900 dark:text-white">Data Penghasilan</h5>
            </div>
            <p class="mb-3 text-4xl font-normal text-gray-500 dark:text-gray-400">Rp.{{$totalRevenue}}</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-4 justify-between gap-5 items-center mx-auto max-w-screen-xl text-center ">
    <div class="p-3 ">
        <div class="max-w-sm p-6 bg-white border border-gray-200 border-l-green-300 mx-auto rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
            <div class="flex justify-start gap-3">
                <svg class="w-7 h-7 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="blue" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.3L19 7h-1M8 7h-.7M13 5v4m-2-2h4"/>
                </svg>
                    <h5 class="mb-2 text-sm font-semibold tracking-tight text-gray-900 dark:text-white">Data Order Baru</h5>
            </div>
            <p class="mb-3 text-4xl font-normal text-gray-500 dark:text-gray-400">{{$orderCounts['baru']}}</p>
        </div>
    </div>
    <div class="p-3 ">
        <div class="max-w-sm p-6 bg-white border border-gray-200 border-l-green-500 mx-auto rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
            <div class="flex justify-start gap-3">
                <svg class="w-7 h-7 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="blue" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.7 7.7A7.1 7.1 0 0 0 5 10.8M18 4v4h-4m-7.7 8.3A7.1 7.1 0 0 0 19 13.2M6 20v-4h4"/>
                </svg>
                    <h5 class="mb-2 text-sm font-semibold tracking-tight text-gray-900 dark:text-white">Data Order Proses</h5>
            </div>
            <p class="mb-3 text-4xl font-normal text-gray-500 dark:text-gray-400">{{$orderCounts['proses']}}</p>
        </div>
    </div>
    <div class="p-3 ">
        <div class="max-w-sm p-6 bg-white border border-gray-200 border-l-green-600 mx-auto rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
            <div class="flex justify-start gap-3">
                <svg class="w-7 h-7 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="green" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 12 2 2 5-5m4.5 5.3 1-.9a2 2 0 0 0 0-2.8l-1-.9a2 2 0 0 1-.6-1.4V7a2 2 0 0 0-2-2h-1.2a2 2 0 0 1-1.4-.5l-.9-1a2 2 0 0 0-2.8 0l-.9 1a2 2 0 0 1-1.4.6H7a2 2 0 0 0-2 2v1.2c0 .5-.2 1-.5 1.4l-1 .9a2 2 0 0 0 0 2.8l1 .9c.3.4.6.9.6 1.4V17a2 2 0 0 0 2 2h1.2c.5 0 1 .2 1.4.5l.9 1a2 2 0 0 0 2.8 0l.9-1a2 2 0 0 1 1.4-.6H17a2 2 0 0 0 2-2v-1.2c0-.5.2-1 .5-1.4Z"/>
                </svg>
                    <h5 class="mb-2 text-sm font-semibold tracking-tight text-gray-900 dark:text-white">Data Order Selesai</h5>
            </div>
            <p class="mb-3 text-4xl font-normal text-gray-500 dark:text-gray-400">{{$orderCounts['selesai']}}</p>
        </div>
    </div>
    <div class="p-3 ">
        <div class="max-w-sm p-6 bg-white border border-gray-200 border-l-green-800  mx-auto rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
            <div class="flex justify-start gap-3">
                <svg class="w-7 h-7 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="green" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M5.6 2c.4 0 .8 0 1.1.3L8 3.6l1.3-1.3a1 1 0 0 1 1.4 0L12 3.6l1.3-1.3a1 1 0 0 1 1.4 0L16 3.6l1.3-1.3A1 1 0 0 1 19 3v18a1 1 0 0 1-1.7.7L16 20.4l-1.3 1.3a1 1 0 0 1-1.4 0L12 20.4l-1.3 1.3a1 1 0 0 1-1.4 0L8 20.4l-1.3 1.3A1 1 0 0 1 5 21V3c0-.4.2-.8.6-1ZM9 7a1 1 0 0 0 0 2h6a1 1 0 1 0 0-2H9Zm0 4a1 1 0 1 0 0 2h6a1 1 0 1 0 0-2H9Zm0 4a1 1 0 1 0 0 2h6a1 1 0 1 0 0-2H9Z" clip-rule="evenodd"/>
                </svg>
                    <h5 class="mb-2 text-sm font-semibold tracking-tight text-gray-900 dark:text-white">Data Order Telah Diambil</h5>
            </div>
            <p class="mb-3 text-4xl font-normal text-gray-500 dark:text-gray-400">{{$orderCounts['telah diambil']}}</p>
        </div>
    </div>
</div>
@endif
@endauth

<section class="bg-white dark:bg-gray-900">
    <div class="py-8 px-4 mx-auto max-w-screen-xl text-center lg:py-16">
        <h1 class="mb-4 text-4xl font-extrabold tracking-tight leading-none text-gray-900 md:text-5xl lg:text-6xl dark:text-white">SELAMAT DATANG {{ Auth::user()->role }}</h1>
        <p class="mb-8 text-lg font-normal text-gray-500 lg:text-xl sm:px-16 lg:px-48 dark:text-gray-400">Semangat Bekerja Dihari Ini</p>
    </div>
</section>
<div class="flex justify-center items-center">
    <hr class="w-1/2 text-center">
</div>
<section class="text-gray-600 body-font max-w-screen-xl mx-auto">
        <div class="container px-4 py-8 mx-auto">
            <h1 class="text-3xl font-medium title-font text-gray-900 mb-12 text-center">Galeri</h1>
            <div class="flex flex-wrap -m-4">
                <!-- Mulai Looping untuk Menampilkan Foto -->
                @for ($i = 1; $i <= 16; $i++)
                    <div class="lg:w-1/4 md:w-1/2 p-4 w-full">
                        <a class="block relative h-48 rounded overflow-hidden">
                            <img alt="gallery" class="object-cover object-center w-full h-full block" src="https://via.placeholder.com/300">
                        </a>
                    </div>
                @endfor
                <!-- Selesai Looping -->
            </div>
        </div>
    </section>
<div class="flex justify-center items-center my-10">
    <hr class="w-1/2 text-center">
</div>
@endsection
<script>
      document.addEventListener("DOMContentLoaded", function () {
    const successAlert = document.getElementById('success-alert');
    if (successAlert) {
      successAlert.classList.add('show-alert'); // Tambahkan kelas CSS show-alert
      setTimeout(() => {
        successAlert.classList.remove('show-alert'); // Hapus kelas CSS show-alert
        successAlert.classList.add('hide-alert'); // Tambahkan kelas CSS hide-alert
        setTimeout(() => {
          successAlert.remove();
        }, 500); // Waktu tambahan sebelum menghapus elemen (opsional)
      }, 2000); // Hilangkan alert setelah 2 detik
    }
  });
</script>
