    <!DOCTYPE html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Jawaban: {{ $form->judul }}</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    </head>
    <body class="font-sans antialiased bg-[#F0F4F9]">
        @include('layouts.navigation-admin')

        <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <!-- Tabs -->
            <div class="w-full flex justify-center mb-4">
                <div class="bg-white p-1 rounded-lg shadow-sm flex">
                    <a href="{{ route('admin.forms.edit', $form) }}" class="px-6 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-100 rounded-md transition-colors">Pertanyaan</a>
                    <a href="{{ route('admin.forms.answers', $form) }}" class="px-6 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-md transition-colors">Jawaban</a>
                </div>
            </div>

            <!-- Header Jawaban -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h1 class="text-2xl font-bold text-gray-900">{{ $form->judul }}</h1>
                <p class="text-gray-600 mt-2">Menampilkan {{ $form->submissions->count() }} dari {{ $totalUsersInDivision }} potensi jawaban.</p>
            </div>

            <!-- Daftar Jawaban dari User -->
            <div class="space-y-4">
                @forelse($form->submissions as $submission)
                <div x-data="{ open: false }" class="bg-white rounded-lg shadow-sm">
                    <button @click="open = !open" class="w-full flex justify-between items-center p-6 text-left">
                        <div>
                            <p class="font-semibold text-gray-800">{{ $submission->user->name ?? 'User Dihapus' }}</p>
                            <p class="text-sm text-gray-500">Mengirim pada: {{ $submission->submitted_at->format('d M Y, H:i') }}</p>
                        </div>
                        <svg class="w-6 h-6 text-gray-500 transform transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    
                    <div x-show="open" x-collapse class="px-6 pb-6 border-t border-gray-200">
                        <dl class="mt-4 space-y-4">
                            @foreach($form->questions as $question)
                            <div>
                                <dt class="font-semibold text-gray-700">{{ $question->question_text }}</dt>
                                <dd class="mt-1 text-gray-600 pl-4 border-l-2 border-gray-200">
                                    {{ $submission->jawaban[$question->id] ?? '-' }}
                                </dd>
                            </div>
                            @endforeach
                        </dl>
                    </div>
                </div>
                @empty
                <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                    <p class="text-gray-500">Belum ada jawaban yang masuk untuk form ini.</p>
                </div>
                @endforelse
            </div>
        </div>
    </body>
    </html>
    