<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation-admin')

        <!-- Page Heading -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Dashboard Admin Divisi') }}
                </h2>
            </div>
        </header>

        <!-- Page Content -->
        <main>
            <div class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    @if($formStats->isEmpty())
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 text-gray-900 text-center">
                                <p>Anda belum membuat form survei apapun.</p>
                                <a href="{{ route('admin.forms.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                                    Buat Form Pertama Anda
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($formStats as $stat)
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                                <h3 class="text-lg font-bold text-gray-900 truncate">{{ $stat['form']->judul }}</h3>
                                <p class="text-sm text-gray-500 mt-1">Dibuat pada: {{ $stat['form']->created_at->format('d M Y') }}</p>
                                
                                <div class="mt-4 flex items-center justify-center">
                                    <div class="w-40 h-40 relative">
                                        <canvas id="chart-{{ $stat['form']->id }}"></canvas>
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <span class="text-2xl font-bold text-gray-800">{{ $stat['completion_rate'] }}%</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 text-center">
                                    <p class="text-xl font-semibold text-gray-800">{{ $stat['completed'] }} dari {{ $stat['total_users'] }}</p>
                                    <p class="text-sm text-gray-600">telah mengisi form</p>
                                </div>

                                <div class="mt-4 pt-4 border-t border-gray-200 text-sm text-gray-600 space-y-1">
                                    <p><strong>Mulai:</strong> {{ $stat['form']->start_date ? $stat['form']->start_date->format('d M Y, H:i') : 'Belum diatur' }}</p>
                                    <p><strong>Berakhir:</strong> {{ $stat['form']->end_date ? $stat['form']->end_date->format('d M Y, H:i') : 'Belum diatur' }}</p>
                                </div>

                                <div class="mt-6 text-center">
                                    <a href="{{ route('admin.forms.show', $stat['form']->id) }}"
                                       class="inline-block px-4 py-2 bg-indigo-500 text-white text-sm rounded hover:bg-indigo-600">
                                        Lihat Jawaban
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @foreach($formStats as $stat)
                const ctx{{ $stat['form']->id }} = document.getElementById('chart-{{ $stat['form']->id }}');
                if (ctx{{ $stat['form']->id }}) {
                    new Chart(ctx{{ $stat['form']->id }}, {
                        type: 'doughnut',
                        data: {
                            labels: ['Sudah Mengisi', 'Belum Mengisi'],
                            datasets: [{
                                data: [{{ $stat['completed'] }}, {{ $stat['not_completed'] }}],
                                backgroundColor: ['#4f46e5', '#e5e7eb'],
                                borderWidth: 0,
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '75%',
                            plugins: {
                                legend: { display: false },
                                tooltip: { enabled: true }
                            }
                        }
                    });
                }
            @endforeach
        });
    </script>
</body>
</html>
