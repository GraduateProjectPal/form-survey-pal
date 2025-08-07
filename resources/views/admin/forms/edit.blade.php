<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Form Builder</title>

    <!-- Tailwind CSS dari CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js (defer penting agar script dimuat setelah HTML) -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <style>
        .question-card { transition: border-color 0.2s ease-in-out; }
    </style>
</head>
<body class="font-sans antialiased bg-[#F0F4F9]">
    
    @include('layouts.navigation-admin')

    <div 
        x-data="formBuilder" 
        x-init="init()" 
        class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8"
    >
        
        <!-- Tabs -->
        <div class="w-full flex justify-center mb-4">
            <div class="bg-white p-1 rounded-lg shadow-sm flex">
                <button 
                    type="button"
                    @click="activeTab = 'pertanyaan'"
                    :class="activeTab === 'pertanyaan' ? 'bg-indigo-600 text-white' : 'text-gray-600 hover:bg-gray-100'"
                    class="px-6 py-2 text-sm font-semibold rounded-md transition-colors"
                >Pertanyaan</button>
                <button 
                    type="button"
                    @click="activeTab = 'jawaban'"
                    :class="activeTab === 'jawaban' ? 'bg-indigo-600 text-white' : 'text-gray-600 hover:bg-gray-100'"
                    class="px-6 py-2 text-sm font-semibold rounded-md transition-colors"
                >Jawaban</button>
                <button 
                    type="button"
                    @click="activeTab = 'setelan'"
                    :class="activeTab === 'setelan' ? 'bg-indigo-600 text-white' : 'text-gray-600 hover:bg-gray-100'"
                    class="px-6 py-2 text-sm font-semibold rounded-md transition-colors"
                >Setelan</button>
            </div>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md" role="alert">
                <p class="font-bold">Terjadi Kesalahan Validasi</p>
                <ul class="list-disc list-inside mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form utama sekarang membungkus semua tab -->
        <form method="POST" action="{{ route('admin.forms.update', $form) }}">
            @csrf
            @method('PUT')

            <!-- Konten Tab Pertanyaan -->
            <div x-show="activeTab === 'pertanyaan'">
                <!-- Header Form -->
                <div class="bg-white rounded-lg shadow-sm border-t-8 border-indigo-600 mb-6">
                    <div class="p-6">
                        <input type="text" name="judul" value="{{ old('judul', $form->judul) }}" class="text-3xl w-full border-0 border-b border-gray-200 focus:ring-0 focus:border-indigo-500 p-2 mb-2">
                        <textarea name="deskripsi" class="text-gray-600 w-full mt-1 border-0 focus:ring-0 focus:border-indigo-500 p-2" placeholder="Deskripsi Formulir">{{ old('deskripsi', $form->deskripsi) }}</textarea>
                    </div>
                </div>
                
                <!-- Container untuk Pertanyaan Dinamis -->
                <div id="questions-container" class="space-y-4 relative">
                    <template x-for="(question, questionIndex) in questions" :key="questionIndex">
                        <div 
                            class="bg-white rounded-lg shadow-sm border-l-8 question-card"
                            :class="{'border-indigo-600': activeQuestionIndex === questionIndex, 'border-transparent': activeQuestionIndex !== questionIndex}"
                            @click="setActiveQuestion(questionIndex)"
                        >
                            <div class="p-6">
                                <input type="hidden" :name="`questions[${questionIndex}][id]`" x-model="question.id">
                                <div class="flex items-start justify-between gap-4">
                                    <input type="text" :name="`questions[${questionIndex}][question_text]`" x-model="question.question_text" class="text-lg w-full border-0 focus:ring-0 focus:border-b-2 focus:border-indigo-500 p-2" placeholder="Pertanyaan">
                                    <select :name="`questions[${questionIndex}][question_type]`" x-model="question.question_type" class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="text">Jawaban Singkat</option>
                                        <option value="paragraph">Paragraf</option>
                                        <option value="multiple_choice">Pilihan Ganda</option>
                                    </select>
                                </div>
                                <div class="mt-6">
                                    <div x-show="question.question_type === 'text' || question.question_type === 'paragraph'" class="text-gray-400 border-b-2 border-dashed pb-2">
                                        <p x-text="question.question_type === 'text' ? 'Teks jawaban singkat' : 'Teks jawaban panjang'"></p>
                                    </div>
                                    <div x-show="question.question_type === 'multiple_choice'" class="space-y-3">
                                        <template x-for="(option, optionIndex) in question.options" :key="optionIndex">
                                            <div class="flex items-center space-x-3">
                                                <input type="radio" class="text-indigo-600 cursor-not-allowed" disabled>
                                                <input type="text" :name="`questions[${questionIndex}][options][${optionIndex}][text]`" x-model="option.text" class="flex-grow border-0 focus:ring-0 focus:border-b focus:border-indigo-500 p-1" placeholder="Opsi">
                                                <button type="button" @click.stop="removeOption(questionIndex, optionIndex)" title="Hapus Opsi" class="text-gray-400 hover:text-red-500">&times;</button>
                                            </div>
                                        </template>
                                        <div class="flex items-center space-x-3 mt-2">
                                            <input type="radio" class="text-indigo-600 cursor-not-allowed" disabled>
                                            <button type="button" @click.stop="addOption(questionIndex)" class="text-indigo-600 hover:underline p-1 text-sm">Tambahkan opsi</button>
                                        </div>
                                    </div>
                                </div>
                                <hr class="my-6">
                                <div class="flex items-center justify-end space-x-4">
                                    <label class="flex items-center space-x-2 text-sm text-gray-600 cursor-pointer">
                                        <input type="checkbox" :name="`questions[${questionIndex}][is_required]`" x-model="question.is_required" class="hidden" value="on">
                                        <div class="relative"><div class="w-10 h-6 bg-gray-200 rounded-full shadow-inner"></div><div class="absolute w-4 h-4 bg-white rounded-full shadow inset-y-0 left-0 transition-transform duration-300 ease-in-out" :class="{'translate-x-full bg-indigo-600': question.is_required}" style="top: 4px; left: 4px;"></div></div>
                                        <span>Wajib diisi</span>
                                    </label>
                                    <button type="button" @click.stop="removeQuestion(questionIndex)" title="Hapus Pertanyaan" class="text-gray-500 hover:text-red-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>
                                </div>
                            </div>
                        </div>
                    </template>
                    <div class="sticky top-1/3 -right-20 float-right">
                        <div class="bg-white rounded-lg shadow-lg p-2 flex flex-col items-center space-y-2">
                            <button type="button" @click="addQuestion(activeQuestionIndex)" class="p-2 rounded-full hover:bg-gray-100 text-gray-600" title="Tambah Pertanyaan"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Konten untuk Tab Setelan -->
            <div x-show="activeTab === 'setelan'" class="bg-white p-6 rounded-lg shadow-sm space-y-6">
                <h2 class="text-xl font-semibold text-gray-800">Jadwal Form</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="start_date" class="block font-medium text-sm text-gray-700">Tanggal Mulai</label>
                        <input type="datetime-local" id="start_date" name="start_date"
                               value="{{ old('start_date', $form->start_date ? \Carbon\Carbon::parse($form->start_date)->format('Y-m-d\TH:i') : '') }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="end_date" class="block font-medium text-sm text-gray-700">Tanggal Berakhir</label>
                        <input type="datetime-local" id="end_date" name="end_date"
                               value="{{ old('end_date', $form->end_date ? \Carbon\Carbon::parse($form->end_date)->format('Y-m-d\TH:i') : '') }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
            </div>

            <!-- Konten untuk Tab Jawaban -->
            <div x-show="activeTab === 'jawaban'" class="bg-white p-6 rounded-lg shadow-sm">
                <h2 class="text-xl font-semibold">Jawaban</h2>
                <p class="text-gray-500 mt-2">Fitur untuk menampilkan jawaban akan dibuat di sini.</p>
            </div>

            <!-- Tombol Simpan Form (selalu terlihat) -->
            <div class="flex items-center justify-end mt-8">
                <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-indigo-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- Data awal untuk Alpine.js --}}
    <script id="form-initial-data" type="application/json">
        {!! $form->questions->toJson() !!}
    </script>

    {{-- Logika JavaScript diletakkan di sini untuk keandalan --}}
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('formBuilder', () => ({
                questions: [],
                activeQuestionIndex: null,
                activeTab: 'pertanyaan',
                init() {
                    const initialData = JSON.parse(document.getElementById('form-initial-data').textContent);
                    this.questions = (initialData || []).map(q => ({...q, options: q.options || []}));
                    if (this.questions.length === 0) {
                        this.addQuestion();
                    }
                    this.setActiveQuestion(0);
                },
                setActiveQuestion(index) {
                    this.activeQuestionIndex = index;
                },
                addQuestion(index = null) {
                    const newQuestion = {
                        id: null,
                        question_text: '',
                        question_type: 'text',
                        is_required: false,
                        options: []
                    };
                    if (index !== null && index < this.questions.length) {
                        this.questions.splice(index + 1, 0, newQuestion);
                        this.setActiveQuestion(index + 1);
                    } else {
                        this.questions.push(newQuestion);
                        this.setActiveQuestion(this.questions.length - 1);
                    }
                },
                removeQuestion(index) {
                    this.questions.splice(index, 1);
                    if (this.activeQuestionIndex >= index && this.questions.length > 0) {
                        this.setActiveQuestion(Math.max(0, this.activeQuestionIndex - 1));
                    } else if (this.questions.length > 0) {
                        this.setActiveQuestion(0);
                    } else {
                        this.activeQuestionIndex = null;
                    }
                },
                addOption(questionIndex) {
                    if (this.questions[questionIndex]) {
                        this.questions[questionIndex].options.push({ text: '' });
                    }
                },
                removeOption(questionIndex, optionIndex) {
                    if (this.questions[questionIndex]) {
                        this.questions[questionIndex].options.splice(optionIndex, 1);
                    }
                }
            }));
        });
    </script>
</body>
</html>
