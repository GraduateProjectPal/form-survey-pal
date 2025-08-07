<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }} - Manajemen Form</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            <!-- Navigation -->
            @include('layouts.navigation-admin')

            <!-- Page Heading -->
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ __('Manajemen Form Survei') }}
                    </h2>
                </div>
            </header>

            <!-- Page Content -->
            <main>
                <div class="py-12">
                    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 text-gray-900">
                                <!-- Tombol Tambah Form -->
                                <a href="{{ route('admin.forms.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 mb-4">
                                    Buat Form Baru
                                </a>

                                <!-- Pesan Sukses -->
                                @if (session('success'))
                                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                                        <strong class="font-bold">Sukses!</strong>
                                        <span class="block sm:inline">{{ session('success') }}</span>
                                    </div>
                                @endif

                                <!-- Tabel Daftar Form -->
                                <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                                    <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                            <tr>
                                                <th scope="col" class="px-6 py-3">Judul Form</th>
                                                <th scope="col" class="px-6 py-3">Jadwal Aktif</th>
                                                <th scope="col" class="px-6 py-3">Dibuat Pada</th>
                                                <th scope="col" class="px-6 py-3"><span class="sr-only">Aksi</span></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($forms as $form)
                                            <tr class="bg-white border-b hover:bg-gray-50">
                                                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                                    {{ $form->judul }}
                                                </th>
                                                <td class="px-6 py-4 text-xs text-gray-600">
                                                    <div>
                                                        <strong>Mulai:</strong> {{ $form->start_date ? $form->start_date->format('d M Y, H:i') : 'N/A' }}
                                                    </div>
                                                    <div>
                                                        <strong>Selesai:</strong> {{ $form->end_date ? $form->end_date->format('d M Y, H:i') : 'N/A' }}
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ $form->created_at->format('d M Y') }}
                                                </td>
                                                <td class="px-6 py-4 text-right">
                                                    <a href="{{ route('admin.forms.edit', $form) }}" class="font-medium text-blue-600 hover:underline">Edit</a>
                                                    <form action="{{ route('admin.forms.destroy', $form) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus form ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="font-medium text-red-600 hover:underline ml-4">Hapus</button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada form yang dibuat.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <!-- Paginasi -->
                                <div class="mt-4">
                                    {{ $forms->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
