@extends('admin.layout')

@section('title', 'Edit Gambar Latar Belakang')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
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

        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Edit Gambar Latar Belakang</h3>
            <form action="{{ route('content.pengaturan.update', $background->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="page" class="block text-sm font-medium text-gray-700 mb-1">Halaman</label>
                        <select name="page" id="page" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                            @foreach($pages as $page)
                                <option value="{{ $page }}" {{ $background->page == $page ? 'selected' : '' }}>{{ ucfirst($page) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Gambar (Kosongkan jika tidak ingin mengganti)</label>
                        <input type="file" name="image" id="image" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" accept="image/jpeg,image/png,image/jpg">
                        <p class="mt-2 text-sm text-gray-500">Gambar saat ini: <img class="h-16 w-16 rounded object-cover mt-2" src="{{ asset('storage/' . $background->image_path) }}" alt="{{ $background->page }}"></p>
                    </div>
                </div>
                <div class="pt-2">
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-save mr-2"></i> Perbarui Gambar
                    </button>
                    <a href="{{ route('content.pengaturan') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
@endpush