<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun - PawFinder</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-slate-800 antialiased">
    <div class="grid min-h-screen grid-cols-1 lg:grid-cols-2">
        {{-- Kolom Kiri: Form Login --}}
        <div class="flex flex-col justify-center bg-white px-6 py-12 sm:px-12 lg:px-20">
            <div class="mx-auto w-full max-w-md">
                <a href="{{ url('/') }}" class="mb-8 inline-flex items-center gap-2 text-2xl font-bold tracking-tight text-[#0b6e4f]">
                    <span>🐾</span>
                    <span>PawFinder</span>
                </a>

                <h1 class="text-3xl font-bold text-slate-900">Selamat Datang Kembali</h1>
                <p class="mt-2 text-sm text-slate-500">
                    Silakan masukkan akun Anda untuk melanjutkan
                </p>

                @if (session('status'))
                    <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ url('/login') }}" class="mt-6 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">
                            Email
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="nama@email.com"
                            class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0b6e4f] focus:outline-none focus:ring-2 focus:ring-[#0b6e4f]/20"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">
                            Password
                        </label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            placeholder="••••••••"
                            class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0b6e4f] focus:outline-none focus:ring-2 focus:ring-[#0b6e4f]/20"
                        >
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="inline-flex cursor-pointer items-center gap-2 text-slate-600">
                            <input
                                type="checkbox"
                                name="remember"
                                class="h-4 w-4 rounded border-slate-300 text-[#0b6e4f] focus:ring-[#0b6e4f]"
                            >
                            <span>Ingat saya</span>
                        </label>

                        <a
                            href="{{ route('password.request') }}"
                            class="relative z-10 font-medium text-[#0b6e4f] hover:underline"
                        >
                            Lupa Password?
                        </a>
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-[#0b6e4f] px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#095940]"
                    >
                        Masuk Akun
                    </button>
                </form>

                <p class="mt-8 text-center text-sm text-slate-500">
                    Belum punya akun?
                    <a href="{{ url('/register') }}" class="font-semibold text-[#0b6e4f] hover:underline">
                        Daftar sekarang
                    </a>
                </p>
            </div>
        </div>

        {{-- Kolom Kanan: Panel Visual PawFinder --}}
        <div class="hidden flex-col justify-center bg-[#879884] px-12 py-12 text-white lg:flex xl:px-16">
            <div class="mx-auto w-full max-w-lg">
                <div class="text-5xl font-serif leading-none text-white/60">“</div>
                <h2 class="mt-2 text-4xl font-bold leading-tight tracking-tight text-white">
                    We Love The Pet Like You Love The Pet
                </h2>
                <p class="mt-4 text-base leading-relaxed text-white/90">
                    Temukan klinik terbaik, grooming terpercaya, dan konsultasi kesehatan hewan peliharaan bersama PawFinder.
                </p>
            </div>
        </div>
    </div>
</body>
</html>