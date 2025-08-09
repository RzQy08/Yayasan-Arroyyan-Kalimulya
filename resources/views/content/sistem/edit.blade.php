@extends('admin.layout')

@section('title', 'Edit Anggota Struktur')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6 max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Edit Anggota Struktur</h1>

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

        <form action="{{ route('content.sistem.update', $structure->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="card_type" class="block text-sm font-medium text-gray-700 mb-1">Tipe Card</label>
                    <select id="card_type" name="card_type" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required>
                        <option value="wide" {{ old('card_type', $structure->card_type) == 'wide' ? 'selected' : '' }}>Wide</option>
                        <option value="small" {{ old('card_type', $structure->card_type) == 'small' ? 'selected' : '' }}>Small</option>
                    </select>
                    @error('card_type')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label for="position" class="block text-sm font-medium text-gray-700 mb-1">Jabatan</label>
                    <input type="text" name="position" id="position" value="{{ old('position', $structure->position) }}" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required>
                    @error('position')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $structure->name) }}" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required>
                    @error('name')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label for="badge_label" class="block text-sm font-medium text-gray-700 mb-1">Label Badge</label>
                    <input type="text" name="badge_label" id="badge_label" value="{{ old('badge_label', $structure->badge_label) }}" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    @error('badge_label')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label for="badge_color" class="block text-sm font-medium text-gray-700 mb-1">Warna Badge</label>
                    <select id="badge_color" name="badge_color" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        <option value="">Pilih Warna</option>
                        <option value="bg-success text-white" {{ old('badge_color', $structure->badge_color) == 'bg-success text-white' ? 'selected' : '' }}>Hijau</option>
                        <option value="bg-important text-white" {{ old('badge_color', $structure->badge_color) == 'bg-important text-white' ? 'selected' : '' }}>Biru</option>
                        <option value="bg-danger text-white" {{ old('badge_color', $structure->badge_color) == 'bg-danger text-white' ? 'selected' : '' }}>Merah</option>
                        <option value="bg-warning text-dark" {{ old('badge_color', $structure->badge_color) == 'bg-warning text-dark' ? 'selected' : '' }}>Kuning</option>
                        <option value="bg-info text-white" {{ old('badge_color', $structure->badge_color) == 'bg-info text-white' ? 'selected' : '' }}>Biru Muda</option>
                    </select>
                    @error('badge_color')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label for="signature_text" class="block text-sm font-medium text-gray-700 mb-1">Teks Tanda Tangan</label>
                    <input type="text" name="signature_text" id="signature_text" value="{{ old('signature_text', $structure->signature_text) }}" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    @error('signature_text')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="foto" class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
                    @if($structure->foto)
                        <img src="{{ Storage::url($structure->foto) }}" alt="{{ $structure->name }}" class="w-24 h-24 object-cover rounded-md mb-2">
                        <p class="text-sm text-gray-500">Foto saat ini. Pilih file baru untuk mengganti.</p>
                    @endif
                    <input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/jpg" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    <p class="text-sm text-gray-500 mt-1">Maksimal 2MB, format: JPEG, PNG, JPG</p>
                    @error('foto')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" id="description" rows="4" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">{{ old('description', $structure->description) }}</textarea>
                    @error('description')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label for="active" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <input type="checkbox" name="active" id="active" value="1" {{ old('active', $structure->active) ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <span class="ml-2 text-sm text-gray-700">Aktif</span>
                    @error('active')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="mt-6">
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-save mr-2"></i> Simpan
                </button>
                <a href="{{ route('content.sistemlanjutan') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endpush