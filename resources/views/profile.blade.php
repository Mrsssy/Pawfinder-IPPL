<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna - PawFinder</title>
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
            <a href="{{ route('articles.index') }}" class="hover:text-emerald-600 transition">Artikel</a>
            <a href="/map" class="hover:text-emerald-600 transition">Peta Fasilitas</a>
            <a href="/chat" class="hover:text-emerald-600 transition">AI Paw Assistant</a>
            <a href="{{ route('profile.show') }}" class="text-emerald-700 font-bold border-b-2 border-emerald-600 pb-1">Profil</a>
        </div>
        <div class="flex items-center gap-3">
            @auth
                <a href="{{ route('profile.show') }}" class="text-sm font-semibold text-emerald-700 bg-emerald-100 px-3.5 py-2 rounded-full transition flex items-center gap-2 mr-1" title="Lihat Profil Saya">
                    <i class="fa-solid fa-circle-user text-emerald-600 text-base"></i>
                    <span>Halo, {{ Auth::user()->name }}</span>
                </a>
                <form action="/logout" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-sm font-semibold text-red-500 hover:text-red-600 border border-red-200 px-4 py-2 rounded-full transition">
                        Keluar <i class="fa-solid fa-right-from-bracket ml-1"></i>
                    </button>
                </form>
            @endauth
        </div>
    </nav>

    <!-- KONTEN PROFIL -->
    <main class="max-w-2xl mx-auto px-4 py-10">
        <div class="bg-white rounded-3xl shadow-sm border border-emerald-50 p-6 md:p-8">
            <div class="flex items-center justify-between border-b border-gray-100 pb-5 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Profil Saya</h1>
                    <p class="text-sm text-gray-500 mt-1">Informasi akun yang terdaftar di PawFinder</p>
                </div>
                <span class="px-3.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-full border border-emerald-100">
                    Akun Aktif
                </span>
            </div>

            @if (session('success'))
                <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    <i class="fa-solid fa-circle-check mr-1.5"></i> {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password Saat Ini</label>
                    <input type="password" value="••••••••••••" disabled
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-100 text-gray-500 cursor-not-allowed">
                    <p class="text-xs text-gray-400 mt-1">Demi keamanan, password terenkripsi dan tidak ditampilkan. Isi kolom di bawah hanya jika ingin mengganti password.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password Baru (Opsional)</label>
                        <input type="password" name="password" placeholder="Minimal 6 karakter"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100">
                    <button type="submit"
                        class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm rounded-full shadow-sm transition">
                        <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan Perubahan
                    </button>
                </div>
            </form>

            <!-- TOMBOL LOGOUT -->
            <form action="/logout" method="POST" class="mt-6 pt-5 border-t border-gray-100 flex items-center justify-between">
                @csrf
                <span class="text-sm text-gray-500">Ingin keluar dari akun ini?</span>
                <button type="submit"
                    class="px-5 py-2.5 bg-red-500 hover:bg-red-600 text-white font-semibold text-sm rounded-full shadow-sm transition">
                    Logout <i class="fa-solid fa-right-from-bracket ml-1"></i>
                </button>
            </form>
        </div>
    </main>

</body>
</html>