@extends('layouts.app')

@section('title', 'Brosur XR — ' . $destination->name . ' | NusantaraXR')

@section('head')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<style>
  @media print {
    .no-print { display:none !important; }
    body { background: white; }
  }
</style>
@endsection

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">

  {{-- Print Button --}}
  <div class="no-print flex gap-3 justify-center mb-6">
    <button onclick="window.print()"
            class="bg-gradient-to-r from-amber-500 to-orange-500 text-white font-semibold px-6 py-2.5 rounded-xl hover:shadow-lg transition flex items-center gap-2 text-sm">
      🖨️ Cetak Brosur
    </button>
    <a href="{{ route('portal.show', $destination->slug) }}"
       class="bg-white border border-slate-300 text-slate-700 font-semibold px-6 py-2.5 rounded-xl hover:bg-slate-50 transition text-sm">
      ← Kembali
    </a>
  </div>

  {{-- Brochure Card --}}
  <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-200">

    {{-- Hero --}}
    <div class="relative h-56 overflow-hidden">
      <img src="{{ $destination->thumbnailUrl() }}" alt="{{ $destination->name }}"
           class="w-full h-full object-cover">
      <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
      <div class="absolute bottom-0 left-0 p-6">
        <span class="inline-block bg-amber-500 text-white text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-2">
          {{ $destination->category_label ?? $destination->category }}
        </span>
        <h1 class="text-3xl font-black text-white">{{ $destination->name }}</h1>
        <p class="text-slate-200 text-sm mt-1">📍 {{ $destination->city }}, {{ $destination->province }}</p>
      </div>
    </div>

    <div class="p-7 space-y-7">

      {{-- Description --}}
      <div>
        <h2 class="font-bold text-slate-900 text-lg mb-2 flex items-center gap-2">
          <span class="text-orange-500">ℹ️</span> Tentang Destinasi
        </h2>
        <p class="text-slate-600 leading-relaxed text-sm">{{ $destination->description }}</p>
      </div>

      {{-- Info Grid --}}
      <div class="grid grid-cols-2 gap-4">
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4">
          <p class="text-xs text-amber-700 uppercase tracking-wider font-semibold mb-1">🏠 Tiket Domestik</p>
          <p class="font-black text-amber-800 text-lg">{{ $destination->formattedDomesticPrice() }}</p>
        </div>
        <div class="bg-teal-50 border border-teal-200 rounded-2xl p-4">
          <p class="text-xs text-teal-700 uppercase tracking-wider font-semibold mb-1">✈️ Tiket Mancanegara</p>
          <p class="font-black text-teal-800 text-lg">{{ $destination->formattedForeignPrice() }}</p>
        </div>
        @if($destination->opening_hours)
        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 col-span-2">
          <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold mb-1">🕐 Jam Operasional</p>
          <p class="font-bold text-slate-800">{{ $destination->opening_hours }}</p>
        </div>
        @endif
      </div>

      {{-- XR QR Codes --}}
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        {{-- VR QR --}}
        <div class="bg-gradient-to-br from-indigo-50 to-violet-50 border border-indigo-200 rounded-2xl p-5 text-center">
          <div class="text-3xl mb-2">🥽</div>
          <h3 class="font-black text-indigo-900 mb-1">Virtual Reality Tour</h3>
          <p class="text-indigo-600 text-xs mb-4">Scan untuk pengalaman 360° panorama imersif</p>
          <div class="inline-block bg-white p-3 rounded-xl border border-indigo-200 shadow-sm">
            <div id="qr-vr"></div>
          </div>
          <p class="text-[11px] text-indigo-500 mt-2 font-mono break-all">{{ route('portal.vr', $destination->slug) }}</p>
        </div>

        {{-- AR QR --}}
        <div class="bg-gradient-to-br from-teal-50 to-emerald-50 border border-teal-200 rounded-2xl p-5 text-center">
          <div class="text-3xl mb-2">📱</div>
          <h3 class="font-black text-teal-900 mb-1">Augmented Reality</h3>
          <p class="text-teal-600 text-xs mb-4">Scan untuk lihat model 3D via kamera Anda</p>
          <div class="inline-block bg-white p-3 rounded-xl border border-teal-200 shadow-sm">
            <div id="qr-ar"></div>
          </div>
          <p class="text-[11px] text-teal-500 mt-2 font-mono break-all">{{ route('portal.ar', $destination->slug) }}</p>
        </div>
      </div>

      {{-- Booking CTA --}}
      <div class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 rounded-2xl p-5 text-center no-print">
        <div class="text-3xl mb-2">🎟️</div>
        <h3 class="font-black text-slate-900 mb-1">Pesan Tiket Online</h3>
        <p class="text-slate-600 text-sm mb-4">Beli tiket sebelum berkunjung, hemat waktu &amp; bebas antre!</p>
        <a href="{{ route('portal.show', $destination->slug) }}"
           class="inline-block bg-gradient-to-r from-amber-500 to-orange-500 text-white font-bold px-6 py-2.5 rounded-xl hover:shadow-lg transition text-sm">
          Pesan Tiket Sekarang
        </a>
      </div>

      {{-- Footer --}}
      <div class="text-center border-t border-slate-100 pt-5">
        <p class="text-orange-600 font-black text-lg">🌏 NusantaraXR</p>
        <p class="text-slate-500 text-xs mt-1">Portal PraWisata AR &amp; VR Indonesia</p>
        <p class="text-slate-400 text-xs mt-1">Dicetak {{ now()->format('d M Y') }}</p>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  new QRCode(document.getElementById('qr-vr'), {
    text: '{{ route('portal.vr', $destination->slug) }}',
    width: 130,
    height: 130,
    colorDark: '#4f46e5',
    colorLight: '#ffffff'
  });
  new QRCode(document.getElementById('qr-ar'), {
    text: '{{ route('portal.ar', $destination->slug) }}',
    width: 130,
    height: 130,
    colorDark: '#0d9488',
    colorLight: '#ffffff'
  });
});
</script>
@endpush
@endsection
