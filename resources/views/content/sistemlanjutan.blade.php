@extends('admin.layout')

@section('title', 'Manajemen Struktur Organisasi')

@section('content')
    <div class="bg-white rounded-lg shadow p-4">
        <!-- Tab Navigation -->
        <div class="border-b border-gray-200 mb-4">
            <nav class="flex space-x-4">
                <button onclick="openTab('pengurus-tab')" id="pengurus-tab-btn" class="tab-button active py-2 px-4 border-b-2 font-medium text-sm">
                    <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded-full mr-1">Data</span> Kelola Data
                </button>
                <button onclick="openTab('editor-tab')" id="editor-tab-btn" class="tab-button py-2 px-4 border-b-2 font-medium text-sm">
                    <span class="bg-purple-100 text-purple-600 px-2 py-1 rounded-full mr-1">Editor</span> Tampilan Visual
                </button>
            </nav>
        </div>

        <!-- Tab Contents -->
        <div class="tab-content">
            <!-- Data Tab -->
            <div id="pengurus-tab" class="tab-pane active">
                @if (session('success'))
                    <div class="bg-green-100 text-green-800 p-3 rounded mb-4 flex items-center">
                        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-100 text-red-800 p-3 rounded mb-4 flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-4 flex justify-between items-center">
                    <a href="{{ route('content.sistem.create') }}" class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded bg-blue-600 text-white hover:bg-blue-700">
                        <i class="fas fa-plus mr-1"></i> Tambah Anggota
                    </a>
                    <div class="text-sm text-gray-500">
                        Total: {{ $structures->count() }} Anggota
                    </div>
                </div>

                <div class="overflow-x-auto rounded border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200" id="data-table">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Foto</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jabatan</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tipe Card</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Urutan</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="sortable-table">
                            @forelse($structures as $index => $item)
                                <tr class="hover:bg-gray-50 sortable-row" data-id="{{ $item->id }}">
                                    <td class="px-4 py-2 text-sm text-gray-500">{{ $index + 1 }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-500">
                                        @if($item->foto)
                                            <img src="{{ Storage::url($item->foto) }}" alt="{{ $item->name }}" class="w-10 h-10 object-cover rounded">
                                        @else
                                            <span class="text-gray-400">No Image</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 text-sm font-medium text-gray-900">{{ $item->position }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-500">{{ $item->name }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-500">
                                        <span class="px-2 py-1 rounded-full text-xs {{ $item->card_type === 'wide' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                            {{ $item->card_type === 'wide' ? 'Wide' : 'Small' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 text-sm text-gray-500">
                                        <span class="px-2 py-1 rounded-full text-xs {{ $item->active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $item->active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 text-sm text-gray-500">
                                        <div class="flex space-x-2">
                                            <button class="move-up-btn text-blue-600 hover:text-blue-800" data-id="{{ $item->id }}" {{ $index == 0 ? 'disabled' : '' }}>
                                                <i class="fas fa-arrow-up"></i>
                                            </button>
                                            <button class="move-down-btn text-blue-600 hover:text-blue-800" data-id="{{ $item->id }}" {{ $index == $structures->count() - 1 ? 'disabled' : '' }}>
                                                <i class="fas fa-arrow-down"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2 text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('content.sistem.edit', $item->id) }}" class="text-blue-600 hover:text-blue-900" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('content.sistem.destroy', $item->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus" onclick="return confirm('Yakin menghapus data ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-2 text-center text-sm text-gray-500">Belum ada data anggota.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Editor Tab -->
            <div id="editor-tab" class="tab-pane">
                <div class="mb-4 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Tampilan Visual</h3>
                    <a href="{{ route('content.sistem.create') }}" class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded bg-purple-600 text-white hover:bg-purple-700">
                        <i class="fas fa-plus mr-1"></i> Tambah Card
                    </a>
                </div>
                <p class="text-sm text-gray-500 mb-4">Seret kartu untuk mengatur urutan (misalnya, Ketua Yayasan di posisi pertama).</p>

                <!-- Cards Container -->
                <div id="cards-container" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($structures as $item)
                        <div class="card-item bg-white border rounded-lg p-4 shadow-sm cursor-move" data-id="{{ $item->id }}" data-card-type="{{ $item->card_type }}">
                            <div class="flex items-center mb-2">
                                <div class="w-12 h-12 bg-green-600 text-white rounded-full flex items-center justify-center mr-3">
                                    @if($item->foto)
                                        <img src="{{ Storage::url($item->foto) }}" alt="{{ $item->name }}" class="w-full h-full object-cover rounded-full">
                                    @else
                                        <i class="fas fa-user-tie fa-lg"></i>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">{{ $item->position }}</h4>
                                    <p class="text-sm text-gray-600">{{ $item->name }}</p>
                                </div>
                            </div>
                            <p class="text-sm text-gray-500 mb-2">{{ Str::limit($item->description, 50) }}</p>
                            <div class="text-xs {{ $item->badge_color }} px-2 py-1 rounded mb-2 inline-block">{{ $item->badge_label }}</div>
                            <p class="text-xs text-gray-500 italic">{{ $item->signature_text }}</p>
                            <div class="mt-3 flex justify-end space-x-2">
                                <a href="{{ route('content.sistem.edit', $item->id) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
                                <button class="change-card-type-btn text-purple-600 hover:text-purple-800 text-sm" data-id="{{ $item->id }}" data-current-type="{{ $item->card_type }}">
                                    <i class="fas fa-exchange-alt mr-1"></i> {{ $item->card_type === 'wide' ? 'Jadi Small' : 'Jadi Wide' }}
                                </button>
                                <form action="{{ route('content.sistem.destroy', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm" title="Hapus" onclick="return confirm('Yakin menghapus data ini?')">
                                        <i class="fas fa-trash mr-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        .tab-button {
            border-color: transparent;
            color: #6b7280;
        }
        .tab-button:hover {
            color: #1f2937;
        }
        .tab-button.active {
            color: #3b82f6;
            border-color: #3b82f6;
        }
        .tab-pane {
            display: none;
        }
        .tab-pane.active {
            display: block;
        }
        .card-item:hover, .sortable-row:hover {
            background-color: #f9fafb;
        }
        .card-item.dragging, .sortable-row.dragging {
            opacity: 0.5;
            border: 2px dashed #3b82f6;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.14.0/Sortable.min.js"></script>
    <script>
        function openTab(tabId) {
            document.querySelectorAll('.tab-pane').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active', 'border-blue-500');
                button.classList.add('border-transparent');
            });
            document.getElementById(tabId).classList.add('active');
            document.getElementById(tabId + '-btn').classList.add('active', 'border-blue-500');
            document.getElementById(tabId + '-btn').classList.remove('border-transparent');
        }

        function updateOrder() {
            const items = Array.from(document.querySelectorAll('.sortable-row,.card-item')).map(item => item.getAttribute('data-id'));
            fetch('{{ route('content.sistem.update-order') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ order: items })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Urutan berhasil diperbarui.');
                    window.location.reload();
                } else {
                    alert('Gagal memperbarui urutan: ' + (data.errors || 'Kesalahan tidak diketahui'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memperbarui urutan.');
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            openTab('pengurus-tab');

            // Drag-and-drop for data table
            const tableBody = document.getElementById('sortable-table');
            Sortable.create(tableBody, {
                animation: 150,
                handle: '.sortable-row',
                onEnd: updateOrder
            });

            // Drag-and-drop for cards container
            const cardsContainer = document.getElementById('cards-container');
            Sortable.create(cardsContainer, {
                animation: 150,
                handle: '.card-item',
                onEnd: updateOrder
            });

            // Change card type
            document.querySelectorAll('.change-card-type-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.getAttribute('data-id');
                    const currentType = btn.getAttribute('data-current-type');
                    const newType = currentType === 'wide' ? 'small' : 'wide';
                    if (confirm(`Ubah tipe card menjadi ${newType === 'wide' ? 'Wide' : 'Small'}?`)) {
                        fetch(`/admin/content/sistem/${id}/change-card-type`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ card_type: newType })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) window.location.reload();
                            else alert('Gagal mengubah tipe card: ' + (data.errors || 'Kesalahan tidak diketahui'));
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Terjadi kesalahan saat mengubah tipe card.');
                        });
                    }
                });
            });

            // Move up/down buttons
            document.querySelectorAll('.move-up-btn, .move-down-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.getAttribute('data-id');
                    const row = document.querySelector(`tr[data-id="${id}"]`);
                    const isUp = btn.classList.contains('move-up-btn');
                    const sibling = isUp ? row.previousElementSibling : row.nextElementSibling;

                    if (sibling && sibling.classList.contains('sortable-row')) {
                        if (isUp) {
                            row.parentNode.insertBefore(row, sibling);
                        } else {
                            sibling.parentNode.insertBefore(row, sibling.nextElementSibling);
                        }
                        updateOrder();
                    }
                });
            });
        });
    </script>
@endpush