<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            {{ __('Edit File') }}: {{ $upload->filename }}
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto py-12 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-6">Perbarui Berkas</h3>

            <!-- Form Edit -->
            <form action="{{ route('upload.update', $upload->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Field Nama File Baru -->
                <div>
                    <label for="new_filename" class="block font-medium text-sm text-gray-700">Nama File Baru (Opsional)</label>
                    <input type="text" 
                           name="new_filename" 
                           id="new_filename" 
                           value="{{ old('new_filename', $upload->filename) }}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                           placeholder="Masukkan nama baru, atau biarkan kosong">
                    @error('new_filename')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Field Ganti File -->
                <div>
                    <label for="file" class="block font-medium text-sm text-gray-700">Ganti File (Opsional)</label>
                    <input type="file" 
                           name="file" 
                           id="file" 
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <p class="text-sm text-gray-500 mt-1">Saat ini: **{{ $upload->filename }}**. Upload file baru untuk menggantinya.</p>
                    @error('file')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end space-x-3">
                    <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-800">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>