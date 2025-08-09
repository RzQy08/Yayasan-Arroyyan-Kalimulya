@extends('admin.layout')

@section('title', 'Manajemen Profil Admin')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <!-- Main Tab Navigation -->
        <div class="border-b border-gray-200 mb-6">
            <nav class="flex space-x-8 overflow-x-auto">
                <button onclick="openMainTab('profil-tab')" id="profil-tab-btn" class="main-tab-button active py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap">
                    <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full mr-2"><i class="fas fa-user mr-1"></i>Profil</span>
                    Kelola Profil Anda
                </button>
            </nav>
        </div>

        <!-- Main Tab Contents -->
        <div class="main-tab-content">
            <!-- Profil Tab -->
            <div id="profil-tab" class="main-tab-pane active">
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

                <!-- Profile Form -->
                <div class="sub-tab-content">
                    <div id="profile-tab" class="sub-tab-pane active">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pengaturan Profil Admin</h3>
                        <form action="{{ route('content.profiladmin.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="mb-4">
                                    <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                                    <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="username" name="username" value="{{ old('username', auth()->user()->username) }}" required>
                                    @error('username')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <input type="email" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                                    @error('email')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                                    <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="no_hp" name="no_hp" value="{{ old('no_hp', auth()->user()->no_hp) }}">
                                    @error('no_hp')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password Baru (Kosongkan jika tidak ingin mengubah)</label>
                                    <input type="password" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="password" name="password">
                                    @error('password')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                                    <input type="password" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="password_confirmation" name="password_confirmation">
                                    @error('password_confirmation')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="profile_picture" class="block text-sm font-medium text-gray-700 mb-1">Foto Profil</label>
                                    <input type="file" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" id="profile_picture" name="profile_picture" accept="image/*">
                                    @if (auth()->user()->profile_picture)
                                        <div class="mt-2">
                                            <img class="h-16 w-16 rounded-full object-cover" src="{{ auth()->user()->profile_picture }}" alt="Current Profile Picture">
                                        </div>
                                    @endif
                                    @error('profile_picture')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-save mr-2"></i> Simpan Profil
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .main-tab-button {
            border-color: transparent;
            color: #6b7280;
            transition: all 0.2s ease;
        }
        .main-tab-button:hover {
            color: #1f2937;
            border-color: #d1d5db;
        }
        .main-tab-button.active {
            color: #3b82f6;
            border-color: #3b82f6;
        }
        .main-tab-pane {
            display: none;
            animation: fadeIn 0.3s ease;
        }
        .main-tab-pane.active {
            display: block;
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
        function openMainTab(tabId) {
            document.querySelectorAll('.main-tab-pane').forEach(tab => {
                tab.classList.add('hidden');
                tab.classList.remove('active');
            });
            document.querySelectorAll('.main-tab-button').forEach(button => {
                button.classList.remove('active', 'border-blue-500');
                button.classList.add('border-transparent');
            });
            document.getElementById(tabId).classList.remove('hidden');
            document.getElementById(tabId).classList.add('active');
            document.getElementById(tabId + '-btn').classList.add('active', 'border-blue-500');
            document.getElementById(tabId + '-btn').classList.remove('border-transparent');
        }

        document.addEventListener('DOMContentLoaded', function() {
            openMainTab('profil-tab');
        });
    </script>
@endpush