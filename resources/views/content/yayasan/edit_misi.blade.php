@extends('admin.layout')

@section('title', 'Edit Misi Yayasan')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <h1 class="text-2xl font-bold mb-6">Edit Misi Yayasan</h1>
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
        <form action="{{ route('content.sistem.misi.update', $misi->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                    <input type="text" name="judul" id="judul" value="{{ old('judul', $misi->judul ?? '') }}" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required maxlength="255">
                    @error('judul')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label for="urutan" class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                    <input type="number" name="urutan" id="urutan" value="{{ old('urutan', $misi->urutan ?? '') }}" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required min="1">
                    @error('urutan')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="icon_select" class="block text-sm font-medium text-gray-700 mb-1">Ikon</label>
                    <select name="icon_select" id="icon_select" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" onchange="toggleCustomIcon()">
                        <option value="fas fa-book" {{ old('icon_select', $misi->icon === 'fas fa-book' ? 'fas fa-book' : ($misi->icon ? 'custom' : '')) === 'fas fa-book' ? 'selected' : '' }}>Buku (fas fa-book)</option>
                        <option value="fas fa-heart" {{ old('icon_select', $misi->icon === 'fas fa-heart' ? 'fas fa-heart' : ($misi->icon ? 'custom' : '')) === 'fas fa-heart' ? 'selected' : '' }}>Hati (fas fa-heart)</option>
                        <option value="fas fa-star" {{ old('icon_select', $misi->icon === 'fas fa-star' ? 'fas fa-star' : ($misi->icon ? 'custom' : '')) === 'fas fa-star' ? 'selected' : '' }}>Bintang (fas fa-star)</option>
                        <option value="custom" {{ old('icon_select', $misi->icon && !in_array($misi->icon, ['fas fa-book', 'fas fa-heart', 'fas fa-star']) ? 'custom' : '') === 'custom' ? 'selected' : '' }}>Kustom</option>
                    </select>
                    @error('icon_select')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div class="sm:col-span-2" id="custom_icon_div" style="display: {{ old('icon_select', $misi->icon && !in_array($misi->icon, ['fas fa-book', 'fas fa-heart', 'fas fa-star']) ? 'custom' : '') === 'custom' ? 'block' : 'none' }};">
                    <label for="icon" class="block text-sm font-medium text-gray-700 mb-1">Ikon Kustom (Kelas Font Awesome)</label>
                    <input type="text" name="icon" id="icon" value="{{ old('icon', $misi->icon && !in_array($misi->icon, ['fas fa-book', 'fas fa-heart', 'fas fa-star']) ? $misi->icon : '') }}" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" maxlength="50">
                    @error('icon')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required>{{ old('deskripsi', $misi->deskripsi ?? '') }}</textarea>
                    @error('deskripsi')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="mt-6">
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-save mr-2"></i> Simpan
                </button>
                <a href="{{ route('content.sistem') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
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
    <script>
        function toggleCustomIcon() {
            var select = document.getElementById('icon_select');
            var customIconDiv = document.getElementById('custom_icon_div');
            if (select.value === 'custom') {
                customIconDiv.style.display = 'block';
            } else {
                customIconDiv.style.display = 'none';
            }
        }
    </script>
@endpush