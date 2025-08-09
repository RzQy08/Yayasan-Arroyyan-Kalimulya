@extends('admin.layout')

@section('title', 'Manajemen Navigasi')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <!-- Main Tab Navigation -->
        <div class="border-b border-gray-200 mb-6">
            <nav class="flex space-x-8 overflow-x-auto">
                <button onclick="openMainTab('navigasi-tab')" id="navigasi-tab-btn" class="main-tab-button active py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap">
                    <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full mr-2"><i class="fas fa-bars mr-1"></i>Navigasi</span>
                    Kelola Data
                </button>
            </nav>
        </div>

        <!-- Main Tab Contents -->
        <div class="main-tab-content">
            <!-- Navigasi Tab -->
            <div id="navigasi-tab" class="main-tab-pane active">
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

                <!-- Sub-Tab Navigation for Forms -->
                <div class="border-b border-gray-200 mb-6">
                    <nav class="flex space-x-4">
                        <button onclick="openSubTab('brand-tab')" id="brand-tab-btn" class="sub-tab-button active py-2 px-4 font-medium text-sm text-gray-700 border-b-2 border-blue-500">
                            Pengaturan Brand
                        </button>
                        <button onclick="openSubTab('menu-tab')" id="menu-tab-btn" class="sub-tab-button py-2 px-4 font-medium text-sm text-gray-700 border-b-2 border-transparent hover:border-gray-300">
                            Item Menu
                        </button>
                        <button onclick="openSubTab('program-tab')" id="program-tab-btn" class="sub-tab-button py-2 px-4 font-medium text-sm text-gray-700 border-b-2 border-transparent hover:border-gray-300">
                            Program
                        </button>
                    </nav>
                </div>

                <!-- Sub-Tab Contents -->
                <div class="sub-tab-content">
                    <!-- Brand Settings Tab -->
                    <div id="brand-tab" class="sub-tab-pane active">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pengaturan Brand</h3>
                        <form action="{{ route('content.navigasi.updateBrand') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="mb-4">
                                    <label for="brand_title" class="block text-sm font-medium text-gray-700 mb-1">Judul Brand</label>
                                    <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="brand_title" name="brand_title" value="{{ old('brand_title', $navbar->brand_title ?? '') }}" required>
                                    @error('brand_title')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="brand_subtitle" class="block text-sm font-medium text-gray-700 mb-1">Subjudul Brand</label>
                                    <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="brand_subtitle" name="brand_subtitle" value="{{ old('brand_subtitle', $navbar->brand_subtitle ?? '') }}">
                                    @error('brand_subtitle')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="brand_logo" class="block text-sm font-medium text-gray-700 mb-1">Logo Brand</label>
                                    <input type="file" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" id="brand_logo" name="brand_logo" accept="image/*">
                                    @if ($navbar && $navbar->brand_logo_url)
                                        <div class="mt-2">
                                            <img class="h-16 w-16 rounded object-cover" src="{{ $navbar->brand_logo_url }}" alt="Current Logo">
                                        </div>
                                    @endif
                                    @error('brand_logo')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="ppdb_button_active" class="block text-sm font-medium text-gray-700 mb-1">Status Tombol PPDB</label>
                                    <select class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="ppdb_button_active" name="ppdb_button_active" required>
                                        <option value="active" {{ ($navbar && $navbar->ppdb_button_active === 'active') ? 'selected' : '' }}>Aktif</option>
                                        <option value="inactive" {{ ($navbar && $navbar->ppdb_button_active === 'inactive') ? 'selected' : '' }}>Tidak Aktif</option>
                                    </select>
                                    @error('ppdb_button_active')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="ppdb_button_text" class="block text-sm font-medium text-gray-700 mb-1">Teks Tombol PPDB</label>
                                    <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="ppdb_button_text" name="ppdb_button_text" value="{{ old('ppdb_button_text', $navbar->ppdb_button_text ?? 'PPDB Online') }}" required>
                                    @error('ppdb_button_text')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="ppdb_button_link" class="block text-sm font-medium text-gray-700 mb-1">Link Tombol PPDB</label>
                                    <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="ppdb_button_link" name="ppdb_button_link" value="{{ old('ppdb_button_link', $navbar->ppdb_button_link ?? '/ppdb') }}" required>
                                    @error('ppdb_button_link')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-save mr-2"></i> Simpan Pengaturan Brand
                            </button>
                        </form>
                    </div>

                    <!-- Menu Items Tab -->
                    <div id="menu-tab" class="sub-tab-pane hidden">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Tambah Item Menu</h3>
                        <form action="{{ route('content.navigasi.createMenuItem') }}" method="POST" class="mb-6">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="mb-4">
                                    <label for="create_title" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                                    <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="create_title" name="title" value="{{ old('title') }}" required>
                                    @error('title')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="create_link" class="block text-sm font-medium text-gray-700 mb-1">Link</label>
                                    <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="create_link" name="link" value="{{ old('link') }}">
                                    @error('link')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="create_parent_id" class="block text-sm font-medium text-gray-700 mb-1">Menu Parent</label>
                                    <select class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="create_parent_id" name="parent_id">
                                        <option value="">Tidak Ada (Menu Utama)</option>
                                        @foreach ($menuItems->where('is_dropdown', 1) as $parent)
                                            <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>{{ $parent->title }}</option>
                                        @endforeach
                                    </select>
                                    @error('parent_id')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="create_is_dropdown" class="block text-sm font-medium text-gray-700 mb-1">Dropdown?</label>
                                    <select class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="create_is_dropdown" name="is_dropdown" required>
                                        <option value="0" {{ old('is_dropdown', 0) == 0 ? 'selected' : '' }}>Tidak</option>
                                        <option value="1" {{ old('is_dropdown') == 1 ? 'selected' : '' }}>Ya</option>
                                    </select>
                                    @error('is_dropdown')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="create_order" class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                                    <input type="number" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="create_order" name="order" value="{{ old('order', 0) }}" required>
                                    @error('order')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="create_is_active" class="block text-sm font-medium text-gray-700 mb-1">Aktif?</label>
                                    <select class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="create_is_active" name="is_active" required>
                                        <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>Ya</option>
                                        <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Tidak</option>
                                    </select>
                                    @error('is_active')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-save mr-2"></i> Simpan Item Menu
                            </button>
                        </form>

                        <!-- Menu Items List -->
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Daftar Item Menu</h3>
                        <div class="overflow-x-auto rounded-lg border border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Link</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Parent</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dropdown</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aktif</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($menuItems as $item)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900 flex items-center">
                                                    {{ $item->title }}
                                                    @if($item->is_dropdown && $item->children->count() > 0)
                                                        <button type="button" class="ml-2 text-blue-600 hover:text-blue-900 sub-menu-toggle" data-bs-toggle="collapse" data-bs-target="#subMenuCollapse{{ $item->id }}" aria-expanded="false" aria-controls="subMenuCollapse{{ $item->id }}" title="Lihat Sub-Menu">
                                                            <i class="fas fa-chevron-down"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $item->link ?: '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $item->parent ? $item->parent->title : '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $item->is_dropdown ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                    {{ $item->is_dropdown ? 'Ya' : 'Tidak' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $item->order }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $item->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                    {{ $item->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <button type="button" class="text-blue-600 hover:text-blue-900" data-bs-toggle="collapse" data-bs-target="#editMenuCollapse{{ $item->id }}" aria-expanded="false" aria-controls="editMenuCollapse{{ $item->id }}" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <form action="{{ route('content.navigasi.deleteMenuItem', $item->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus item menu ini?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        <!-- Collapsible Edit Form for Parent Menu -->
                                        <tr class="bg-gray-50">
                                            <td colspan="7" class="p-0">
                                                <div id="editMenuCollapse{{ $item->id }}" class="collapse">
                                                    <div class="p-6 border-t border-gray-200">
                                                        <h4 class="text-md font-semibold text-gray-900 mb-4">Edit Item Menu: {{ $item->title }}</h4>
                                                        <form action="{{ route('content.navigasi.updateMenuItem', $item->id) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                                                <div class="mb-4">
                                                                    <label for="edit_title{{ $item->id }}" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                                                                    <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="edit_title{{ $item->id }}" name="title" value="{{ $item->title }}" required>
                                                                    @error('title')
                                                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                                <div class="mb-4">
                                                                    <label for="edit_link{{ $item->id }}" class="block text-sm font-medium text-gray-700 mb-1">Link</label>
                                                                    <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="edit_link{{ $item->id }}" name="link" value="{{ $item->link }}">
                                                                    @error('link')
                                                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                                <div class="mb-4">
                                                                    <label for="edit_parent_id{{ $item->id }}" class="block text-sm font-medium text-gray-700 mb-1">Menu Parent</label>
                                                                    <select class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="edit_parent_id{{ $item->id }}" name="parent_id">
                                                                        <option value="">Tidak Ada (Menu Utama)</option>
                                                                        @foreach ($menuItems->where('is_dropdown', 1) as $parent)
                                                                            <option value="{{ $parent->id }}" {{ $item->parent_id == $parent->id ? 'selected' : '' }}>{{ $parent->title }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    @error('parent_id')
                                                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                                <div class="mb-4">
                                                                    <label for="edit_is_dropdown{{ $item->id }}" class="block text-sm font-medium text-gray-700 mb-1">Dropdown?</label>
                                                                    <select class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="edit_is_dropdown{{ $item->id }}" name="is_dropdown" required>
                                                                        <option value="0" {{ !$item->is_dropdown ? 'selected' : '' }}>Tidak</option>
                                                                        <option value="1" {{ $item->is_dropdown ? 'selected' : '' }}>Ya</option>
                                                                    </select>
                                                                    @error('is_dropdown')
                                                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                                <div class="mb-4">
                                                                    <label for="edit_order{{ $item->id }}" class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                                                                    <input type="number" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="edit_order{{ $item->id }}" name="order" value="{{ $item->order }}" required>
                                                                    @error('order')
                                                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                                <div class="mb-4">
                                                                    <label for="edit_is_active{{ $item->id }}" class="block text-sm font-medium text-gray-700 mb-1">Aktif?</label>
                                                                    <select class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="edit_is_active{{ $item->id }}" name="is_active" required>
                                                                        <option value="1" {{ $item->is_active ? 'selected' : '' }}>Ya</option>
                                                                        <option value="0" {{ !$item->is_active ? 'selected' : '' }}>Tidak</option>
                                                                    </select>
                                                                    @error('is_active')
                                                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                                <i class="fas fa-save mr-2"></i> Simpan
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <!-- Collapsible Sub-Menu Section -->
                                        @if($item->is_dropdown)
                                            <tr class="bg-gray-100">
                                                <td colspan="7" class="p-0">
                                                    <div id="subMenuCollapse{{ $item->id }}" class="collapse" data-bs-parent="#menu-tab">
                                                        <div class="p-6 border-t border-gray-200">
                                                            <h4 class="text-md font-semibold text-gray-900 mb-4">Sub-Menu untuk: {{ $item->title }}</h4>
                                                            <!-- Form to Add New Sub-Menu Item -->
                                                            <h5 class="text-sm font-medium text-gray-700 mb-3">Tambah Sub-Menu</h5>
                                                            <form action="{{ route('content.navigasi.createMenuItem') }}" method="POST" class="mb-6">
                                                                @csrf
                                                                <input type="hidden" name="parent_id" value="{{ $item->id }}">
                                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                                                    <div class="mb-4">
                                                                        <label for="sub_create_title{{ $item->id }}" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                                                                        <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="sub_create_title{{ $item->id }}" name="title" value="{{ old('title') }}" required>
                                                                        @error('title')
                                                                            <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                    <div class="mb-4">
                                                                        <label for="sub_create_link{{ $item->id }}" class="block text-sm font-medium text-gray-700 mb-1">Link</label>
                                                                        <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="sub_create_link{{ $item->id }}" name="link" value="{{ old('link') }}">
                                                                        @error('link')
                                                                            <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                    <div class="mb-4">
                                                                        <label for="sub_create_is_dropdown{{ $item->id }}" class="block text-sm font-medium text-gray-700 mb-1">Dropdown?</label>
                                                                        <select class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="sub_create_is_dropdown{{ $item->id }}" name="is_dropdown" required>
                                                                            <option value="0" {{ old('is_dropdown', 0) == 0 ? 'selected' : '' }}>Tidak</option>
                                                                            <option value="1" {{ old('is_dropdown') == 1 ? 'selected' : '' }}>Ya</option>
                                                                        </select>
                                                                        @error('is_dropdown')
                                                                            <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                    <div class="mb-4">
                                                                        <label for="sub_create_order{{ $item->id }}" class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                                                                        <input type="number" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="sub_create_order{{ $item->id }}" name="order" value="{{ old('order', 0) }}" required>
                                                                        @error('order')
                                                                            <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                    <div class="mb-4">
                                                                        <label for="sub_create_is_active{{ $item->id }}" class="block text-sm font-medium text-gray-700 mb-1">Aktif?</label>
                                                                        <select class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="sub_create_is_active{{ $item->id }}" name="is_active" required>
                                                                            <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>Ya</option>
                                                                            <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Tidak</option>
                                                                        </select>
                                                                        @error('is_active')
                                                                            <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                                    <i class="fas fa-save mr-2"></i> Simpan Sub-Menu
                                                                </button>
                                                            </form>
                                                            <!-- Sub-Menu Items List -->
                                                            <h5 class="text-sm font-medium text-gray-700 mb-3">Daftar Sub-Menu</h5>
                                                            @if($item->children->count() > 0)
                                                                <div class="overflow-x-auto rounded-lg border border-gray-200 mb-6">
                                                                    <table class="min-w-full divide-y divide-gray-200">
                                                                        <thead class="bg-gray-50">
                                                                            <tr>
                                                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                                                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Link</th>
                                                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dropdown</th>
                                                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                                                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aktif</th>
                                                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody class="bg-white divide-y divide-gray-200">
                                                                            @foreach($item->children as $child)
                                                                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                                                        <div class="text-sm font-medium text-gray-900">{{ $child->title }}</div>
                                                                                    </td>
                                                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                                                        {{ $child->link ?: '-' }}
                                                                                    </td>
                                                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $child->is_dropdown ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                                                            {{ $child->is_dropdown ? 'Ya' : 'Tidak' }}
                                                                                        </span>
                                                                                    </td>
                                                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                                                        {{ $child->order }}
                                                                                    </td>
                                                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $child->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                                                            {{ $child->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                                                                        </span>
                                                                                    </td>
                                                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                                                        <div class="flex space-x-2">
                                                                                            <button type="button" class="text-blue-600 hover:text-blue-900 sub-menu-edit-toggle" data-bs-toggle="collapse" data-bs-target="#editSubMenuCollapse{{ $child->id }}" aria-expanded="false" aria-controls="editSubMenuCollapse{{ $child->id }}" title="Edit">
                                                                                                <i class="fas fa-edit"></i>
                                                                                            </button>
                                                                                            <form action="{{ route('content.navigasi.deleteMenuItem', $child->id) }}" method="POST" class="inline">
                                                                                                @csrf
                                                                                                @method('DELETE')
                                                                                                <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus sub-menu ini?')">
                                                                                                    <i class="fas fa-trash"></i>
                                                                                                </button>
                                                                                            </form>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                                <!-- Collapsible Edit Form for Sub-Menu -->
                                                                                <tr class="bg-gray-50">
                                                                                    <td colspan="6" class="p-0">
                                                                                        <div id="editSubMenuCollapse{{ $child->id }}" class="collapse" data-bs-parent="#subMenuCollapse{{ $item->id }}">
                                                                                            <div class="p-6 border-t border-gray-200">
                                                                                                <h4 class="text-md font-semibold text-gray-900 mb-4">Edit Sub-Menu: {{ $child->title }}</h4>
                                                                                                <form action="{{ route('content.navigasi.updateMenuItem', $child->id) }}" method="POST">
                                                                                                    @csrf
                                                                                                    @method('PUT')
                                                                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                                                                                        <div class="mb-4">
                                                                                                            <label for="edit_sub_title{{ $child->id }}" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                                                                                                            <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="edit_sub_title{{ $child->id }}" name="title" value="{{ $child->title }}" required>
                                                                                                            @error('title')
                                                                                                                <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                                                            @enderror
                                                                                                        </div>
                                                                                                        <div class="mb-4">
                                                                                                            <label for="edit_sub_link{{ $child->id }}" class="block text-sm font-medium text-gray-700 mb-1">Link</label>
                                                                                                            <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="edit_sub_link{{ $child->id }}" name="link" value="{{ $child->link }}">
                                                                                                            @error('link')
                                                                                                                <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                                                            @enderror
                                                                                                        </div>
                                                                                                        <div class="mb-4">
                                                                                                            <label for="edit_sub_parent_id{{ $child->id }}" class="block text-sm font-medium text-gray-700 mb-1">Menu Parent</label>
                                                                                                            <select class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="edit_sub_parent_id{{ $child->id }}" name="parent_id">
                                                                                                                <option value="">Tidak Ada (Menu Utama)</option>
                                                                                                                @foreach ($menuItems->where('is_dropdown', 1) as $parent)
                                                                                                                    <option value="{{ $parent->id }}" {{ $child->parent_id == $parent->id ? 'selected' : '' }}>{{ $parent->title }}</option>
                                                                                                                @endforeach
                                                                                                            </select>
                                                                                                            @error('parent_id')
                                                                                                                <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                                                            @enderror
                                                                                                        </div>
                                                                                                        <div class="mb-4">
                                                                                                            <label for="edit_sub_is_dropdown{{ $child->id }}" class="block text-sm font-medium text-gray-700 mb-1">Dropdown?</label>
                                                                                                            <select class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="edit_sub_is_dropdown{{ $child->id }}" name="is_dropdown" required>
                                                                                                                <option value="0" {{ !$child->is_dropdown ? 'selected' : '' }}>Tidak</option>
                                                                                                                <option value="1" {{ $child->is_dropdown ? 'selected' : '' }}>Ya</option>
                                                                                                            </select>
                                                                                                            @error('is_dropdown')
                                                                                                                <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                                                            @enderror
                                                                                                        </div>
                                                                                                        <div class="mb-4">
                                                                                                            <label for="edit_sub_order{{ $child->id }}" class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                                                                                                            <input type="number" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="edit_sub_order{{ $child->id }}" name="order" value="{{ $child->order }}" required>
                                                                                                            @error('order')
                                                                                                                <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                                                            @enderror
                                                                                                        </div>
                                                                                                        <div class="mb-4">
                                                                                                            <label for="edit_sub_is_active{{ $child->id }}" class="block text-sm font-medium text-gray-700 mb-1">Aktif?</label>
                                                                                                            <select class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="edit_sub_is_active{{ $child->id }}" name="is_active" required>
                                                                                                                <option value="1" {{ $child->is_active ? 'selected' : '' }}>Ya</option>
                                                                                                                <option value="0" {{ !$child->is_active ? 'selected' : '' }}>Tidak</option>
                                                                                                            </select>
                                                                                                            @error('is_active')
                                                                                                                <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                                                            @enderror
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                                                                        <i class="fas fa-save mr-2"></i> Simpan
                                                                                                    </button>
                                                                                                </form>
                                                                                            </div>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            @else
                                                                <p class="text-sm text-gray-500">Belum ada sub-menu untuk item ini.</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data item menu.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Program Tab -->
                    <div id="program-tab" class="sub-tab-pane hidden">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Tambah Program</h3>
                        <form action="{{ route('content.navigasi.createProgram') }}" method="POST" class="mb-6">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="mb-4">
                                    <label for="create_nama_program" class="block text-sm font-medium text-gray-700 mb-1">Nama Program</label>
                                    <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="create_nama_program" name="nama_program" value="{{ old('nama_program') }}" required>
                                    @error('nama_program')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-save mr-2"></i> Simpan Program
                            </button>
                        </form>

                        <!-- Programs List -->
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Daftar Program</h3>
                        <div class="overflow-x-auto rounded-lg border border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Program</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($programs as $program)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $program->nama_program }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <button type="button" class="text-blue-600 hover:text-blue-900" data-bs-toggle="collapse" data-bs-target="#editProgramCollapse{{ $program->id_program }}" aria-expanded="false" aria-controls="editProgramCollapse{{ $program->id_program }}" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <form action="{{ route('content.navigasi.deleteProgram', $program->id_program) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus program ini?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        <!-- Collapsible Edit Form -->
                                        <tr class="bg-gray-50">
                                            <td colspan="2" class="p-0">
                                                <div id="editProgramCollapse{{ $program->id_program }}" class="collapse">
                                                    <div class="p-6 border-t border-gray-200">
                                                        <h4 class="text-md font-semibold text-gray-900 mb-4">Edit Program: {{ $program->nama_program }}</h4>
                                                        <form action="{{ route('content.navigasi.updateProgram', $program->id_program) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                                                <div class="mb-4">
                                                                    <label for="edit_nama_program{{ $program->id_program }}" class="block text-sm font-medium text-gray-700 mb-1">Nama Program</label>
                                                                    <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="edit_nama_program{{ $program->id_program }}" name="nama_program" value="{{ $program->nama_program }}" required>
                                                                    @error('nama_program')
                                                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                                <i class="fas fa-save mr-2"></i> Simpan
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data program.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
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
        .main-tab-button, .sub-tab-button {
            border-color: transparent;
            color: #6b7280;
            transition: all 0.2s ease;
        }
        .main-tab-button:hover, .sub-tab-button:hover {
            color: #1f2937;
            border-color: #d1d5db;
        }
        .main-tab-button.active, .sub-tab-button.active {
            color: #3b82f6;
            border-color: #3b82f6;
        }
        .main-tab-pane, .sub-tab-pane {
            display: none;
            animation: fadeIn 0.3s ease;
        }
        .main-tab-pane.active, .sub-tab-pane.active {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .collapse {
            transition: height 0.3s ease;
        }
        .sub-menu-toggle[aria-expanded="true"] .fas.fa-chevron-down {
            transform: rotate(180deg);
        }
        .sub-menu-edit-toggle[aria-expanded="true"] .fas.fa-edit {
            color: #1f2937;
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

        function openSubTab(tabId) {
            document.querySelectorAll('.sub-tab-pane').forEach(tab => {
                tab.classList.add('hidden');
                tab.classList.remove('active');
            });
            document.querySelectorAll('.sub-tab-button').forEach(button => {
                button.classList.remove('active', 'border-blue-500');
                button.classList.add('border-transparent');
            });
            document.getElementById(tabId).classList.remove('hidden');
            document.getElementById(tabId).classList.add('active');
            document.getElementById(tabId + '-btn').classList.add('active', 'border-blue-500');
            document.getElementById(tabId + '-btn').classList.remove('border-transparent');
        }

        document.addEventListener('DOMContentLoaded', function() {
            try {
                // Initialize tabs
                openMainTab('navigasi-tab');
                openSubTab('brand-tab');

                // Debug collapse initialization
                document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(button => {
                    button.addEventListener('click', function() {
                        console.log('Collapse button clicked:', this.getAttribute('data-bs-target'));
                    });
                    const target = document.querySelector(this.getAttribute('data-bs-target'));
                    if (target) {
                        target.addEventListener('show.bs.collapse', function() {
                            console.log('Collapse showing:', this.id);
                        });
                        target.addEventListener('hide.bs.collapse', function() {
                            console.log('Collapse hiding:', this.id);
                        });
                    }
                });
            } catch (error) {
                console.error('Error initializing collapses:', error);
            }
        });
    </script>
@endpush