@extends('admin.layout')

@section('title', 'Manajemen Fasilitas dan Pesan Yayasan')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Manajemen Fasilitas dan Pesan Yayasan</h2>

        <!-- Notifikasi -->
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 flex items-center">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6 flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
            </div>
        @endif

        <!-- Tab Navigation -->
        <div class="bg-gray-50 p-6 rounded-lg mb-6 border border-gray-200">
            <nav class="flex space-x-8 overflow-x-auto">
                <button onclick="openTab('fasilitas-tab')" id="fasilitas-tab-btn" class="tab-button active py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap">
                    <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full mr-2"><i class="fas fa-building mr-1"></i>Fasilitas</span>
                    Kelola Data
                </button>
                <button onclick="openTab('pesan-tab')" id="pesan-tab-btn" class="tab-button py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap">
                    <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full mr-2"><i class="fas fa-envelope mr-1"></i>Pesan Yayasan</span>
                    Kelola Data
                </button>
            </nav>
        </div>

        <!-- Tab Contents -->
        <div class="tab-content">
            <!-- Fasilitas Tab -->
            <div id="fasilitas-tab" class="tab-pane active">
                <!-- Form Tambah Fasilitas -->
                <div class="bg-gray-50 p-6 rounded-lg mb-6 border border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Tambah Fasilitas</h3>
                    <form action="{{ route('content.fasilitas.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Fasilitas</label>
                                <input type="text" name="nama" id="nama" value="{{ old('nama') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan nama fasilitas" required>
                                @error('nama')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="urutan" class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                                <input type="number" name="urutan" id="urutan" value="{{ old('urutan') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" min="0" required>
                                @error('urutan')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="id_program" class="block text-sm font-medium text-gray-700 mb-1">Program</label>
                                <select name="id_program" id="id_program" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="" {{ old('id_program') ? '' : 'selected' }}>Umum</option>
                                    @foreach ($programs as $program)
                                        <option value="{{ $program->id_program }}" {{ old('id_program') == $program->id_program ? 'selected' : '' }}>{{ $program->nama_program }}</option>
                                    @endforeach
                                </select>
                                @error('id_program')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="icon" class="block text-sm font-medium text-gray-700 mb-1">Icon (FontAwesome Class)</label>
                                <input type="text" name="icon" id="icon" value="{{ old('icon') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="fas fa-tv">
                                @error('icon')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="md:col-span-2">
                                <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                                <textarea name="deskripsi" id="deskripsi" rows="6" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Tulis deskripsi fasilitas">{{ old('deskripsi') }}</textarea>
                                @error('deskripsi')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="md:col-span-2">
                                <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                                <input type="file" name="gambar" id="gambar" accept="image/jpeg,image/png,image/jpg,image/gif" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                                <p class="text-sm text-gray-500 mt-1">Format: JPG, JPEG, PNG, GIF. Maksimal 2MB.</p>
                                <div id="gambar-preview" class="mt-2(hidden">
                                    <img class="h-32 w-32 object-cover rounded" src="" alt="Pratinjau Gambar">
                                </div>
                                @error('gambar')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="flex justify-end space-x-4">
                            <button type="reset" onclick="resetForm('gambar', 'gambar-preview')" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Reset</button>
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-save mr-2"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Tabel Fasilitas -->
                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Program</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($fasilitas as $f)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $f->nama }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $f->program ? $f->program->nama_program : 'Umum' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $f->urutan }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex-shrink-0 h-16 w-16">
                                            @if($f->gambar)
                                                <img class="h-16 w-16 rounded object-cover" src="{{ asset('storage/' . $f->gambar) }}" alt="{{ $f->nama }}">
                                            @else
                                                <span class="text-gray-400">Tidak ada</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="#" onclick="openEditFasilitasModal({{ $f->id }})" class="text-blue-600 hover:text-blue-900" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('content.fasilitas.destroy', $f->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus fasilitas ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data fasilitas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pesan Yayasan Tab -->
            <div id="pesan-tab" class="tab-pane hidden">
                <!-- Form Tambah Pesan -->
                <div class="bg-gray-50 p-6 rounded-lg mb-6 border border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Tambah Pesan Yayasan</h3>
                    <form action="{{ route('content.pesan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan nama" required>
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="position" class="block text-sm font-medium text-gray-700 mb-1">Jabatan</label>
                                <input type="text" name="position" id="position" value="{{ old('position') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan jabatan" required>
                                @error('position')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="order_number" class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                                <input type="number" name="order_number" id="order_number" value="{{ old('order_number') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" min="0" required>
                                @error('order_number')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="md:col-span-2">
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Pesan</label>
                                <textarea name="message" id="message" rows="6" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Tulis pesan yayasan" required>{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="md:col-span-2">
                                <label for="image_path" class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                                <input type="file" name="image_path" id="image_path" accept="image/jpeg,image/png,image/jpg,image/gif" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                                <p class="text-sm text-gray-500 mt-1">Format: JPG, JPEG, PNG, GIF. Maksimal 2MB.</p>
                                <div id="image_path-preview" class="mt-2 hidden">
                                    <img class="h-32 w-32 object-cover rounded" src="" alt="Pratinjau Gambar">
                                </div>
                                @error('image_path')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="flex justify-end space-x-4">
                            <button type="reset" onclick="resetForm('image_path', 'image_path-preview')" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Reset</button>
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-save mr-2"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Tabel Pesan -->
                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jabatan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($messages as $m)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $m->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $m->position }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $m->order_number }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex-shrink-0 h-16 w-16">
                                            @if($m->image_path)
                                                <img class="h-16 w-16 rounded object-cover" src="{{ asset('storage/' . $m->image_path) }}" alt="{{ $m->name }}">
                                            @else
                                                <span class="text-gray-400">Tidak ada</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="#" onclick="openEditMessageModal({{ $m->id }})" class="text-blue-600 hover:text-blue-900" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('content.pesan.destroy', $m->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus pesan ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data pesan yayasan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Edit Fasilitas Modal -->
        <div id="edit-fasilitas-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[1000] hidden transition-opacity duration-300 ease-in-out">
            <div class="bg-white rounded-xl p-8 w-full max-w-2xl max-h-[90vh] overflow-y-auto shadow-2xl transform transition-all duration-300 ease-in-out scale-95 opacity-0 modal-open">
                <h3 class="text-xl font-semibold text-gray-900 mb-6">Edit Fasilitas</h3>
                <form id="edit-fasilitas-form" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="edit_nama" class="block text-sm font-medium text-gray-700 mb-2">Nama Fasilitas</label>
                            <input type="text" name="nama" id="edit_nama" class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200" required>
                            @error('nama')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="edit_urutan" class="block text-sm font-medium text-gray-700 mb-2">Urutan</label>
                            <input type="number" name="urutan" id="edit_urutan" class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200" min="0" required>
                            @error('urutan')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="edit_id_program" class="block text-sm font-medium text-gray-700 mb-2">Program</label>
                            <select name="id_program" id="edit_id_program" class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                                <option value="">Umum</option>
                                @foreach ($programs as $program)
                                    <option value="{{ $program->id_program }}">{{ $program->nama_program }}</option>
                                @endforeach
                            </select>
                            @error('id_program')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="edit_icon" class="block text-sm font-medium text-gray-700 mb-2">Icon (FontAwesome Class)</label>
                            <input type="text" name="icon" id="edit_icon" class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200" placeholder="fas fa-tv">
                            @error('icon')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label for="edit_deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                            <textarea name="deskripsi" id="edit_deskripsi" rows="6" class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"></textarea>
                            @error('deskripsi')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label for="edit_gambar" class="block text-sm font-medium text-gray-700 mb-2">Gambar Baru (opsional)</label>
                            <input type="file" name="gambar" id="edit_gambar" accept="image/jpeg,image/png,image/jpg,image/gif" class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                            <p class="text-sm text-gray-500 mt-2">Format: JPG, JPEG, PNG, GIF. Maksimal 2MB.</p>
                            <div id="edit_gambar-preview" class="mt-3 hidden">
                                <img class="h-32 w-32 object-cover rounded-lg" src="" alt="Pratinjau Gambar">
                            </div>
                            @error('gambar')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="flex justify-end space-x-4 mt-6">
                        <button type="button" onclick="closeEditFasilitasModal()" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">Batal</button>
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                            <i class="fas fa-save mr-2"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Pesan Modal -->
        <div id="edit-pesan-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[1000] hidden transition-opacity duration-300 ease-in-out">
            <div class="bg-white rounded-xl p-8 w-full max-w-2xl max-h-[90vh] overflow-y-auto shadow-2xl transform transition-all duration-300 ease-in-out scale-95 opacity-0 modal-open">
                <h3 class="text-xl font-semibold text-gray-900 mb-6">Edit Pesan Yayasan</h3>
                <form id="edit-pesan-form" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="edit_name" class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                            <input type="text" name="name" id="edit_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200" required>
                            @error('name')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="edit_position" class="block text-sm font-medium text-gray-700 mb-2">Jabatan</label>
                            <input type="text" name="position" id="edit_position" class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200" required>
                            @error('position')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="edit_order_number" class="block text-sm font-medium text-gray-700 mb-2">Urutan</label>
                            <input type="number" name="order_number" id="edit_order_number" class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200" min="0" required>
                            @error('order_number')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label for="edit_message" class="block text-sm font-medium text-gray-700 mb-2">Pesan</label>
                            <textarea name="message" id="edit_message" rows="6" class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200" required></textarea>
                            @error('message')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label for="edit_image_path" class="block text-sm font-medium text-gray-700 mb-2">Gambar Baru (opsional)</label>
                            <input type="file" name="image_path" id="edit_image_path" accept="image/jpeg,image/png,image/jpg,image/gif" class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                            <p class="text-sm text-gray-500 mt-2">Format: JPG, JPEG, PNG, GIF. Maksimal 2MB.</p>
                            <div id="edit_image_path-preview" class="mt-3 hidden">
                                <img class="h-32 w-32 object-cover rounded-lg" src="" alt="Pratinjau Gambar">
                            </div>
                            @error('image_path')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="flex justify-end space-x-4 mt-6">
                        <button type="button" onclick="closeEditMessageModal()" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">Batal</button>
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                            <i class="fas fa-save mr-2"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .tab-button {
            border-color: transparent;
            color: #6b7280;
            transition: all 0.2s ease;
        }
        .tab-button:hover {
            color: #1f2937;
            border-color: #d1d5db;
        }
        .tab-button.active {
            color: #3b82f6;
            border-color: #3b82f6;
        }
        .tab-pane {
            display: none;
            animation: fadeIn 0.3s ease;
        }
        .tab-pane.active {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        /* Enhanced Modal Styles */
        .modal-open {
            opacity: 1 !important;
            transform: scale(1) !important;
            margin-top: 100px;
        }
        #edit-fasilitas-modal, #edit-pesan-modal {
            transition: opacity 0.3s ease-in-out;
        }
        #edit-fasilitas-modal:not(.hidden), #edit-pesan-modal:not(.hidden) {
            opacity: 1;
        }
        #edit-fasilitas-modal.hidden, #edit-pesan-modal.hidden {
            opacity: 0;
            pointer-events: none;
        }
        #edit-fasilitas-modal .modal-open, #edit-pesan-modal .modal-open {
            max-height: 90vh;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #a0aec0 #edf2f7;
        }
        #edit-fasilitas-modal .modal-open::-webkit-scrollbar, #edit-pesan-modal .modal-open::-webkit-scrollbar {
            width: 8px;
        }
        #edit-fasilitas-modal .modal-open::-webkit-scrollbar-track, #edit-pesan-modal .modal-open::-webkit-scrollbar-track {
            background: #edf2f7;
            border-radius: 4px;
        }
        #edit-fasilitas-modal .modal-open::-webkit-scrollbar-thumb, #edit-pesan-modal .modal-open::-webkit-scrollbar-thumb {
            background: #a0aec0;
            border-radius: 4px;
        }
        #edit-fasilitas-modal .modal-open::-webkit-scrollbar-thumb:hover, #edit-pesan-modal .modal-open::-webkit-scrollbar-thumb:hover {
            background: #718096;
        }
    </style>
@endpush

@push('scripts')
    <script>
        function openTab(tabId) {
            document.querySelectorAll('.tab-pane').forEach(tab => {
                tab.classList.add('hidden');
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active', 'border-blue-500');
                button.classList.add('border-transparent');
            });
            document.getElementById(tabId).classList.remove('hidden');
            document.getElementById(tabId).classList.add('active');
            document.getElementById(tabId + '-btn').classList.add('active', 'border-blue-500');
            document.getElementById(tabId + '-btn').classList.remove('border-transparent');
        }

        function resetForm(inputId, previewId) {
            document.getElementById(inputId).value = '';
            const preview = document.getElementById(previewId);
            preview.classList.add('hidden');
            preview.querySelector('img').src = '';
        }

        function openEditFasilitasModal(id) {
            fetch("{{ route('content.fasilitas.get', ':id') }}".replace(':id', id))
                .then(response => {
                    if (!response.ok) throw new Error('Fasilitas tidak ditemukan');
                    return response.json();
                })
                .then(data => {
                    document.getElementById('edit_nama').value = data.nama;
                    document.getElementById('edit_urutan').value = data.urutan;
                    document.getElementById('edit_id_program').value = data.id_program || '';
                    document.getElementById('edit_icon').value = data.icon || '';
                    document.getElementById('edit_deskripsi').value = data.deskripsi || '';
                    document.getElementById('edit-fasilitas-form').action = "{{ route('content.fasilitas.update', ':id') }}".replace(':id', id);
                    const preview = document.getElementById('edit_gambar-preview');
                    const previewImg = preview.querySelector('img');
                    if (data.gambar) {
                        previewImg.src = "{{ asset('storage') }}/" + data.gambar;
                        preview.classList.remove('hidden');
                    } else {
                        preview.classList.add('hidden');
                    }
                    const modal = document.getElementById('edit-fasilitas-modal');
                    modal.classList.remove('hidden');
                    setTimeout(() => {
                        modal.querySelector('.modal-open').classList.add('modal-open');
                    }, 10);
                })
                .catch(error => {
                    alert(error.message);
                });
        }

        function closeEditFasilitasModal() {
            const modal = document.getElementById('edit-fasilitas-modal');
            const modalContent = modal.querySelector('.modal-open');
            modalContent.classList.remove('modal-open');
            setTimeout(() => {
                modal.classList.add('hidden');
                document.getElementById('edit-fasilitas-form').reset();
                resetForm('edit_gambar', 'edit_gambar-preview');
            }, 300);
        }

        function openEditMessageModal(id) {
            fetch("{{ route('content.pesan.get', ':id') }}".replace(':id', id))
                .then(response => {
                    if (!response.ok) throw new Error('Pesan tidak ditemukan');
                    return response.json();
                })
                .then(data => {
                    document.getElementById('edit_name').value = data.name;
                    document.getElementById('edit_position').value = data.position;
                    document.getElementById('edit_order_number').value = data.order_number;
                    document.getElementById('edit_message').value = data.message;
                    document.getElementById('edit-pesan-form').action = "{{ route('content.pesan.update', ':id') }}".replace(':id', id);
                    const preview = document.getElementById('edit_image_path-preview');
                    const previewImg = preview.querySelector('img');
                    if (data.image_path) {
                        previewImg.src = "{{ asset('storage') }}/" + data.image_path;
                        preview.classList.remove('hidden');
                    } else {
                        preview.classList.add('hidden');
                    }
                    const modal = document.getElementById('edit-pesan-modal');
                    modal.classList.remove('hidden');
                    setTimeout(() => {
                        modal.querySelector('.modal-open').classList.add('modal-open');
                    }, 10);
                })
                .catch(error => {
                    alert(error.message);
                });
        }

        function closeEditMessageModal() {
            const modal = document.getElementById('edit-pesan-modal');
            const modalContent = modal.querySelector('.modal-open');
            modalContent.classList.remove('modal-open');
            setTimeout(() => {
                modal.classList.add('hidden');
                document.getElementById('edit-pesan-form').reset();
                resetForm('edit_image_path', 'edit_image_path-preview');
            }, 300);
        }

        // Image Preview and Validation for Tambah Fasilitas
        document.getElementById('gambar').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('gambar-preview');
            const previewImg = preview.querySelector('img');
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran gambar maksimal 2MB!');
                    event.target.value = '';
                    preview.classList.add('hidden');
                    return;
                }
                previewImg.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
            }
        });

        // Image Preview and Validation for Edit Fasilitas
        document.getElementById('edit_gambar').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('edit_gambar-preview');
            const previewImg = preview.querySelector('img');
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran gambar maksimal 2MB!');
                    event.target.value = '';
                    preview.classList.add('hidden');
                    return;
                }
                previewImg.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
            }
        });

        // Image Preview and Validation for Tambah Pesan
        document.getElementById('image_path').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('image_path-preview');
            const previewImg = preview.querySelector('img');
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran gambar maksimal 2MB!');
                    event.target.value = '';
                    preview.classList.add('hidden');
                    return;
                }
                previewImg.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
            }
        });

        // Image Preview and Validation for Edit Pesan
        document.getElementById('edit_image_path').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('edit_image_path-preview');
            const previewImg = preview.querySelector('img');
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran gambar maksimal 2MB!');
                    event.target.value = '';
                    preview.classList.add('hidden');
                    return;
                }
                previewImg.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            openTab('fasilitas-tab');
        });
    </script>
@endpush