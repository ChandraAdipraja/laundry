@vite(['resources/css/app.css','resources/js/app.js'])
<nav class="bg-white border-gray-200 dark:bg-gray-900">
  <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4 border-b-2">
    <a href="https://flowbite.com/" class="flex items-center space-x-3 rtl:space-x-reverse">
        <img src="https://flowbite.com/docs/images/logo.svg" class="h-8" alt="Flowbite Logo" />
        <span class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white">K-Laundry</span>
    </a>
    <button data-collapse-toggle="navbar-default" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600" aria-controls="navbar-default" aria-expanded="false">
        <span class="sr-only">Open main menu</span>
        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
        </svg>
    </button>
    <div class="hidden w-full md:block md:w-auto" id="navbar-default">
      <ul class="font-medium flex flex-col p-4 md:p-0 mt-4 border border-gray-100 rounded-lg bg-gray-50 md:flex-row md:space-x-8 rtl:space-x-reverse md:mt-0 md:border-0 md:bg-white dark:bg-gray-800 md:dark:bg-gray-900 dark:border-gray-700">
        @guest
          <li>
            <a href="/" class="block py-2 px-3 text-black bg-blue-700 rounded md:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:text-blue-500" aria-current="page">Home</a>
          </li>
        @endguest
        @auth
          @if(Auth::user()->role === 'Administrator')
            <li>
              <a href="{{route('dashboard')}}" class="block py-2 px-3 text-black bg-blue-700 rounded md:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:text-blue-500" aria-current="page">Home </a>
            </li>
            <li>
              <a href="{{route('petugas')}}" class="block py-2 px-3 text-black bg-blue-700 rounded md:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:text-blue-500" aria-current="page">Data Petugas</a>
            </li>
            <li>
              <a href="{{route('transaksi')}}" class="block py-2 px-3 text-black bg-blue-700 rounded md:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:text-blue-500" aria-current="page">Data Transaksi</a>
            </li>
            <li>
              <a href="{{route('pembayaran')}}" class="block py-2 px-3 text-black bg-blue-700 rounded md:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:text-blue-500" aria-current="page">Data Jenis Pembayaran</a>
            </li>
            <li>
              <a href="{{route('layanan')}}" class="block py-2 px-3 text-black bg-blue-700 rounded md:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:text-blue-500" aria-current="page">Data Jenis Layanan</a>
            </li>
          @elseif(Auth::user()->role === 'Petugas')
            <li>
              <a href="{{route('dashboard')}}" class="block py-2 px-3 text-black bg-blue-700 rounded md:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:text-blue-500" aria-current="page">Home </a>
            </li>
            <li>
              <a href="{{route('transaksi')}}" class="block py-2 px-3 text-black bg-blue-700 rounded md:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:text-blue-500" aria-current="page">Data Transaksi</a>
            </li>
          @elseif(Auth::user()->role === 'Pimpinan')
            <li>
              <a href="{{route('dashboard')}}" class="block py-2 px-3 text-black bg-blue-700 rounded md:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:text-blue-500" aria-current="page">Home </a>
            </li>
          @endif
          <li>
            <a href="/history" class="block py-2 px-3 text-black bg-blue-700 rounded md:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:text-blue-500" aria-current="page">Lihat History</a>
          </li>
          <li>
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit">Logout</button>
            </form>
          </li>
        @else
          <li>
            <a href="/history" class="block py-2 px-3 text-black bg-blue-700 rounded md:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:text-blue-500" aria-current="page">Lihat History</a>
          </li>
          <li>
            <a href="{{ route('login') }}" class="block py-2 px-3 text-black bg-blue-700 rounded md:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:text-blue-500" aria-current="page">Login</a>
          </li>
        @endauth

      </ul>
    </div>
  </div>
</nav>


@yield('content')
<footer class="bg-white rounded-lg shadow m-4 dark:bg-gray-800 max-w-screen-xl mx-auto">
    <div class=" p-4 md:flex md:items-center md:justify-between">
      <span class="text-sm text-gray-500 sm:text-center dark:text-gray-400">© 2024 <a href="https://flowbite.com/" class="hover:underline">K-Laundry</a>. Seluruh hak cipta.
    </span>
    <ul class="flex flex-wrap items-center mt-3 text-sm font-medium text-gray-500 dark:text-gray-400 sm:mt-0">
        <li>
            <a href="#" class="hover:underline me-4 md:me-6">About</a>
        </li>
        <li>
            <a href="#" class="hover:underline">Contact</a>
        </li>
    </ul>
    </div>
</footer>
