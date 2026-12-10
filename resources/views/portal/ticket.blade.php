@extends('layouts.app')

@section('title', 'E-Tiket ' . $booking->booking_code . ' — NusantaraXR')

@section('head')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<style>
  @media print {
    .no-print { display: none !important; }
    body { background: white; }
  }
</style>
@endsection

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">

  @if(session('payment_confirmed'))
    <div class="no-print bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl px-5 py-4 mb-6 text-sm font-semibold text-center">
      ✅ {{ session('payment_confirmed') }}
    </div>
  @endif

  {{-- Action Bar --}}
  <div class="no-print flex flex-wrap gap-3 mb-6 justify-center">
    <button onclick="window.print()"
            class="bg-gradient-to-r from-amber-500 to-orange-500 text-white font-semibold px-6 py-2.5 rounded-xl hover:shadow-lg transition flex items-center gap-2 text-sm">
      🖨️ Cetak Tiket
    </button>
    @auth
    <a href="{{ route('portal.my_tickets') }}"
       class="bg-white border border-slate-300 text-slate-700 font-semibold px-6 py-2.5 rounded-xl hover:bg-slate-50 transition flex items-center gap-2 text-sm">
      📋 Tiket Saya
    </a>
    @endauth
    <a href="{{ route('portal.brochure', $booking->destination->slug) }}"
       class="bg-teal-50 border border-teal-300 text-teal-700 font-semibold px-6 py-2.5 rounded-xl hover:bg-teal-100 transition flex items-center gap-2 text-sm">
      📄 Brosur XR
    </a>
  </div>

  {{-- Ticket Card --}}
  <div class="bg-white border border-slate-200 rounded-3xl shadow-xl overflow-hidden">

    {{-- Header Band --}}
    <div class="bg-gradient-to-r from-amber-500 via-orange-500 to-rose-500 p-6 text-white">
      <div class="flex items-center justify-between gap-4">
        <div>
          <p class="text-orange-100 text-xs uppercase tracking-widest font-semibold">NusantaraXR E-Tiket</p>
          <h1 class="text-2xl font-black mt-1">{{ $booking->destination->name }}</h1>
          <p class="text-orange-100 text-sm mt-1">📍 {{ $booking->destination->province }}</p>
        </div>
        <div class="text-right shrink-0">
          @php
            $statusColors = [
              'pending'   => 'bg-yellow-300 text-yellow-900',
              'confirmed' => 'bg-emerald-300 text-emerald-950',
              'cancelled' => 'bg-red-300 text-red-900',
            ];
          @endphp
          <span class="inline-block {{ $statusColors[$booking->status] ?? 'bg-slate-200 text-slate-800' }} text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full">
            {{ strtoupper($booking->status) }}
          </span>
          <p class="text-white text-xs mt-2 font-mono font-bold">{{ $booking->booking_code }}</p>
        </div>
      </div>
    </div>

    {{-- Destination Image --}}
    <div class="relative h-44 overflow-hidden">
      <img src="{{ $booking->destination->thumbnailUrl() }}" alt="{{ $booking->destination->name }}"
           class="w-full h-full object-cover">
      <div class="absolute inset-0 bg-gradient-to-t from-white/80 to-transparent"></div>
    </div>

    {{-- Ticket Details --}}
    <div class="p-6 grid grid-cols-2 gap-4">
      <div>
        <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold">Tanggal Kunjungan</p>
        <p class="font-bold text-slate-900 mt-1">{{ $booking->visit_date->format('d M Y') }}</p>
      </div>
      <div>
        <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold">Jumlah Tiket</p>
        <p class="font-bold text-slate-900 mt-1">{{ $booking->quantity }} Pax</p>
      </div>
      <div>
        <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold">Jenis Wisatawan</p>
        <p class="font-bold text-slate-900 mt-1 capitalize">{{ $booking->visitor_type }}</p>
      </div>
      <div>
        <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold">Total Pembayaran</p>
        <p class="font-bold text-orange-600 mt-1 text-lg">
          {{ $booking->total_price === 0 ? 'Gratis' : 'Rp ' . number_format($booking->total_price, 0, ',', '.') }}
        </p>
      </div>
      <div>
        <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold">Nama Pemesan</p>
        <p class="font-bold text-slate-900 mt-1">{{ $booking->visitor_name }}</p>
      </div>
      <div>
        <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold">Kategori</p>
        <p class="font-bold text-slate-900 mt-1">{{ $booking->destination->category_label ?? $booking->destination->category }}</p>
      </div>
    </div>

    {{-- QR Code --}}
    <div class="p-6 text-center bg-slate-50 border-t border-dashed border-slate-300">
      <p class="text-sm text-slate-600 mb-4 font-medium">Tunjukkan QR Code ini kepada petugas di pintu masuk</p>
      <div class="inline-block bg-white p-4 rounded-2xl border-2 border-orange-200 shadow-sm">
        <div id="ticket-qr"></div>
      </div>
      <p class="font-mono text-xs text-slate-500 mt-3 font-bold">{{ $booking->booking_code }}</p>
    </div>

    {{-- XR Access Banner --}}
    <div class="bg-gradient-to-r from-indigo-600 to-violet-700 p-5 text-white text-center no-print">
      <p class="font-black text-sm uppercase tracking-wider mb-1">🥽 Akses XR Eksklusif Tersedia!</p>
      <div class="flex justify-center gap-4 mt-2 text-xs">
        <a href="{{ route('portal.vr', $booking->destination->slug) }}"
           class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full transition font-semibold text-white">
          🌐 Buka VR Tour
        </a>
        <a href="{{ route('portal.ar', $booking->destination->slug) }}"
           class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full transition font-semibold text-white">
          📱 Buka AR View
        </a>
      </div>
    </div>

    {{-- Footer --}}
    <div class="p-4 bg-slate-50 border-t border-slate-100 text-center">
      <p class="text-xs text-slate-400">© NusantaraXR — Diterbitkan pada {{ $booking->created_at->format('d M Y H:i') }}</p>
    </div>
  </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  new QRCode(document.getElementById('ticket-qr'), {
    text: '{{ $booking->booking_code }}',
    width: 170,
    height: 170,
    colorDark: '#0f172a',
    colorLight: '#ffffff'
  });
});
</script>
@endpush
@endsection
