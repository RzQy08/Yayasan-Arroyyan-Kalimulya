@extends('admin.layout')

@section('title', 'Manajemen Sistem')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <!-- Tab Navigation -->
        <div class="border-b border-gray-200 mb-6">
            <nav class="flex space-x-8 overflow-x-auto">
                @foreach($tentangData as $programName => $items)
                    <button onclick="openTab('{{ $programName }}-tab')" id="{{ $programName }}-tab-btn" class="tab-button {{ $loop->first ? 'active' : '' }} py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap">
                        <span class="px-3 py-1 rounded-full mr-2 {{ $programName == 'sdit' ? 'bg-blue-100 text-blue-600' : ($programName == 'tkit' ? 'bg-yellow-100 text-yellow-600' : ($programName == 'kbit' ? 'bg-green-100 text-green-600' : ($programName == 'tpq' ? 'bg-purple-100 text-purple-600' : 'bg-indigo-100 text-indigo-600'))) }}">
                            {{ strtoupper($programName) }}
                        </span>
                        Kelola Data
                    </button>
                @endforeach
                <button onclick="openTab('tentang-tab')" id="tentang-tab-btn" class="tab-button py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap">
                    <span class="bg-indigo-100 text-indigo-600 px-3 py-1 rounded-full mr-2"><i class="fas fa-info-circle mr-1"></i>Tentang</span>
                    Kelola Data
                </button>
                <button onclick="openTab('gallery-tab')" id="gallery-tab-btn" class="tab-button py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap">
                    <span class="bg-purple-100 text-purple-600 px-3 py-1 rounded-full mr-2"><i class="fas fa-images mr-1"></i>Gallery</span>
                    Unggah Gambar
                </button>
            </nav>
        </div>

        <!-- Tab Contents -->
        <div class="tab-content">
            <!-- Dynamic Program Tabs -->
            @foreach($tentangData as $programName => $items)
                <div id="{{ $programName }}-tab" class="tab-pane {{ $loop->first ? 'active' : 'hidden' }}">
                    @if (session('success'))
                        <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 flex items-center">
                            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                        </div>
                    @endif
                    @if ($errors->has($programName))
                        <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6 flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <ul class="list-disc pl-5">
                                @foreach ($errors->get($programName) as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="overflow-x-auto rounded-lg border border-gray-200">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($items as $item)
                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->judul }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ Str::limit($item->deskripsi, 50) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            @if($item->gambar)
                                                <span class="text-green-600">Ada</span>
                                            @else
                                                <span class="text-gray-400">Tidak ada</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->urutan }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('content.sistem.tentang.edit', [$programName, $item->id]) }}" class="text-blue-600 hover:text-blue-900" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('content.sistem.tentang.destroy', [$programName, $item->id]) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data {{ strtoupper($programName) }}.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach

            <!-- Tentang Tab -->
            <div id="tentang-tab" class="tab-pane hidden">
                <div class="border-b border-gray-200 mb-6">
                    <nav class="flex space-x-4 overflow-x-auto">
                        <button onclick="openSubTab('profil-subtab')" id="profil-subtab-btn" class="subtab-button active py-2 px-4 border-b-2 font-medium text-sm text-gray-600 whitespace-nowrap">
                            Profil
                        </button>
                        <button onclick="openSubTab('sejarah-subtab')" id="sejarah-subtab-btn" class="subtab-button py-2 px-4 border-b-2 font-medium text-sm text-gray-600 whitespace-nowrap">
                            Sejarah
                        </button>
                        <button onclick="openSubTab('misi-subtab')" id="misi-subtab-btn" class="subtab-button py-2 px-4 border-b-2 font-medium text-sm text-gray-600 whitespace-nowrap">
                            Misi
                        </button>
                        <button onclick="openSubTab('tujuan-subtab')" id="tujuan-subtab-btn" class="subtab-button py-2 px-4 border-b-2 font-medium text-sm text-gray-600 whitespace-nowrap">
                            Tujuan
                        </button>
                        <button onclick="openSubTab('strategi-subtab')" id="strategi-subtab-btn" class="subtab-button py-2 px-4 border-b-2 font-medium text-sm text-gray-600 whitespace-nowrap">
                            Strategi
                        </button>
                        <button onclick="openSubTab('pengurus-subtab')" id="pengurus-subtab-btn" class="subtab-button py-2 px-4 border-b-2 font-medium text-sm text-gray-600 whitespace-nowrap">
                            Pengurus
                        </button>
                        <button onclick="openSubTab('pendiri-subtab')" id="pendiri-subtab-btn" class="subtab-button py-2 px-4 border-b-2 font-medium text-sm text-gray-600 whitespace-nowrap">
                            Pendiri
                        </button>
                    </nav>
                </div>

                <div class="subtab-content">
                    <!-- Profil Subtab -->
                    <div id="profil-subtab" class="subtab-pane active">
                        @if (session('success'))
                            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 flex items-center">
                                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                            </div>
                        @endif
                        @if ($errors->has('profil'))
                            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <ul class="list-disc pl-5">
                                    @foreach ($errors->get('profil') as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="mb-4">
                            @if($profil)
                                <a href="{{ route('content.sistem.profil.edit') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <i class="fas fa-edit mr-2"></i> Edit Profil
                                </a>
                            @endif
                        </div>
                        <div class="overflow-x-auto rounded-lg border border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Yayasan</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slogan</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @if($profil)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $profil->nama_yayasan }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ $profil->slogan ?? '-' }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ Str::limit($profil->deskripsi, 50) }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ $profil->alamat }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ $profil->telepon ?? '-' }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ $profil->email }}</td>
                                        </tr>
                                    @else
                                        <tr>
                                            <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data profil.</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Sejarah Subtab -->
                    <div id="sejarah-subtab" class="subtab-pane hidden">
                        @if (session('success'))
                            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 flex items-center">
                                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                            </div>
                        @endif
                        @if ($errors->has('sejarah'))
                            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <ul class="list-disc pl-5">
                                    @foreach ($errors->get('sejarah') as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="mb-4">
                            <a href="{{ route('content.sistem.sejarah.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-plus mr-2"></i> Tambah Sejarah
                            </a>
                        </div>
                        <div class="overflow-x-auto rounded-lg border border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($sejarah as $item)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->judul }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ Str::limit($item->deskripsi, 50) }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->urutan }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('content.sistem.sejarah.edit', $item->id) }}" class="text-blue-600 hover:text-blue-900" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('content.sistem.sejarah.destroy', $item->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data sejarah.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Misi Subtab -->
                    <div id="misi-subtab" class="subtab-pane hidden">
                        @if (session('success'))
                            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 flex items-center">
                                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                            </div>
                        @endif
                        @if ($errors->has('misi'))
                            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <ul class="list-disc pl-5">
                                    @foreach ($errors->get('misi') as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="mb-4">
                            <a href="{{ route('content.sistem.misi.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-plus mr-2"></i> Tambah Misi
                            </a>
                        </div>
                        <div class="overflow-x-auto rounded-lg border border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($misi as $item)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ Str::limit($item->deskripsi, 50) }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->urutan }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('content.sistem.misi.edit', $item->id) }}" class="text-blue-600 hover:text-blue-900" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('content.sistem.misi.destroy', $item->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data misi.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tujuan Subtab -->
                    <div id="tujuan-subtab" class="subtab-pane hidden">
                        @if (session('success'))
                            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 flex items-center">
                                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                            </div>
                        @endif
                        @if ($errors->has('tujuan'))
                            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <ul class="list-disc pl-5">
                                    @foreach ($errors->get('tujuan') as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="mb-4">
                            <a href="{{ route('content.sistem.tujuan.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-plus mr-2"></i> Tambah Tujuan
                            </a>
                        </div>
                        <div class="overflow-x-auto rounded-lg border border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($tujuan as $item)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ Str::limit($item->deskripsi, 50) }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->urutan }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('content.sistem.tujuan.edit', $item->id) }}" class="text-blue-600 hover:text-blue-900" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('content.sistem.tujuan.destroy', $item->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data tujuan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Strategi Subtab -->
                    <div id="strategi-subtab" class="subtab-pane hidden">
                        @if (session('success'))
                            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 flex items-center">
                                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                            </div>
                        @endif
                        @if ($errors->has('strategi'))
                            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <ul class="list-disc pl-5">
                                    @foreach ($errors->get('strategi') as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="mb-4">
                            <a href="{{ route('content.sistem.strategi.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-plus mr-2"></i> Tambah Strategi
                            </a>
                        </div>
                        <div class="overflow-x-auto rounded-lg border border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($strategi as $item)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ Str::limit($item->deskripsi, 50) }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->urutan }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('content.sistem.strategi.edit', $item->id) }}" class="text-blue-600 hover:text-blue-900" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('content.sistem.strategi.destroy', $item->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data strategi.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pengurus Subtab -->
                    <div id="pengurus-subtab" class="subtab-pane hidden">
                        @if (session('success'))
                            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 flex items-center">
                                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                            </div>
                        @endif
                        @if ($errors->has('pengurus'))
                            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <ul class="list-disc pl-5">
                                    @foreach ($errors->get('pengurus') as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="overflow-x-auto rounded-lg border border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jabatan</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($pengurus as $item)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->nama }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->jabatan }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $item->status_aktif == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                    {{ ucfirst($item->status_aktif) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                @if($item->foto)
                                                    <img class="h-12 w-12 rounded object-cover" src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}">
                                                @else
                                                    <span class="text-gray-400">Tidak ada</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->urutan }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('content.sistem.pengurus.edit', $item->id) }}" class="text-blue-600 hover:text-blue-900" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data pengurus.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pendiri Subtab -->
                    <div id="pendiri-subtab" class="subtab-pane hidden">
                        @if (session('success'))
                            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 flex items-center">
                                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                            </div>
                        @endif
                        @if ($errors->has('pendiri'))
                            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <ul class="list-disc pl-5">
                                    @foreach ($errors->get('pendiri') as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="overflow-x-auto rounded-lg border border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($pendiri as $item)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->nama }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ Str::limit($item->deskripsi, 50) }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                @if($item->foto)
                                                    <img class="h-12 w-12 rounded object-cover" src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}">
                                                @else
                                                    <span class="text-gray-400">Tidak ada</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->urutan }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('content.sistem.pendiri.edit', $item->id) }}" class="text-blue-600 hover:text-blue-900" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data pendiri.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gallery Tab -->
            <div id="gallery-tab" class="tab-pane hidden">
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
                <div class="mb-4">
                    <a href="{{ route('content.sistem.gallery.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-plus mr-2"></i> Tambah Gambar
                    </a>
                </div>
                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar Cover</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Program</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Link Asli</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar Tambahan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($galleryImages as $image)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex-shrink-0 h-16 w-16">
                                            <img class="h-16 w-16 rounded object-cover" src="{{ asset('storage/' . $image->gambar) }}" alt="{{ $image->judul }}">
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $image->judul }}</div>
                                        <div class="text-sm text-gray-500">{{ Str::limit($image->deskripsi, 30) }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $image->kategori == 'Kegiatan' ? 'bg-green-100 text-green-800' : 
                                               ($image->kategori == 'Dokumentasi' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800') }}">
                                            {{ $image->kategori }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $image->program->nama_program ?? 'Program ' . $image->id_program }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $image->tanggal_upload->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        @if($image->link_asli)
                                            <a href="{{ $image->link_asli }}" target="_blank" class="text-blue-600 hover:text-blue-800">Lihat Link</a>
                                        @else
                                            <span class="text-gray-400">Tidak ada</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            @forelse($image->fotos as $foto)
                                                <div class="relative">
                                                    <img class="h-12 w-12 rounded object-cover" src="{{ asset('storage/' . $foto->gambar) }}" alt="Foto Tambahan">
                                                    <form action="{{ route('content.sistem.gallery.foto.destroy', $foto->id_foto) }}" method="POST" class="absolute top-0 right-0">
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
                                            <a href="{{ route('content.sistem.gallery.edit', $image->id_galeri) }}" class="text-blue-600 hover:text-blue-900" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('content.sistem.gallery.destroy', $image->id_galeri) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus galeri ini beserta semua gambarnya?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada gambar di galeri.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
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
        .subtab-button {
            border-color: transparent;
            color: #6b7280;
            transition: all 0.2s ease;
        }
        .subtab-button:hover {
            color: #1f2937;
            border-color: #d1d5db;
        }
        .subtab-button.active {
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
        .subtab-pane {
            display: none;
            animation: fadeIn 0.3s ease;
        }
        .subtab-pane.active {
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

        function openSubTab(subtabId) {
            document.querySelectorAll('.subtab-pane').forEach(subtab => {
                subtab.classList.add('hidden');
                subtab.classList.remove('active');
            });
            document.querySelectorAll('.subtab-button').forEach(button => {
                button.classList.remove('active', 'border-blue-500');
                button.classList.add('border-transparent');
            });
            document.getElementById(subtabId).classList.remove('hidden');
            document.getElementById(subtabId).classList.add('active');
            document.getElementById(subtabId + '-btn').classList.add('active', 'border-blue-500');
            document.getElementById(subtabId + '-btn').classList.remove('border-transparent');
        }

        function toggleUploadType(type) {
            const singleUpload = document.getElementById('single-upload');
            const bundleUpload = document.getElementById('bundle-upload');
            const singleInput = document.getElementById('gambar');
            const bundleInput = document.getElementById('gambar_bundle');
            const primaryInput = document.getElementById('gambar_utama');

            if (type === 'single') {
                singleUpload.classList.remove('hidden');
                bundleUpload.classList.add('hidden');
                singleInput.setAttribute('required', 'required');
                primaryInput.removeAttribute('required');
                bundleInput.removeAttribute('required');
            } else {
                singleUpload.classList.add('hidden');
                bundleUpload.classList.remove('hidden');
                singleInput.removeAttribute('required');
                primaryInput.setAttribute('required', 'required');
                bundleInput.removeAttribute('required');
            }
        }

        function validateBundleImages() {
            const bundleInput = document.getElementById('gambar_bundle');
            const uploadType = document.querySelector('input[name="upload_type"]:checked').value;
            if (uploadType === 'bundle' && bundleInput.files.length > 6) {
                alert('Maksimal 6 gambar tambahan dapat diunggah.');
                return false;
            }
            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            openTab('{{ array_key_first($tentangData) }}-tab');
            openSubTab('profil-subtab');
            toggleUploadType('single');
        });
    </script>
@endpush