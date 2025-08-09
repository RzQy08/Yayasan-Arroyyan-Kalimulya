@extends('admin.layout')

@section('title', 'Tambah Misi Yayasan')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <h1 class="text-2xl font-bold mb-6">Tambah Misi Yayasan</h1>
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
        <form action="{{ route('content.sistem.misi.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul Misi</label>
                    <input type="text" name="judul" id="judul" value="{{ old('judul') }}" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required>
                    @error('judul')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label for="icon" class="block text-sm font-medium text-gray-700 mb-1">Ikon</label>
                    <select name="icon_select" id="icon" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" onchange="toggleCustomIcon(this)">
                        <option value="fas fa-hand-holding-heart" {{ old('icon_select') == 'fas fa-hand-holding-heart' ? 'selected' : '' }}><i class="fas fa-hand-holding-heart mr-2"></i>Hand Holding Heart</option>
                        <option value="fas fa-mosque" {{ old('icon_select') == 'fas fa-mosque' ? 'selected' : '' }}><i class="fas fa-mosque mr-2"></i>Mosque</option>
                        <option value="fas fa-book-open" {{ old('icon_select') == 'fas fa-book-open' ? 'selected' : '' }}><i class="fas fa-book-open mr-2"></i>Book Open</option>
                        <option value="fas fa-graduation-cap" {{ old('icon_select') == 'fas fa-graduation-cap' ? 'selected' : '' }}><i class="fas fa-graduation-cap mr-2"></i>Graduation Cap</option>
                        <option value="fas fa-hands-helping" {{ old('icon_select') == 'fas fa-hands-helping' ? 'selected' : '' }}><i class="fas fa-hands-helping mr-2"></i>Hands Helping</option>
                        <option value="fas fa-child" {{ old('icon_select') == 'fas fa-child' ? 'selected' : '' }}><i class="fas fa-child mr-2"></i>Child</option>
                        <option value="fas fa-heart" {{ old('icon_select') == 'fas fa-heart' ? 'selected' : '' }}><i class="fas fa-heart mr-2"></i>Heart</option>
                        <option value="fas fa-school" {{ old('icon_select') == 'fas fa-school' ? 'selected' : '' }}><i class="fas fa-school mr-2"></i>School</option>
                        <option value="fas fa-users" {{ old('icon_select') == 'fas fa-users' ? 'selected' : '' }}><i class="fas fa-users mr-2"></i>Users</option>
                        <option value="fas fa-lightbulb" {{ old('icon_select') == 'fas fa-lightbulb' ? 'selected' : '' }}><i class="fas fa-lightbulb mr-2"></i>Lightbulb</option>
                        <option value="fas fa-pray" {{ old('icon_select') == 'fas fa-pray' ? 'selected' : '' }}><i class="fas fa-pray mr-2"></i>Pray</option>
                        <option value="fas fa-star" {{ old('icon_select') == 'fas fa-star' ? 'selected' : '' }}><i class="fas fa-star mr-2"></i>Star</option>
                        <option value="custom" {{ old('icon_select') == 'custom' ? 'selected' : '' }}>Lainnya (Ketik Manual)</option>
                    </select>
                    <input type="text" name="icon" id="custom_icon" value="{{ old('icon') }}" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 mt-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm hidden" placeholder="Masukkan kelas FontAwesome (contoh: fas fa-example)">
                    @error('icon')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label for="urutan" class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                    <input type="number" name="urutan" id="urutan" value="{{ old('urutan', $nextUrutan) }}" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required>
                    @error('urutan')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Misi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required>{{ old('deskripsi') }}</textarea>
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
        function toggleCustomIcon(select) {
            const customIconInput = document.getElementById('custom_icon');
            if (select.value === 'custom') {
                customIconInput.classList.remove('hidden');
                customIconInput.required = true;
            } else {
                customIconInput.classList.add('hidden');
                customIconInput.required = false;
                customIconInput.value = '';
            }
        }

        // Initialize custom icon input visibility
        document.addEventListener('DOMContentLoaded', function () {
            const iconSelect = document.getElementById('icon');
            toggleCustomIcon(iconSelect);
        });
    </script>
@endpush