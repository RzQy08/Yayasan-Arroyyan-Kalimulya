@extends('admin.layout')

@section('title', 'Pengaturan Menu WhatsApp')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Pengaturan Menu WhatsApp</h1>

        <!-- Success Message -->
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 flex items-center">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Error Messages -->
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

        <!-- Form -->
        <form action="{{ route('whatsapp.settings.update') }}" method="POST" class="mb-6">
            @csrf
            @method('PUT')

            <!-- Menu Settings Section -->
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Pengaturan Teks Menu</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="mb-4">
                        <label for="admin_menu_title" class="block text-sm font-medium text-gray-700 mb-1">Judul Menu Admin</label>
                        <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="admin_menu_title" name="admin_menu_title" value="{{ $settings['admin_menu_title'] ?? 'Hubungi Admin' }}" required>
                        @error('admin_menu_title')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="purpose_menu_title" class="block text-sm font-medium text-gray-700 mb-1">Judul Menu Tujuan</label>
                        <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="purpose_menu_title" name="purpose_menu_title" value="{{ $settings['purpose_menu_title'] ?? 'Tujuan Pesan' }}" required>
                        @error('purpose_menu_title')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="purpose_administrasi" class="block text-sm font-medium text-gray-700 mb-1">Label Administrasi</label>
                        <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="purpose_administrasi" name="purpose_administrasi" value="{{ $settings['purpose_administrasi'] ?? 'Administrasi' }}" required>
                        @error('purpose_administrasi')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="purpose_pendaftaran" class="block text-sm font-medium text-gray-700 mb-1">Label Pendaftaran</label>
                        <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="purpose_pendaftaran" name="purpose_pendaftaran" value="{{ $settings['purpose_pendaftaran'] ?? 'Pendaftaran' }}" required>
                        @error('purpose_pendaftaran')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="purpose_laporan" class="block text-sm font-medium text-gray-700 mb-1">Label Laporan</label>
                        <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="purpose_laporan" name="purpose_laporan" value="{{ $settings['purpose_laporan'] ?? 'Laporan' }}" required>
                        @error('purpose_laporan')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="purpose_lainnya" class="block text-sm font-medium text-gray-700 mb-1">Label Lainnya</label>
                        <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="purpose_lainnya" name="purpose_lainnya" value="{{ $settings['purpose_lainnya'] ?? 'Lainnya' }}" required>
                        @error('purpose_lainnya')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Admin Phone Numbers Section -->
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Pengaturan Nomor Admin</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($admins as $admin)
                        <div class="mb-4">
                            <label for="admin_phone_{{ $admin->id }}" class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp {{ $admin->username }}</label>
                            <input type="hidden" name="admin_phones[{{ $admin->id }}][id]" value="{{ $admin->id }}">
                            <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="admin_phone_{{ $admin->id }}" name="admin_phones[{{ $admin->id }}][no_hp]" value="{{ $admin->no_hp }}" required placeholder="+628123456789" pattern="\+62[0-9]{9,}" title="Format: +628123456789 (minimal 9 angka setelah +62)">
                            <p class="mt-1 text-sm text-gray-500">Format: +628123456789</p>
                            @error("admin_phones.{$admin->id}.no_hp")
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <i class="fas fa-save mr-2"></i> Simpan Pengaturan
            </button>
        </form>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.5);
            border-color: #3b82f6;
        }
        .fade-in {
            animation: fadeIn 0.3s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Apply fade-in animation to form
            document.querySelector('form').classList.add('fade-in');

            // Validasi nomor WhatsApp saat form disubmit
            document.querySelector('form').addEventListener('submit', function(e) {
                const phoneInputs = document.querySelectorAll('input[name^="admin_phones"]');
                let isValid = true;
                
                phoneInputs.forEach(input => {
                    const value = input.value.trim();
                    if (!value.startsWith('+62') || value.length < 12) {
                        isValid = false;
                        input.classList.add('border-red-500');
                        const errorMsg = input.nextElementSibling.nextElementSibling || input.nextElementSibling;
                        if (errorMsg && errorMsg.classList.contains('text-red-600')) {
                            errorMsg.textContent = 'Format nomor harus +62 diikuti 9-13 digit angka';
                        }
                    } else {
                        input.classList.remove('border-red-500');
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    alert('Pastikan semua nomor WhatsApp dimulai dengan +62 dan memiliki panjang yang cukup');
                }
            });
        });
    </script>
@endpush