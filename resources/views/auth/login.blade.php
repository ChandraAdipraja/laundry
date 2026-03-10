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
@vite(['resources/css/app.css','resources/js/app.js'])
@if(session('loginError'))
<div id="success-alert" class="fixed top-0 left-0 z-[999] w-1/5 flex items-center justify-center mt-3 ml-3 p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-green-400" role="alert">
    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <path stroke="red" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6m0 12L6 6"/>
    </svg>
  <span class="sr-only">Info</span>
  <div class="ml-3">
    <strong class="font-medium">Error</strong> {{ session('loginError') }}
  </div>
</div>
@endif
<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="flex justify-center px-5 items-center h-screen bg-gray-200">
        <!-- Komponen kiri -->
        <div class="w-1/4 h-1/2 p-8 bg-white shadow-md rounded-lg flex flex-col  justify-center">
            <h2 class="text-2xl font-bold mb-4 text-center">Login</h2>
            <form>
                <div class="mb-4">
                    <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                    <input type="text" id="username" name="username" class="border rounded-lg px-3 py-2 w-full" placeholder="Masukkan username" required>
                </div>
                <div class="mb-6">
                    <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" id="password" name="password" class="border rounded-lg px-3 py-2 w-full" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Login</button>
            </form>
        </div>
        <!-- Komponen kanan -->
        <div class="w-1/4 h-1/2 p-8 bg-gradient-to-r from-blue-500 to-purple-500 text-white flex justify-center items-center rounded-lg">
            <div>
                <h2 class="text-3xl font-bold mb-4 text-center">Login ke Aplikasi</h2>
                <p class="text-lg text-center">Selamat datang kembali!</p>
            </div>
        </div>
    </div>
</form>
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
      }, 5000); // Hilangkan alert setelah 2 detik
    }
  });
</script>
