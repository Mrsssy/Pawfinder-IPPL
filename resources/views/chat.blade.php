<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Paw Assistant - PawFinder</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

<div class="flex h-screen overflow-hidden">
    <!-- Sidebar Kiri (Menu Navigasi) -->
    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col justify-between hidden md:flex">
        <div class="p-6">
            <div class="flex items-center space-x-2 text-teal-600 font-bold text-xl mb-8">
                <span>🐾 PawFinder</span>
            </div>
            <nav class="space-y-2">
                <a href="/" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-600 hover:bg-gray-100 font-medium">
                    <span>Beranda</span>
                </a>
                <a href="{{ route('articles.index') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-600 hover:bg-gray-100 font-medium">
                    <span>Artikel</span>
                </a>
                <a href="/map" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-600 hover:bg-gray-100 font-medium">
                    <span>Peta Fasilitas</span>
                </a>
                <a href="/chat" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg bg-teal-50 text-teal-600 font-medium">
                    <span>AI Paw Assistant</span>
                </a>
                <a href="{{ route('profile.show') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-600 hover:bg-gray-100 font-medium">
                    <span>Profil</span>
                </a>
            </nav>
        </div>
        <div class="p-4 border-t border-gray-200 space-y-2">
            @auth
                <a href="{{ route('profile.show') }}" class="block px-4 py-1.5 text-xs font-semibold text-gray-600 hover:text-teal-600 truncate" title="Lihat Profil">
                    Halo, {{ Auth::user()->name }}
                </a>
            @endauth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg font-medium">
                    Keluar / Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Area Utama Chat (Tengah) -->
    <div class="flex-1 flex flex-col h-full bg-gray-50">
        <!-- Header Chat -->
        <div class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between shadow-sm">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full bg-teal-100 flex items-center justify-center text-teal-600 font-bold">
                    🤖
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">AI Paw Assistant</h2>
                    <p class="text-xs text-emerald-600 flex items-center">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block mr-1"></span> Tersedia 24/7
                    </p>
                </div>
            </div>
        </div>

        <!-- Container Pesan Chat -->
        <div class="flex-1 overflow-y-auto p-6 space-y-4">
            <!-- Pesan Sambutan Awal dari Bot -->
            <div class="flex justify-start">
                <div class="bg-white text-gray-800 p-4 rounded-xl shadow-sm max-w-lg border border-gray-100 whitespace-pre-line leading-relaxed">
                    Halo! Aku **Paw Assistant** 🐾<br>
                    Aku siap membantu kamu dengan berbagai pertanyaan seputar kesehatan hewan peliharaan, perawatan, gejala, dan rekomendasi fasilitas terdekat di Balikpapan. Apa yang bisa aku bantu hari ini?
                </div>
            </div>
        </div>

        <!-- Input Bar untuk Mengetik Pesan -->
        <div class="bg-white border-t border-gray-200 p-4">
            <div class="flex items-center space-x-2 max-w-4xl mx-auto">
                <input type="text" 
                       placeholder="Tulis pertanyaan seputar anabulmu..." 
                       class="flex-1 border border-gray-300 rounded-full px-5 py-3 focus:outline-none focus:border-teal-500 text-sm">
                <button type="button" 
                        class="bg-teal-600 hover:bg-teal-700 text-white rounded-full p-3 transition flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Panel Kanan (Informasi & Pertanyaan Cepat) -->
    <div class="w-80 bg-white border-l border-gray-200 p-6 hidden xl:block overflow-y-auto">
        <div class="bg-teal-50 border border-teal-100 rounded-2xl p-4 mb-6 text-center">
            <div class="text-2xl mb-2">✨</div>
            <h3 class="font-bold text-gray-800 text-sm mb-1">Paw Assistant</h3>
            <p class="text-xs text-gray-600">Asisten AI khusus perawatan & panduan kesehatan hewan peliharaan.</p>
        </div>

        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Pertanyaan Cepat</h4>
        <div class="space-y-2">
            <button onclick="quickAsk('Gejala kucing lesu & lemas')" class="w-full text-left text-xs bg-gray-50 hover:bg-teal-50 hover:text-teal-600 border border-gray-200 p-3 rounded-xl transition font-medium text-gray-700">
                Gejala kucing lesu & lemas →
            </button>
            <button onclick="quickAsk('Rekomendasi klinik Balikpapan')" class="w-full text-left text-xs bg-gray-50 hover:bg-teal-50 hover:text-teal-600 border border-gray-200 p-3 rounded-xl transition font-medium text-gray-700">
                Rekomendasi klinik Balikpapan →
            </button>
            <button onclick="quickAsk('Tempat grooming & salon pet')" class="w-full text-left text-xs bg-gray-50 hover:bg-teal-50 hover:text-teal-600 border border-gray-200 p-3 rounded-xl transition font-medium text-gray-700">
                Tempat grooming & salon pet →
            </button>
        </div>
    </div>
</div>

<!-- JavaScript AJAX Chat & Quick Ask -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chatInput = document.querySelector('input[type="text"]');
    const sendBtn = document.querySelector('button.bg-teal-600');
    const chatContainer = document.querySelector('.overflow-y-auto');

    function appendMessage(text, isUser = false) {
        const msgDiv = document.createElement('div');
        msgDiv.className = isUser ? 'flex justify-end' : 'flex justify-start';
        
        const bubble = document.createElement('div');
        bubble.className = isUser 
            ? 'bg-teal-700 text-white p-4 rounded-xl shadow-sm max-w-lg whitespace-pre-line text-sm' 
            : 'bg-white text-gray-800 p-4 rounded-xl shadow-sm max-w-lg border border-gray-100 whitespace-pre-line text-sm leading-relaxed';
        
        bubble.innerText = text;
        msgDiv.appendChild(bubble);
        chatContainer.appendChild(msgDiv);
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    function sendToServer(message) {
        if (!message.trim()) return;
        appendMessage(message, true);
        chatInput.value = '';

        fetch('{{ route("chat.send") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: message })
        })
        .then(response => response.json())
        .then(data => {
            appendMessage(data.reply, false);
        })
        .catch(error => {
            console.error('Error:', error);
            appendMessage('Maaf, terjadi masalah koneksi ke server.', false);
        });
    }

    sendBtn.addEventListener('click', function() {
        sendToServer(chatInput.value);
    });

    chatInput.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            sendToServer(chatInput.value);
        }
    });

    window.quickAsk = function(text) {
        sendToServer(text);
    }
});
</script>
</body>
</html>