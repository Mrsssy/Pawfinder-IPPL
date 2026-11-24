<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Fasilitas - PawFinder</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
    <style>
        .leaflet-routing-container {
            background: white;
            border-radius: 16px;
            border: 1px solid #d1fae5;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            font-size: 12px;
            max-height: 220px;
            overflow-y: auto;
        }
    </style>
</head>
<body class="bg-[#f8faf8] font-sans text-gray-800 min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="flex items-center justify-between px-8 py-4 bg-white/90 backdrop-blur-md sticky top-0 z-40 border-b border-emerald-50">
        <a href="/" class="flex items-center gap-2 text-emerald-700 font-extrabold text-2xl tracking-tight">
            <i class="fa-solid fa-paw text-2xl text-emerald-600"></i> PawFinder
        </a>
        <div class="hidden md:flex items-center gap-8 font-medium text-sm text-gray-600">
            <a href="/" class="hover:text-emerald-600 transition">Beranda</a>
            <a href="{{ route('articles.index') }}" class="hover:text-emerald-600 transition">Artikel</a>
            <a href="/map" class="text-emerald-700 font-bold border-b-2 border-emerald-600 pb-1">Peta Fasilitas</a>
            <a href="/chat" class="hover:text-emerald-600 transition">AI Paw Assistant</a>
            @auth
                <a href="{{ route('profile.show') }}" class="hover:text-emerald-600 transition">Profil</a>
            @endauth
        </div>
        <div class="flex items-center gap-3">
            @auth
                <a href="{{ route('profile.show') }}" class="text-sm font-semibold text-gray-700 hover:text-emerald-700 bg-emerald-50/70 hover:bg-emerald-100 px-3.5 py-2 rounded-full transition flex items-center gap-2 mr-1" title="Lihat Profil Saya">
                    <i class="fa-solid fa-circle-user text-emerald-600 text-base"></i>
                    <span>Halo, {{ Auth::user()->name }}</span>
                </a>
                <form action="/logout" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-sm font-semibold text-red-500 hover:text-red-600 border border-red-200 px-4 py-2 rounded-full transition">
                        Keluar <i class="fa-solid fa-right-from-bracket ml-1"></i>
                    </button>
                </form>
            @else
                <a href="/login" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 px-4 py-2 rounded-full transition">Masuk</a>
                <a href="/login" class="text-sm font-semibold bg-emerald-700 hover:bg-emerald-800 text-white px-5 py-2 rounded-full shadow-md transition">Daftar</a>
            @endauth
        </div>
    </nav>

    <!-- KONTEN UTAMA PETA & LIST FASILITAS -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 md:px-6 py-6 grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- PANEL KIRI: PENCARIAN, FILTER & DAFTAR FASILITAS -->
        <section class="lg:col-span-5 bg-white rounded-3xl border border-emerald-50 shadow-sm p-5 flex flex-col max-h-[78vh]">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h1 class="text-xl font-extrabold text-gray-900">Fasilitas Balikpapan</h1>
                    <p class="text-xs text-gray-500">Klik fasilitas untuk melihat detail & rute jalan</p>
                </div>
                <button onclick="locateUser(true)" class="text-xs font-semibold bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 px-3 py-1.5 rounded-full transition flex items-center gap-1.5">
                    <i class="fa-solid fa-location-crosshairs"></i> Lokasi Saya
                </button>
            </div>

            <!-- Search Box -->
            <div class="relative mb-3">
                <i class="fa-solid fa-magnifying-glass text-gray-400 text-xs absolute left-4 top-1/2 -translate-y-1/2"></i>
                <input id="searchFacility" type="text" placeholder="Cari nama petshop, klinik, grooming..."
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-[#f8faf8]">
            </div>

            <!-- Category Chips -->
            <div class="flex flex-wrap gap-1.5 mb-4">
                <button data-cat="all" class="cat-btn px-3 py-1 rounded-full text-xs font-semibold bg-emerald-700 text-white transition">Semua</button>
                <button data-cat="petshop" class="cat-btn px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition">Petshop</button>
                <button data-cat="klinik" class="cat-btn px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition">Klinik</button>
                <button data-cat="grooming" class="cat-btn px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition">Grooming</button>
            </div>

            <!-- Info Rute Aktif -->
            <div id="routeBanner" class="hidden mb-3 p-3 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-between text-xs">
                <div class="text-emerald-900">
                    <span class="font-bold"><i class="fa-solid fa-route mr-1"></i> Rute Aktif:</span>
                    <span id="routeSummaryText">Menghitung jarak...</span>
                </div>
                <button onclick="clearRoute()" class="text-red-600 hover:underline font-semibold ml-2">Hapus</button>
            </div>

            <!-- List Fasilitas -->
            <div id="facilityList" class="space-y-3 overflow-y-auto pr-1 flex-1"></div>
        </section>

        <!-- PANEL KANAN: PETA INTERAKTIF -->
        <section class="lg:col-span-7 bg-white rounded-3xl border border-emerald-50 shadow-sm overflow-hidden relative min-h-[460px] lg:h-[78vh]">
            <div id="map" class="w-full h-full z-10"></div>
        </section>
    </main>

    <!-- MODAL DETAIL FASILITAS (GAYA MOCKUP + TEMA EMERALD PAWFINDER) -->
    <div id="detailModal" class="fixed inset-0 z-50 hidden bg-black/40 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-emerald-100">
            <!-- Top Bar Modal -->
            <div class="sticky top-0 bg-white/95 backdrop-blur-md px-6 py-4 border-b border-gray-100 flex items-center justify-between z-20">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-store"></i>
                    </span>
                    <span id="modalCategoryBadge" class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100">
                        Detail Fasilitas
                    </span>
                </div>
                <button onclick="closeDetailModal()" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="p-6">
                <!-- Galeri Foto (Utama + 3 Thumbnail di kanan) -->
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-5">
                    <div class="sm:col-span-3 h-52 rounded-2xl overflow-hidden bg-emerald-50 border border-emerald-100">
                        <img id="mainGalleryImg" src="" alt="Foto Fasilitas" class="w-full h-full object-cover">
                    </div>
                    <div class="grid grid-cols-3 sm:grid-cols-1 gap-2">
                        <img id="thumb1" onclick="switchGallery(this.src)" src="" class="h-16 w-full object-cover rounded-xl cursor-pointer border-2 border-emerald-600">
                        <img id="thumb2" onclick="switchGallery(this.src)" src="" class="h-16 w-full object-cover rounded-xl cursor-pointer border border-gray-200 hover:border-emerald-400">
                        <img id="thumb3" onclick="switchGallery(this.src)" src="" class="h-16 w-full object-cover rounded-xl cursor-pointer border border-gray-200 hover:border-emerald-400">
                    </div>
                </div>

                <!-- Judul, Rating, Jarak & Status Buka -->
                <div class="flex items-start justify-between gap-4 mb-4">
                    <div>
                        <h2 id="detailName" class="text-2xl font-extrabold text-gray-900"></h2>
                        <div class="flex flex-wrap items-center gap-2 text-xs text-gray-600 mt-1.5">
                            <span class="text-amber-500 font-bold"><i class="fa-solid fa-star"></i> <span id="detailRating">4.8</span></span>
                            <span id="detailReviews" class="text-gray-400">(120 ulasan)</span>
                            <span>·</span>
                            <span id="detailDistance" class="font-semibold text-emerald-700">Menghitung jarak...</span>
                        </div>
                        <p class="text-xs font-semibold text-emerald-700 mt-1.5">
                            Buka · <span id="detailHours">08.00 - 22.00</span>
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl shrink-0">
                        <i class="fa-solid fa-paw"></i>
                    </div>
                </div>

                <!-- 4 Tombol Aksi: Rute, Telepon, Simpan, Bagikan -->
                <div class="grid grid-cols-4 gap-2.5 mb-6">
                    <button id="btnRoute" onclick="startRouteToSelected()" class="bg-emerald-700 hover:bg-emerald-800 text-white rounded-2xl py-3 px-2 flex flex-col items-center justify-center gap-1 shadow-sm transition">
                        <i class="fa-solid fa-diamond-turn-right text-base"></i>
                        <span class="text-xs font-semibold">Rute</span>
                    </button>
                    <a id="btnPhone" href="#" class="bg-emerald-50/80 hover:bg-emerald-100 text-emerald-800 border border-emerald-100 rounded-2xl py-3 px-2 flex flex-col items-center justify-center gap-1 transition">
                        <i class="fa-solid fa-phone text-base"></i>
                        <span class="text-xs font-semibold">Telepon</span>
                    </a>
                    <button id="btnSave" onclick="toggleSaveFacility()" class="bg-emerald-50/80 hover:bg-emerald-100 text-emerald-800 border border-emerald-100 rounded-2xl py-3 px-2 flex flex-col items-center justify-center gap-1 transition">
                        <i id="saveIcon" class="fa-regular fa-bookmark text-base"></i>
                        <span id="saveText" class="text-xs font-semibold">Simpan</span>
                    </button>
                    <button onclick="shareFacility()" class="bg-emerald-50/80 hover:bg-emerald-100 text-emerald-800 border border-emerald-100 rounded-2xl py-3 px-2 flex flex-col items-center justify-center gap-1 transition">
                        <i class="fa-solid fa-share-nodes text-base"></i>
                        <span class="text-xs font-semibold">Bagikan</span>
                    </button>
                </div>

                <!-- Tab Navigasi: Informasi, Layanan, Ulasan -->
                <div class="flex items-center gap-2 border-b border-gray-100 pb-3 mb-4">
                    <button onclick="switchTab('info')" id="tab-info" class="detail-tab px-4 py-1.5 rounded-full text-xs font-bold bg-emerald-700 text-white transition">
                        Informasi
                    </button>
                    <button onclick="switchTab('services')" id="tab-services" class="detail-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition">
                        Layanan
                    </button>
                    <button onclick="switchTab('reviews')" id="tab-reviews" class="detail-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition">
                        Ulasan
                    </button>
                </div>

                <!-- Konten Tab: Informasi -->
                <div id="content-info" class="detail-content grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="p-4 rounded-2xl bg-[#f8faf8] border border-emerald-100 space-y-2.5 text-xs">
                        <div class="flex items-start gap-2.5 text-gray-700">
                            <i class="fa-solid fa-location-dot text-emerald-700 mt-0.5"></i>
                            <span id="detailAddress"></span>
                        </div>
                        <div class="flex items-center gap-2.5 text-gray-700">
                            <i class="fa-solid fa-phone text-emerald-700"></i>
                            <span id="detailPhoneText"></span>
                        </div>
                        <div class="flex items-center gap-2.5 text-gray-700">
                            <i class="fa-brands fa-instagram text-emerald-700"></i>
                            <span id="detailIg">@pawfinder.balikpapan</span>
                        </div>
                    </div>
                    <div class="p-4 rounded-2xl bg-[#f8faf8] border border-emerald-100 text-xs flex flex-col justify-between">
                        <div>
                            <div class="font-bold text-gray-900 mb-1.5">Jam Operasional</div>
                            <p class="text-gray-600">Senin – Minggu</p>
                            <p id="detailHoursBox" class="font-semibold text-emerald-700 mt-0.5">08.00 – 22.00</p>
                        </div>
                        <p class="text-[11px] text-gray-400 mt-3">*Hubungi fasilitas untuk konfirmasi jadwal antrean.</p>
                    </div>
                </div>

                <!-- Konten Tab: Layanan -->
                <div id="content-services" class="detail-content hidden space-y-2 text-xs">
                    <div id="detailServicesList" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5"></div>
                </div>

                <!-- Konten Tab: Ulasan -->
                <div id="content-reviews" class="detail-content hidden space-y-3 text-xs">
                    <div class="p-3.5 rounded-2xl bg-[#f8faf8] border border-emerald-100">
                        <div class="flex items-center justify-between font-bold text-gray-800 mb-1">
                            <span>Rina P.</span>
                            <span class="text-amber-500">★★★★★</span>
                        </div>
                        <p class="text-gray-600">Pelayanan ramah, tempat bersih, dan sangat membantu saat anabul perlu perawatan cepat di Balikpapan.</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-[#f8faf8] border border-emerald-100">
                        <div class="flex items-center justify-between font-bold text-gray-800 mb-1">
                            <span>Dimas A.</span>
                            <span class="text-amber-500">★★★★☆</span>
                        </div>
                        <p class="text-gray-600">Lokasi strategis dan mudah dijangkau lewat rute peta.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
    <script>
        // Ambil data dari Laravel jika tersedia, atau gunakan fallback data Balikpapan
        const rawFacilities = @json($facilities ?? []);

        const defaultImages = [
            'https://images.unsplash.com/photo-1583337130417-3346a1be7dee?q=80&w=800&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?q=80&w=800&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1601758125946-6ec2ef64daf8?q=80&w=800&auto=format&fit=crop'
        ];

        const facilities = (Array.isArray(rawFacilities) && rawFacilities.length > 0 ? rawFacilities : [
            { id: 1, name: 'Pesona Pet Shop & Care', category: 'petshop', address: 'Jl. DI Panjaitan, Gunung Samarinda, Balikpapan Utara', phone: '0542-875123', latitude: -1.242580, longitude: 116.848120 },
            { id: 2, name: 'Olix Petshop & Grooming', category: 'grooming', address: 'Jl. Ahmad Yani No.51, Gunungsari Ulu, Balikpapan Tengah', phone: '0813-5566-7889', latitude: -1.261840, longitude: 116.837510 },
            { id: 3, name: 'B Petshop & Grooming', category: 'grooming', address: 'Jl. MT. Haryono No.78, Batu Ampar, Balikpapan Utara', phone: '0812-3344-5566', latitude: -1.229150, longitude: 116.862400 },
            { id: 4, name: 'Dianmalia Petshop & Vet', category: 'klinik', address: 'Jl. Syarifuddin Yoes No.25, Sepinggan, Balikpapan Selatan', phone: '0812-9988-7766', latitude: -1.248920, longitude: 116.889450 },
            { id: 5, name: 'Talita Pet Shop', category: 'petshop', address: 'Jl. Dr. Soetomo No.23, Karang Rejo, Balikpapan Tengah', phone: '0813-1122-3344', latitude: -1.253600, longitude: 116.835100 },
            { id: 6, name: 'Winning Petshop, Grooming & Pet Hotel', category: 'grooming', address: 'Jl. Syarifuddin Yoes No.34, Gn. Bahagia, Balikpapan Selatan', phone: '0821-4883-2120', latitude: -1.251200, longitude: 116.882300 },
            { id: 7, name: 'Home Pet Shop & Hotel', category: 'grooming', address: 'Gn. Bahagia, Balikpapan Selatan', phone: '0542-111222', latitude: -1.254800, longitude: 116.876500 },
            { id: 8, name: "Klinik Hewan Cetar Pet's (Drh. Tri Retno Wati)", category: 'klinik', address: 'Jl. Inpres I No.10, Muara Rapak, Balikpapan Utara', phone: '0812-1767-5407', latitude: -1.233500, longitude: 116.842100 },
            { id: 9, name: 'Totok Vet Service', category: 'klinik', address: 'Jl. Jalan Satu No.50, Gunung Samarinda, Balikpapan Utara', phone: '0812-5561-1917', latitude: -1.240100, longitude: 116.846500 },
            { id: 10, name: 'Jose Vet Clinic', category: 'klinik', address: 'Jl. Sumber Rejo, Balikpapan Tengah', phone: '0542-000000', latitude: -1.247800, longitude: 116.845200 }
        ]).map((item, idx) => {
            const catName = (item.category?.name || item.category || item.category?.slug || 'Fasilitas').toString();
            const catLower = catName.toLowerCase();
            let catKey = 'petshop';
            if (catLower.includes('klinik') || catLower.includes('vet')) catKey = 'klinik';
            else if (catLower.includes('groom') || catLower.includes('hotel')) catKey = 'grooming';

            return {
                id: item.id ?? idx + 1,
                name: item.name,
                catKey,
                catLabel: catName,
                address: item.address || 'Balikpapan, Kalimantan Timur',
                phone: item.phone || '0542-000000',
                lat: parseFloat(item.latitude ?? item.lat ?? -1.2425),
                lng: parseFloat(item.longitude ?? item.lng ?? 116.8500),
                rating: item.rating ?? (4.6 + ((idx % 4) * 0.1)).toFixed(1),
                reviews: item.reviews ?? (85 + idx * 17),
                hours: item.open_hours || '08.00 - 22.00',
                images: [
                    defaultImages[idx % defaultImages.length],
                    defaultImages[(idx + 1) % defaultImages.length],
                    defaultImages[(idx + 2) % defaultImages.length],
                ],
                services: catKey === 'klinik'
                    ? ['Pemeriksaan Kesehatan', 'Vaksinasi & Obat Cacing', 'Konsultasi Dokter Hewan', 'Penanganan Gejala & Luka']
                    : catKey === 'grooming'
                        ? ['Mandi Sehat & Anti Kutu', 'Trimming & Sisir Bulu', 'Pembersihan Telinga & Kuku', 'Pet Hotel / Penitipan']
                        : ['Pakan Kucing & Anjing', 'Vitamin & Suplemen', 'Aksesori & Pasir Kucing', 'Konsultasi Produk']
            };
        });

        // Inisialisasi Peta Balikpapan
        const map = L.map('map').setView([-1.2485, 116.8550], 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let markersLayer = L.layerGroup().addTo(map);
        let userCoords = null;
        let userMarker = null;
        let routingControl = null;
        let selectedFacility = null;
        let activeCategory = 'all';
        let savedIds = JSON.parse(localStorage.getItem('pawfinder_saved_facilities') || '[]');

        function calcDistanceKm(lat1, lon1, lat2, lon2) {
            const R = 6371;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                      Math.sin(dLon/2) * Math.sin(dLon/2);
            return (R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a))).toFixed(1);
        }

        function renderFacilities() {
            const keyword = document.getElementById('searchFacility').value.toLowerCase().trim();
            const listEl = document.getElementById('facilityList');
            markersLayer.clearLayers();
            listEl.innerHTML = '';

            const filtered = facilities.filter(f => {
                const matchCat = activeCategory === 'all' || f.catKey === activeCategory;
                const matchText = f.name.toLowerCase().includes(keyword) || f.address.toLowerCase().includes(keyword);
                return matchCat && matchText;
            });

            if (filtered.length === 0) {
                listEl.innerHTML = `<div class="text-center text-xs text-gray-400 py-8">Tidak ada fasilitas yang cocok.</div>`;
                return;
            }

            filtered.forEach(f => {
                const distText = userCoords ? `${calcDistanceKm(userCoords.lat, userCoords.lng, f.lat, f.lng)} km` : 'Balikpapan';

                // Marker di Peta
                const marker = L.marker([f.lat, f.lng]).addTo(markersLayer);
                marker.bindPopup(`
                    <div class="text-xs space-y-1.5">
                        <div class="font-bold text-gray-900">${f.name}</div>
                        <div class="text-gray-500">${f.address}</div>
                        <div class="flex gap-2 pt-1">
                            <button onclick="openDetailById(${f.id})" class="px-2.5 py-1 rounded-full bg-emerald-700 text-white font-semibold">Detail</button>
                            <button onclick="routeToFacilityById(${f.id})" class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 font-semibold">Rute</button>
                        </div>
                    </div>
                `);

                // Item List di Kiri
                const card = document.createElement('div');
                card.className = 'p-3.5 rounded-2xl border border-emerald-50 bg-[#f8faf8] hover:bg-emerald-50/70 transition cursor-pointer';
                card.innerHTML = `
                    <div class="flex items-start justify-between gap-2">
                        <div onclick="focusFacility(${f.id})" class="flex-1">
                            <span class="inline-block text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 mb-1">${f.catLabel}</span>
                            <h3 class="font-bold text-sm text-gray-900">${f.name}</h3>
                            <p class="text-[11px] text-gray-500 mt-0.5 line-clamp-1">${f.address}</p>
                            <div class="flex items-center gap-2 text-[11px] text-emerald-700 font-semibold mt-1">
                                <span>★ ${f.rating}</span>
                                <span>·</span>
                                <span>${distText}</span>
                            </div>
                        </div>
                        <div class="flex flex-col gap-1.5 shrink-0">
                            <button onclick="openDetailById(${f.id})" class="px-3 py-1.5 rounded-full bg-white hover:bg-emerald-700 text-emerald-700 hover:text-white border border-emerald-200 text-[11px] font-semibold transition">
                                Detail
                            </button>
                            <button onclick="routeToFacilityById(${f.id})" class="px-3 py-1.5 rounded-full bg-emerald-700 hover:bg-emerald-800 text-white text-[11px] font-semibold transition">
                                Rute
                            </button>
                        </div>
                    </div>
                `;
                listEl.appendChild(card);
            });
        }

        function focusFacility(id) {
            const f = facilities.find(item => item.id === id);
            if (!f) return;
            map.setView([f.lat, f.lng], 15);
        }

        function openDetailById(id) {
            const f = facilities.find(item => item.id === id);
            if (!f) return;
            selectedFacility = f;

            document.getElementById('modalCategoryBadge').innerText = f.catLabel;
            document.getElementById('detailName').innerText = f.name;
            document.getElementById('detailRating').innerText = f.rating;
            document.getElementById('detailReviews').innerText = `(${f.reviews} ulasan)`;
            document.getElementById('detailDistance').innerText = userCoords
                ? `${calcDistanceKm(userCoords.lat, userCoords.lng, f.lat, f.lng)} km dari lokasimu`
                : 'Aktifkan lokasi untuk cek jarak';
            document.getElementById('detailHours').innerText = f.hours;
            document.getElementById('detailHoursBox').innerText = f.hours;
            document.getElementById('detailAddress').innerText = f.address;
            document.getElementById('detailPhoneText').innerText = f.phone;
            document.getElementById('btnPhone').href = `tel:${f.phone.replace(/[^0-9+]/g, '')}`;

            // Galeri
            document.getElementById('mainGalleryImg').src = f.images[0];
            document.getElementById('thumb1').src = f.images[0];
            document.getElementById('thumb2').src = f.images[1];
            document.getElementById('thumb3').src = f.images[2];

            // Layanan
            const svcBox = document.getElementById('detailServicesList');
            svcBox.innerHTML = f.services.map(s => `
                <div class="p-3 rounded-xl bg-[#f8faf8] border border-emerald-100 text-gray-700 font-medium flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>${s}</span>
                </div>
            `).join('');

            updateSaveButtonUI();
            switchTab('info');
            document.getElementById('detailModal').classList.remove('hidden');
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        function switchGallery(src) {
            document.getElementById('mainGalleryImg').src = src;
        }

        function switchTab(tabName) {
            document.querySelectorAll('.detail-tab').forEach(btn => {
                btn.className = 'detail-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition';
            });
            document.getElementById(`tab-${tabName}`).className = 'detail-tab px-4 py-1.5 rounded-full text-xs font-bold bg-emerald-700 text-white transition';

            document.querySelectorAll('.detail-content').forEach(c => c.classList.add('hidden'));
            document.getElementById(`content-${tabName}`).classList.remove('hidden');
        }

        function updateSaveButtonUI() {
            if (!selectedFacility) return;
            const isSaved = savedIds.includes(selectedFacility.id);
            const icon = document.getElementById('saveIcon');
            const text = document.getElementById('saveText');
            if (isSaved) {
                icon.className = 'fa-solid fa-bookmark text-base text-emerald-700';
                text.innerText = 'Tersimpan';
            } else {
                icon.className = 'fa-regular fa-bookmark text-base';
                text.innerText = 'Simpan';
            }
        }

        function toggleSaveFacility() {
            if (!selectedFacility) return;
            if (savedIds.includes(selectedFacility.id)) {
                savedIds = savedIds.filter(id => id !== selectedFacility.id);
            } else {
                savedIds.push(selectedFacility.id);
            }
            localStorage.setItem('pawfinder_saved_facilities', JSON.stringify(savedIds));
            updateSaveButtonUI();
        }

        function shareFacility() {
            if (!selectedFacility) return;
            const text = `${selectedFacility.name} - ${selectedFacility.address} (${selectedFacility.phone})`;
            navigator.clipboard?.writeText(text);
            alert('Info fasilitas disalin ke clipboard!');
        }

        function locateUser(panToUser = false, callback = null) {
            if (!navigator.geolocation) {
                alert('Browser kamu tidak mendukung Geolocation.');
                return;
            }
            navigator.geolocation.getCurrentPosition(
                pos => {
                    userCoords = { lat: pos.coords.latitude, lng: pos.coords.longitude };
                    if (userMarker) map.removeLayer(userMarker);

                    userMarker = L.circleMarker([userCoords.lat, userCoords.lng], {
                        radius: 9,
                        fillColor: '#059669',
                        color: '#ffffff',
                        weight: 3,
                        opacity: 1,
                        fillOpacity: 0.95
                    }).addTo(map).bindPopup('Lokasi Kamu Saat Ini');

                    if (panToUser) {
                        map.setView([userCoords.lat, userCoords.lng], 14);
                    }
                    renderFacilities();
                    if (callback) callback();
                },
                () => {
                    alert('Izin lokasi ditolak atau tidak tersedia. Pastikan GPS/izin lokasi browser aktif untuk membuat rute.');
                },
                { enableHighAccuracy: true }
            );
        }

        function drawRoute(dest) {
            if (!userCoords) return;

            if (routingControl) {
                map.removeControl(routingControl);
            }

            routingControl = L.Routing.control({
                waypoints: [
                    L.latLng(userCoords.lat, userCoords.lng),
                    L.latLng(dest.lat, dest.lng)
                ],
                lineOptions: {
                    styles: [{ color: '#047857', weight: 5, opacity: 0.85 }]
                },
                createMarker: function(i, wp) {
                    if (i === 0) return false; // sudah ada userMarker
                    return L.marker(wp.latLng).bindPopup(`Tujuan: ${dest.name}`);
                },
                addWaypoints: false,
                draggableWaypoints: false,
                fitSelectedRoutes: true,
                show: true
            }).on('routesfound', function(e) {
                const summary = e.routes[0].summary;
                const km = (summary.totalDistance / 1000).toFixed(1);
                const mins = Math.max(1, Math.round(summary.totalTime / 60));
                document.getElementById('routeSummaryText').innerText = `Ke ${dest.name} (${km} km · ±${mins} mnt)`;
                document.getElementById('routeBanner').classList.remove('hidden');
            }).addTo(map);
        }

        function routeToFacilityById(id) {
            const f = facilities.find(item => item.id === id);
            if (!f) return;
            selectedFacility = f;
            closeDetailModal();

            if (!userCoords) {
                locateUser(false, () => drawRoute(f));
            } else {
                drawRoute(f);
            }
        }

        function startRouteToSelected() {
            if (!selectedFacility) return;
            routeToFacilityById(selectedFacility.id);
        }

        function clearRoute() {
            if (routingControl) {
                map.removeControl(routingControl);
                routingControl = null;
            }
            document.getElementById('routeBanner').classList.add('hidden');
        }

        // Event Filter Kategori & Pencarian
        document.querySelectorAll('.cat-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.cat-btn').forEach(b => {
                    b.className = 'cat-btn px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition';
                });
                btn.className = 'cat-btn px-3 py-1 rounded-full text-xs font-semibold bg-emerald-700 text-white transition';
                activeCategory = btn.dataset.cat;
                renderFacilities();
            });
        });

        document.getElementById('searchFacility').addEventListener('input', renderFacilities);

        // Render awal & coba ambil lokasi user secara halus
        renderFacilities();
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(pos => {
                userCoords = { lat: pos.coords.latitude, lng: pos.coords.longitude };
                userMarker = L.circleMarker([userCoords.lat, userCoords.lng], {
                    radius: 9,
                    fillColor: '#059669',
                    color: '#ffffff',
                    weight: 3,
                    opacity: 1,
                    fillOpacity: 0.95
                }).addTo(map).bindPopup('Lokasi Kamu Saat Ini');
                renderFacilities();
            });
        }
    </script>
</body>
</html>