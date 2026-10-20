<x-app-layout>
    <div x-data="{
        resubmitModal: false,
        resubmitUrl: '',
        propertyTitle: '',
        currentReason: '',
        manageModalOpen: false,
        activeManageProperty: null
    }" class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-[1250px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Landlord Header Banner -->
            <div
                class="bg-[#1e1b4b] rounded-2xl shadow-sm p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <span
                        class="text-[10px] font-bold tracking-widest uppercase bg-purple-900/90 text-purple-200 px-2.5 py-0.5 rounded border border-purple-700/50">
                        Landlord Management Portal
                    </span>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight mt-2">
                        My Listed Rental Properties
                    </h1>
                    <p class="text-xs text-indigo-200 mt-1">
                        Register, track ownership verification status, and manage accommodation listings for UiTM Jasin
                        students.
                    </p>
                </div>
            </div>

            <!-- Flash Notification -->
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl shadow-sm">
                    <p class="text-xs font-semibold text-emerald-800">{{ session('success') }}</p>
                </div>
            @endif

            <!-- Layout: Form Submission (Left) & Existing Properties List (Right) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- Register New House Form (4 Cols) -->
                <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                    <h2
                        class="text-sm font-extrabold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-3 mb-4">
                        Register New Rental House
                    </h2>

                    <form action="{{ route('landlord.properties.store') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Property Title
                                *</label>
                            <input type="text" name="title" required placeholder="e.g. Rumah Sewa Taman Maju"
                                class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Full Address *</label>
                            <textarea name="address" rows="2" required placeholder="Full physical house address..."
                                class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600"></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Rent (RM/Mo)
                                    *</label>
                                <input type="number" name="monthly_rent" required placeholder="e.g. 1200"
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Distance (KM)
                                    *</label>
                                <input type="number" step="0.1" name="distance_km" required readonly
                                    placeholder="Auto-calculated"
                                    class="w-full text-xs rounded-xl border-slate-300 bg-slate-100 text-slate-600 font-bold focus:ring-purple-600 focus:border-purple-600 cursor-not-allowed">
                            </div>
                        </div>

                        <!-- Interactive Mapbox Location Picker (Ultra High Accuracy, Geocoding & Road Routing) -->
                        <div class="space-y-2 pt-1">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-bold text-slate-700 uppercase">Pin Property Location
                                    *</label>
                                <span
                                    class="text-[10px] text-purple-700 font-bold bg-purple-50 px-2 py-0.5 rounded border border-purple-200 flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-purple-600 animate-pulse"></span>
                                    Mapbox Vector Road Routing
                                </span>
                            </div>

                            <!-- Map Dimming Backdrop (Active when expanded) -->
                            <div id="mapBackdrop"
                                class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 hidden transition-opacity">
                            </div>

                            <!-- Map Main Wrapper Card -->
                            <div id="mapWrapper" class="relative transition-all duration-300">

                                <!-- Top Map Action Bar (Search, GPS & Expand Button) -->
                                <div class="flex items-center gap-2 mb-2">
                                    <!-- Mapbox High-Precision Search Bar -->
                                    <div class="relative flex-1">
                                        <input type="text" id="mapSearchInput"
                                            placeholder="Search Taman, Street, or Landmark (e.g. Taman Maju, Merlimau)..."
                                            onkeydown="if(event.key === 'Enter'){ event.preventDefault(); searchLocationArea(); }"
                                            class="w-full text-xs rounded-xl border-slate-300 pl-8 pr-3 py-2 focus:ring-purple-600 focus:border-purple-600 shadow-sm">
                                        <svg class="w-3.5 h-3.5 absolute left-2.5 top-2.5 text-slate-400 pointer-events-none"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>

                                    <!-- Search Submit Button -->
                                    <button type="button" id="searchAreaBtn" onclick="searchLocationArea()"
                                        class="px-3.5 py-2 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow-sm transition">
                                        Search
                                    </button>

                                    <!-- GPS Auto-Detect Button (Current Location) -->
                                    <button type="button" id="locateGpsBtn" onclick="autoDetectCurrentLocation()"
                                        title="Detect Current Location"
                                        class="p-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 rounded-xl shadow-sm transition flex items-center justify-center">
                                        <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="3" stroke-width="2" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 2v3m0 14v3M2 12h3m14 0h3" />
                                        </svg>
                                    </button>

                                    <!-- Expand / Fullscreen Toggle Button -->
                                    <button type="button" onclick="toggleMapExpansion()" title="Expand or Minimize Map"
                                        class="px-2.5 py-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl shadow-sm transition flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-purple-700" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                        </svg>
                                        <span id="expandBtnText">Expand</span>
                                    </button>
                                </div>

                                <!-- Mapbox GL JS v3 CDN Assets -->
                                <link href="https://api.mapbox.com/mapbox-gl-js/v3.2.0/mapbox-gl.css" rel="stylesheet">
                                <script src="https://api.mapbox.com/mapbox-gl-js/v3.2.0/mapbox-gl.js"></script>

                                <!-- Mapbox Canvas Container -->
                                <div id="landlordMap"
                                    class="w-full h-56 rounded-xl border border-slate-300 overflow-hidden shadow-inner relative"
                                    style="z-index: 1;"></div>

                                <div class="flex items-center justify-between text-[10px] text-slate-400 mt-1">
                                    <span>Click or drag marker to pin the exact accommodation.</span>
                                    <span id="gpsStatusText" class="text-purple-700 font-semibold"></span>
                                </div>

                                <!-- Fullscreen Close Button (Only visible in expanded mode) -->
                                <div id="confirmMapBtnWrap" class="pt-3 hidden">
                                    <button type="button" onclick="toggleMapExpansion()"
                                        class="w-full py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow transition tracking-wider uppercase">
                                        Confirm Pinned Location & Return
                                    </button>
                                </div>
                            </div>

                            <!-- Hidden Coordinate Inputs for Backend Storage -->
                            <input type="hidden" name="latitude" id="inputLat" value="2.2280">
                            <input type="hidden" name="longitude" id="inputLng" value="102.4480">
                        </div>

                        <script>
                            // 1. MASUKKAN TOKEN MAPBOX ANDA DI SINI
                            mapboxgl.accessToken =
                                'pk.eyJ1IjoibXVoZGlrbWFsIiwiYSI6ImNtdW9idTN1MzAzdnMyd3B4d3VhZjZzczMifQ.qG5BeuZwT4beXheSC5Xy3g';

                            let map, houseMarker, uitmMarker, isMapExpanded = false;

                            // Perhatian: Mapbox menggunakan format [Longitude, Latitude]
                            const uitmJasin = {
                                lng: 102.4527,
                                lat: 2.2224
                            };
                            const initialLoc = [102.4480, 2.2280]; // [lng, lat]

                            document.addEventListener('DOMContentLoaded', function() {
                                // Initialize Mapbox 3D Vector Map (Light Aesthetic 3D)
                                map = new mapboxgl.Map({
                                    container: 'landlordMap',
                                    style: 'mapbox://styles/mapbox/light-v11', // Tema terang bersih & elegan
                                    center: initialLoc,
                                    zoom: 15.5,
                                    pitch: 55, // Sudut miring 3D tetap aktif
                                    bearing: -17.6, // Sudut rotasi kompas
                                    antialias: true
                                });

                                // Tambah Kawalan Navigasi (+ / - Zoom & Compass)
                                map.addControl(new mapboxgl.NavigationControl({
                                    showCompass: true
                                }), 'top-left');

                                // Marker UiTM Jasin (Custom Campus Badge)
                                const uitmBadge = document.createElement('div');
                                uitmBadge.className = 'custom-uitm-marker';
                                uitmBadge.innerHTML =
                                    '<div style="background-color: #3b0764; color: white; padding: 3px 7px; border-radius: 6px; font-size: 10px; font-weight: 800; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.35); white-space: nowrap;">UiTM Jasin</div>';

                                uitmMarker = new mapboxgl.Marker({
                                        element: uitmBadge
                                    })
                                    .setLngLat([uitmJasin.lng, uitmJasin.lat])
                                    .setPopup(new mapboxgl.Popup({
                                        offset: 15
                                    }).setHTML('<b>UiTM Cawangan Melaka Kampus Jasin</b>'))
                                    .addTo(map);

                                // Draggable House Pin Marker
                                houseMarker = new mapboxgl.Marker({
                                        draggable: true,
                                        color: '#9333ea' // Purple Theme
                                    })
                                    .setLngLat(initialLoc)
                                    .addTo(map);

                                // Event: Drag Marker
                                houseMarker.on('dragend', function() {
                                    const lngLat = houseMarker.getLngLat();
                                    updateMapPosition(lngLat.lat, lngLat.lng);
                                });

                                // Event: Click on Map
                                map.on('click', function(e) {
                                    houseMarker.setLngLat(e.lngLat);
                                    updateMapPosition(e.lngLat.lat, e.lngLat.lng);
                                });

                                // Once map style loads, add 3D buildings & compute initial route
                                map.on('load', function() {
                                    // 1. Sisipkan Lapisan Gedung & Rumah 3D Timbul (3D Extrusion Layer)
                                    const layers = map.getStyle().layers;
                                    const labelLayerId = layers.find(
                                        (layer) => layer.type === 'symbol' && layer.layout['text-field']
                                    )?.id;

                                    map.addLayer({
                                            'id': 'add-3d-buildings',
                                            'source': 'composite',
                                            'source-layer': 'building',
                                            'filter': ['==', 'extrude', 'true'],
                                            'type': 'fill-extrusion',
                                            'minzoom': 14,
                                            'paint': {
                                                'fill-extrusion-color': '#d1d5db',
                                                'fill-extrusion-height': [
                                                    'interpolate',
                                                    ['linear'],
                                                    ['zoom'],
                                                    14, 0,
                                                    15.05, ['get', 'height']
                                                ],
                                                'fill-extrusion-base': [
                                                    'interpolate',
                                                    ['linear'],
                                                    ['zoom'],
                                                    14, 0,
                                                    15.05, ['get', 'min_height']
                                                ],
                                                'fill-extrusion-opacity': 0.85
                                            }
                                        },
                                        labelLayerId
                                    );

                                    // 2. Hitung rute jalan awal
                                    updateMapPosition(initialLoc[1], initialLoc[0]);
                                });
                            });

                            // PENGIRAAN JARAK IKUT JALAN RAYA SEBENAR (Mapbox Driving Directions API)
                            async function updateMapPosition(lat, lng) {
                                document.getElementById('inputLat').value = lat.toFixed(7);
                                document.getElementById('inputLng').value = lng.toFixed(7);

                                const distanceInput = document.querySelector('input[name="distance_km"]');
                                const gpsStatus = document.getElementById('gpsStatusText');

                                if (distanceInput) {
                                    distanceInput.value = '';
                                    distanceInput.placeholder = 'Calculating road route...';
                                }

                                try {
                                    // Panggil Mapbox Directions API untuk laluan pemanduan sebenar
                                    const dirUrl =
                                        `https://api.mapbox.com/directions/v5/mapbox/driving/${lng},${lat};${uitmJasin.lng},${uitmJasin.lat}?geometries=geojson&overview=full&access_token=${mapboxgl.accessToken}`;
                                    const res = await fetch(dirUrl);
                                    const data = await res.json();

                                    if (data.routes && data.routes.length > 0) {
                                        const roadMeters = data.routes[0].distance;
                                        const roadDistanceKm = (roadMeters / 1000).toFixed(1);

                                        if (distanceInput) {
                                            distanceInput.value = roadDistanceKm;
                                        }

                                        const routeGeoJson = {
                                            type: 'Feature',
                                            properties: {},
                                            geometry: data.routes[0].geometry
                                        };

                                        // Lukis atau kemas kini garisan jalan raya di atas peta
                                        if (map.getSource('route')) {
                                            map.getSource('route').setData(routeGeoJson);
                                        } else {
                                            map.addSource('route', {
                                                type: 'geojson',
                                                data: routeGeoJson
                                            });

                                            map.addLayer({
                                                id: 'route',
                                                type: 'line',
                                                source: 'route',
                                                layout: {
                                                    'line-join': 'round',
                                                    'line-cap': 'round'
                                                },
                                                paint: {
                                                    'line-color': '#7e22ce',
                                                    'line-width': 5,
                                                    'line-opacity': 0.85
                                                }
                                            });
                                        }

                                        if (gpsStatus) {
                                            gpsStatus.innerText = `Route: ${roadDistanceKm} KM via actual road`;
                                            setTimeout(() => {
                                                if (gpsStatus) gpsStatus.innerText = "";
                                            }, 4000);
                                        }
                                    }
                                } catch (error) {
                                    console.error("Mapbox Directions Error:", error);
                                }
                            }

                            // Feature 1: High-Accuracy Hybrid Search (Photon OSM Local Bias + Nominatim + Mapbox Fallback)
                            async function searchLocationArea() {
                                const input = document.getElementById('mapSearchInput');
                                const query = input.value.trim();
                                if (!query) return;

                                const searchBtn = document.getElementById('searchAreaBtn');
                                const statusText = document.getElementById('gpsStatusText');

                                searchBtn.disabled = true;
                                searchBtn.innerText = '...';
                                if (statusText) statusText.innerText = "Mencari lokasi perumahan...";

                                try {
                                    let foundLat = null;
                                    let foundLng = null;
                                    let placeName = '';

                                    // ENJIN 1: Photon OSM (Diberi Proximity Bias ketat ke koordinat UiTM Kampus Jasin)
                                    // Sangat mengenali nama-nama "Taman", jalan, dan kampung di kawasan Melaka
                                    const photonUrl =
                                        `https://photon.komoot.io/api/?q=${encodeURIComponent(query)}&limit=5&lat=${uitmJasin.lat}&lon=${uitmJasin.lng}`;
                                    const photonRes = await fetch(photonUrl);
                                    const photonData = await photonRes.json();

                                    if (photonData.features && photonData.features.length > 0) {
                                        // Cari hasil yang berada di Malaysia (MY)
                                        const myResults = photonData.features.filter(f => f.properties.countrycode === 'MY');
                                        const best = myResults.length > 0 ? myResults[0] : photonData.features[0];

                                        foundLng = best.geometry.coordinates[0];
                                        foundLat = best.geometry.coordinates[1];
                                        placeName = best.properties.name || query;
                                    }

                                    // ENJIN 2: Nominatim OSM (Sebagai cadangan jika Enjin 1 tidak menemukan hasil)
                                    if (!foundLat) {
                                        const lower = query.toLowerCase();
                                        const nomQuery = (!lower.includes('melaka') && !lower.includes('jasin')) ?
                                            `${query}, Melaka, Malaysia` :
                                            `${query}, Malaysia`;

                                        const nomUrl =
                                            `https://nominatim.openstreetmap.org/search?format=json&countrycodes=my&limit=1&q=${encodeURIComponent(nomQuery)}`;
                                        const nomRes = await fetch(nomUrl);
                                        const nomData = await nomRes.json();

                                        if (nomData && nomData.length > 0) {
                                            foundLat = parseFloat(nomData[0].lat);
                                            foundLng = parseFloat(nomData[0].lon);
                                            placeName = nomData[0].display_name.split(',')[0];
                                        }
                                    }

                                    // ENJIN 3: Mapbox Geocoding bawaan (Sebagai sandaran terakhir)
                                    if (!foundLat) {
                                        const mapboxUrl =
                                            `https://api.mapbox.com/geocoding/v5/mapbox.places/${encodeURIComponent(query)}.json?country=my&proximity=${uitmJasin.lng},${uitmJasin.lat}&limit=1&access_token=${mapboxgl.accessToken}`;
                                        const mbRes = await fetch(mapboxUrl);
                                        const mbData = await mbRes.json();

                                        if (mbData.features && mbData.features.length > 0) {
                                            [foundLng, foundLat] = mbData.features[0].center;
                                            placeName = mbData.features[0].text;
                                        }
                                    }

                                    // Jika koordinat berhasil ditemukan
                                    if (foundLat && foundLng) {
                                        // Mapbox melakukan animasi kamera 3D secara mulus ke lokasi
                                        map.flyTo({
                                            center: [foundLng, foundLat],
                                            zoom: 16.5,
                                            pitch: 55,
                                            bearing: -17.6,
                                            speed: 1.5,
                                            curve: 1
                                        });

                                        houseMarker.setLngLat([foundLng, foundLat]);
                                        updateMapPosition(foundLat, foundLng);

                                        if (statusText) {
                                            statusText.innerText = `Lokasi: ${placeName}`;
                                            setTimeout(() => {
                                                if (statusText) statusText.innerText = "";
                                            }, 4000);
                                        }
                                    } else {
                                        alert(
                                            `Lokasi "${query}" tidak dijumpai. Sila cuba masukkan nama taman bersama daerah (contoh: "${query}, Jasin").`
                                        );
                                    }

                                } catch (err) {
                                    console.error("Geocoding Error:", err);
                                    alert("Khidmat carian sedang sibuk. Sila cuba sebentar lagi.");
                                } finally {
                                    searchBtn.disabled = false;
                                    searchBtn.innerText = 'Search';
                                    if (statusText && statusText.innerText.includes("Mencari")) {
                                        statusText.innerText = "";
                                    }
                                }
                            }

                            // Feature 2: Browser Geolocation Auto-Detection (Show Current Location)
                            function autoDetectCurrentLocation() {
                                if (!navigator.geolocation) {
                                    alert("Geolocation is not supported by your browser.");
                                    return;
                                }

                                const gpsBtn = document.getElementById('locateGpsBtn');
                                const statusText = document.getElementById('gpsStatusText');

                                gpsBtn.classList.add('animate-pulse');
                                if (statusText) statusText.innerText = "Detecting current coordinates...";

                                navigator.geolocation.getCurrentPosition(
                                    (pos) => {
                                        gpsBtn.classList.remove('animate-pulse');
                                        if (statusText) {
                                            statusText.innerText = "Location detected!";
                                            setTimeout(() => {
                                                statusText.innerText = "";
                                            }, 3000);
                                        }

                                        const lat = pos.coords.latitude;
                                        const lng = pos.coords.longitude;

                                        map.flyTo({
                                            center: [lng, lat],
                                            zoom: 16,
                                            speed: 1.4
                                        });

                                        houseMarker.setLngLat([lng, lat]);
                                        updateMapPosition(lat, lng);
                                    },
                                    (err) => {
                                        gpsBtn.classList.remove('animate-pulse');
                                        if (statusText) statusText.innerText = "";
                                        alert("Unable to retrieve location: " + err.message + ". Please allow location permission.");
                                    }, {
                                        enableHighAccuracy: true,
                                        timeout: 10000
                                    }
                                );
                            }
                            // Feature 3: Expand / Fullscreen Toggle (Smooth Vector Canvas Resize)
                            function toggleMapExpansion() {
                                const wrapper = document.getElementById('mapWrapper');
                                const backdrop = document.getElementById('mapBackdrop');
                                const mapContainer = document.getElementById('landlordMap');
                                const expandBtnText = document.getElementById('expandBtnText');
                                const confirmBtnWrap = document.getElementById('confirmMapBtnWrap');

                                isMapExpanded = !isMapExpanded;

                                if (isMapExpanded) {
                                    wrapper.classList.remove('relative');
                                    wrapper.classList.add('fixed', 'inset-4', 'sm:inset-10', 'z-50', 'bg-white', 'p-5', 'rounded-2xl',
                                        'shadow-2xl', 'flex', 'flex-col', 'border', 'border-slate-300');
                                    backdrop.classList.remove('hidden');
                                    mapContainer.classList.remove('h-56');
                                    mapContainer.classList.add('flex-1', 'min-h-[400px]');
                                    expandBtnText.innerText = 'Minimize';
                                    confirmBtnWrap.classList.remove('hidden');
                                    document.body.classList.add('overflow-hidden');
                                } else {
                                    wrapper.classList.add('relative');
                                    wrapper.classList.remove('fixed', 'inset-4', 'sm:inset-10', 'z-50', 'bg-white', 'p-5', 'rounded-2xl',
                                        'shadow-2xl', 'flex', 'flex-col', 'border', 'border-slate-300');
                                    backdrop.classList.add('hidden');
                                    mapContainer.classList.add('h-56');
                                    mapContainer.classList.remove('flex-1', 'min-h-[400px]');
                                    expandBtnText.innerText = 'Expand';
                                    confirmBtnWrap.classList.add('hidden');
                                    document.body.classList.remove('overflow-hidden');
                                }

                                setTimeout(() => {
                                    map.resize(); // Mengemaskini saiz kanvas Mapbox dengan lancar
                                }, 300);
                            }
                        </script>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Bedrooms *</label>
                                <input type="number" name="room_count" required placeholder="e.g. 4"
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Furnishing
                                    *</label>
                                <select name="furnishing" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                                    <option value="Fully Furnished">Fully Furnished</option>
                                    <option value="Partially Furnished">Partially Furnished</option>
                                    <option value="Unfurnished">Unfurnished</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Proof of Ownership
                                (Utility Bill) *</label>
                            <input type="file" name="verification_document" required accept=".pdf,.jpg,.jpeg,.png"
                                class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                            <span class="text-[10px] text-slate-400 mt-1 block">TNB/Water bill matching physical house
                                address</span>
                        </div>

                        <!-- Property Condition Media Upload (Photo & Video Walkthrough) -->
                        <div class="space-y-3 pt-2 border-t border-slate-100">

                            <!-- 1. Multiple House Photos Upload with Organizer Modal & Cover Selector -->
                            <div x-data="photoManager()" class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <label class="block text-xs font-bold text-slate-700 uppercase">
                                        Property Photos (1 - 10 Images) *
                                    </label>
                                    <span
                                        class="text-[10px] text-purple-700 font-bold bg-purple-50 px-2 py-0.5 rounded border border-purple-200">
                                        Max 10 Photos
                                    </span>
                                </div>

                                <!-- Hidden Real Input for Form Submission -->
                                <input type="file" name="property_images[]" id="actualFileInput" multiple
                                    accept="image/*" class="hidden" required>

                                <!-- Action Buttons Trigger -->
                                <div class="flex items-center gap-2">
                                    <label for="tempFileInput"
                                        class="cursor-pointer inline-flex items-center gap-2 px-3 py-2 bg-purple-50 hover:bg-purple-100 text-[#3b0764] text-xs font-bold rounded-xl border border-purple-200 transition">
                                        <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span>Choose Property Photos...</span>
                                    </label>
                                    <input type="file" id="tempFileInput" multiple accept="image/*"
                                        @change="handleFileSelect($event)" class="hidden">

                                    <template x-if="photos.length > 0">
                                        <button type="button" @click="modalOpen = true"
                                            class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl border border-slate-300 transition">
                                            <svg class="w-3.5 h-3.5 text-slate-600" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            <span>Reorder & Edit (<span x-text="photos.length"></span>)</span>
                                        </button>
                                    </template>
                                </div>

                                <!-- Form Preview Strip -->
                                <template x-if="photos.length > 0">
                                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                                        <div class="flex items-center justify-between text-[11px] text-slate-500">
                                            <span class="font-bold text-slate-700"><span
                                                    x-text="photos.length"></span> Photos Selected</span>
                                            <span class="text-purple-700 font-semibold cursor-pointer hover:underline"
                                                @click="modalOpen = true">Click to arrange sequence</span>
                                        </div>
                                        <div class="grid grid-cols-4 sm:grid-cols-5 gap-2">
                                            <template x-for="(item, index) in photos" :key="index">
                                                <div
                                                    class="relative aspect-square rounded-lg overflow-hidden border border-slate-300 bg-white">
                                                    <img :src="item.url" class="w-full h-full object-cover">
                                                    <span x-show="index === 0"
                                                        class="absolute top-1 left-1 bg-amber-500 text-white text-[9px] font-black px-1.5 py-0.5 rounded shadow">COVER</span>
                                                    <span x-show="index > 0"
                                                        class="absolute top-1 left-1 bg-slate-900/80 text-white text-[9px] font-bold px-1 rounded"
                                                        x-text="'#' + (index + 1)"></span>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                <!-- MODAL POPUP: ORGANIZE PHOTOS & SELECT COVER -->
                                <div x-show="modalOpen" x-cloak
                                    class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                                    <div @click.away="modalOpen = false"
                                        class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">

                                        <!-- Modal Header -->
                                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                            <div>
                                                <h3 class="text-sm font-black text-slate-800">Arrange Order & Select
                                                    Cover Photo</h3>
                                                <p class="text-[11px] text-slate-400 mt-0.5">Photo at position #1 will
                                                    automatically be used as the listing Cover.</p>
                                            </div>
                                            <button type="button" @click="modalOpen = false"
                                                class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
                                        </div>

                                        <!-- Photos Cards Grid -->
                                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                            <template x-for="(item, index) in photos" :key="index">
                                                <div class="p-2 rounded-xl border transition flex flex-col justify-between space-y-2"
                                                    :class="index === 0 ?
                                                        'border-amber-400 bg-amber-50/40 ring-1 ring-amber-400' :
                                                        'border-slate-200 bg-slate-50'">

                                                    <div
                                                        class="relative h-28 rounded-lg overflow-hidden bg-slate-200 border border-slate-200">
                                                        <img :src="item.url" class="w-full h-full object-cover">
                                                        <span x-show="index === 0"
                                                            class="absolute top-1.5 left-1.5 bg-amber-500 text-white text-[10px] font-black px-2 py-0.5 rounded shadow">★
                                                            COVER</span>
                                                        <span x-show="index > 0"
                                                            class="absolute top-1.5 left-1.5 bg-slate-900/80 text-white text-[10px] font-bold px-2 py-0.5 rounded"
                                                            x-text="'#' + (index + 1)"></span>
                                                    </div>

                                                    <!-- Action Buttons: Set as Cover, Move Left/Right, Delete -->
                                                    <div class="space-y-1.5 pt-1">
                                                        <button type="button" x-show="index !== 0"
                                                            @click="makeCover(index)"
                                                            class="w-full py-1 text-[10px] font-bold bg-amber-100 hover:bg-amber-200 text-amber-800 rounded-lg transition">
                                                            Set as Cover
                                                        </button>
                                                        <div class="flex items-center gap-1">
                                                            <button type="button" :disabled="index === 0"
                                                                @click="moveLeft(index)"
                                                                class="flex-1 py-1 text-[10px] font-bold bg-white border border-slate-200 hover:bg-slate-100 disabled:opacity-30 rounded-lg transition">
                                                                &larr; Left
                                                            </button>
                                                            <button type="button"
                                                                :disabled="index === photos.length - 1"
                                                                @click="moveRight(index)"
                                                                class="flex-1 py-1 text-[10px] font-bold bg-white border border-slate-200 hover:bg-slate-100 disabled:opacity-30 rounded-lg transition">
                                                                Right &rarr;
                                                            </button>
                                                            <button type="button" @click="removePhoto(index)"
                                                                class="p-1 text-[10px] text-rose-600 bg-white border border-rose-200 hover:bg-rose-50 rounded-lg transition">
                                                                <svg class="w-3.5 h-3.5" fill="none"
                                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round"
                                                                        stroke-linejoin="round" stroke-width="2"
                                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </div>

                                                </div>
                                            </template>
                                        </div>

                                        <!-- Modal Footer with Done Button -->
                                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                                            <label for="tempFileInput"
                                                class="cursor-pointer text-xs text-purple-700 font-bold hover:underline">
                                                + Add More Photos
                                            </label>
                                            <button type="button" @click="finishArranging()"
                                                class="px-5 py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow transition">
                                                Done / Confirm Arrangement
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Photo Sequence Manager Script -->
                            <script>
                                function photoManager() {
                                    return {
                                        photos: [],
                                        modalOpen: false,

                                        handleFileSelect(event) {
                                            const newFiles = Array.from(event.target.files);
                                            if (!newFiles.length) return;

                                            newFiles.forEach(file => {
                                                if (this.photos.length < 10) {
                                                    this.photos.push({
                                                        file: file,
                                                        url: URL.createObjectURL(file)
                                                    });
                                                }
                                            });

                                            event.target.value = '';
                                            this.syncActualFileInput();
                                            this.modalOpen = true;
                                        },

                                        makeCover(index) {
                                            const item = this.photos.splice(index, 1)[0];
                                            this.photos.unshift(item);
                                            this.syncActualFileInput();
                                        },

                                        moveLeft(index) {
                                            if (index > 0) {
                                                const temp = this.photos[index];
                                                this.photos[index] = this.photos[index - 1];
                                                this.photos[index - 1] = temp;
                                                this.syncActualFileInput();
                                            }
                                        },

                                        moveRight(index) {
                                            if (index < this.photos.length - 1) {
                                                const temp = this.photos[index];
                                                this.photos[index] = this.photos[index + 1];
                                                this.photos[index + 1] = temp;
                                                this.syncActualFileInput();
                                            }
                                        },

                                        removePhoto(index) {
                                            this.photos.splice(index, 1);
                                            this.syncActualFileInput();
                                        },

                                        finishArranging() {
                                            this.syncActualFileInput();
                                            this.modalOpen = false;
                                        },

                                        syncActualFileInput() {
                                            const dt = new DataTransfer();
                                            this.photos.forEach(item => {
                                                dt.items.add(item.file);
                                            });
                                            const input = document.getElementById('actualFileInput');
                                            if (input) {
                                                input.files = dt.files;
                                            }
                                        }
                                    };
                                }
                            </script>
                            <!-- 2. House Video Walkthrough Upload -->
                            <div x-data="{ videoName: null }">
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-xs font-bold text-slate-700 uppercase">
                                        Video Walkthrough / Tour
                                    </label>
                                    <span
                                        class="text-[10px] text-purple-700 font-bold bg-purple-50 px-2 py-0.5 rounded border border-purple-200">
                                        Recommended
                                    </span>
                                </div>
                                <input type="file" name="property_video"
                                    accept="video/mp4,video/webm,video/quicktime"
                                    @change="videoName = $event.target.files[0] ? $event.target.files[0].name : null"
                                    class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-purple-50 file:text-[#3b0764] hover:file:bg-purple-100 border border-slate-300 rounded-xl">
                                <p class="text-[10px] text-slate-400 mt-1">Short walk-in video of rooms & facilities.
                                    MP4, WEBM (Max: 25MB)</p>

                                <!-- Video Selected Indicator -->
                                <template x-if="videoName">
                                    <div
                                        class="mt-2 p-2 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-2 text-xs text-emerald-800">
                                        <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                        <span class="truncate font-semibold" x-text="'Selected: ' + videoName"></span>
                                    </div>
                                </template>
                            </div>

                        </div>

                        <button type="submit"
                            class="w-full py-3 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow transition">
                            Submit Listing to UPNR Queue
                        </button>
                    </form>
                </div>

                <!-- My Existing Listings (8 Cols) -->
                <div class="lg:col-span-8 space-y-4">
                    <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wide">
                        Listing Status & History ({{ $properties->count() }} Properties)
                    </h2>

                    @forelse($properties as $property)
                        <div
                            class="bg-white rounded-2xl border {{ $property->status === 'rejected' ? 'border-rose-300' : 'border-slate-200' }} shadow-sm p-5 space-y-3 transition">
                            <div
                                class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-3">
                                <div>
                                    <h3 class="text-base font-extrabold text-slate-800">{{ $property->title }}</h3>
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $property->address }}</p>
                                </div>

                                <div>
                                    @if ($property->status === 'verified')
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                            Verified & Live
                                        </span>
                                    @elseif($property->status === 'pending')
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                            Pending Verification
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                                            Rejected by UPNR
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                                <div>
                                    <span class="text-[10px] text-slate-400 uppercase font-semibold block">Monthly
                                        Rent</span>
                                    <p class="font-black text-[#3b0764] text-sm mt-0.5">RM
                                        {{ number_format($property->monthly_rent, 0) }}</p>
                                </div>
                                <div>
                                    <span class="text-[10px] text-slate-400 uppercase font-semibold block">Rooms &
                                        Furnishing</span>
                                    <p class="font-bold text-slate-700 mt-0.5">{{ $property->room_count }} Rooms &bull;
                                        {{ $property->furnishing }}</p>
                                </div>
                                <div>
                                    <span
                                        class="text-[10px] text-slate-400 uppercase font-semibold block">Distance</span>
                                    <p class="font-bold text-slate-700 mt-0.5">{{ $property->distance_km }} KM to
                                        Campus
                                    </p>
                                </div>
                                <div>
                                    <span class="text-[10px] text-slate-400 uppercase font-semibold block">Ownership
                                        Document</span>
                                    @if ($property->verification_document)
                                        <a href="{{ asset('storage/' . $property->verification_document) }}"
                                            target="_blank"
                                            class="text-indigo-600 hover:underline font-bold text-xs mt-0.5 block">
                                            View Submitted Bill
                                        </a>
                                    @else
                                        <span class="text-slate-400">None</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Photo, Video, & Room Management Action Buttons -->
                            <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100">
                                @php
                                    $gallery = !empty($property->property_images)
                                        ? array_map(
                                            fn($img) => asset('storage/' . $img),
                                            (array) $property->property_images,
                                        )
                                        : ($property->property_image
                                            ? [asset('storage/' . $property->property_image)]
                                            : []);
                                @endphp

                                @if (count($gallery) > 0)
                                    <button type="button"
                                        @click="$dispatch('open-photo-modal', { title: '{{ addslashes($property->title) }}', images: {{ json_encode($gallery) }} })"
                                        class="inline-flex items-center gap-1.5 text-[11px] font-bold text-purple-700 bg-purple-50 hover:bg-purple-100 px-3 py-1.5 rounded-lg border border-purple-200 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        View Photo {{ count($gallery) > 1 ? '(' . count($gallery) . ')' : '' }}
                                    </button>
                                @endif

                                @if ($property->property_video)
                                    <a href="{{ asset('storage/' . $property->property_video) }}" target="_blank"
                                        class="inline-flex items-center gap-1.5 text-[11px] font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-lg border border-emerald-200 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Watch Video Tour
                                    </a>
                                @endif

                                <!-- Manage Rooms & Tenants Button -->
                                <button type="button"
                                    @click="$dispatch('open-manage-modal', { id: {{ $property->id }} })"
                                    class="inline-flex items-center gap-1.5 text-[11px] font-bold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg border border-indigo-200 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    Manage Rooms & Tenants ({{ $property->allTenants->count() }} Tenants)
                                </button>
                            </div>

                            <!-- Rejection Notice & Resubmit Action Box -->
                            @if ($property->status === 'rejected')
                                <div
                                    class="mt-3 p-4 bg-rose-50 border border-rose-200 rounded-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                    <div class="space-y-1">
                                        <span
                                            class="text-[10px] font-black uppercase tracking-wider text-rose-700 block">
                                            UPNR Rejection Reason
                                        </span>
                                        <p class="text-xs text-rose-900 font-medium leading-relaxed">
                                            {{ $property->rejection_reason ?? 'Please provide a clearer proof of ownership utility bill.' }}
                                        </p>
                                    </div>

                                    <button type="button"
                                        @click="resubmitModal = true; resubmitUrl = '{{ route('landlord.properties.resubmit', $property->id) }}'; propertyTitle = '{{ addslashes($property->title) }}'; currentReason = '{{ addslashes($property->rejection_reason) }}'"
                                        class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-sm transition whitespace-nowrap self-start sm:self-center">
                                        Re-upload & Resubmit
                                    </button>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div
                            class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-400 text-xs">
                            No properties registered yet. Fill in the form on the left to submit your first
                            accommodation.
                        </div>
                    @endforelse
                </div>

            </div>

        </div>

        <!-- Resubmit Utility Bill Modal Popup (Alpine.js) -->
        <div x-show="resubmitModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
            <div @click.away="resubmitModal = false"
                class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wide">
                        Re-upload Proof of Ownership
                    </h3>
                    <button type="button" @click="resubmitModal = false"
                        class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                </div>

                <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs space-y-1">
                    <span class="font-bold text-amber-800 block text-[10px] uppercase">Previous Rejection
                        Feedback:</span>
                    <p class="text-amber-900 leading-relaxed" x-text="currentReason"></p>
                </div>

                <form :action="resubmitUrl" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">
                            New Utility Bill / Document (PDF, JPG, PNG) *
                        </label>
                        <input type="file" name="verification_document" required accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 border border-slate-200 rounded-xl p-1">
                        <span class="text-[10px] text-slate-400 mt-1 block">Please ensure the house address and owner
                            name are sharp and clearly legible.</span>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="resubmitModal = false"
                            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-5 py-2 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow transition">
                            Resubmit to UPNR Queue
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
    <!-- Property Photo Gallery Modal (With Next / Prev Arrows & Keyboard Navigation) -->
    <div x-data="{
        open: false,
        title: '',
        images: [],
        activeIndex: 0,
        next() { if (this.images.length > 0) this.activeIndex = (this.activeIndex + 1) % this.images.length; },
        prev() { if (this.images.length > 0) this.activeIndex = (this.activeIndex - 1 + this.images.length) % this.images.length; }
    }" x-show="open" x-cloak
        @open-photo-modal.window="open = true; title = $event.detail.title; images = $event.detail.images; activeIndex = 0"
        @keydown.escape.window="open = false" @keydown.arrow-right.window="if(open) next()"
        @keydown.arrow-left.window="if(open) prev()" style="display: none;"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">

        <div @click.away="open = false"
            class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">

            <!-- Modal Header -->
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <span
                        class="text-[10px] font-bold uppercase tracking-wider text-purple-700 bg-purple-50 px-2 py-0.5 rounded border border-purple-200">
                        Property Gallery
                    </span>
                    <h3 class="text-sm font-black text-slate-800 mt-1" x-text="title"></h3>
                </div>
                <button type="button" @click="open = false"
                    class="text-slate-400 hover:text-slate-600 text-2xl font-bold p-1 leading-none">&times;</button>
            </div>

            <!-- Main Photo Display with Navigation Arrows -->
            <div
                class="h-64 sm:h-80 bg-slate-900 rounded-xl overflow-hidden relative flex items-center justify-center border border-slate-200 group">
                <template x-if="images && images.length > 0">
                    <img :src="images[activeIndex]" :alt="title" class="w-full h-full object-contain">
                </template>
                <template x-if="!images || images.length === 0">
                    <p class="text-xs text-slate-400">No photos available.</p>
                </template>

                <!-- Navigation Arrow: Previous (Left) -->
                <button type="button" x-show="images && images.length > 1" @click="prev()"
                    class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/60 hover:bg-black/90 text-white flex items-center justify-center backdrop-blur-sm shadow transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <!-- Navigation Arrow: Next (Right) -->
                <button type="button" x-show="images && images.length > 1" @click="next()"
                    class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/60 hover:bg-black/90 text-white flex items-center justify-center backdrop-blur-sm shadow transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </button>

                <!-- Photo Counter Indicator -->
                <template x-if="images && images.length > 1">
                    <div
                        class="absolute bottom-3 right-3 bg-black/75 text-white text-[11px] font-bold px-2.5 py-1 rounded-lg backdrop-blur-sm">
                        <span x-text="'Photo ' + (activeIndex + 1) + ' of ' + images.length"></span>
                    </div>
                </template>
            </div>

            <!-- Thumbnails Gallery Strip -->
            <template x-if="images && images.length > 1">
                <div class="flex items-center gap-2 overflow-x-auto pb-1">
                    <template x-for="(imgUrl, idx) in images" :key="idx">
                        <button type="button" @click="activeIndex = idx"
                            :class="activeIndex === idx ? 'ring-2 ring-[#3b0764] opacity-100 scale-105' :
                                'opacity-60 hover:opacity-100'"
                            class="w-16 h-16 rounded-lg overflow-hidden border border-slate-200 flex-shrink-0 transition transform">
                            <img :src="imgUrl" class="w-full h-full object-cover">
                        </button>
                    </template>
                </div>
            </template>

            <!-- Modal Footer -->
            <div class="pt-2 border-t border-slate-100 flex justify-end">
                <button type="button" @click="open = false"
                    class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                    Close
                </button>
            </div>
        </div>
    </div>
    <!-- Manage Rooms & Tenants Modal (Self-Contained & Protected) -->
    <div x-data="{ open: false, activePropertyId: null }" x-show="open" x-cloak
        @open-manage-modal.window="open = true; activePropertyId = $event.detail.id"
        @keydown.escape.window="open = false" style="display: none;"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">

        <div @click.away="open = false"
            class="bg-white rounded-2xl max-w-3xl w-full p-6 sm:p-7 shadow-2xl space-y-5 max-h-[90vh] overflow-y-auto">

            @foreach ($properties as $property)
                <div x-show="activePropertyId === {{ $property->id }}" class="space-y-5">

                    <!-- Modal Header -->
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider text-purple-700 bg-purple-50 px-2 py-0.5 rounded border border-purple-200">
                                Tenancy & Room Allocation
                            </span>
                            <h3 class="text-base font-black text-slate-800 mt-1">{{ $property->title }}</h3>
                            <p class="text-xs text-slate-400">{{ $property->address }}</p>
                        </div>
                        <button type="button" @click="open = false"
                            class="text-slate-400 hover:text-slate-600 text-2xl font-bold p-1 leading-none">&times;</button>
                    </div>

                    <!-- Dynamic Rent Split Ledger Notice -->
                    @php
                        $totalShares = $property->allTenants->sum('share_count');
                        $totalTenants = $property->allTenants->count();
                        $rentPerShare =
                            $totalShares > 0 ? round($property->monthly_rent / $totalShares) : $property->monthly_rent;
                    @endphp
                    <div
                        class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase block">Total House Rent</span>
                            <p class="text-base font-black text-[#3b0764] mt-0.5">RM
                                {{ number_format($property->monthly_rent, 0) }}<span
                                    class="text-[11px] font-normal text-slate-500">/mo</span></p>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase block">Current Active
                                Tenants</span>
                            <p class="text-base font-black text-slate-800 mt-0.5">
                                {{ $totalTenants }} Persons
                                <span class="text-xs font-semibold text-purple-700">({{ $totalShares }} Total
                                    Shares)</span>
                            </p>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-emerald-800 uppercase block">Current Cost Per
                                Normal Share</span>
                            <p class="text-base font-black text-emerald-700 mt-0.5">
                                ~RM {{ number_format($rentPerShare, 0) }}
                                <span class="text-[10px] font-normal text-slate-500">/person</span>
                            </p>
                        </div>
                    </div>

                    <!-- Auto-Generate Rooms Button If No Rooms Configured -->
                    @if ($property->rooms->isEmpty())
                        <div class="p-6 bg-purple-50/50 border border-purple-200 rounded-2xl text-center space-y-3">
                            <div
                                class="w-10 h-10 rounded-full bg-purple-100 text-[#3b0764] flex items-center justify-center mx-auto">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-800 uppercase">Rooms Unconfigured</h4>
                                <p class="text-xs text-slate-500 mt-0.5">This accommodation has
                                    {{ $property->room_count }} bedrooms registered. Click below to generate room slots
                                    automatically.</p>
                            </div>
                            <form action="{{ route('rooms.auto_generate', $property->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="px-4 py-2 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow-sm transition">
                                    Auto-Generate {{ $property->room_count }} Rooms
                                </button>
                            </form>
                        </div>
                    @else
                        <!-- Room List Breakdown -->
                        <div class="space-y-4">
                            <h4 class="text-xs font-black uppercase tracking-wider text-slate-400">Individual Room
                                Allocation</h4>

                            <div class="grid grid-cols-1 gap-4">
                                @foreach ($property->rooms as $room)
                                    <div class="p-4 bg-white border border-slate-200 rounded-xl shadow-sm space-y-3">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-2">
                                                <span
                                                    class="font-extrabold text-xs text-slate-800">{{ $room->room_name }}</span>
                                                @if ($room->is_private)
                                                    <span
                                                        class="bg-amber-100 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">
                                                        Private Room (Single Occupant)
                                                    </span>
                                                @else
                                                    <span
                                                        class="bg-slate-100 text-slate-700 text-[10px] font-bold px-2 py-0.5 rounded-full">
                                                        Capacity: {{ $room->tenants->count() }} /
                                                        {{ $room->capacity }} Occupants
                                                    </span>
                                                @endif
                                            </div>

                                            <span
                                                class="text-[11px] font-semibold {{ $room->vacancies_count > 0 ? 'text-emerald-700 font-bold' : 'text-slate-400' }}">
                                                {{ $room->vacancies_count > 0 ? $room->vacancies_count . ' Vacancies Available' : 'Full' }}
                                            </span>
                                        </div>

                                        <!-- Tenants currently assigned in this room -->
                                        <div class="space-y-2">
                                            @forelse ($room->tenants as $tenant)
                                                <div
                                                    class="flex items-center justify-between p-2.5 bg-slate-50 border border-slate-100 rounded-lg text-xs">
                                                    <div class="flex items-center gap-2.5">
                                                        <div
                                                            class="w-7 h-7 rounded-full bg-[#3b0764] text-white text-[10px] font-bold flex items-center justify-center">
                                                            {{ strtoupper(substr($tenant->student->name, 0, 2)) }}
                                                        </div>
                                                        <div>
                                                            <p class="font-bold text-slate-800 leading-tight">
                                                                {{ $tenant->student->name }}</p>
                                                            <p class="text-[10px] text-slate-400">
                                                                {{ $tenant->student->email }} &bull; Paying
                                                                {{ $tenant->share_count }}
                                                                Share{{ $tenant->share_count > 1 ? 's (~RM ' . number_format($tenant->share_count * $rentPerShare, 0) . ')' : '' }}
                                                            </p>
                                                        </div>
                                                    </div>

                                                    <!-- Remove Student Button -->
                                                    <form action="{{ route('rooms.remove_tenant', $tenant->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Remove student from this room?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="text-[10px] font-bold text-rose-600 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 px-2.5 py-1 rounded transition">
                                                            Checkout / Remove
                                                        </button>
                                                    </form>
                                                </div>
                                            @empty
                                                <p class="text-[11px] text-slate-400 italic">No students currently
                                                    assigned to this room.</p>
                                            @endforelse
                                        </div>

                                        <!-- Assign Student Form (If Room Not Full) -->
                                        @if ($room->vacancies_count > 0)
                                            <form action="{{ route('rooms.assign_tenant', $room->id) }}"
                                                method="POST"
                                                class="pt-2 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-2">
                                                @csrf
                                                <select name="user_id" required
                                                    class="flex-1 w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 py-1.5">
                                                    <option value="">-- Select Registered Student --</option>
                                                    @foreach ($students as $student)
                                                        <option value="{{ $student->id }}">{{ $student->name }}
                                                            ({{ $student->email }})
                                                        </option>
                                                    @endforeach
                                                </select>

                                                @if ($room->tenants->isEmpty())
                                                    <label
                                                        class="flex items-center gap-1.5 text-[11px] text-slate-600 whitespace-nowrap cursor-pointer">
                                                        <input type="checkbox" name="is_private" value="1"
                                                            class="rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                                                        <span
                                                            title="Occupies entire room alone, paying double share">Private
                                                            Room (Conquer)</span>
                                                    </label>
                                                @endif

                                                <button type="submit"
                                                    class="w-full sm:w-auto px-3 py-1.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl transition whitespace-nowrap">
                                                    + Assign Student
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="pt-3 border-t border-slate-100 flex justify-end">
                        <button type="button" @click="open = false"
                            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                            Close Window
                        </button>
                    </div>

                </div>
            @endforeach

        </div>
    </div>
</x-app-layout>
