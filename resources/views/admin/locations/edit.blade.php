<x-app-layout>
    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <a href="{{ route('admin.locations.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium transition-colors">&larr; Kembali ke Daftar Lokasi</a>
                    <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight mt-2">
                        {{ __('Edit Lokasi Sekolah') }}
                    </h2>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <form action="{{ route('admin.locations.update', $location) }}" method="POST" class="p-8">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-6">
                        <!-- Name Field -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Lokasi/Gedung</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $location->name) }}" required
                                class="mt-2 text-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-xl">
                            @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <!-- Map Section -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tandai Lokasi di Peta</label>
                            <p class="text-xs text-gray-500 mb-2">Geser pin merah muda ke lokasi yang benar untuk mengatur Latitude dan Longitude secara otomatis.</p>
                            
                            <!-- Leaflet Map Container -->
                            <div id="map" class="w-full h-80 rounded-xl border-2 border-dashed border-gray-300 mb-4 relative z-10"></div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Latitude Field -->
                                <div>
                                    <label for="latitude" class="block text-sm font-medium text-gray-700">Latitude</label>
                                    <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $location->latitude) }}" required
                                        class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-xl">
                                    @error('latitude') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <!-- Longitude Field -->
                                <div>
                                    <label for="longitude" class="block text-sm font-medium text-gray-700">Longitude</label>
                                    <input type="text" name="longitude" id="longitude" value="{{ old('longitude', $location->longitude) }}" required
                                        class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-xl">
                                    @error('longitude') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Radius Field -->
                        <div>
                            <label for="radius" class="block text-sm font-medium text-gray-700">Radius Absensi (Dalam Meter)</label>
                            <div class="mt-2 flex rounded-md shadow-sm">
                                <input type="number" name="radius" id="radius" value="{{ old('radius', $location->radius) }}" required min="10"
                                    class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-none rounded-l-xl sm:text-sm border-gray-300">
                                <span class="inline-flex items-center px-4 rounded-r-xl border border-l-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm font-medium">
                                    Meter
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Jarak toleransi maksimal siswa dari titik di atas agar bisa absen (Saran: 50 - 100 meter).</p>
                            @error('radius') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                    </div>

                    <div class="pt-8 flex justify-end">
                        <x-primary-button class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-base rounded-xl">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            {{ __('Simpan Perubahan') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <style>
        .leaflet-container {
            z-index: 10 !important;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var latInput = document.getElementById('latitude');
            var lngInput = document.getElementById('longitude');
            var radiusInput = document.getElementById('radius');
            
            var initLat = parseFloat(latInput.value) || -6.9204097;
            var initLng = parseFloat(lngInput.value) || 107.604126;
            var initRadius = parseFloat(radiusInput.value) || 50;

            var map = L.map('map').setView([initLat, initLng], 18);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 22,
                attribution: '© OpenStreetMap'
            }).addTo(map);

            var marker = L.marker([initLat, initLng], {
                draggable: true
            }).addTo(map);

            var circle = L.circle([initLat, initLng], {
                color: '#4338CA',
                fillColor: '#4338CA',
                fillOpacity: 0.2,
                radius: initRadius
            }).addTo(map);

            marker.on('dragend', function(e) {
                var position = marker.getLatLng();
                latInput.value = position.lat.toFixed(8);
                lngInput.value = position.lng.toFixed(8);
                circle.setLatLng(position);
                map.panTo(position);
            });

            // Allow clicking on map to move marker
            map.on('click', function(e) {
                var position = e.latlng;
                marker.setLatLng(position);
                latInput.value = position.lat.toFixed(8);
                lngInput.value = position.lng.toFixed(8);
                circle.setLatLng(position);
            });

            // Allow manual coordinate entry
            function updateMapPointers() {
                var lat = parseFloat(latInput.value);
                var lng = parseFloat(lngInput.value);
                if(!isNaN(lat) && !isNaN(lng)) {
                    var pos = [lat, lng];
                    marker.setLatLng(pos);
                    circle.setLatLng(pos);
                    map.panTo(pos);
                }
            }

            latInput.addEventListener('input', updateMapPointers);
            lngInput.addEventListener('input', updateMapPointers);

            radiusInput.addEventListener('input', function(e) {
                var val = parseFloat(e.target.value);
                if(val > 0) {
                    circle.setRadius(val);
                }
            });
            
            // Re-adjust map sizing if it's rendered slightly weird on CSS grid loads
            setTimeout(function(){ map.invalidateSize(); }, 500);
        });
    </script>
</x-app-layout>
