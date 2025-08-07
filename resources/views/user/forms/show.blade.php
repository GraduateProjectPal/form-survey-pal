<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $form->judul }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen">
        @include('layouts.navigation-user')

        <main>
            <div class="py-12">
                <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                    <form method="POST" action="{{ route('form.store', $form) }}">
                        @csrf

                        {{-- PERBAIKAN: Menampilkan notifikasi error validasi --}}
                        @if ($errors->any())
                            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md" role="alert">
                                <p class="font-bold">Harap perbaiki error berikut:</p>
                                <ul class="list-disc list-inside mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Header Form -->
                        <div class="bg-white rounded-lg shadow-sm border-t-8 border-indigo-600 mb-6">
                            <div class="p-6">
                                <h1 class="text-3xl font-bold text-gray-900">{{ $form->judul }}</h1>
                                <p class="text-gray-600 mt-2">{{ $form->deskripsi }}</p>
                            </div>
                        </div>

                        <!-- Daftar Pertanyaan -->
                        <div class="space-y-6">
                            @foreach($form->questions as $question)
                            <div class="bg-white p-6 rounded-lg shadow-sm">
                                <label class="text-lg font-semibold text-gray-800">
                                    {{ $question->question_text }}
                                    @if($question->is_required)
                                        <span class="text-red-500">*</span>
                                    @endif
                                </label>

                                <div class="mt-4">
                                    @if($question->question_type === 'text')
                                        <input type="text" name="answers[{{ $question->id }}]" value="{{ old('answers.'.$question->id) }}" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @elseif($question->question_type === 'paragraph')
                                        <textarea name="answers[{{ $question->id }}]" rows="4" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('answers.'.$question->id) }}</textarea>
                                    @elseif($question->question_type === 'multiple_choice')
                                        <div class="space-y-2">
                                            @foreach($question->options as $option)
                                            <label class="flex items-center">
                                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option['text'] }}" @if(old('answers.'.$question->id) == $option['text']) checked @endif class="text-indigo-600 focus:ring-indigo-500">
                                                <span class="ml-3 text-gray-700">{{ $option['text'] }}</span>
                                            </label>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Tombol Submit -->
                        <div class="flex items-center justify-end mt-8">
                            <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-indigo-700 transition">
                                Kirim Jawaban
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
