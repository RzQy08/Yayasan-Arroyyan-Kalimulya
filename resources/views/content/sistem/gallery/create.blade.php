
@extends('admin.layout')

@section('title', 'Tambah Gambar Galeri')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Tambah Gambar Galeri</h2>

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

        <!-- Single Upload Form -->
        <div class="bg-gray-50 p-6 rounded-lg mb-6 border border-gray-200">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Unggah Satu Gambar (Cover)</h3>
            <form action="{{ route('content.sistem.gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="upload_type" value="single">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="id_program_single" class="block text-sm font-medium text-gray-700 mb-1">Program</label>
                        <select name="id_program" id="id_program_single" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                            @foreach($programs as $program)
                                <option value="{{ $program->id_program }}">{{ $program->nama_program ?? 'Program ' . $program->id_program }}</option>
                            @endforeach
                        </select>
                        @error('id_program')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="kategori_single" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select name="kategori" id="kategori_single" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="Kegiatan">Kegiatan</option>
                            <option value="Dokumentasi">Dokumentasi</option>
                            <option value="Pengumuman">Pengumuman</option>
                        </select>
                        @error('kategori')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="judul_single" class="block text-sm font-medium text-gray-700 mb-1">Judul Gambar</label>
                        <input type="text" name="judul" id="judul_single" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required maxlength="100">
                        @error('judul')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="tanggal_upload_single" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Upload</label>
                        <input type="date" name="tanggal_upload" id="tanggal_upload_single" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @error('tanggal_upload')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="deskripsi_single" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi_single" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="link_asli_single" class="block text-sm font-medium text-gray-700 mb-1">Link Asli (Opsional)</label>
                        <input type="url" name="link_asli" id="link_asli_single" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="https://example.com">
                        @error('link_asli')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="gambar_utama_single" class="block text-sm font-medium text-gray-700 mb-1">Gambar Cover (Disimpan ke Galeri)</label>
                        <input type="file" name="gambar_utama" id="gambar_utama_single" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" accept="image/jpeg,image/png,image/jpg" required>
                        <p class="text-sm text-gray-500 mt-1">Format: JPG, JPEG, PNG. Maksimal 2MB.</p>
                        @error('gambar_utama')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('content.sistem') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-save mr-2"></i> Simpan
                    </button>
                </div>
            </form>
        </div>

        <!-- Bundle Upload Form -->
        <div class="bg-gray-50 p-6 rounded-lg mb-6 border border-gray-200">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Unggah Banyak Gambar (Cover + Maks. 6 Tambahan)</h3>
            <form action="{{ route('content.sistem.gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4" onsubmit="return validateBundleImages()">
                @csrf
                <input type="hidden" name="upload_type" value="bundle">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="id_program_bundle" class="block text-sm font-medium text-gray-700 mb-1">Program</label>
                        <select name="id_program" id="id_program_bundle" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                            @foreach($programs as $program)
                                <option value="{{ $program->id_program }}">{{ $program->nama_program ?? 'Program ' . $program->id_program }}</option>
                            @endforeach
                        </select>
                        @error('id_program')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="kategori_bundle" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select name="kategori" id="kategori_bundle" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="Kegiatan">Kegiatan</option>
                            <option value="Dokumentasi">Dokumentasi</option>
                            <option value="Pengumuman">Pengumuman</option>
                        </select>
                        @error('kategori')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="judul_bundle" class="block text-sm font-medium text-gray-700 mb-1">Judul Gambar</label>
                        <input type="text" name="judul" id="judul_bundle" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required maxlength="100">
                        @error('judul')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="tanggal_upload_bundle" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Upload</label>
                        <input type="date" name="tanggal_upload" id="tanggal_upload_bundle" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @error('tanggal_upload')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="deskripsi_bundle" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi_bundle" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="link_asli_bundle" class="block text-sm font-medium text-gray-700 mb-1">Link Asli (Opsional)</label>
                        <input type="url" name="link_asli" id="link_asli_bundle" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="https://example.com">
                        @error('link_asli')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="gambar_utama_bundle" class="block text-sm font-medium text-gray-700 mb-1">Gambar Cover (Disimpan ke Galeri)</label>
                        <input type="file" name="gambar_utama" id="gambar_utama_bundle" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" accept="image/jpeg,image/png,image/jpg" required>
                        <p class="text-sm text-gray-500 mt-1">Format: JPG, JPEG, PNG. Maksimal 2MB.</p>
                        @error('gambar_utama')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="gambar_bundle" class="block text-sm font-medium text-gray-700 mb-1">Gambar Tambahan (Maks. 6 Gambar, Disimpan ke Foto)</label>
                        <input type="file" name="gambar_bundle[]" id="gambar_bundle" multiple class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" accept="image/jpeg,image/png,image/jpg">
                        <p class="text-sm text-gray-500 mt-1">Format: JPG, JPEG, PNG. Maksimal 2MB per gambar.</p>
                        @error('gambar_bundle.*')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('content.sistem') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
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
        function validateBundleImages() {
            const bundleInput = document.getElementById('gambar_bundle');
            if (bundleInput.files.length > 6) {
                alert('Maksimal 6 gambar tambahan dapat diunggah.');
                return false;
            }
            return true;
        }
    </script>
@endpush