<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation-user')

        <!-- Page Heading -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Daftar Form Survei') }}
                </h2>
            </div>
        </header>

        <!-- Page Content -->
        <main>
            <div class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    
                    {{-- PERBAIKAN: Menampilkan notifikasi sukses setelah submit --}}
                    @if (session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md shadow-sm" role="alert">
                            <p class="font-bold">Selesai!</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    @if($forms->isEmpty())
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 text-gray-900 text-center">
                                <p>Saat ini tidak ada form yang tersedia untuk divisi Anda.</p>
                            </div>
                        </div>
                    @else
                        <div class="space-y-6">
                            @foreach($forms as $form)
                                @php
                                    // Cek status pengerjaan form oleh user ini
                                    $submission = $form->submissions->first();
                                    $isCompleted = $submission && $submission->status === 'Selesai';
                                @endphp
                                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                    <div class="p-6 text-gray-900 flex justify-between items-center">
                                        <div>
                                            <h3 class="text-lg font-bold text-gray-900">{{ $form->judul }}</h3>
                                            <p class="text-sm text-gray-600 mt-1">{{ $form->deskripsi }}</p>
                                            <p class="text-xs text-gray-400 mt-2">Berakhir pada: {{ $form->end_date ? $form->end_date->format('d M Y, H:i') : 'Tidak ditentukan' }}</p>
                                        </div>
                                        <div class="text-right">
                                            @if($isCompleted)
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                                    Sudah Dikerjakan
                                                </span>
                                                <a href="{{ route('form.show', $form) }}" class="mt-2 block text-sm text-indigo-600 hover:underline">
                                                    Lihat Jawaban
                                                </a>
                                            @else
                                                 <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                                    Belum Dikerjakan
                                                </span>
                                                <a href="{{ route('form.show', $form) }}" class="mt-2 inline-block bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-indigo-700 transition">
                                                    Mulai Kerjakan
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</body>
</html>
