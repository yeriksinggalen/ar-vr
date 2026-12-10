@extends('layouts.app')

@section('title', $destination->name . ' — NusantaraXR')

@section('meta')
<meta name="description" content="{{ $destination->tagline }} — {{ Str::limit($destination->description, 140) }}">
<meta property="og:type" content="article">
<meta property="og:title" content="{{ $destination->name }} ({{ $destination->province }}) — NusantaraXR">
<meta property="og:description" content="{{ $destination->tagline }}. Tiket WNI {{ $destination->formattedDomesticPrice() }}. Jelajahi VR 360° & WebAR 3D sebelum berkunjung!">
<meta property="og:image" content="{{ $destination->thumbnailUrl() }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta name="twitter:card" content="summary_large_image">
@endsection

@section('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>
<style>
  #map { height: 340px; border-radius: 1rem; }
  .star-filled { color: #f59e0b; }
  .star-empty  { color: #cbd5e1; }
</style>
@endsection

@section('content')
{{-- ── HERO ──────────────────────────────────────────────────────────────── --}}
<section class="relative h-72 md:h-96 overflow-hidden rounded-b-3xl shadow-lg">
  <img src="{{ $destination->thumbnailUrl() }}" alt="{{ $destination->name }}"
       class="absolute inset-0 w-full h-full object-cover">
  <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/30 to-transparent"></div>
  <div class="absolute bottom-0 left-0 right-0 p-6 md:p-10 max-w-7xl mx-auto">
    <div class="flex flex-wrap items-center gap-2 mb-3">
      <span class="inline-block bg-amber-500 text-white text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full">
        {{ $destination->category_label ?? $destination->category }}
      </span>
      @if($destination->unesco_status)
        <span class="inline-block bg-teal-600 text-white text-xs font-bold px-3 py-1 rounded-full">
          🏛️ {{ $destination->unesco_status }}
        </span>
      @endif
    </div>
    <h1 class="text-3xl md:text-5xl font-black text-white drop-shadow-lg">{{ $destination->name }}</h1>
    <p class="text-slate-200 mt-1 flex items-center gap-2">
      <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
      </svg>
      {{ $destination->city }}, {{ $destination->province }}
    </p>
  </div>
</section>

{{-- ── MAIN CONTENT ─────────────────────────────────────────────────────── --}}
<div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 lg:grid-cols-3 gap-8">

  {{-- LEFT: Info ────────────────────────────────────────────────────────── --}}
  <div class="lg:col-span-2 space-y-8">

    {{-- Stats bar --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5 flex flex-wrap gap-6 items-center">
      <a href="#ulasan" class="flex items-center gap-2 group">
        @php $avg = $destination->reviews->count() ? $destination->reviews->avg('rating') : ($destination->rating ?? 4.8); @endphp
        <span class="text-2xl font-black text-orange-500 group-hover:underline">
          {{ number_format($avg, 1) }}
        </span>
        <div>
          <div class="flex gap-0.5">
            @for($i=1;$i<=5;$i++)
              <svg class="w-4 h-4 {{ $i <= round($avg) ? 'star-filled' : 'star-empty' }}" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
              </svg>
            @endfor
          </div>
          <p class="text-xs text-slate-500">{{ $destination->reviews->count() }} ulasan</p>
        </div>
      </a>
      <div class="border-l border-slate-200 pl-6">
        <p class="text-xs text-slate-500 uppercase tracking-wider">Harga Domestik</p>
        <p class="font-bold text-slate-800">{{ $destination->formattedDomesticPrice() }}</p>
      </div>
      <div class="border-l border-slate-200 pl-6">
        <p class="text-xs text-slate-500 uppercase tracking-wider">Harga Mancanegara</p>
        <p class="font-bold text-slate-800">{{ $destination->formattedForeignPrice() }}</p>
      </div>
      @if($destination->opening_hours)
      <div class="border-l border-slate-200 pl-6">
        <p class="text-xs text-slate-500 uppercase tracking-wider">Jam Operasional</p>
        <p class="font-bold text-slate-800">{{ $destination->opening_hours }}</p>
      </div>
      @endif
    </div>

    {{-- Description --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-4">
      <h2 class="text-xl font-bold text-slate-900 flex items-center gap-2">
        <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Tentang Destinasi
      </h2>
      <p class="text-slate-600 leading-relaxed">{{ $destination->description }}</p>
      @if($destination->history_notes)
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-900">
          <span class="font-bold block mb-1">📜 Catatan Sejarah &amp; Budaya:</span>
          {{ $destination->history_notes }}
        </div>
      @endif
      @if(!empty($destination->highlights))
        <div class="flex flex-wrap gap-2 pt-2">
          @foreach($destination->highlights as $hl)
            <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-semibold">✨ {{ $hl }}</span>
          @endforeach
        </div>
      @endif
    </div>

    {{-- XR Experience Buttons --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <a href="{{ route('portal.vr', $destination->slug) }}"
         class="group bg-gradient-to-br from-indigo-600 to-violet-700 rounded-2xl p-6 text-white hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="text-4xl mb-3">🥽</div>
        <h3 class="font-black text-lg">Virtual Reality Tour</h3>
        <p class="text-indigo-200 text-sm mt-1">Jelajahi destinasi dalam panorama 360° yang imersif ({{ $destination->hotspots->count() }} hotspot).</p>
        <span class="inline-block mt-3 text-xs bg-white/20 px-3 py-1 rounded-full group-hover:bg-white/30 transition">Mulai VR →</span>
      </a>
      <a href="{{ route('portal.ar', $destination->slug) }}"
         class="group bg-gradient-to-br from-teal-500 to-emerald-600 rounded-2xl p-6 text-white hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="text-4xl mb-3">📱</div>
        <h3 class="font-black text-lg">Augmented Reality</h3>
        <p class="text-teal-100 text-sm mt-1">Lihat model 3D destinasi langsung dari kamera Anda.</p>
        <span class="inline-block mt-3 text-xs bg-white/20 px-3 py-1 rounded-full group-hover:bg-white/30 transition">Buka AR →</span>
      </a>
    </div>

    {{-- Map --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
      <h2 class="text-xl font-bold text-slate-900 mb-2 flex items-center gap-2">
        <svg class="w-5 h-5 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
        </svg>
        Lokasi di Peta
      </h2>
      <p class="text-xs text-slate-500 mb-4">{{ $destination->address }}</p>
      <div id="map"></div>
    </div>

    {{-- Reviews --}}
    <div id="ulasan" class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
      <h2 class="text-xl font-bold text-slate-900 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
          <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
        </svg>
        Ulasan &amp; Rating Wisatawan
      </h2>

      {{-- Ringkasan Distribusi Rating 1-5 --}}
      @php
        $totalReviews = $destination->reviews->count();
      @endphp
      @if($totalReviews > 0)
      <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 mb-6 grid sm:grid-cols-12 gap-4 items-center">
        <div class="sm:col-span-4 text-center sm:border-r sm:border-slate-200 sm:pr-4">
          <div class="text-4xl font-black text-orange-500">{{ number_format($avg, 1) }}</div>
          <div class="text-xs text-slate-500 mt-1">dari 5.0 ({{ $totalReviews }} ulasan)</div>
        </div>
        <div class="sm:col-span-8 space-y-1.5">
          @foreach([5, 4, 3, 2, 1] as $star)
            @php
              $starCount = $destination->reviews->where('rating', $star)->count();
              $pct = $totalReviews > 0 ? round(($starCount / $totalReviews) * 100) : 0;
            @endphp
            <div class="flex items-center gap-2 text-xs">
              <span class="w-10 font-semibold text-slate-700">{{ $star }} ⭐</span>
              <div class="flex-1 h-2 bg-slate-200 rounded-full overflow-hidden">
                <div class="h-full bg-amber-400 rounded-full" style="width: {{ $pct }}%"></div>
              </div>
              <span class="w-8 text-right text-slate-500">{{ $starCount }}</span>
            </div>
          @endforeach
        </div>
      </div>
      @endif

      @if(session('review_success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 mb-5 text-sm font-medium">
          ✅ {{ session('review_success') }}
        </div>
      @endif

      {{-- Write review --}}
      <form action="{{ route('portal.review', $destination->slug) }}" method="POST"
            class="bg-amber-50 border border-amber-200 rounded-xl p-5 mb-6 space-y-3">
        @csrf
        <h3 class="font-semibold text-slate-800">Bagikan Pengalaman Anda</h3>
        <div class="grid sm:grid-cols-3 gap-3">
          <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Nama Anda</label>
            <input type="text" name="reviewer_name" required value="{{ old('reviewer_name', auth()->user()->name ?? '') }}" placeholder="Nama lengkap"
                   class="bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 w-full focus:border-orange-400 outline-none">
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Rating</label>
            <select name="rating" class="bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:border-orange-400 outline-none w-full">
              @for($i=5;$i>=1;$i--)
                <option value="{{ $i }}">{{ $i }} ⭐ — {{ ['','Buruk','Kurang','Cukup','Bagus','Luar Biasa'][$i] }}</option>
              @endfor
            </select>
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Pengalaman</label>
            <select name="experience_type" class="bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:border-orange-400 outline-none w-full">
              <option value="kunjungan">Kunjungan Langsung</option>
              <option value="vr_tour">Tur VR 360°</option>
              <option value="ar_preview">Preview AR 3D</option>
            </select>
          </div>
        </div>
        <div>
          <label class="block text-xs font-medium text-slate-700 mb-1">Komentar</label>
          <textarea name="comment" rows="3" required placeholder="Ceritakan pengalaman Anda..."
                    class="bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 w-full focus:border-orange-400 outline-none resize-none">{{ old('comment') }}</textarea>
        </div>
        <button type="submit" class="bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-semibold px-5 py-2 rounded-lg text-sm transition">
          Kirim Ulasan
        </button>
      </form>

      @forelse($destination->reviews as $review)
      <div class="border-b border-slate-100 pb-4 mb-4 last:border-0 last:mb-0">
        <div class="flex items-center justify-between mb-1.5">
          <div class="flex items-center gap-2">
            <span class="font-semibold text-slate-800">{{ $review->reviewer_name ?? 'Wisatawan' }}</span>
            <span class="text-[11px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full">{{ str_replace('_', ' ', $review->experience_type) }}</span>
          </div>
          <div class="flex gap-0.5">
            @for($i=1;$i<=5;$i++)
              <svg class="w-4 h-4 {{ $i <= $review->rating ? 'star-filled' : 'star-empty' }}" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
              </svg>
            @endfor
          </div>
        </div>
        <p class="text-slate-600 text-sm">{{ $review->comment }}</p>
        <p class="text-slate-400 text-xs mt-1">{{ $review->created_at->diffForHumans() }}</p>
      </div>
      @empty
      <div class="text-center py-8 text-slate-500">
        <div class="text-4xl mb-2">💬</div>
        <p>Belum ada ulasan. Jadilah yang pertama!</p>
      </div>
      @endforelse
    </div>

    {{-- Related Destinations --}}
    @if($related->count() > 0)
    <div class="space-y-4">
      <h2 class="text-xl font-bold text-slate-900">Destinasi Serupa</h2>
      <div class="grid sm:grid-cols-3 gap-4">
        @foreach($related as $rel)
        <a href="{{ route('portal.show', $rel->slug) }}" class="group bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition">
          <div class="h-32 overflow-hidden">
            <img src="{{ $rel->thumbnailUrl() }}" alt="{{ $rel->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
          </div>
          <div class="p-3.5">
            <h3 class="font-bold text-slate-900 text-sm truncate">{{ $rel->name }}</h3>
            <p class="text-xs text-slate-500">{{ $rel->province }}</p>
            <p class="text-xs font-bold text-orange-600 mt-1">{{ $rel->formattedDomesticPrice() }}</p>
          </div>
        </a>
        @endforeach
      </div>
    </div>
    @endif
  </div>

  {{-- RIGHT: Booking Sidebar ───────────────────────────────────────────── --}}
  <div class="space-y-6">

    {{-- Booking Card --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-md p-6 sticky top-24">
      <h2 class="text-lg font-bold text-slate-900 mb-1">Pesan Tiket Sekarang</h2>
      <p class="text-slate-500 text-sm mb-5">Dapatkan e-tiket QR &amp; akses XR eksklusif tanpa antre loket</p>

      @if(session('booking_success'))
        @php $bk = session('booking_success'); @endphp
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-4 py-3 mb-4 text-sm">
          ✅ Booking <strong>{{ $bk->booking_code }}</strong> berhasil!
          <a href="{{ route('portal.ticket', $bk->booking_code) }}" class="underline font-bold ml-1">Lihat E-Tiket →</a>
        </div>
      @endif

      @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 mb-4 text-xs space-y-1">
          @foreach($errors->all() as $err)
            <div>• {{ $err }}</div>
          @endforeach
        </div>
      @endif

      <form action="{{ route('portal.booking', $destination->slug) }}" method="POST" class="space-y-3.5">
        @csrf
        <input type="hidden" name="experience_source" value="portal">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
          <input type="text" name="visitor_name" required value="{{ old('visitor_name', auth()->user()->name ?? '') }}" placeholder="Nama pemesan"
                 class="bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 w-full text-sm text-slate-800 focus:border-orange-400 outline-none">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Email (untuk E-Tiket)</label>
          <input type="email" name="visitor_email" required value="{{ old('visitor_email', auth()->user()->email ?? '') }}" placeholder="email@contoh.com"
                 class="bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 w-full text-sm text-slate-800 focus:border-orange-400 outline-none">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">No. WhatsApp / HP</label>
          <input type="text" name="visitor_phone" required value="{{ old('visitor_phone') }}" placeholder="08xxxxxxxxxx"
                 class="bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 w-full text-sm text-slate-800 focus:border-orange-400 outline-none">
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Kunjungan</label>
            <input type="date" name="visit_date" required min="{{ date('Y-m-d') }}" value="{{ old('visit_date', date('Y-m-d')) }}"
                   class="bg-white border border-slate-300 rounded-xl px-3 py-2.5 w-full text-sm text-slate-800 focus:border-orange-400 outline-none">
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Tiket</label>
            <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="50" required
                   class="bg-white border border-slate-300 rounded-xl px-3 py-2.5 w-full text-sm text-slate-800 focus:border-orange-400 outline-none">
          </div>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Wisatawan</label>
          <select name="visitor_type"
                  class="bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 w-full text-sm text-slate-800 focus:border-orange-400 outline-none">
            <option value="domestik">Domestik (WNI) — {{ $destination->formattedDomesticPrice() }}</option>
            <option value="mancanegara">Mancanegara (WNA) — {{ $destination->formattedForeignPrice() }}</option>
          </select>
        </div>
        <button type="submit"
                class="w-full bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-bold py-3 rounded-xl shadow transition-all hover:shadow-lg text-sm">
          🎟️ Pesan &amp; Lanjut Pembayaran
        </button>
      </form>

      {{-- Price info --}}
      <div class="mt-5 pt-4 border-t border-slate-100 space-y-2 text-sm text-slate-600">
        <div class="flex justify-between">
          <span>🏠 Domestik</span>
          <span class="font-semibold text-slate-800">{{ $destination->formattedDomesticPrice() }}</span>
        </div>
        <div class="flex justify-between">
          <span>✈️ Mancanegara</span>
          <span class="font-semibold text-slate-800">{{ $destination->formattedForeignPrice() }}</span>
        </div>
      </div>
    </div>

    {{-- Brochure CTA --}}
    <a href="{{ route('portal.brochure', $destination->slug) }}"
       class="flex items-center gap-3 bg-teal-50 border border-teal-200 rounded-2xl p-4 hover:bg-teal-100 transition group">
      <span class="text-3xl">📄</span>
      <div>
        <p class="font-semibold text-teal-800 group-hover:text-teal-900">Download Brosur XR</p>
        <p class="text-teal-600 text-sm">Panduan lengkap dengan QR Code</p>
      </div>
    </a>
  </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  var lat = {{ $destination->latitude ?? -6.2 }};
  var lng = {{ $destination->longitude ?? 106.8 }};
  var map = L.map('map').setView([lat, lng], 13);

  var satellite = L.tileLayer(
    'https://mt1.google.com/vt/lyrs=s&x={x}&y={y}&z={z}',
    { attribution: '© Google', maxZoom: 20 }
  );
  var road = L.tileLayer(
    'https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}',
    { attribution: '© Google', maxZoom: 20 }
  );
  var osm = L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
    { attribution: '© OpenStreetMap contributors', maxZoom: 19 }
  );

  satellite.addTo(map);

  L.control.layers({
    '🛰️ Google Satelit': satellite,
    '🗺️ Google Peta Jalan': road,
    '🗺️ OpenStreetMap': osm
  }).addTo(map);

  L.marker([lat, lng])
    .addTo(map)
    .bindPopup('<b>{{ addslashes($destination->name) }}</b><br>{{ addslashes($destination->province) }}')
    .openPopup();
});
</script>
@endpush
@endsection
