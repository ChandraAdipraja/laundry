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
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="flex text-center justify-between">
            <div>
                <h2 class="text-2xl font-semibold mb-4">Daftar Petugas</h2>
            </div>
            <div class="text-center">
                <a href="{{route('petugas.create')}}" class="text-md font-medium mb-4 text-white text-center bg-green-500 hover:bg-green-700 py-2 px-4 rounded-md">Tambah Data Petugas</a>
            </div>
        </div>
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($petugas as $index => $petugas)
                            <tr>
                                <td class="px-6 py-4 text-center whitespace-nowrap">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">{{ $petugas->name }}</td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">{{ $petugas->username }}</td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">{{ $petugas->role }}</td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                <a href="{{ route('petugas.edit', $petugas->id) }}" class="inline-block">
                                <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="blue" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.3 4.8 2.9 2.9M7 7H4a1 1 0 0 0-1 1v10c0 .6.4 1 1 1h11c.6 0 1-.4 1-1v-4.5m2.4-10a2 2 0 0 1 0 3l-6.8 6.8L8 14l.7-3.6 6.9-6.8a2 2 0 0 1 2.8 0Z"/>
                                </svg>
                            </a>
                            <form action="{{ route('petugas.destroy', $petugas->id) }}" method="POST" class="inline" id="deleteForm">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick=" return confirm('Apakah anda yakin ingin menghapus data dengan id , {{$petugas->name}}')" class="text-white py-2 rounded-md"><svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="red" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                                    </svg>
                                </button>
                            </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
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

  function confirmDelete() {
        return confirm('Apakah Anda yakin ingin menghapus data ini?');
    }
</script>
