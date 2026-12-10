@extends('layouts.app')

@section('title', 'Pembayaran — ' . $booking->booking_code . ' | NusantaraXR')

@section('head')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
@endsection

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">

  <div class="text-center mb-8">
    <h1 class="text-3xl font-black text-slate-900">Selesaikan Pembayaran</h1>
    <p class="text-slate-500 mt-1">Kode Booking <span class="font-mono font-bold text-orange-600">{{ $booking->booking_code }}</span> · {{ $booking->destination->name }}</p>
  </div>

  {{-- Progress Steps --}}
  <div class="flex items-center justify-center mb-10 max-w-md mx-auto">
    @php $step = $booking->status === 'pending' ? 2 : 3; @endphp
    @foreach([['1','Pesan'],['2','Bayar'],['3','E-Tiket']] as [$n,$label])
    <div class="flex items-center {{ !$loop->last ? 'flex-1' : '' }}">
      <div class="flex flex-col items-center">
        <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm
          {{ $step >= (int)$n ? 'bg-orange-500 text-white' : 'bg-slate-200 text-slate-500' }}">
          {{ $n }}
        </div>
        <span class="text-xs mt-1 {{ $step >= (int)$n ? 'text-orange-600 font-semibold' : 'text-slate-400' }}">{{ $label }}</span>
      </div>
      @if(!$loop->last)
        <div class="flex-1 h-1 mx-2 rounded {{ $step > (int)$n ? 'bg-orange-400' : 'bg-slate-200' }}"></div>
      @endif
    </div>
    @endforeach
  </div>

  <div class="grid grid-cols-1 md:grid-cols-5 gap-8">

    {{-- Payment Methods --}}
    <div class="md:col-span-3">
      <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
        <h2 class="font-bold text-slate-900 text-lg mb-5">Pilih Metode Pembayaran</h2>

        {{-- Tab nav --}}
        <div class="flex gap-2 mb-5" id="pay-tabs">
          <button type="button" onclick="showTab('qris')" id="tab-qris"
                  class="pay-tab flex-1 py-2 rounded-xl text-sm font-semibold border border-orange-500 bg-orange-500 text-white transition">
            🔲 QRIS
          </button>
          <button type="button" onclick="showTab('transfer')" id="tab-transfer"
                  class="pay-tab flex-1 py-2 rounded-xl text-sm font-semibold border border-slate-300 text-slate-600 hover:bg-slate-50 transition">
            🏦 Transfer Bank
          </button>
          <button type="button" onclick="showTab('cash')" id="tab-cash"
                  class="pay-tab flex-1 py-2 rounded-xl text-sm font-semibold border border-slate-300 text-slate-600 hover:bg-slate-50 transition">
            💵 Tunai
          </button>
        </div>

        {{-- QRIS Panel --}}
        <div id="panel-qris" class="tab-panel">
          <div class="text-center mb-4">
            <div class="inline-block bg-white border-2 border-orange-500 rounded-2xl p-4 shadow-sm">
              <div id="qris-code"></div>
            </div>
            <p class="text-slate-600 text-sm mt-3">Scan QR di atas dengan aplikasi e-wallet Anda</p>
            <p class="text-xs text-slate-400 mt-1">GoPay · OVO · Dana · LinkAja · ShopeePay</p>
          </div>
          <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 text-center">
            <p class="text-orange-700 font-bold text-xl">
              Rp {{ number_format($booking->total_price, 0, ',', '.') }}
            </p>
            <p class="text-orange-600 text-xs mt-1">Total yang harus dibayar</p>
          </div>
          <form action="{{ route('portal.payment.confirm', $booking->booking_code) }}" method="POST" class="mt-4">
            @csrf
            <button type="submit"
                    class="w-full bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-bold py-3 rounded-xl shadow transition-all hover:shadow-lg">
              ✅ Konfirmasi Pembayaran QRIS
            </button>
          </form>
        </div>

        {{-- Transfer Panel --}}
        <div id="panel-transfer" class="tab-panel hidden">
          <div class="space-y-3 mb-5">
            @foreach([['BCA','1234567890'],['Mandiri','0987654321'],['BNI','1122334455'],['BRI','5566778899']] as [$bank,$acc])
            <div class="flex justify-between items-center bg-slate-50 border border-slate-200 rounded-xl px-4 py-3">
              <div>
                <p class="font-semibold text-slate-800">Bank {{ $bank }}</p>
                <p class="text-slate-500 text-sm font-mono">{{ $acc }}</p>
                <p class="text-xs text-slate-400">a.n. PT NusantaraXR</p>
              </div>
              <button type="button" onclick="navigator.clipboard.writeText('{{ $acc }}')"
                      class="text-xs bg-orange-100 text-orange-600 hover:bg-orange-200 px-3 py-1 rounded-lg transition font-semibold">
                Salin
              </button>
            </div>
            @endforeach
          </div>
          <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 text-center mb-4">
            <p class="text-orange-700 font-bold text-xl">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
            <p class="text-orange-600 text-xs mt-1">Transfer tepat sejumlah ini</p>
          </div>
          <form action="{{ route('portal.payment.confirm', $booking->booking_code) }}" method="POST">
            @csrf
            <button type="submit" class="w-full bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-bold py-3 rounded-xl transition hover:shadow-lg">
              ✅ Konfirmasi Transfer
            </button>
          </form>
        </div>

        {{-- Cash Panel --}}
        <div id="panel-cash" class="tab-panel hidden">
          <div class="text-center py-6">
            <div class="text-6xl mb-4">🏢</div>
            <h3 class="font-bold text-slate-800 mb-2">Bayar di Loket</h3>
            <p class="text-slate-600 text-sm mb-4">Tunjukkan kode booking Anda kepada petugas loket di lokasi wisata.</p>
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 inline-block">
              <p class="text-xs text-amber-700 uppercase tracking-wider font-semibold mb-1">Kode Booking</p>
              <p class="font-mono font-black text-2xl text-amber-800">{{ $booking->booking_code }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Order Summary --}}
    <div class="md:col-span-2">
      <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sticky top-24">
        <h2 class="font-bold text-slate-900 mb-4">Ringkasan Pesanan</h2>
        <div class="flex gap-3 mb-4">
          <img src="{{ $booking->destination->thumbnailUrl() }}" alt="{{ $booking->destination->name }}"
               class="w-16 h-16 object-cover rounded-xl flex-shrink-0">
          <div>
            <p class="font-semibold text-slate-800 text-sm leading-tight">{{ $booking->destination->name }}</p>
            <p class="text-xs text-slate-500">{{ $booking->destination->province }}</p>
            <span class="inline-block mt-1 bg-amber-50 text-amber-700 border border-amber-200 text-xs px-2 py-0.5 rounded-full">
              {{ $booking->destination->category_label ?? $booking->destination->category }}
            </span>
          </div>
        </div>
        <div class="border-t border-slate-100 pt-4 space-y-2 text-sm text-slate-600">
          <div class="flex justify-between">
            <span>Pemesan</span>
            <span class="font-medium text-slate-800">{{ $booking->visitor_name }}</span>
          </div>
          <div class="flex justify-between">
            <span>Tanggal Kunjungan</span>
            <span class="font-medium text-slate-800">{{ $booking->visit_date->format('d M Y') }}</span>
          </div>
          <div class="flex justify-between">
            <span>Jumlah Tiket</span>
            <span class="font-medium text-slate-800">{{ $booking->quantity }} pax</span>
          </div>
          <div class="flex justify-between">
            <span>Jenis Wisatawan</span>
            <span class="font-medium text-slate-800 capitalize">{{ $booking->visitor_type }}</span>
          </div>
          <div class="border-t border-slate-100 pt-2 flex justify-between font-bold text-slate-900 text-base">
            <span>Total</span>
            <span class="text-orange-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
          </div>
        </div>
        <div class="mt-4 bg-teal-50 border border-teal-200 rounded-xl p-3 text-xs text-teal-700">
          🎁 Termasuk akses VR 360° &amp; AR 3D untuk destinasi ini!
        </div>
      </div>
    </div>

  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  new QRCode(document.getElementById('qris-code'), {
    text: 'NUSANTARAXR:{{ $booking->booking_code }}:{{ $booking->total_price }}',
    width: 180,
    height: 180,
    colorDark: '#0f172a',
    colorLight: '#ffffff'
  });
});

function showTab(tab) {
  document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
  document.getElementById('panel-'+tab).classList.remove('hidden');
  document.querySelectorAll('.pay-tab').forEach(btn => {
    btn.classList.remove('bg-orange-500', 'text-white', 'border-orange-500');
    btn.classList.add('border-slate-300', 'text-slate-600');
  });
  var active = document.getElementById('tab-'+tab);
  active.classList.remove('border-slate-300', 'text-slate-600');
  active.classList.add('bg-orange-500', 'text-white', 'border-orange-500');
}
</script>
@endpush
@endsection
