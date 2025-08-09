@extends('admin.layout')

@section('title', 'Manajemen Lokasi')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <!-- Main Tab Navigation -->
        <div class="border-b border-gray-200 mb-6">
            <nav class="flex space-x-8 overflow-x-auto">
                <button onclick="openMainTab('lokasi-tab')" id="lokasi-tab-btn" class="main-tab-button active py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap">
                    <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full mr-2"><i class="fas fa-map-marker-alt mr-1"></i>Lokasi</span>
                    Kelola Data Alamat
                </button>
            </nav>
        </div>

        <!-- Main Tab Contents -->
        <div class="main-tab-content">
            <!-- Lokasi Tab -->
            <div id="lokasi-tab" class="main-tab-pane active">
                @if (session('success'))
                    <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 flex items-center">
                        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any()))
                    <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6 flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Add Location Form -->
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Tambah Lokasi</h3>
                <form action="{{ route('content.lokasi.store') }}" method="POST" class="mb-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="mb-4">
                            <label for="id_program" class="block text-sm font-medium text-gray-700 mb-1">Program</label>
                            <select class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="id_program" name="id_program" required>
                                <option value="">Pilih Program</option>
                                @foreach ($programs as $program)
                                    <option value="{{ $program->id_program }}" {{ old('id_program') == $program->id_program ? 'selected' : '' }}>{{ $program->nama_program }}</option>
                                @endforeach
                            </select>
                            @error('id_program')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                            <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="address" name="address" value="{{ old('address') }}" required>
                            @error('address')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <!-- Hidden inputs for coordinates -->
                        <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude') }}">
                        <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude') }}">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Lokasi di Peta</label>
                        <input type="text" id="search-map" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 mb-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Cari alamat...">
                        <div id="map" style="height: 400px; width: 100%;"></div>
                        <p class="text-xs text-gray-500 mt-2">* Klik pada peta untuk memilih lokasi</p>
                    </div>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-save mr-2"></i> Simpan Lokasi
                    </button>
                </form>

                <!-- Locations List -->
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Daftar Lokasi</h3>
                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Program</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Latitude</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Longitude</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($locations as $location)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $location->program->nama_program }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $location->address }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $location->latitude ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $location->longitude ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <button type="button" class="text-blue-600 hover:text-blue-900 edit-location-btn" data-id="{{ $location->id }}" data-address="{{ $location->address }}" data-lat="{{ $location->latitude }}" data-lng="{{ $location->longitude }}" data-program="{{ $location->id_program }}" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('content.lokasi.destroy', $location->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus lokasi ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Collapsible Edit Form -->
                                <tr class="bg-gray-50">
                                    <td colspan="5" class="p-0">
                                        <div id="editLocationCollapse{{ $location->id }}" class="collapse">
                                            <div class="p-6 border-t border-gray-200">
                                                <h4 class="text-md font-semibold text-gray-900 mb-4">Edit Lokasi: {{ $location->program->nama_program }}</h4>
                                                <form action="{{ route('content.lokasi.update', $location->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                                        <div class="mb-4">
                                                            <label for="edit_id_program{{ $location->id }}" class="block text-sm font-medium text-gray-700 mb-1">Program</label>
                                                            <select class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="edit_id_program{{ $location->id }}" name="id_program" required>
                                                                <option value="">Pilih Program</option>
                                                                @foreach ($programs as $program)
                                                                    <option value="{{ $program->id_program }}" {{ $location->id_program == $program->id_program ? 'selected' : '' }}>{{ $program->nama_program }}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('id_program')
                                                                <span class="text-red-600 text-sm">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                        <div class="mb-4">
                                                            <label for="edit_address{{ $location->id }}" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                                                            <input type="text" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" id="edit_address{{ $location->id }}" name="address" value="{{ $location->address }}" required>
                                                            @error('address')
                                                                <span class="text-red-600 text-sm">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                        <!-- Hidden inputs for coordinates -->
                                                        <input type="hidden" id="edit_latitude{{ $location->id }}" name="latitude" value="{{ $location->latitude }}">
                                                        <input type="hidden" id="edit_longitude{{ $location->id }}" name="longitude" value="{{ $location->longitude }}">
                                                    </div>
                                                    <div class="mb-4">
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Lokasi di Peta</label>
                                                        <input type="text" id="edit_search_map{{ $location->id }}" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 mb-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Cari alamat...">
                                                        <div id="edit_map{{ $location->id }}" style="height: 400px; width: 100%;"></div>
                                                        <p class="text-xs text-gray-500 mt-2">* Klik pada peta untuk memilih lokasi</p>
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
                                    <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data lokasi.</td>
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
        .collapse {
            transition: height 0.3s ease;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Google Maps JavaScript API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDXbmsnN9ezbAScphNgcMnpMEez5r0gHZI&libraries=places&callback=initMap" async defer></script>
    <script>
        let map, marker, editMaps = {}, editMarkers = {};
        const defaultLocation = { lat: -6.433586, lng: 106.799031 }; // Default Jakarta coordinates

        function initMap() {
            // Initialize main map for adding new location
            map = new google.maps.Map(document.getElementById('map'), {
                zoom: 15,
                center: defaultLocation,
                mapTypeId: google.maps.MapTypeId.ROADMAP
            });
            marker = new google.maps.Marker({
                position: defaultLocation,
                map: map,
                draggable: true
            });

            // Initialize autocomplete for address search
            const input = document.getElementById('search-map');
            const autocomplete = new google.maps.places.Autocomplete(input);
            autocomplete.bindTo('bounds', map);

            // Initialize autocomplete for main address input
            const addressInput = document.getElementById('address');
            const addressAutocomplete = new google.maps.places.Autocomplete(addressInput);
            addressAutocomplete.bindTo('bounds', map);

            // Geocoder for reverse geocoding
            const geocoder = new google.maps.Geocoder();

            // Update coordinates and address when marker is dragged
            marker.addListener('dragend', function() {
                updateAddressFromMarker();
            });

            // Update address when marker position changes
            function updateAddressFromMarker() {
                const position = marker.getPosition();
                document.getElementById('latitude').value = position.lat();
                document.getElementById('longitude').value = position.lng();
                
                geocoder.geocode({ location: position }, (results, status) => {
                    if (status === "OK") {
                        if (results[0]) {
                            document.getElementById('address').value = results[0].formatted_address;
                        }
                    }
                });
            }

            // Handle place selection from search input
            autocomplete.addListener('place_changed', function() {
                const place = autocomplete.getPlace();
                if (!place.geometry) {
                    alert('Tidak dapat menemukan lokasi tersebut.');
                    return;
                }
                map.setCenter(place.geometry.location);
                marker.setPosition(place.geometry.location);
                document.getElementById('address').value = place.formatted_address;
                document.getElementById('latitude').value = place.geometry.location.lat();
                document.getElementById('longitude').value = place.geometry.location.lng();
            });

            // Handle place selection from address input
            addressAutocomplete.addListener('place_changed', function() {
                const place = addressAutocomplete.getPlace();
                if (!place.geometry) {
                    return;
                }
                map.setCenter(place.geometry.location);
                marker.setPosition(place.geometry.location);
                document.getElementById('search-map').value = '';
                document.getElementById('latitude').value = place.geometry.location.lat();
                document.getElementById('longitude').value = place.geometry.location.lng();
            });

            // Handle manual typing in address input
            addressInput.addEventListener('blur', function() {
                const address = addressInput.value;
                if (address) {
                    geocoder.geocode({ address: address }, (results, status) => {
                        if (status === "OK" && results[0]) {
                            const location = results[0].geometry.location;
                            map.setCenter(location);
                            marker.setPosition(location);
                            document.getElementById('latitude').value = location.lat();
                            document.getElementById('longitude').value = location.lng();
                        }
                    });
                }
            });

            // Handle click on map to set location
            map.addListener('click', (e) => {
                marker.setPosition(e.latLng);
                updateAddressFromMarker();
            });

            // Initialize edit maps for each location
            document.querySelectorAll('.edit-location-btn').forEach(button => {
                const id = button.dataset.id;
                const lat = parseFloat(button.dataset.lat) || defaultLocation.lat;
                const lng = parseFloat(button.dataset.lng) || defaultLocation.lng;
                const address = button.dataset.address;

                editMaps[id] = new google.maps.Map(document.getElementById('edit_map' + id), {
                    zoom: 15,
                    center: { lat: lat, lng: lng },
                    mapTypeId: google.maps.MapTypeId.ROADMAP
                });
                editMarkers[id] = new google.maps.Marker({
                    position: { lat: lat, lng: lng },
                    map: editMaps[id],
                    draggable: true
                });

                // Initialize edit geocoder
                const editGeocoder = new google.maps.Geocoder();

                // Function to update edit address
                function updateEditAddress(id) {
                    const position = editMarkers[id].getPosition();
                    document.getElementById('edit_latitude' + id).value = position.lat();
                    document.getElementById('edit_longitude' + id).value = position.lng();
                    
                    editGeocoder.geocode({ location: position }, (results, status) => {
                        if (status === "OK") {
                            if (results[0]) {
                                document.getElementById('edit_address' + id).value = results[0].formatted_address;
                            }
                        }
                    });
                }

                // Update coordinates and address when marker is dragged
                editMarkers[id].addListener('dragend', function() {
                    updateEditAddress(id);
                });

                // Handle click on edit map
                editMaps[id].addListener('click', (e) => {
                    editMarkers[id].setPosition(e.latLng);
                    updateEditAddress(id);
                });

                // Initialize autocomplete for edit search input
                const editSearchInput = document.getElementById('edit_search_map' + id);
                const editAutocomplete = new google.maps.places.Autocomplete(editSearchInput);
                editAutocomplete.bindTo('bounds', editMaps[id]);

                editAutocomplete.addListener('place_changed', function() {
                    const place = editAutocomplete.getPlace();
                    if (!place.geometry) {
                        alert('Tidak dapat menemukan lokasi tersebut.');
                        return;
                    }
                    editMaps[id].setCenter(place.geometry.location);
                    editMarkers[id].setPosition(place.geometry.location);
                    document.getElementById('edit_address' + id).value = place.formatted_address;
                    document.getElementById('edit_latitude' + id).value = place.geometry.location.lat();
                    document.getElementById('edit_longitude' + id).value = place.geometry.location.lng();
                });

                // Initialize autocomplete for edit address input
                const editAddressInput = document.getElementById('edit_address' + id);
                const editAddressAutocomplete = new google.maps.places.Autocomplete(editAddressInput);
                editAddressAutocomplete.bindTo('bounds', editMaps[id]);

                editAddressAutocomplete.addListener('place_changed', function() {
                    const place = editAddressAutocomplete.getPlace();
                    if (!place.geometry) {
                        return;
                    }
                    editMaps[id].setCenter(place.geometry.location);
                    editMarkers[id].setPosition(place.geometry.location);
                    document.getElementById('edit_search_map' + id).value = '';
                    document.getElementById('edit_latitude' + id).value = place.geometry.location.lat();
                    document.getElementById('edit_longitude' + id).value = place.geometry.location.lng();
                });

                // Handle manual typing in edit address input
                editAddressInput.addEventListener('blur', function() {
                    const address = editAddressInput.value;
                    if (address) {
                        editGeocoder.geocode({ address: address }, (results, status) => {
                            if (status === "OK" && results[0]) {
                                const location = results[0].geometry.location;
                                editMaps[id].setCenter(location);
                                editMarkers[id].setPosition(location);
                                document.getElementById('edit_latitude' + id).value = location.lat();
                                document.getElementById('edit_longitude' + id).value = location.lng();
                            }
                        });
                    }
                });
            });
        }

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
            try {
                openMainTab('lokasi-tab');
                
                // Handle edit button clicks to show edit form
                document.querySelectorAll('.edit-location-btn').forEach(button => {
                    button.addEventListener('click', function() {
                        const id = this.dataset.id;
                        const collapseElement = document.getElementById('editLocationCollapse' + id);
                        collapseElement.classList.toggle('show');
                    });
                });
            } catch (error) {
                console.error('Error initializing:', error);
            }
        });
    </script>
@endpush