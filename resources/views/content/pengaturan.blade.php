@extends('admin.layout')

@section('title', 'Manajemen Pengaturan Gambar Latar Belakang')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <!-- Tab Navigation -->
        <div class="border-b border-gray-200 mb-6">
            <nav class="flex space-x-8">
                <button onclick="openTab('list-tab')" id="list-tab-btn" class="tab-button active py-4 px-1 border-b-2 font-medium text-sm">
                    <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full mr-2"><i class="fas fa-list mr-1"></i>Daftar Gambar</span>
                </button>
                <button onclick="openTab('upload-tab')" id="upload-tab-btn" class="tab-button py-4 px-1 border-b-2 font-medium text-sm">
                    <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full mr-2"><i class="fas fa-upload mr-1"></i>Unggah Gambar</span>
                </button>
                @if($editBackground)
                <button onclick="openTab('edit-tab')" id="edit-tab-btn" class="tab-button py-4 px-1 border-b-2 font-medium text-sm">
                    <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full mr-2"><i class="fas fa-edit mr-1"></i>Edit Gambar</span>
                </button>
                @endif
                <button onclick="openTab('text-tab')" id="text-tab-btn" class="tab-button py-4 px-1 border-b-2 font-medium text-sm">
                    <span class="bg-purple-100 text-purple-600 px-3 py-1 rounded-full mr-2"><i class="fas fa-font mr-1"></i>Pengaturan Teks</span>
                </button>
            </nav>
        </div>

        <!-- Tab Contents -->
        <div class="tab-content">
            <!-- List Tab -->
            <div id="list-tab" class="tab-pane active">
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

                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Halaman</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subjudul</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ukuran Font Judul</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ukuran Font Subjudul</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($backgrounds as $background)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ ucfirst($background->page) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $background->title ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $background->subtitle ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $background->font_size ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $background->font_size_subtitle ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex-shrink-0 h-16 w-16">
                                            <img class="h-16 w-16 rounded object-cover" src="{{ asset('storage/' . $background->image_path) }}" alt="{{ ucfirst($background->page) }} background" onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $background->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $background->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            @if (!$background->is_active)
                                                <a href="{{ route('content.pengaturan.setActive', $background->id) }}" class="text-green-600 hover:text-green-900" title="Aktifkan">
                                                    <i class="fas fa-check-circle"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('content.pengaturan.edit', $background->id) }}" class="text-blue-600 hover:text-blue-900" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('content.pengaturan.destroy', $background->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus gambar ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada gambar latar belakang.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Upload Tab -->
            <div id="upload-tab" class="tab-pane hidden">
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
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Unggah Gambar Latar Belakang</h3>
                    <p class="text-sm text-gray-600 mb-4">Pilih halaman dan unggah gambar latar belakang (maksimal 2MB, format JPEG/PNG). Gambar baru akan otomatis menjadi aktif untuk halaman yang dipilih.</p>
                    <form action="{{ route('content.pengaturan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="page" class="block text-sm font-medium text-gray-700 mb-1">Halaman</label>
                                <select name="page" id="page" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                                    <option value="" disabled selected>Pilih Halaman</option>
                                    @foreach($pages as $page)
                                        <option value="{{ $page }}">{{ ucfirst($page) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                                <input type="file" name="image" id="image" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" accept="image/jpeg,image/png,image/jpg" required>
                            </div>
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                                <input type="text" name="title" id="title" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" value="{{ old('title') }}" placeholder="Masukkan judul header">
                            </div>
                            <div>
                                <label for="subtitle" class="block text-sm font-medium text-gray-700 mb-1">Subjudul</label>
                                <input type="text" name="subtitle" id="subtitle" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" value="{{ old('subtitle') }}" placeholder="Masukkan subjudul header">
                            </div>
                            <div>
                                <label for="font_size" class="block text-sm font-medium text-gray-700 mb-1">Ukuran Font Judul (rem)</label>
                                <input type="number" name="font_size" id="font_size" step="0.1" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" value="{{ old('font_size') }}" placeholder="Contoh: 3.5">
                            </div>
                            <div>
                                <label for="font_size_subtitle" class="block text-sm font-medium text-gray-700 mb-1">Ukuran Font Subjudul (rem)</label>
                                <input type="number" name="font_size_subtitle" id="font_size_subtitle" step="0.1" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" value="{{ old('font_size_subtitle') }}" placeholder="Contoh: 1.4">
                            </div>
                        </div>
                        <div class="pt-2">
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-upload mr-2"></i> Unggah Gambar
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Tab -->
            @if($editBackground)
            <div id="edit-tab" class="tab-pane">
                <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Edit Gambar Latar Belakang</h3>
                    <form action="{{ route('content.pengaturan.update', $editBackground->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="page" class="block text-sm font-medium text-gray-700 mb-1">Halaman</label>
                                <select name="page" id="page" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                                    @foreach($pages as $page)
                                        <option value="{{ $page }}" {{ $editBackground->page == $page ? 'selected' : '' }}>{{ ucfirst($page) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Gambar (Kosongkan jika tidak ingin mengganti)</label>
                                <input type="file" name="image" id="image" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" accept="image/jpeg,image/png,image/jpg">
                                <p class="mt-2 text-sm text-gray-500">Gambar saat ini: <img class="h-16 w-16 rounded object-cover mt-2" src="{{ asset('storage/' . $editBackground->image_path) }}" alt="{{ $editBackground->page }}"></p>
                            </div>
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                                <input type="text" name="title" id="title" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" value="{{ old('title', $editBackground->title) }}" placeholder="Masukkan judul header">
                            </div>
                            <div>
                                <label for="subtitle" class="block text-sm font-medium text-gray-700 mb-1">Subjudul</label>
                                <input type="text" name="subtitle" id="subtitle" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" value="{{ old('subtitle', $editBackground->subtitle) }}" placeholder="Masukkan subjudul header">
                            </div>
                            <div>
                                <label for="font_size" class="block text-sm font-medium text-gray-700 mb-1">Ukuran Font Judul (rem)</label>
                                <input type="number" name="font_size" id="font_size" step="0.1" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" value="{{ old('font_size', floatval($editBackground->font_size)) }}" placeholder="Contoh: 3.5">
                            </div>
                            <div>
                                <label for="font_size_subtitle" class="block text-sm font-medium text-gray-700 mb-1">Ukuran Font Subjudul (rem)</label>
                                <input type="number" name="font_size_subtitle" id="font_size_subtitle" step="0.1" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" value="{{ old('font_size_subtitle', floatval($editBackground->font_size_subtitle)) }}" placeholder="Contoh: 1.4">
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
            @endif

            <!-- Text Settings Tab -->
            <div id="text-tab" class="tab-pane hidden">
                <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Pengaturan Teks Header</h3>
                    <p class="text-sm text-gray-600 mb-4">Atur judul, subjudul, dan ukuran font untuk halaman tertentu. Pilih gambar aktif untuk mengedit teksnya.</p>
                    <form id="text-settings-form" action="" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="text_page" class="block text-sm font-medium text-gray-700 mb-1">Halaman</label>
                                <select name="page" id="text_page" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required onchange="updateTextFields(this)">
                                    <option value="" disabled selected>Pilih Halaman</option>
                                    @foreach($backgrounds->groupBy('page') as $page => $pageBackgrounds)
                                        @if($pageBackgrounds->contains('is_active', 1))
                                            <option value="{{ $page }}">{{ ucfirst($page) }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                <p id="no-active-message" class="text-sm text-red-600 mt-2 hidden">Tidak ada gambar aktif untuk halaman ini.</p>
                            </div>
                            <div>
                                <label for="text_title" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                                <input type="text" name="title" id="text_title" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan judul header" disabled>
                            </div>
                            <div>
                                <label for="text_subtitle" class="block text-sm font-medium text-gray-700 mb-1">Subjudul</label>
                                <input type="text" name="subtitle" id="text_subtitle" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan subjudul header" disabled>
                            </div>
                            <div>
                                <label for="text_font_size" class="block text-sm font-medium text-gray-700 mb-1">Ukuran Font Judul (rem)</label>
                                <input type="number" name="font_size" id="text_font_size" step="0.1" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 3.5" disabled>
                            </div>
                            <div>
                                <label for="text_font_size_subtitle" class="block text-sm font-medium text-gray-700 mb-1">Ukuran Font Subjudul (rem)</label>
                                <input type="number" name="font_size_subtitle" id="text_font_size_subtitle" step="0.1" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 1.4" disabled>
                            </div>
                        </div>
                        <div class="pt-2">
                            <button type="submit" id="submit-text-settings" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500" disabled>
                                <i class="fas fa-save mr-2"></i> Simpan Pengaturan Teks
                            </button>
                            <a href="{{ route('content.pengaturan') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-arrow-left mr-2"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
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
    </style>
@endpush

@push('scripts')
    <script>
        function openTab(tabId) {
            // Hide all tab contents
            document.querySelectorAll('.tab-pane').forEach(tab => {
                tab.classList.add('hidden');
                tab.classList.remove('active');
            });
            
            // Remove active class from all tab buttons
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active');
                button.classList.remove('border-blue-500');
                button.classList.add('border-transparent');
            });
            
            // Show the selected tab content
            document.getElementById(tabId).classList.remove('hidden');
            document.getElementById(tabId).classList.add('active');
            
            // Add active class to the clicked tab button
            document.getElementById(tabId + '-btn').classList.add('active', 'border-blue-500');
            document.getElementById(tabId + '-btn').classList.remove('border-transparent');
        }

        // Initialize tab based on edit_id or default to list-tab
        document.addEventListener('DOMContentLoaded', function() {
            @if($editBackground)
                openTab('edit-tab');
            @else
                openTab('list-tab');
            @endif
        });

        // Update text fields based on selected page
        function updateTextFields(select) {
            const page = select.value;
            const backgrounds = @json($backgrounds);
            const activeBackground = backgrounds.find(bg => bg.page === page && bg.is_active === 1);
            const form = document.getElementById('text-settings-form');
            const submitButton = document.getElementById('submit-text-settings');
            const noActiveMessage = document.getElementById('no-active-message');
            const inputs = [
                document.getElementById('text_title'),
                document.getElementById('text_subtitle'),
                document.getElementById('text_font_size'),
                document.getElementById('text_font_size_subtitle')
            ];

            if (activeBackground) {
                // Update form action
                form.action = "{{ url('content/pengaturan') }}/" + activeBackground.id;

                // Populate fields
                document.getElementById('text_title').value = activeBackground.title || '';
                document.getElementById('text_subtitle').value = activeBackground.subtitle || '';
                document.getElementById('text_font_size').value = parseFloat(activeBackground.font_size) || '';
                document.getElementById('text_font_size_subtitle').value = parseFloat(activeBackground.font_size_subtitle) || '';

                // Enable inputs and submit button
                inputs.forEach(input => input.disabled = false);
                submitButton.disabled = false;
                noActiveMessage.classList.add('hidden');
            } else {
                // Clear fields
                document.getElementById('text_title').value = '';
                document.getElementById('text_subtitle').value = '';
                document.getElementById('text_font_size').value = '';
                document.getElementById('text_font_size_subtitle').value = '';

                // Disable inputs and submit button
                inputs.forEach(input => input.disabled = true);
                submitButton.disabled = true;
                noActiveMessage.classList.remove('hidden');

                // Reset form action to prevent invalid submission
                form.action = '';
            }
        }

        // Validate form submission
        document.getElementById('text-settings-form').addEventListener('submit', function(event) {
            const page = document.getElementById('text_page').value;
            if (!page) {
                event.preventDefault();
                alert('Pilih halaman terlebih dahulu.');
            }
        });
    </script>
@endpush