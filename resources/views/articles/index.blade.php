<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel & Tips - PawFinder</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#f8faf8] font-sans text-gray-800 min-h-screen">

    <!-- NAVBAR -->
    <nav class="flex items-center justify-between px-8 py-5 bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-emerald-50">
        <a href="/" class="flex items-center gap-2 text-emerald-700 font-extrabold text-2xl tracking-tight">
            <i class="fa-solid fa-paw text-2xl text-emerald-600"></i> PawFinder
        </a>
        <div class="hidden md:flex items-center gap-8 font-medium text-sm text-gray-600">
            <a href="/" class="hover:text-emerald-600 transition">Beranda</a>
            <a href="{{ route('articles.index') }}" class="text-emerald-700 font-bold border-b-2 border-emerald-600 pb-1">Artikel</a>
            <a href="/map" class="hover:text-emerald-600 transition">Peta Fasilitas</a>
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

    <!-- KONTEN ARTIKEL & TIPS -->
    <main class="max-w-7xl mx-auto px-6 py-10">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
            <div>
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-100 px-3 py-1 rounded-full mb-2">
                    <i class="fa-solid fa-book-open text-emerald-600"></i> Edukasi Anabul
                </span>
                <h1 class="text-3xl md:text-4xl font-black text-gray-900 tracking-tight">Artikel & Tips</h1>
                <p class="text-sm text-gray-600 mt-1">Tips, edukasi, dan informasi seputar perawatan hewan peliharaan di Balikpapan 🐾</p>
            </div>
            <a href="{{ route('articles.index', ['category' => 'Semua']) }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 inline-flex items-center gap-1.5">
                <span>Lihat Semua</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <!-- Filter Kategori Pills -->
        <div class="flex flex-wrap items-center gap-2.5 mb-8">
            @foreach ($categories as $cat)
                @php
                    $isActive = $selectedCategory === $cat;
                    $url = $cat === 'Semua' ? route('articles.index') : route('articles.index', ['category' => $cat]);
                @endphp
                <a href="{{ $url }}"
                   class="px-5 py-2 rounded-full text-xs font-semibold transition {{ $isActive ? 'bg-emerald-700 text-white shadow-md' : 'bg-white text-gray-600 border border-emerald-100 hover:bg-emerald-50 hover:text-emerald-700' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        <!-- Grid Kartu Artikel -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($articles as $article)
                <a href="{{ route('articles.show', $article['slug']) }}"
                   class="group bg-white rounded-3xl border border-emerald-50 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                    <div class="h-48 w-full overflow-hidden bg-emerald-50/50 relative">
                        <img src="{{ $article['image'] }}"
                             alt="{{ $article['title'] }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-3.5 left-3.5 bg-white/95 backdrop-blur-sm text-emerald-700 border border-emerald-100 text-xs font-semibold px-3.5 py-1 rounded-full shadow-sm">
                            {{ $article['category'] }}
                        </span>
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h2 class="font-bold text-gray-900 text-lg group-hover:text-emerald-700 transition leading-snug mb-2">
                                {{ $article['title'] }}
                            </h2>
                            <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed mb-4">
                                {{ $article['excerpt'] }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between pt-3.5 border-t border-gray-100 text-xs text-gray-400">
                            <span class="flex items-center gap-1.5">
                                <i class="fa-regular fa-calendar text-emerald-600"></i>
                                {{ $article['date'] }} · {{ $article['read_time'] }}
                            </span>
                            <span class="w-7 h-7 rounded-full bg-emerald-50 text-emerald-700 group-hover:bg-emerald-700 group-hover:text-white flex items-center justify-center transition">
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full bg-white rounded-3xl p-10 text-center border border-emerald-50 text-gray-500">
                    Belum ada artikel pada kategori ini.
                </div>
            @endforelse
        </div>
    </main>

</body>
</html>