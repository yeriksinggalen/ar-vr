@extends('layouts.app')

@section('title', 'NusantaraXR — Portal PraWisata AR & VR Indonesia')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endpush

@section('content')
@php $isEn = session('app_lang', 'id') === 'en'; @endphp

{{-- Hero Section (Bright Sunlit Tourism Style) --}}
<section class="relative overflow-hidden border-b border-slate-200 bg-gradient-to-br from-amber-50 via-white to-teal-50">
    <img src="{{ asset('images/hero-nusantara.jpg') }}" alt="Pesona Wisata Indonesia" fetchpriority="high" decoding="async" class="absolute inset-0 w-full h-full object-cover opacity-20">
    <div class="absolute inset-0 bg-gradient-to-r from-white/95 via-white/85 to-white/60 pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16 relative">
        <div class="grid lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-100 border border-amber-200 text-orange-700 text-xs font-bold">
                    <span>✨</span> {{ $isEn ? 'Indonesian Pre-Visit AR & VR Tourism Portal' : 'Portal PraWisata AR & VR Indonesia' }}
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-900 leading-tight">
                    {{ $isEn ? 'Explore the Beauty of Indonesia in' : 'Jelajahi Keindahan Indonesia dalam' }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-amber-500">Virtual Reality 360°</span> &amp; <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-600 to-cyan-600">Augmented Reality</span>
                </h1>
                <p class="text-slate-600 text-base sm:text-lg max-w-2xl leading-relaxed">
                    {{ $isEn
                        ? 'An integrated destination marketing platform covering Nature, Heritage & Culture, Museums, Tourism Villages, and Resorts. Experience immersive virtual tours before visiting and book tickets directly.'
                        : 'Platform pemasaran destinasi wisata terpadu mencakup Wisata Alam, Situs Budaya & Sejarah, Museum, Desa Wisata, hingga Resor. Rasakan tur virtual imersif sebelum berkunjung dan pesan tiket langsung dari portal.' }}
                </p>
                <div class="flex flex-wrap gap-3 pt-1">
                    @if($destinations->first())
                    <a href="{{ route('portal.vr', $destinations->first()->slug) }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 text-white font-bold text-sm shadow-lg shadow-orange-500/25 hover:brightness-105 transition">
                        <span>🥽</span> {{ $isEn ? 'Start VR 360° Tour' : 'Mulai Tur VR 360°' }}
                    </a>
                    <a href="{{ route('portal.ar', $destinations->first()->slug) }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white hover:bg-teal-50 text-teal-700 border border-teal-200 font-bold text-sm shadow-sm transition">
                        <span>📱</span> {{ $isEn ? 'Try 3D Camera WebAR' : 'Coba WebAR Kamera 3D' }}
                    </a>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-5 grid grid-cols-2 gap-4">
                <div class="p-5 rounded-2xl bg-white/95 border border-slate-200/80 shadow-md">
                    <div class="text-xs text-slate-500 font-medium">Destinasi Terdaftar</div>
                    <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['total_destinations'] }}</div>
                    <div class="text-xs text-emerald-600 font-semibold mt-1">5 Kategori Lengkap</div>
                </div>
                <div class="p-5 rounded-2xl bg-white/95 border border-slate-200/80 shadow-md">
                    <div class="text-xs text-slate-500 font-medium">Sesi Tur VR 360°</div>
                    <div class="text-3xl font-extrabold text-orange-500 mt-1">{{ $stats['total_vr_sessions'] }}</div>
                    <div class="text-xs text-slate-500 mt-1">WebXR &amp; Browser</div>
                </div>
                <div class="p-5 rounded-2xl bg-white/95 border border-slate-200/80 shadow-md">
                    <div class="text-xs text-slate-500 font-medium">Sesi Preview AR</div>
                    <div class="text-3xl font-extrabold text-teal-600 mt-1">{{ $stats['total_ar_sessions'] }}</div>
                    <div class="text-xs text-slate-500 mt-1">3D &amp; Kamera Langsung</div>
                </div>
                <div class="p-5 rounded-2xl bg-white/95 border border-slate-200/80 shadow-md">
                    <div class="text-xs text-slate-500 font-medium">Reservasi Tiket</div>
                    <div class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $stats['total_bookings'] }}</div>
                    <div class="text-xs text-slate-500 mt-1">Konversi Pemasaran</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Why NusantaraXR & XR Experience Showcase --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-6 space-y-8">
    <div class="text-center max-w-3xl mx-auto space-y-2">
        <span class="inline-block px-3 py-1 rounded-full bg-teal-50 border border-teal-200 text-teal-700 text-xs font-bold">
            {{ $isEn ? 'TRY BEFORE YOU TRAVEL' : 'COBA SEBELUM BERKUNJUNG' }}
        </span>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
            {{ $isEn ? 'Why Explore & Book Tickets on NusantaraXR?' : 'Mengapa Jelajah & Beli Tiket di NusantaraXR?' }}
        </h2>
        <p class="text-sm text-slate-600">
            {{ $isEn
                ? 'Experience destinations in 360° VR or mobile AR first, then secure official entry tickets with instant QR E-Tickets.'
                : 'Rasakan dulu suasana destinasi lewat headset VR 360° atau kamera HP Anda, lalu amankan tiket masuk resmi dengan E-Ticket QR instan.' }}
        </p>
    </div>

    <div class="grid lg:grid-cols-12 gap-6 items-stretch">
        {{-- Visual Showcase Cards --}}
        <div class="lg:col-span-7 grid sm:grid-cols-2 gap-5">
            <div class="rounded-2xl bg-white border border-slate-200 overflow-hidden flex flex-col shadow-md">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ asset('images/promo-vr-tourist.jpg') }}" alt="Wisatawan menggunakan headset VR" loading="lazy" decoding="async" class="w-full h-full object-cover">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-orange-500 text-white text-[11px] font-extrabold shadow">
                        🥽 VR Headset &amp; Browser 360°
                    </span>
                </div>
                <div class="p-5 space-y-2 flex-1">
                    <h3 class="font-bold text-slate-900 text-base">{{ $isEn ? 'Immersive Virtual Preview' : 'Tur Virtual Sebelum Berangkat' }}</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        {{ $isEn
                            ? 'Works on Meta Quest/Oculus headsets and any smartphone or laptop browser. Inspect viewpoints, history, and ticket info in 360°.'
                            : 'Kompatibel dengan headset VR (Meta Quest/Oculus) maupun langsung dari browser HP & laptop. Cek spot terbaik sebelum membeli tiket.' }}
                    </p>
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-slate-200 overflow-hidden flex flex-col shadow-md">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ asset('images/promo-ar-mobile.jpg') }}" alt="Wisatawan memindai brosur wisata dengan WebAR" loading="lazy" decoding="async" class="w-full h-full object-cover">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-teal-600 text-white text-[11px] font-extrabold shadow">
                        📱 WebAR Tanpa Instal Aplikasi
                    </span>
                </div>
                <div class="p-5 space-y-2 flex-1">
                    <h3 class="font-bold text-slate-900 text-base">{{ $isEn ? '3D Landmark & AR Brochure' : 'Miniatur 3D & Brosur Interaktif' }}</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        {{ $isEn
                            ? 'Place 3D Indonesian landmarks on your desk via phone camera, take AR postcards, or scan printed tourism brochures.'
                            : 'Tampilkan miniatur 3D candi & destinasi lewat kamera HP tanpa instal aplikasi tambahan, lengkap dengan fitur Foto AR.' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- 4 Key Benefits & 3-Step Flow --}}
        <div class="lg:col-span-5 rounded-2xl bg-white border border-slate-200 p-6 flex flex-col justify-between space-y-5 shadow-md">
            <div class="space-y-3.5">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-200 flex items-center justify-center shrink-0 font-bold">✓</div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">{{ $isEn ? 'Official Transparent Pricing' : 'Tarif Resmi & Transparan' }}</h4>
                        <p class="text-xs text-slate-600">{{ $isEn ? 'Direct rates aligned with TNBTS, InJourney, and official regional managers—no hidden fees.' : 'Mengacu langsung pada tarif resmi pengelola (InJourney, TNBTS, Balai Taman Nasional & Desa Adat) tanpa biaya tersembunyi.' }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-orange-600 border border-amber-200 flex items-center justify-center shrink-0 font-bold">⚡</div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">{{ $isEn ? 'Instant QR E-Ticket' : 'E-Ticket QR Instan & Cepat' }}</h4>
                        <p class="text-xs text-slate-600">{{ $isEn ? 'Receive a scannable QR code immediately after booking—skip ticket counter queues.' : 'Langsung terbit kode QR unik begitu reservasi selesai, siap dipindai petugas loket tanpa antre lama.' }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 border border-teal-200 flex items-center justify-center shrink-0 font-bold">🌿</div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">{{ $isEn ? 'Supports Conservation & Local Villages' : 'Dukung Konservasi & Desa Wisata' }}</h4>
                        <p class="text-xs text-slate-600">{{ $isEn ? 'Every booking directly supports local heritage preservation and community-based tourism.' : 'Setiap pemesanan resmi berkontribusi langsung pada pelestarian cagar budaya, taman nasional, dan ekonomi desa wisata.' }}</p>
                    </div>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200">
                <div class="text-[11px] font-bold uppercase tracking-wider text-orange-600 mb-2">{{ $isEn ? '3 Easy Steps' : '3 Langkah Mudah Berkunjung' }}</div>
                <div class="grid grid-cols-3 gap-2 text-center text-[11px] font-semibold text-slate-700">
                    <div class="p-2 rounded-lg bg-white border border-amber-100 shadow-sm">1. Jelajah VR / AR</div>
                    <div class="p-2 rounded-lg bg-white border border-amber-100 shadow-sm">2. Pesan Tiket</div>
                    <div class="p-2 rounded-lg bg-white border border-amber-100 shadow-sm">3. Scan QR di Lokasi</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Filter & Search --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-8">
        <div class="flex flex-wrap gap-2">
            @php
                $tabs = [
                    'semua' => $isEn ? 'All Destinations' : 'Semua Destinasi',
                    'alam' => $isEn ? 'Nature' : 'Wisata Alam',
                    'budaya' => $isEn ? 'Culture & Heritage' : 'Budaya & Sejarah',
                    'museum' => 'Museum',
                    'desa_wisata' => $isEn ? 'Tourism Village' : 'Desa Wisata',
                    'resor' => $isEn ? 'Resorts & Hotels' : 'Resor & Hotel',
                ];
            @endphp
            @foreach($tabs as $key => $label)
                <a href="{{ route('portal.index', array_filter(['kategori' => $key, 'cari' => $search])) }}"
                   class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold border transition {{ $category === $key ? 'bg-orange-500 text-white border-orange-500 shadow-md shadow-orange-500/20' : 'bg-white text-slate-600 border-slate-200 hover:border-orange-300 hover:text-slate-900' }}">
                    {{ $label }}
                    <span class="ml-1.5 px-1.5 py-0.5 rounded-md text-[11px] {{ $category === $key ? 'bg-white/25 text-white' : 'bg-slate-100 text-slate-500' }}">
                        {{ $categoryCounts[$key] ?? 0 }}
                    </span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('portal.index') }}" class="flex items-center gap-2 w-full lg:w-80">
            @if($category !== 'semua')
                <input type="hidden" name="kategori" value="{{ $category }}">
            @endif
            <input type="text" name="cari" value="{{ $search }}" placeholder="Cari destinasi atau provinsi..."
                   class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-400 shadow-sm">
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition shadow-sm">
                Cari
            </button>
        </form>
    </div>

    {{-- Destinations Grid --}}
    @if($destinations->isEmpty())
        <div class="text-center py-16 rounded-2xl bg-white border border-slate-200 shadow-sm">
            <p class="text-slate-500 text-base">Tidak ada destinasi yang cocok dengan pencarian Anda.</p>
            <a href="{{ route('portal.index') }}" class="inline-block mt-4 px-4 py-2 rounded-xl bg-orange-500 text-white font-semibold text-sm">Reset Filter</a>
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($destinations as $dest)
                <article class="group rounded-2xl bg-white border border-slate-200 overflow-hidden flex flex-col hover:border-orange-300 hover:shadow-xl transition shadow-sm">
                    {{-- Visual Banner --}}
                    <div class="relative h-48 bg-gradient-to-br {{ $dest->thumbnail_gradient }} p-5 flex flex-col justify-between overflow-hidden">
                        <img src="{{ $dest->thumbnailUrl() }}" alt="{{ $dest->name }}" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/25 to-slate-950/40"></div>
                        <div class="flex items-start justify-between gap-2 relative z-10">
                            <span class="px-2.5 py-1 rounded-lg bg-white/90 backdrop-blur-sm text-slate-800 text-xs font-bold shadow-sm">
                                {{ $dest->category_label }}
                            </span>
                            <a href="{{ route('portal.show', $dest->slug) }}#ulasan" class="px-2.5 py-1 rounded-lg bg-white/90 hover:bg-white backdrop-blur-sm text-orange-600 text-xs font-extrabold shadow-sm transition">
                                ★ {{ number_format($dest->rating, 1) }} ({{ $dest->reviews_count }})
                            </a>
                        </div>
                        <div class="relative z-10">
                            @if($dest->unesco_status)
                                <span class="inline-block px-2 py-0.5 rounded bg-amber-400 text-slate-950 text-[10px] font-extrabold mb-1">
                                    {{ $dest->unesco_status }}
                                </span>
                            @endif
                            <h2 class="text-xl font-extrabold text-white leading-snug drop-shadow">{{ $dest->name }}</h2>
                            <p class="text-xs text-white/90">{{ $dest->city }}, {{ $dest->province }}</p>
                        </div>
                    </div>

                    {{-- Body --}}
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <p class="text-sm font-bold text-orange-600 leading-snug">{{ $dest->tagline }}</p>
                            <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">{{ $dest->description }}</p>
                        </div>

                        <div class="space-y-3 pt-3 border-t border-slate-100">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500">Tiket WNI: <strong class="text-emerald-600">{{ $dest->formattedDomesticPrice() }}</strong></span>
                                <span class="text-slate-500">{{ $dest->hotspots_count }} Hotspot VR</span>
                            </div>

                            <div class="grid grid-cols-3 gap-2">
                                <a href="{{ route('portal.show', $dest->slug) }}"
                                   class="text-center py-2 px-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                                    Info &amp; Tiket
                                </a>
                                <a href="{{ route('portal.vr', $dest->slug) }}"
                                   class="text-center py-2 px-2 rounded-xl bg-amber-50 hover:bg-orange-500 text-orange-600 hover:text-white border border-amber-200 text-xs font-bold transition">
                                    🥽 VR 360°
                                </a>
                                <a href="{{ route('portal.ar', $dest->slug) }}"
                                   class="text-center py-2 px-2 rounded-xl bg-teal-50 hover:bg-teal-600 text-teal-700 hover:text-white border border-teal-200 text-xs font-bold transition">
                                    📱 AR 3D
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

{{-- Interactive Nusantara Map --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-md">
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">🗺️ Peta Interaktif Destinasi Nusantara</h2>
                <p class="text-xs text-slate-500">Klik penanda lokasi untuk melihat informasi dan langsung masuk ke Tur VR 360° atau WebAR.</p>
            </div>
            <span class="text-xs text-orange-600 font-bold">{{ $destinations->count() }} Lokasi Terpetakan</span>
        </div>
        <div id="nusantara-map" class="w-full h-80 sm:h-96 z-10"></div>
    </div>
</section>

{{-- FAQ & Visitor Policies --}}
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-8 space-y-5">
    <div class="text-center space-y-1.5">
        <h2 class="text-2xl font-extrabold text-slate-900">
            {{ $isEn ? 'Frequently Asked Questions (FAQ)' : 'Pertanyaan Umum & Kebijakan Kunjungan' }}
        </h2>
        <p class="text-xs text-slate-500">
            {{ $isEn ? 'Everything you need to know about VR/AR previews and official ticket booking.' : 'Informasi penting seputar penggunaan tur VR/AR dan pemesanan tiket resmi.' }}
        </p>
    </div>

    <div class="space-y-3">
        @php
            $faqs = $isEn ? [
                ['q' => 'Do I need a VR headset (Meta Quest/Oculus) to try the 360° tour?', 'a' => 'No. You can explore every 360° virtual tour directly from your smartphone or laptop browser. If you own a VR headset, simply click "Mode Headset VR" inside the tour.'],
                ['q' => 'How does WebAR work without installing an app?', 'a' => 'WebAR runs directly inside your mobile or desktop browser using Three.js and WebGL. Enable the camera button to place 3D landmarks in your room and take AR postcards.'],
                ['q' => 'Why should I book tickets online here before visiting?', 'a' => 'Popular sites like Borobudur structure climb, Mount Bromo, and Kawah Ijen enforce daily visitor quotas. Booking early guarantees your slot at official prices and gives you an instant QR E-Ticket.'],
                ['q' => 'How is my E-Ticket verified at the destination gate?', 'a' => 'After completing QRIS/Virtual Account payment, your QR E-Ticket is issued immediately. Show the QR code to our Ticket Officer at the entrance for instant check-in.'],
            ] : [
                ['q' => 'Apakah harus punya headset VR (Oculus/Meta Quest) untuk mencoba tur 360°?', 'a' => 'Tidak wajib. Anda bisa langsung menjelajahi seluruh tur virtual 360° dari browser HP atau laptop. Jika memiliki headset VR, cukup klik tombol "Mode Headset VR" di dalam halaman tur.'],
                ['q' => 'Bagaimana cara kerja WebAR tanpa harus menginstal aplikasi?', 'a' => 'WebAR berjalan langsung di browser menggunakan teknologi Three.js & WebGL. Anda bisa memutar model 3D destinasi atau mengaktifkan kamera untuk berfoto bersama miniatur 3D di dunia nyata.'],
                ['q' => 'Mengapa sebaiknya membeli tiket di sini sebelum berangkat?', 'a' => 'Destinasi prioritas seperti naik struktur Candi Borobudur, Gunung Bromo (TNBTS), dan Kawah Ijen memiliki pembatasan kuota harian. Memesan lebih awal menjamin kuota masuk Anda dengan tarif resmi tanpa antre loket.'],
                ['q' => 'Bagaimana cara menggunakan E-Ticket QR saat tiba di lokasi wisata?', 'a' => 'Setelah menyelesaikan pembayaran QRIS/Virtual Account, E-Ticket QR Code Anda langsung terbit (dan tersimpan di menu Tiket Saya). Tunjukkan QR Code tersebut kepada Petugas Loket di pintu masuk.'],
            ];
        @endphp
        @foreach($faqs as $faq)
            <details class="group rounded-2xl bg-white border border-slate-200 p-4 open:border-orange-300 shadow-sm transition">
                <summary class="flex items-center justify-between cursor-pointer text-sm font-bold text-slate-900 list-none">
                    <span>{{ $faq['q'] }}</span>
                    <span class="text-orange-500 group-open:rotate-45 transition text-lg">+</span>
                </summary>
                <p class="text-xs text-slate-600 mt-3 leading-relaxed border-t border-slate-100 pt-3">{{ $faq['a'] }}</p>
            </details>
        @endforeach
    </div>
</section>
@endsection

@push('scripts')
@php
    $mapPoints = $destinations->map(function ($d) {
        return [
            'name' => $d->name,
            'category' => $d->category_label,
            'province' => $d->province,
            'lat' => $d->latitude,
            'lng' => $d->longitude,
            'price' => $d->formattedDomesticPrice(),
            'show_url' => route('portal.show', $d->slug),
            'vr_url' => route('portal.vr', $d->slug),
            'ar_url' => route('portal.ar', $d->slug),
        ];
    })->values();
@endphp
<script>
    (function () {
        const mapEl = document.getElementById('nusantara-map');
        if (!mapEl || typeof L === 'undefined') return;
        const map = L.map('nusantara-map').setView([-2.5, 118.0], 5);
        const googleSatLayer = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            attribution: '&copy; Google Maps',
            maxZoom: 20
        });
        const googleRoadLayer = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
            attribution: '&copy; Google Maps',
            maxZoom: 20
        });
        const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        });
        googleSatLayer.addTo(map);
        L.control.layers({
            '🛰️ Google Satelit': googleSatLayer,
            '🗺️ Google Peta Jalan': googleRoadLayer,
            '🛣️ OpenStreetMap': osmLayer
        }, null, { position: 'topright' }).addTo(map);

        const points = @json($mapPoints);

        points.forEach(p => {
            if (!p.lat || !p.lng) return;
            const marker = L.circleMarker([p.lat, p.lng], {
                radius: 8,
                fillColor: '#f97316',
                color: '#ffffff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.95
            }).addTo(map);

            marker.bindPopup(`
                <div style="min-width:200px;font-family:sans-serif;">
                    <div style="font-size:11px;color:#ea580c;font-weight:700;">${p.category}</div>
                    <div style="font-size:14px;font-weight:800;color:#0f172a;margin:2px 0;">${p.name}</div>
                    <div style="font-size:11px;color:#475569;margin-bottom:8px;">${p.province} &bull; Tiket: <strong>${p.price}</strong></div>
                    <div style="display:flex;gap:6px;">
                        <a href="${p.vr_url}" style="flex:1;text-align:center;background:#f97316;color:#fff;padding:5px;border-radius:6px;font-size:11px;font-weight:700;text-decoration:none;">VR 360°</a>
                        <a href="${p.ar_url}" style="flex:1;text-align:center;background:#0d9488;color:#fff;padding:5px;border-radius:6px;font-size:11px;font-weight:700;text-decoration:none;">AR 3D</a>
                        <a href="${p.show_url}" style="flex:1;text-align:center;background:#1e293b;color:#fff;padding:5px;border-radius:6px;font-size:11px;font-weight:600;text-decoration:none;">Detail</a>
                    </div>
                </div>
            `);
        });
    })();
</script>
@endpush
