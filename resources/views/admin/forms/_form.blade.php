@csrf
<!-- Judul Form -->
<div class="mb-4">
    <label for="judul" class="block font-medium text-sm text-gray-700">Judul Form</label>
    <input type="text" id="judul" name="judul" value="{{ old('judul', $form->judul ?? '') }}" required autofocus class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
    @error('judul')
        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
    @enderror
</div>

<!-- Deskripsi Form -->
<div class="mb-4">
    <label for="deskripsi" class="block font-medium text-sm text-gray-700">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="4">{{ old('deskripsi', $form->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
    @enderror
</div>

<!-- Tombol Simpan -->
<div class="flex items-center justify-end mt-4">
    <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
        Simpan
    </button>
</div>
