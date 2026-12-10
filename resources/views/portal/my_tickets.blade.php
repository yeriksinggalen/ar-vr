@extends('layouts.app')

@section('title', 'Tiket Saya — NusantaraXR')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">

  <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
    <div>
      <h1 class="text-3xl font-black text-slate-900">Tiket Saya</h1>
      <p class="text-slate-500 mt-1">Halo, <span class="font-semibold text-orange-600">{{ auth()->user()->name }}</span>! Berikut riwayat pemesanan Anda.</p>
    </div>
    <a href="{{ route('portal.index') }}"
       class="bg-gradient-to-r from-amber-500 to-orange-500 text-white font-semibold px-5 py-2.5 rounded-xl hover:shadow-lg transition flex items-center gap-2 text-sm">
      🏝️ Jelajahi Destinasi
    </a>
  </div>

  @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-5 py-3 mb-6 text-sm font-medium">
      ✅ {{ session('success') }}
    </div>
  @endif

  @forelse($bookings as $booking)
  <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-5 hover:shadow-md transition">
    <div class="flex flex-col md:flex-row">

      {{-- Destination image --}}
      <div class="md:w-48 h-36 md:h-auto relative flex-shrink-0">
        <img src="{{ $booking->destination->thumbnailUrl() }}" alt="{{ $booking->destination->name }}"
             class="w-full h-full object-cover">
        <div class="absolute top-2 left-2">
          @php
            $badge = [
              'pending'   => ['bg-yellow-100 text-yellow-700 border-yellow-300','⏳'],
              'confirmed' => ['bg-emerald-100 text-emerald-700 border-emerald-300','✅'],
              'cancelled' => ['bg-red-100 text-red-700 border-red-300','❌'],
            ];
            [$cls,$icon] = $badge[$booking->status] ?? ['bg-slate-100 text-slate-600 border-slate-200','?'];
          @endphp
          <span class="inline-flex items-center gap-1 {{ $cls }} border text-xs font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">
            {{ $icon }} {{ $booking->status }}
          </span>
        </div>
      </div>

      {{-- Details --}}
      <div class="p-5 flex-1">
        <div class="flex items-start justify-between gap-4">
          <div>
            <span class="text-xs font-mono text-orange-600 font-bold">{{ $booking->booking_code }}</span>
            <h2 class="font-black text-slate-900 text-lg">{{ $booking->destination->name }}</h2>
            <p class="text-slate-500 text-sm mt-0.5">
              📍 {{ $booking->destination->province }}
              <span class="text-slate-300">·</span>
              <span class="text-xs bg-amber-50 text-amber-700 border border-amber-200 px-2 py-0.5 rounded-full">{{ $booking->destination->category_label ?? $booking->destination->category }}</span>
            </p>
          </div>
          <div class="text-right flex-shrink-0">
            <p class="text-xs text-slate-400 uppercase tracking-wider">Total</p>
            <p class="font-black text-orange-600 text-xl">
              {{ $booking->total_price === 0 ? 'Gratis' : 'Rp ' . number_format($booking->total_price, 0, ',', '.') }}
            </p>
          </div>
        </div>

        <div class="grid grid-cols-3 gap-4 mt-4 text-sm text-slate-600">
          <div>
            <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold">Tanggal</p>
            <p class="font-semibold text-slate-800 mt-0.5">{{ $booking->visit_date->format('d M Y') }}</p>
          </div>
          <div>
            <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold">Tiket</p>
            <p class="font-semibold text-slate-800 mt-0.5">{{ $booking->quantity }} Pax</p>
          </div>
          <div>
            <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold">Jenis</p>
            <p class="font-semibold text-slate-800 mt-0.5 capitalize">{{ $booking->visitor_type }}</p>
          </div>
        </div>

        <div class="flex flex-wrap gap-2 mt-5">
          @if($booking->status === 'confirmed')
            <a href="{{ route('portal.ticket', $booking->booking_code) }}"
               class="inline-flex items-center gap-1 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-semibold px-4 py-2 rounded-xl text-sm hover:shadow-md transition">
              🎟️ Lihat E-Tiket
            </a>
            <a href="{{ route('portal.vr', $booking->destination->slug) }}"
               class="inline-flex items-center gap-1 bg-indigo-100 text-indigo-700 hover:bg-indigo-200 font-semibold px-4 py-2 rounded-xl text-sm transition">
              🥽 VR Tour
            </a>
            <a href="{{ route('portal.ar', $booking->destination->slug) }}"
               class="inline-flex items-center gap-1 bg-teal-100 text-teal-700 hover:bg-teal-200 font-semibold px-4 py-2 rounded-xl text-sm transition">
              📱 AR View
            </a>
          @elseif($booking->status === 'pending')
            <a href="{{ route('portal.payment', $booking->booking_code) }}"
               class="inline-flex items-center gap-1 bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-semibold px-4 py-2 rounded-xl text-sm hover:shadow-md transition">
              💳 Bayar Sekarang
            </a>
          @endif
          <a href="{{ route('portal.brochure', $booking->destination->slug) }}"
             class="inline-flex items-center gap-1 bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold px-4 py-2 rounded-xl text-sm transition">
            📄 Brosur
          </a>
          <a href="{{ route('portal.show', $booking->destination->slug) }}"
             class="inline-flex items-center gap-1 text-slate-500 hover:text-slate-800 font-semibold px-3 py-2 rounded-xl text-sm transition">
            Detail Destinasi →
          </a>
        </div>
      </div>
    </div>
  </div>

  @empty
  <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center shadow-sm">
    <div class="text-6xl mb-4">🎒</div>
    <h2 class="text-xl font-bold text-slate-800 mb-2">Belum Ada Tiket</h2>
    <p class="text-slate-500 mb-6">Yuk mulai petualangan XR pertama Anda!</p>
    <a href="{{ route('portal.index') }}"
       class="inline-block bg-gradient-to-r from-amber-500 to-orange-500 text-white font-bold px-8 py-3 rounded-xl hover:shadow-lg transition">
      🌏 Jelajahi Destinasi
    </a>
  </div>
  @endforelse

</div>
@endsection
