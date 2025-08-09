@extends('admin.layout')

@section('title', 'Tambah Berita')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Tambah Berita</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 flex items-center">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6 flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-gray-50 p-6 rounded-lg mb-6 border border-gray-200">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Tambah Informasi Berita</h3>
            <form action="{{ route('content.berita.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Judul -->
                    <div>
                        <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul Berita</label>
                        <input type="text" name="judul" id="judul" value="{{ old('judul') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan judul berita" required>
                        @error('judul')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="kategori" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select name="kategori" id="kategori" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="" disabled {{ old('kategori') ? '' : 'selected' }}>Pilih Kategori</option>
                            <option value="Kegiatan" {{ old('kategori') == 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                            <option value="Dokumentasi" {{ old('kategori') == 'Dokumentasi' ? 'selected' : '' }}>Dokumentasi</option>
                            <option value="Pengumuman" {{ old('kategori') == 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                        </select>
                        @error('kategori')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Program -->
                    <div>
                        <label for="id_program" class="block text-sm font-medium text-gray-700 mb-1">Program</label>
                        <select name="id_program" id="id_program" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="" disabled {{ old('id_program') ? '' : 'selected' }}>Pilih Program</option>
                            @foreach($programs as $program)
                                <option value="{{ $program->id_program }}" {{ old('id_program') == $program->id_program ? 'selected' : '' }}>{{ $program->nama_program }}</option>
                            @endforeach
                        </select>
                        @error('id_program')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal Publikasi -->
                    <div>
                        <label for="tanggal_publikasi" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Publikasi</label>
                        <input type="date" name="tanggal_publikasi" id="tanggal_publikasi" value="{{ old('tanggal_publikasi') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                        @error('tanggal_publikasi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Isi Berita -->
                    <div class="md:col-span-2">
                        <label for="isi_berita" class="block text-sm font-medium text-gray-700 mb-1">Isi Berita</label>
                        <textarea name="isi_berita" id="isi_berita" rows="6"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Tulis isi berita di sini" required>{{ old('isi_berita') }}</textarea>
                        @error('isi_berita')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Link -->
                    <div class="md:col-span-2">
                        <label for="link" class="block text-sm font-medium text-gray-700 mb-1">Link (Opsional)</label>
                        <input type="url" name="link" id="link" value="{{ old('link') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="https://example.com">
                        @error('link')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Gambar Cover -->
                    <div class="md:col-span-2">
                        <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">Gambar Cover</label>
                        <input type="file" name="gambar" id="gambar" accept="image/jpeg,image/png,image/jpg"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                        <p class="text-sm text-gray-500 mt-1">Format: JPG, JPEG, PNG. Maksimal 2MB.</p>
                        @error('gambar')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Galeri -->
                    <div class="md:col-span-2">
                        <label for="galeri" class="block text-sm font-medium text-gray-700 mb-1">Gambar Tambahan (Opsional)</label>
                        <input type="file" name="galeri[]" id="galeri" multiple accept="image/jpeg,image/png,image/jpg"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <p class="text-sm text-gray-500 mt-1">Format: JPG, JPEG, PNG. Maksimal 2MB per gambar.</p>
                        @error('galeri.*')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end space-x-4">
                    <a href="{{ route('content.berita') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-save mr-2"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
@endpush

@push('scripts')
    <script>
        // Image Preview for Cover Image
        document.getElementById('gambar').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file && file.size > 2 * 1024 * 1024) {
                alert('Ukuran gambar cover maksimal 2MB!');
                event.target.value = '';
            }
        });

        // Image Preview for Gallery Images
        document.getElementById('galeri').addEventListener('change', function(event) {
            const files = event.target.files;
            for (let file of files) {
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran setiap gambar galeri maksimal 2MB!');
                    event.target.value = '';
                    return;
                }
            }
        });
    </script>
@endpush