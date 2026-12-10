<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NusantaraXR — Portal PraWisata AR & VR Indonesia')</title>
    @hasSection('meta')
        @yield('meta')
    @else
        <meta name="description" content="Portal PraWisata AR & VR Indonesia — Jelajahi destinasi wisata dalam Tur VR 360° dan WebAR 3D sebelum berkunjung, lalu pesan E-Ticket QR resmi.">
        <meta property="og:type" content="website">
        <meta property="og:title" content="NusantaraXR — Portal PraWisata AR & VR Indonesia">
        <meta property="og:description" content="Coba sebelum berkunjung lewat Tur VR 360° & WebAR 3D, lalu amankan E-Ticket QR resmi Anda.">
        <meta property="og:image" content="{{ asset('images/hero-nusantara.jpg') }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    @stack('head')
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col antialiased">
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-md shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('portal.index') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400 via-orange-500 to-teal-500 flex items-center justify-center shadow-md shadow-orange-500/20 group-hover:scale-105 transition">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                    </svg>
                </div>
                <div>
                    <span class="font-extrabold text-lg tracking-tight text-slate-900">Nusantara<span class="text-orange-500">XR</span></span>
                    <span class="hidden sm:block text-[11px] text-slate-500 leading-none">Portal PraWisata AR &amp; VR</span>
                </div>
            </a>

            <nav class="flex items-center gap-2 sm:gap-3 text-sm font-medium">
                <a href="{{ route('portal.index') }}" class="px-3 py-2 rounded-lg transition {{ request()->routeIs('portal.index') ? 'bg-amber-50 text-orange-600 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    {{ session('app_lang', 'id') === 'en' ? 'Destinations' : 'Destinasi' }}
                </a>
                @auth
                    @if(auth()->user()->hasRole('super_admin', 'destination_manager'))
                        <a href="{{ route('portal.analytics') }}" class="px-3 py-2 rounded-lg transition {{ request()->routeIs('portal.analytics') ? 'bg-amber-50 text-orange-600 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            {{ session('app_lang', 'id') === 'en' ? 'XR Analytics' : 'Analitik XR' }}
                        </a>
                    @endif
                    @if(auth()->user()->hasRole('super_admin', 'destination_manager', 'ticket_officer'))
                        <a href="{{ route('admin.index') }}" class="px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.*') ? 'bg-amber-50 text-orange-600 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            Panel Kerja
                        </a>
                    @endif
                    <a href="{{ route('portal.my_tickets') }}" class="hidden sm:inline-block px-3 py-2 rounded-lg transition {{ request()->routeIs('portal.my_tickets') ? 'bg-amber-50 text-orange-600 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        Tiket Saya
                    </a>
                @endauth
                <div class="hidden sm:flex items-center rounded-lg bg-slate-100 border border-slate-200 p-0.5 text-xs">
                    <a href="{{ route('portal.lang', 'id') }}" class="px-2 py-1 rounded {{ session('app_lang', 'id') === 'id' ? 'bg-orange-500 text-white font-bold shadow-sm' : 'text-slate-500' }}">ID</a>
                    <a href="{{ route('portal.lang', 'en') }}" class="px-2 py-1 rounded {{ session('app_lang', 'id') === 'en' ? 'bg-orange-500 text-white font-bold shadow-sm' : 'text-slate-500' }}">EN</a>
                </div>
                @auth
                    <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
                        <span class="hidden md:inline-block px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-orange-700 border border-amber-200">
                            {{ auth()->user()->roleLabel() }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-rose-50 hover:text-rose-600 text-slate-700 text-xs font-semibold transition">
                                Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 hover:brightness-105 text-white text-xs font-extrabold shadow-sm transition">
                        Masuk
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <div>
                <strong class="text-slate-800">NusantaraXR</strong> — Portal PraWisata AR &amp; VR Indonesia (WebVR 360° + WebAR sebelum berkunjung).
            </div>
            <div>
                Laravel {{ app()->version() }} &bull; Terintegrasi XAMPP MariaDB &bull; Sumber Data: Kemenparekraf, InJourney, UNESCO, TNBTS
            </div>
        </div>
    </footer>

    {{-- Floating AI PraWisata Chatbot Widget --}}
    @php $chatEn = session('app_lang', 'id') === 'en'; @endphp
    <div id="nxr-chatbot-root" class="fixed bottom-5 right-5 z-50 no-print">
        <button id="nxr-chat-toggle" type="button" onclick="toggleNxrChat()"
                class="flex items-center gap-2 px-4 py-3 rounded-full bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-bold text-sm shadow-xl shadow-orange-500/30 transition hover:-translate-y-0.5">
            <span>💬</span>
            <span class="hidden sm:inline">{{ $chatEn ? 'Pre-Visit AI Assistant' : 'Asisten PraWisata AI' }}</span>
        </button>

        <div id="nxr-chat-panel" class="hidden w-[340px] sm:w-[390px] max-w-[calc(100vw-2rem)] bg-white border border-slate-200 rounded-2xl shadow-2xl overflow-hidden flex flex-col mt-3" style="height: 490px;">
            {{-- Header --}}
            <div class="bg-gradient-to-r from-amber-500 to-orange-500 px-4 py-3 text-white flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center text-lg">🤖</span>
                    <div>
                        <div class="font-extrabold text-sm leading-tight">{{ $chatEn ? 'Pre-Visit AI Assistant' : 'Asisten PraWisata AI' }}</div>
                        <div class="text-[11px] text-amber-100">{{ $chatEn ? 'VR/AR · Directions · Tickets · FAQ' : 'Produk VR/AR · Rute · Tiket · FAQ' }}</div>
                    </div>
                </div>
                <div class="flex items-center gap-1.5">
                    <button type="button" onclick="clearNxrChat()" title="{{ $chatEn ? 'Clear chat history' : 'Hapus riwayat chat' }}" class="w-7 h-7 rounded-lg bg-white/15 hover:bg-white/25 text-white text-xs flex items-center justify-center">🗑️</button>
                    <button type="button" onclick="toggleNxrChat()" class="w-7 h-7 rounded-lg bg-white/15 hover:bg-white/25 text-white font-bold text-sm flex items-center justify-center">✕</button>
                </div>
            </div>

            {{-- Messages --}}
            <div id="nxr-chat-messages" class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-50 text-xs">
                <div class="bg-white border border-slate-200 rounded-2xl rounded-tl-sm p-3 text-slate-700 shadow-sm leading-relaxed">
                    @if($chatEn)
                        Hello! I'm the <strong>NusantaraXR Pre-Visit AI Assistant</strong>. Ask about destinations, Google Maps directions, 360° VR tours, 3D WebAR, ticket prices, or FAQs!
                    @else
                        Halo! Saya <strong>Asisten PraWisata AI NusantaraXR</strong>. Tanyakan tentang destinasi wisata, rute Google Maps (<em>how to get there</em>), tur VR 360°, WebAR 3D, harga tiket, atau FAQ!
                    @endif
                </div>
                <div class="flex flex-wrap gap-1.5" id="nxr-quick-chips">
                    <button type="button" onclick="sendQuickChat('{{ $chatEn ? 'How do I get to Candi Borobudur?' : 'Cara menuju Candi Borobudur?' }}')" class="px-2.5 py-1.5 rounded-full bg-amber-50 hover:bg-amber-100 border border-amber-200 text-orange-700 font-semibold transition">📍 {{ $chatEn ? 'Borobudur Route' : 'Rute Borobudur' }}</button>
                    <button type="button" onclick="sendQuickChat('{{ $chatEn ? 'Do I need a VR headset?' : 'Apakah harus punya headset VR?' }}')" class="px-2.5 py-1.5 rounded-full bg-teal-50 hover:bg-teal-100 border border-teal-200 text-teal-700 font-semibold transition">🥽 {{ $chatEn ? 'VR Headset Required?' : 'Wajib Headset VR?' }}</button>
                    <button type="button" onclick="sendQuickChat('{{ $chatEn ? 'How do I book tickets?' : 'Bagaimana cara pesan tiket?' }}')" class="px-2.5 py-1.5 rounded-full bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 font-semibold transition">🎟️ {{ $chatEn ? 'How to Book' : 'Cara Pesan Tiket' }}</button>
                </div>
            </div>

            {{-- Input --}}
            <form id="nxr-chat-form" onsubmit="submitNxrChat(event)" class="p-3 bg-white border-t border-slate-200 flex items-center gap-2">
                <input id="nxr-chat-input" type="text" required maxlength="500" placeholder="{{ $chatEn ? 'Type your question...' : 'Tulis pertanyaan Anda...' }}"
                       class="flex-1 px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs text-slate-800 focus:border-orange-400 focus:bg-white focus:outline-none">
                <button id="nxr-chat-send" type="submit" class="px-3.5 py-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-xs transition shrink-0">
                    {{ $chatEn ? 'Send' : 'Kirim' }}
                </button>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const STORAGE_KEY = 'nxr_chat_history_v1';
            const chatHistory = JSON.parse(sessionStorage.getItem(STORAGE_KEY) || '[]');
            const endpoint = @json(parse_url(route('portal.chatbot'), PHP_URL_PATH));
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            function detectCurrentSlug() {
                const match = window.location.pathname.match(/\/(?:destinasi|vr|ar|brosur)\/([a-z0-9-]+)/i);
                return match ? match[1] : null;
            }

            window.toggleNxrChat = function () {
                const panel = document.getElementById('nxr-chat-panel');
                const toggle = document.getElementById('nxr-chat-toggle');
                const isHidden = panel.classList.contains('hidden');
                panel.classList.toggle('hidden', !isHidden);
                toggle.classList.toggle('hidden', isHidden);
                if (isHidden) {
                    const box = document.getElementById('nxr-chat-messages');
                    box.scrollTop = box.scrollHeight;
                    setTimeout(() => document.getElementById('nxr-chat-input')?.focus(), 50);
                }
            };

            window.clearNxrChat = function () {
                chatHistory.length = 0;
                sessionStorage.removeItem(STORAGE_KEY);
                const box = document.getElementById('nxr-chat-messages');
                const firstGreeting = box.firstElementChild?.outerHTML || '';
                const quickChips = document.getElementById('nxr-quick-chips')?.outerHTML || '';
                box.innerHTML = firstGreeting + quickChips;
            };

            window.sendQuickChat = function (text) {
                const input = document.getElementById('nxr-chat-input');
                input.value = text;
                document.getElementById('nxr-chat-form').dispatchEvent(new Event('submit', { cancelable: true }));
            };

            function formatBotText(text) {
                let html = text
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;');
                const mdLinks = [];
                html = html.replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/g, function (_, label, url) {
                    const token = '%%NXR_LINK_' + mdLinks.length + '%%';
                    mdLinks.push('<a href="' + url + '" target="_blank" rel="noopener" class="text-orange-600 font-semibold underline hover:text-orange-700">' + label + '</a>');
                    return token;
                });
                html = html
                    .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
                    .replace(/(https?:\/\/[^\s)<]+)/g, '<a href="$1" target="_blank" rel="noopener" class="text-orange-600 underline break-all">$1</a>')
                    .replace(/\n/g, '<br>');
                mdLinks.forEach((tag, idx) => {
                    html = html.replace('%%NXR_LINK_' + idx + '%%', tag);
                });
                return html;
            }

            function appendMessage(role, text) {
                const box = document.getElementById('nxr-chat-messages');
                const div = document.createElement('div');
                if (role === 'user') {
                    div.className = 'ml-auto max-w-[85%] bg-orange-500 text-white rounded-2xl rounded-tr-sm p-3 shadow-sm leading-relaxed';
                    div.textContent = text;
                } else {
                    div.className = 'mr-auto max-w-[92%] bg-white border border-slate-200 text-slate-700 rounded-2xl rounded-tl-sm p-3 shadow-sm leading-relaxed';
                    div.innerHTML = formatBotText(text);
                }
                box.appendChild(div);
                box.scrollTop = box.scrollHeight;
                return div;
            }

            // Restore persisted messages across page navigation
            if (chatHistory.length > 0) {
                chatHistory.forEach(item => appendMessage(item.role, item.text));
            }

            window.submitNxrChat = async function (e) {
                e.preventDefault();
                const input = document.getElementById('nxr-chat-input');
                const sendBtn = document.getElementById('nxr-chat-send');
                const msg = input.value.trim();
                if (!msg) return;

                input.value = '';
                appendMessage('user', msg);
                const loading = appendMessage('model', 'Sedang mengetik...');
                sendBtn.disabled = true;

                try {
                    const res = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify({
                            message: msg,
                            history: chatHistory.slice(-6),
                            current_slug: detectCurrentSlug()
                        })
                    });
                    const data = await res.json();
                    const reply = data.reply || 'Maaf, terjadi kendala saat memproses pertanyaan Anda.';
                    loading.innerHTML = formatBotText(reply);
                    chatHistory.push({ role: 'user', text: msg }, { role: 'model', text: reply });
                    sessionStorage.setItem(STORAGE_KEY, JSON.stringify(chatHistory.slice(-20)));
                } catch (err) {
                    loading.textContent = 'Maaf, gagal terhubung ke asisten. Silakan coba lagi.';
                } finally {
                    sendBtn.disabled = false;
                    const box = document.getElementById('nxr-chat-messages');
                    box.scrollTop = box.scrollHeight;
                }
            };
        })();
    </script>

    @stack('scripts')
</body>
</html>
