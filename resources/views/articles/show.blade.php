<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article['title'] }} - PawFinder</title>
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
                <a href="{{ route('profile.show') }}" class="text-sm font-semibold text-gray-700 hover:text-emerald-700 bg-emerald-50/70 hover:bg-emerald-100 px-3.5 py-2 rounded-full transition flex items-center gap-2 mr-1">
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

    <!-- DETAIL ARTIKEL -->
    <main class="max-w-3xl mx-auto px-6 py-10">
        <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-800 bg-white border border-emerald-100 px-4 py-2 rounded-full shadow-sm mb-6 transition">
            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Artikel & Tips
        </a>

        <article class="bg-white rounded-3xl border border-emerald-50 shadow-sm overflow-hidden">
            <div class="bg-emerald-50/60 p-4 md:p-6 pb-0">
                <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" class="w-full h-64 md:h-80 object-cover rounded-2xl shadow-sm">
            </div>

            <div class="p-6 md:p-8">
                <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500 mb-3">
                    <span class="px-3.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 font-semibold">
                        {{ $article['category'] }}
                    </span>
                    <span>{{ $article['date'] }}</span>
                    <span>·</span>
                    <span>{{ $article['read_time'] }}</span>
                </div>

                <h1 class="text-2xl md:text-3xl font-black text-gray-900 mb-4 leading-tight">{{ $article['title'] }}</h1>
                <p class="text-gray-600 font-medium leading-relaxed mb-6 pb-6 border-b border-gray-100">{{ $article['excerpt'] }}</p>

                <div class="space-y-4 text-gray-700 text-sm md:text-base leading-relaxed">
                    @foreach ($article['content'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <!-- Banner Ajakan ke AI Assistant / Peta -->
                <div class="mt-8 p-5 rounded-2xl bg-emerald-50/80 border border-emerald-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-gray-900 text-sm">Butuh saran lebih lanjut untuk anabulmu?</h3>
                        <p class="text-xs text-gray-600 mt-0.5">Tanyakan langsung ke AI Paw Assistant atau temukan klinik hewan terdekat di Balikpapan.</p>
                    </div>
                    <a href="/chat" class="shrink-0 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold px-5 py-2.5 rounded-full shadow-sm transition">
                        Tanya AI Paw Assistant
                    </a>
                </div>
            </div>
        </article>
    </main>

</body>
</html>