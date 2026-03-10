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
<section class="bg-white dark:bg-gray-900">
    <div class="py-8 px-4 mx-auto max-w-screen-xl text-center lg:py-16">
        <h1 class="mb-4 text-4xl font-extrabold tracking-tight leading-none text-gray-900 md:text-5xl lg:text-6xl dark:text-white">SELAMAT DATANG DI K-ONE LAUNDRY</h1>
        <p class="mb-8 text-lg font-normal text-gray-500 lg:text-xl sm:px-16 lg:px-48 dark:text-gray-400">Menyediakan Jasa Cuci Baju,Cuci Sepatu,Pakaian Anda layak mendapat perawatan yang mewah. Jika bukan sekarang, kapan lagi?</p>
        <div class="flex flex-col space-y-4 sm:flex-row sm:justify-center sm:space-y-0">
            <a href="https://www.google.com/maps/place/Zimal+Sport/@-7.1842911,108.3617555,17z/data=!4m9!1m2!2m1!1slaundry+kawali!3m5!1s0x2e6f4301d923e5e7:0x4106ac9be4825bf5!8m2!3d-7.1842911!4d108.3665191!16s%2Fg%2F11jrly1msl?entry=ttu" class="inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center text-white rounded-lg bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900">
                Lokasi
                <svg class="w-3.5 h-3.5 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                </svg>
            </a>
            <a href="https://api.whatsapp.com/send/?phone=085328233864&text&type=phone_number&app_absent=0" class="py-3 px-5 sm:ms-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-70">
                Hubungi Di Whatsapp
            </a>  
        </div>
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
<form class="w-full max-w-2xl mx-auto">
        <h4 class="text-xl font-medium title-font text-gray-900 mb-4 text-left">Dapatkan Update Dari Kami Melalui Email <span class="font-bold text-red-600">!!!</span></h4>   
        <label for="default-email" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Email sign-up</label>
        <div class="relative">
            <div class="absolute inset-y-0 rtl:inset-x-0 start-0 flex items-center ps-3.5 pointer-events-none">
                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 16">
                    <path d="m10.036 8.278 9.258-7.79A1.979 1.979 0 0 0 18 0H2A1.987 1.987 0 0 0 .641.541l9.395 7.737Z"/>
                    <path d="M11.241 9.817c-.36.275-.801.425-1.255.427-.428 0-.845-.138-1.187-.395L0 2.6V14a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2.5l-8.759 7.317Z"/>
                </svg>
            </div>
            <input type="email" id="default-email" class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Enter your email here..." required />
            <button type="submit" class="text-white absolute end-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Sign up</button>
        </div>
    </form>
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
