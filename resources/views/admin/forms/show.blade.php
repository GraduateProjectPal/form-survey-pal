@include('layouts.navigation-admin') {{-- Navbar admin --}}

<div class="container mt-4">
    <h2 class="mb-4">Detail Form Survey</h2>

    {{-- Informasi User --}}
    <div class="card mb-3">
        <div class="card-header">Informasi User</div>
        <div class="card-body">
            <p><strong>Nama:</strong> {{ $form->user->name ?? '-' }}</p>
            <p><strong>Email:</strong> {{ $form->user->email ?? '-' }}</p>
            <p><strong>Divisi:</strong> {{ $form->user->division->name ?? '-' }}</p>
        </div>
    </div>

    {{-- Jawaban Form --}}
    <div class="card mb-3">
        <div class="card-header">Jawaban Survey</div>
        <div class="card-body">
            <p><strong>Pertanyaan 1:</strong> {{ $form->answer1 }}</p>
            <p><strong>Pertanyaan 2:</strong> {{ $form->answer2 }}</p>
            <p><strong>Pertanyaan 3:</strong> {{ $form->answer3 }}</p>
            <p><strong>Pertanyaan 4:</strong> {{ $form->answer4 }}</p>
            <p><strong>Pertanyaan 5:</strong> {{ $form->answer5 }}</p>
        </div>
    </div>

    {{-- Kembali ke Daftar --}}
    <a href="{{ route('admin.forms.index') }}" class="btn btn-secondary">Kembali</a>
</div>
