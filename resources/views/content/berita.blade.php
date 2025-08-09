@extends('admin.layout')

@section('title', 'Manajemen Berita')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <!-- Tab Navigation -->
        <div class="border-b border-gray-200 mb-6">
            <nav class="flex space-x-8 overflow-x-auto">
                <button onclick="openTab('berita-tab')" id="berita-tab-btn" class="tab-button active py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap">
                    <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full mr-2"><i class="fas fa-newspaper mr-1"></i>Berita</span>
                    Kelola Data
                </button>
            </nav>
        </div>

        <!-- Tab Contents -->
        <div class="tab-content">
            <!-- Berita Tab -->
            <div id="berita-tab" class="tab-pane active">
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

                <!-- Add New Berita Button -->
                <div class="mb-4">
                    <a href="{{ route('content.berita.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-plus mr-2"></i> Tambah Berita
                    </a>
                </div>

                <!-- Berita List -->
                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar Cover</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Program</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Publikasi</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Link</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar Tambahan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($berita as $item)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex-shrink-0 h-16 w-16">
                                            @if($item->gambar)
                                                <img class="h-16 w-16 rounded object-cover" src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}">
                                            @else
                                                <span class="text-gray-400">Tidak ada</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $item->judul }}</div>
                                        <div class="text-sm text-gray-500">{{ Str::limit($item->isi_berita, 30) }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $item->kategori == 'Kegiatan' ? 'bg-green-100 text-green-800' : 
                                               ($item->kategori == 'Dokumentasi' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800') }}">
                                            {{ $item->kategori }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $item->program->nama_program ?? 'Program ' . $item->id_program }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $item->tanggal_publikasi->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        @if($item->link)
                                            <a href="{{ $item->link }}" target="_blank" class="text-blue-600 hover:text-blue-800">Lihat Link</a>
                                        @else
                                            <span class="text-gray-400">Tidak ada</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            @forelse($item->galeriBerita as $foto)
                                                <div class="relative">
                                                    <img class="h-12 w-12 rounded object-cover" src="{{ asset('storage/' . $foto->gambar) }}" alt="Foto Tambahan">
                                                    <form action="{{ route('content.berita.galeri.destroy', $foto->id_galeri) }}" method="POST" class="absolute top-0 right-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900 text-xs" title="Hapus Foto" onclick="return confirm('Apakah Anda yakin ingin menghapus foto ini?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            @empty
                                                <span class="text-gray-500 text-sm">Tidak ada gambar tambahan</span>
                                            @endforelse
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('content.berita.edit', $item->id_berita) }}" class="text-blue-600 hover:text-blue-900" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('content.berita.destroy', $item->id_berita) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus berita ini beserta semua gambarnya?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data berita.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Custom Pagination -->
                @if ($berita->lastPage() > 1)
                    <div class="mt-4 flex justify-between items-center">
                        <div class="text-sm text-gray-600">
                            Menampilkan {{ $berita->firstItem() }} sampai {{ $berita->lastItem() }} dari {{ $berita->total() }} data
                        </div>
                        <div class="flex space-x-2">
                            <!-- Previous Page -->
                            <a href="{{ $berita->previousPageUrl() ? route('content.berita', ['page' => $berita->currentPage() - 1]) : '#' }}"
                               class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium {{ $berita->onFirstPage() ? 'text-gray-400 cursor-not-allowed' : 'text-blue-600 hover:bg-blue-50' }}">
                                <i class="fas fa-chevron-left mr-1"></i> Sebelumnya
                            </a>

                            <!-- Page Numbers -->
                            @php
                                $startPage = max(1, $berita->currentPage() - 2);
                                $endPage = min($berita->lastPage(), $berita->currentPage() + 2);
                            @endphp
                            @for ($i = $startPage; $i <= $endPage; $i++)
                                <a href="{{ route('content.berita', ['page' => $i]) }}"
                                   class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium {{ $berita->currentPage() == $i ? 'bg-blue-600 text-white' : 'text-blue-600 hover:bg-blue-50' }}">
                                    {{ $i }}
                                </a>
                            @endfor

                            <!-- Next Page -->
                            <a href="{{ $berita->nextPageUrl() ? route('content.berita', ['page' => $berita->currentPage() + 1]) : '#' }}"
                               class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium {{ $berita->hasMorePages() ? 'text-blue-600 hover:bg-blue-50' : 'text-gray-400 cursor-not-allowed' }}">
                                Berikutnya <i class="fas fa-chevron-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                @endif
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

        document.addEventListener('DOMContentLoaded', function() {
            openTab('berita-tab');
        });
    </script>
@endpush