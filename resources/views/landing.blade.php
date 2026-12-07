<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PawFinder - Temukan Fasilitas Hewan Terbaik di Balikpapan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#f8faf8] font-sans text-gray-800 antialiased">

    <!-- NAVBAR -->
    <nav class="bg-white/85 backdrop-blur-md sticky top-0 z-50 border-b border-emerald-50">
        <div class="max-w-7xl mx-auto px-6 md:px-8 py-4 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2.5 text-emerald-700 font-extrabold text-2xl tracking-tight">
                <span class="w-9 h-9 rounded-xl bg-emerald-700 text-white flex items-center justify-center text-lg shadow-sm">
                    <i class="fa-solid fa-paw"></i>
                </span>
                <span>PawFinder</span>
            </a>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center gap-8 font-medium text-sm text-gray-600">
                <a href="/" class="text-emerald-700 font-bold border-b-2 border-emerald-600 pb-1">Beranda</a>
                <a href="{{ route('articles.index') }}" class="hover:text-emerald-600 transition">Artikel</a>
                <a href="/map" class="hover:text-emerald-600 transition">Peta Fasilitas</a>
                <a href="/chat" class="hover:text-emerald-600 transition">AI Paw Assistant</a>
                @auth
                    <a href="{{ route('profile.show') }}" class="hover:text-emerald-600 transition">Profil</a>
                @endauth
            </div>

            <!-- Aksi Kanan -->
            <div class="flex items-center gap-2.5">
                @auth
                    <a href="{{ route('profile.show') }}" class="text-xs sm:text-sm font-semibold text-gray-700 hover:text-emerald-700 bg-emerald-50/80 hover:bg-emerald-100 px-3.5 py-2 rounded-full transition flex items-center gap-2" title="Lihat Profil Saya">
                        <i class="fa-solid fa-circle-user text-emerald-600 text-base"></i>
                        <span class="max-w-[110px] sm:max-w-none truncate">Halo, {{ Auth::user()->name }}</span>
                    </a>
                    <form action="/logout" method="POST" class="hidden sm:inline">
                        @csrf
                        <button type="submit" class="text-sm font-semibold text-red-500 hover:text-red-600 border border-red-200 px-4 py-2 rounded-full transition">
                            Keluar <i class="fa-solid fa-right-from-bracket ml-1"></i>
                        </button>
                    </form>
                @else
                    <a href="/login" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 px-4 py-2 rounded-full transition">Masuk</a>
                    <a href="/register" class="text-sm font-semibold bg-emerald-700 hover:bg-emerald-800 text-white px-5 py-2 rounded-full shadow-md transition">Daftar</a>
                @endauth

                <!-- Tombol Menu Mobile -->
                <button onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="md:hidden w-9 h-9 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Dropdown Mobile -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-emerald-50 px-6 py-4 space-y-2 text-sm font-medium text-gray-700">
            <a href="/" class="block py-1.5 text-emerald-700 font-bold">Beranda</a>
            <a href="{{ route('articles.index') }}" class="block py-1.5 hover:text-emerald-600">Artikel</a>
            <a href="/map" class="block py-1.5 hover:text-emerald-600">Peta Fasilitas</a>
            <a href="/chat" class="block py-1.5 hover:text-emerald-600">AI Paw Assistant</a>
            @auth
                <a href="{{ route('profile.show') }}" class="block py-1.5 hover:text-emerald-600">Profil</a>
                <form action="/logout" method="POST" class="pt-2 border-t border-gray-100">
                    @csrf
                    <button type="submit" class="text-red-500 font-semibold">Keluar</button>
                </form>
            @endauth
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="max-w-7xl mx-auto px-6 py-12 md:py-16 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-6">
            <div class="inline-flex items-center gap-2 bg-emerald-50 border border-emerald-100 text-emerald-700 text-xs font-bold px-4 py-1.5 rounded-full mb-5">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Platform Layanan Hewan Peliharaan #1 di Balikpapan</span>
            </div>

            <h1 class="text-4xl md:text-5xl font-black text-gray-900 leading-[1.15] mb-5">
                Semua Kebutuhan <span class="text-emerald-700">Anabul Kesayangan</span> dalam Satu Tempat
            </h1>

            <p class="text-gray-600 text-base md:text-lg mb-8 leading-relaxed">
                Temukan petshop, klinik dokter hewan, dan grooming terdekat lengkap dengan rute jalan langsung dari lokasimu, serta konsultasi perawatan 24/7 bersama AI Paw Assistant.
            </p>

            <!-- DUA TOMBOL CTA UTAMA -->
            <div class="flex flex-wrap items-center gap-3.5 mb-8">
                <a href="/map" class="bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm px-7 py-3.5 rounded-full shadow-md hover:shadow-lg transition flex items-center gap-2.5">
                    <i class="fa-solid fa-map-location-dot"></i>
                    <span>Jelajahi Peta Fasilitas</span>
                </a>
                <a href="/chat" class="bg-white hover:bg-emerald-50 text-emerald-800 border border-emerald-200 font-semibold text-sm px-6 py-3.5 rounded-full shadow-xs transition flex items-center gap-2.5">
                    <i class="fa-solid fa-robot text-emerald-600"></i>
                    <span>Tanya AI Paw Assistant</span>
                </a>
            </div>

            <!-- STATISTIK SINGKAT -->
            <div class="grid grid-cols-3 gap-4 pt-6 border-t border-emerald-100/80 max-w-md">
                <div>
                    <div class="text-2xl font-black text-emerald-700">10+</div>
                    <div class="text-xs text-gray-500 font-medium">Fasilitas Balikpapan</div>
                </div>
                <div>
                    <div class="text-2xl font-black text-emerald-700">24/7</div>
                    <div class="text-xs text-gray-500 font-medium">AI Paw Assistant</div>
                </div>
                <div>
                    <div class="text-2xl font-black text-emerald-700">GPS</div>
                    <div class="text-xs text-gray-500 font-medium">Rute Langsung</div>
                </div>
            </div>
        </div>

        <!-- HERO VISUAL + FLOATING CARDS -->
        <div class="lg:col-span-6 relative">
            <div class="bg-gradient-to-br from-emerald-100/80 via-emerald-50 to-white rounded-[2rem] p-5 md:p-7 border border-emerald-100 shadow-sm relative">
                <img src="https://images.unsplash.com/photo-1548767797-d8c844163c4c?q=80&w=900&auto=format&fit=crop"
                     alt="PawFinder Balikpapan"
                     class="rounded-2xl object-cover h-[360px] md:h-[400px] w-full shadow-md">

                <!-- Floating Card Kiri Bawah -->
                <div class="hidden sm:flex items-center gap-3 bg-white/95 backdrop-blur-md p-3.5 rounded-2xl shadow-lg border border-emerald-50 absolute bottom-9 left-9">
                    <div class="w-10 h-10 rounded-xl bg-emerald-700 text-white flex items-center justify-center text-base">
                        <i class="fa-solid fa-route"></i>
                    </div>
                    <div>
                        <div class="text-xs font-extrabold text-gray-900">Rute Geolocation Akurat</div>
                        <div class="text-[11px] text-gray-500">Navigasi langsung ke klinik & petshop</div>
                    </div>
                </div>

                <!-- Floating Card Kanan Atas -->
                <div class="hidden sm:flex items-center gap-2.5 bg-white/95 backdrop-blur-md px-4 py-2.5 rounded-2xl shadow-lg border border-emerald-50 absolute top-9 right-9">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <span class="text-xs font-bold text-gray-800">AI Assistant Aktif</span>
                </div>
            </div>
        </div>
    </section>

    <!-- KATEGORI LAYANAN POPULER -->
    <section class="max-w-7xl mx-auto px-6 py-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6">
            <div>
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Kategori Layanan</span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-1">Cari Berdasarkan Kebutuhan</h2>
            </div>
            <a href="/map" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 inline-flex items-center gap-1.5">
                <span>Buka Semua di Peta</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <a href="/map?cat=pet-shop" class="group bg-white p-6 rounded-3xl border border-emerald-50 shadow-sm hover:shadow-md hover:border-emerald-200 transition">
                <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center text-xl mb-4 group-hover:scale-105 transition">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
                <h3 class="font-bold text-gray-900 text-lg mb-1 group-hover:text-emerald-700 transition">Petshop</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Pakan bernutrisi, pasir kucing, vitamin, dan perlengkapan harian anabul.</p>
            </a>

            <a href="/map?cat=klinik-hewan" class="group bg-white p-6 rounded-3xl border border-emerald-50 shadow-sm hover:shadow-md hover:border-emerald-200 transition">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl mb-4 group-hover:scale-105 transition">
                    <i class="fa-solid fa-stethoscope"></i>
                </div>
                <h3 class="font-bold text-gray-900 text-lg mb-1 group-hover:text-emerald-700 transition">Klinik & Dokter Hewan</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Pemeriksaan kesehatan, vaksinasi, steril, dan penanganan medis terpercaya.</p>
            </a>

            <a href="/map?cat=grooming" class="group bg-white p-6 rounded-3xl border border-emerald-50 shadow-sm hover:shadow-md hover:border-emerald-200 transition">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl mb-4 group-hover:scale-105 transition">
                    <i class="fa-solid fa-scissors"></i>
                </div>
                <h3 class="font-bold text-gray-900 text-lg mb-1 group-hover:text-emerald-700 transition">Grooming & Spa</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Mandi sehat, anti kutu, potong kuku, dan perawatan bulu agar tetap wangi.</p>
            </a>

            <a href="/chat" class="group bg-white p-6 rounded-3xl border border-emerald-50 shadow-sm hover:shadow-md hover:border-emerald-200 transition">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-xl mb-4 group-hover:scale-105 transition">
                    <i class="fa-solid fa-robot"></i>
                </div>
                <h3 class="font-bold text-gray-900 text-lg mb-1 group-hover:text-emerald-700 transition">AI Paw Assistant</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Tanya gejala kesehatan atau minta rekomendasi fasilitas terbaik di Balikpapan.</p>
            </a>
        </div>
    </section>

    <!-- PREVIEW ARTIKEL & TIPS -->
    <section class="max-w-7xl mx-auto px-6 py-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6">
            <div>
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Edukasi & Panduan</span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-1">Artikel & Tips Terbaru</h2>
            </div>
            <a href="{{ route('articles.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 inline-flex items-center gap-1.5">
                <span>Lihat Semua Artikel</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ route('articles.show', '5-tips-merawat-kucing-di-rumah') }}" class="group bg-white rounded-3xl border border-emerald-50 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                <div class="h-44 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?q=80&w=800&auto=format&fit=crop" alt="Tips Merawat Kucing" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <span class="absolute top-3 left-3 bg-white/95 text-emerald-700 text-xs font-semibold px-3 py-1 rounded-full">Perawatan</span>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-gray-900 text-base group-hover:text-emerald-700 transition mb-1.5">5 Tips Merawat Kucing di Rumah</h3>
                        <p class="text-xs text-gray-500 line-clamp-2">Panduan dasar menjaga kebersihan litter box, jadwal makan, dan grooming rutin.</p>
                    </div>
                    <div class="pt-3 mt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                        <span>12 Okt 2026 · 5 mnt baca</span>
                        <span class="text-emerald-700 font-bold">Baca →</span>
                    </div>
                </div>
            </a>

            <a href="{{ route('articles.show', 'tanda-tanda-anjing-sedang-sakit') }}" class="group bg-white rounded-3xl border border-emerald-50 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                <div class="h-44 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1552053831-71594a27632d?q=80&w=800&auto=format&fit=crop" alt="Tanda Anjing Sakit" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <span class="absolute top-3 left-3 bg-white/95 text-emerald-700 text-xs font-semibold px-3 py-1 rounded-full">Kesehatan</span>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-gray-900 text-base group-hover:text-emerald-700 transition mb-1.5">Tanda-Tanda Anjing Sedang Sakit</h3>
                        <p class="text-xs text-gray-500 line-clamp-2">Kenali sinyal awal seperti lesu atau hilang nafsu makan agar segera ditangani.</p>
                    </div>
                    <div class="pt-3 mt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                        <span>10 Okt 2026 · 5 mnt baca</span>
                        <span class="text-emerald-700 font-bold">Baca →</span>
                    </div>
                </div>
            </a>

            <a href="{{ route('articles.show', 'panduan-merawat-kelinci-agar-sehat') }}" class="group bg-white rounded-3xl border border-emerald-50 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                <div class="h-44 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1585110396000-c9ffd4e4b308?q=80&w=800&auto=format&fit=crop" alt="Panduan Merawat Kelinci" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <span class="absolute top-3 left-3 bg-white/95 text-emerald-700 text-xs font-semibold px-3 py-1 rounded-full">Makanan</span>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-gray-900 text-base group-hover:text-emerald-700 transition mb-1.5">Panduan Merawat Kelinci agar Sehat</h3>
                        <p class="text-xs text-gray-500 line-clamp-2">Kunci kesehatan kelinci terletak pada asupan hay serat tinggi dan air bersih.</p>
                    </div>
                    <div class="pt-3 mt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                        <span>2 Okt 2026 · 5 mnt baca</span>
                        <span class="text-emerald-700 font-bold">Baca →</span>
                    </div>
                </div>
            </a>
        </div>
    </section>

    <!-- CALL TO ACTION BANNER -->
    <section class="max-w-7xl mx-auto px-6 py-10">
        <div class="bg-emerald-700 rounded-[2rem] p-8 md:p-12 text-white flex flex-col md:flex-row items-center justify-between gap-6 shadow-lg">
            <div class="max-w-xl">
                <h2 class="text-2xl md:text-3xl font-extrabold mb-2">Bingung Pilih Klinik atau Perawatan yang Tepat?</h2>
                <p class="text-emerald-100 text-sm md:text-base leading-relaxed">
                    Konsultasikan kondisi anabulmu sekarang dengan AI Paw Assistant atau temukan lokasi fasilitas terdekat di Balikpapan.
                </p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="/chat" class="bg-white text-emerald-800 hover:bg-emerald-50 font-bold text-sm px-6 py-3.5 rounded-full shadow-sm transition">
                    Mulai Chat AI
                </a>
                <a href="/map" class="bg-emerald-800 hover:bg-emerald-900 text-white border border-emerald-500 font-semibold text-sm px-6 py-3.5 rounded-full transition">
                    Buka Peta
                </a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="border-t border-emerald-100 bg-white mt-8">
        <div class="max-w-7xl mx-auto px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-gray-500">
            <div class="flex items-center gap-2 font-bold text-emerald-700 text-sm">
                <i class="fa-solid fa-paw"></i> PawFinder Balikpapan
            </div>
            <p>© 2026 PawFinder. Dirancang untuk kenyamanan hewan peliharaan kesayanganmu.</p>
        </div>
    </footer>

</body>
</html>