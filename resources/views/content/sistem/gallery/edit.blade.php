```php
@extends('admin.layout')

@section('title', 'Edit Gambar Galeri')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Edit Gambar Galeri</h2>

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
            <h3 class="text-lg font-medium text-gray-900 mb-4">Edit Galeri</h3>
            <form action="{{ route('content.sistem.gallery.update', $gallery->id_galeri) }}" method="POST" enctype="multipart/form-data" class="space-y-4" id="update-form" onsubmit="return validateBundleImages()">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="id_program" class="block text-sm font-medium text-gray-700 mb-1">Program</label>
                        <select name="id_program" id="id_program" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                            @foreach($programs as $program)
                                <option value="{{ $program->id_program }}" {{ $gallery->id_program == $program->id_program ? 'selected' : '' }}>
                                    {{ $program->nama_program ?? 'Program ' . $program->id_program }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_program')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="kategori" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select name="kategori" id="kategori" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="Kegiatan" {{ $gallery->kategori == 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                            <option value="Dokumentasi" {{ $gallery->kategori == 'Dokumentasi' ? 'selected' : '' }}>Dokumentasi</option>
                            <option value="Pengumuman" {{ $gallery->kategori == 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                        </select>
                        @error('kategori')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul Gambar</label>
                        <input type="text" name="judul" id="judul" value="{{ old('judul', $gallery->judul) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required maxlength="100">
                        @error('judul')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="tanggal_upload" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Upload</label>
                        <input type="date" name="tanggal_upload" id="tanggal_upload" value="{{ old('tanggal_upload', $gallery->tanggal_upload ? $gallery->tanggal_upload->format('Y-m-d') : '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @error('tanggal_upload')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ old('deskripsi', $gallery->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="link_asli" class="block text-sm font-medium text-gray-700 mb-1">Link Asli (Opsional)</label>
                        <input type="url" name="link_asli" id="link_asli" value="{{ old('link_asli', $gallery->link_asli) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="https://example.com">
                        @error('link_asli')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Cover Saat Ini (Disimpan ke Galeri)</label>
                        @if ($gallery->gambar)
                            <div class="mb-4">
                                <img src="{{ asset('storage/' . $gallery->gambar) }}" alt="{{ $gallery->judul }}" class="w-48 h-auto rounded-md">
                            </div>
                        @else
                            <p class="text-sm text-gray-500 mb-4">Tidak ada gambar cover saat ini.</p>
                        @endif
                        <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">Ganti Gambar Cover (Opsional)</label>
                        <input type="file" name="gambar" id="gambar" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" accept="image/jpeg,image/png,image/jpg">
                        <p class="text-sm text-gray-500 mt-1">Format: JPG, JPEG, PNG. Maksimal 2MB.</p>
                        @error('gambar')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    @if ($gallery->fotos->isNotEmpty())
                        <!-- Bundle Form: Additional Images Exist -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Tambahan Saat Ini (Disimpan ke Foto)</label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4" id="existing-images">
                                @foreach ($gallery->fotos as $foto)
                                    <div class="relative" data-foto-id="{{ $foto->id_foto }}">
                                        <img src="{{ asset('storage/' . $foto->gambar) }}" alt="Foto tambahan" class="w-full h-32 object-cover rounded-md">
                                        <button type="button" class="delete-foto-btn absolute top-2 right-2 bg-red-600 text-white p-1 rounded-full hover:bg-red-700" data-foto-id="{{ $foto->id_foto }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                            <label for="gambar_bundle" class="block text-sm font-medium text-gray-700 mb-1">Tambah Gambar Tambahan (Maks. {{ 6 - $gallery->fotos->count() }} Gambar, Disimpan ke Foto)</label>
                            <input type="file" name="gambar_bundle[]" id="gambar_bundle" multiple class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" accept="image/jpeg,image/png,image/jpg">
                            <p class="text-sm text-gray-500 mt-1">Format: JPG, JPEG, PNG. Maksimal 2MB per gambar.</p>
                            @error('gambar_bundle.*')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @else
                        <!-- Single Form: Add Additional Images Option -->
                        <div class="md:col-span-2" id="bundle-section" style="display: none;">
                            <label for="gambar_bundle" class="block text-sm font-medium text-gray-700 mb-1">Tambah Gambar Tambahan (Maks. 6 Gambar, Disimpan ke Foto)</label>
                            <input type="file" name="gambar_bundle[]" id="gambar_bundle" multiple class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" accept="image/jpeg,image/png,image/jpg">
                            <p class="text-sm text-gray-500 mt-1">Format: JPG, JPEG, PNG. Maksimal 2MB per gambar.</p>
                            @error('gambar_bundle.*')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="md:col-span-2">
                            <button type="button" id="toggle-bundle" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-plus mr-2"></i> Tambah Gambar
                            </button>
                        </div>
                    @endif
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

            <!-- Delete Forms for Additional Images -->
            @if ($gallery->fotos->isNotEmpty())
                @foreach ($gallery->fotos as $foto)
                    <form action="{{ route('content.sistem.gallery.foto.destroy', $foto->id_foto) }}" method="POST" class="delete-foto-form hidden" data-foto-id="{{ $foto->id_foto }}">
                        @csrf
                        @method('DELETE')
                    </form>
                @endforeach
            @endif
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
@endpush

@push('scripts')
    <script>
        // Prevent Enter key from submitting form in textarea
        document.getElementById('deskripsi').addEventListener('keydown', function(event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault(); // Prevent form submission
            }
        });

        // Prevent Enter key from submitting form in judul input
        document.getElementById('judul').addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault(); // Prevent form submission
            }
        });

        // Toggle bundle images section
        document.getElementById('toggle-bundle')?.addEventListener('click', function() {
            const bundleSection = document.getElementById('bundle-section');
            if (bundleSection.style.display === 'none') {
                bundleSection.style.display = 'block';
                this.textContent = 'Batalkan Tambah Gambar';
                this.innerHTML = '<i class="fas fa-minus mr-2"></i> Batalkan Tambah Gambar';
            } else {
                bundleSection.style.display = 'none';
                this.textContent = 'Tambah Gambar';
                this.innerHTML = '<i class="fas fa-plus mr-2"></i> Tambah Gambar';
                document.getElementById('gambar_bundle').value = ''; // Clear file input
            }
        });

        // Validate bundle images
        function validateBundleImages() {
            const bundleInput = document.getElementById('gambar_bundle');
            const existingImages = {{ $gallery->fotos->count() }};
            const newImages = bundleInput ? bundleInput.files.length : 0;
            if (existingImages + newImages > 6) {
                alert('Total gambar tambahan tidak boleh melebihi 6.');
                return false;
            }
            return true;
        }

        // Handle delete button clicks
        document.querySelectorAll('.delete-foto-btn').forEach(button => {
            button.addEventListener('click', function() {
                if (confirm('Apakah Anda yakin ingin menghapus foto ini?')) {
                    const fotoId = this.getAttribute('data-foto-id');
                    const deleteForm = document.querySelector(`.delete-foto-form[data-foto-id="${fotoId}"]`);
                    if (deleteForm) {
                        deleteForm.submit();
                    }
                }
            });
        });
    </script>
@endpush