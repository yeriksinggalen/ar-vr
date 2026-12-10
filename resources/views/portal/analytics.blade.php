@extends('layouts.app')

@section('title', 'Analitik Pemasaran XR & Booking — NusantaraXR')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Analitik Pemasaran AR &amp; VR</h1>
            <p class="text-sm text-slate-600 mt-1">Pantau interaksi Virtual Reality 360°, Augmented Reality, dan konversi reservasi dari database.</p>
        </div>
        <a href="{{ route('portal.index') }}" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold shadow-sm">
            ← Kembali ke Portal
        </a>
    </div>

    {{-- Attribution Cards --}}
    <div class="grid sm:grid-cols-3 gap-4">
        <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Booking via Portal Web</div>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ $sourceBreakdown['portal'] }}</div>
        </div>
        <div class="p-5 rounded-2xl bg-gradient-to-br from-amber-50 to-orange-50 border border-amber-200 shadow-sm">
            <div class="text-xs font-semibold text-orange-700 uppercase tracking-wider">Konversi dari Tur VR 360°</div>
            <div class="text-3xl font-extrabold text-orange-600 mt-1">{{ $sourceBreakdown['vr_tour'] }}</div>
        </div>
        <div class="p-5 rounded-2xl bg-gradient-to-br from-teal-50 to-emerald-50 border border-teal-200 shadow-sm">
            <div class="text-xs font-semibold text-teal-700 uppercase tracking-wider">Konversi dari Preview AR 3D</div>
            <div class="text-3xl font-extrabold text-teal-600 mt-1">{{ $sourceBreakdown['ar_preview'] }}</div>
        </div>
    </div>

    {{-- Destination Performance --}}
    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100">
            <h2 class="text-lg font-bold text-slate-900">Performa Destinasi (Views, VR 360°, AR 3D, Booking)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3">Destinasi</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3 text-right">Dilihat</th>
                        <th class="px-5 py-3 text-right">Sesi VR</th>
                        <th class="px-5 py-3 text-right">Sesi AR</th>
                        <th class="px-5 py-3 text-right">Booking</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($destinations as $d)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $d->name }}</td>
                            <td class="px-5 py-3.5 text-slate-600 text-xs">{{ $d->category_label }}</td>
                            <td class="px-5 py-3.5 text-right text-slate-700">{{ $d->view_count }}</td>
                            <td class="px-5 py-3.5 text-right font-bold text-orange-600">{{ $d->vr_sessions_count }}</td>
                            <td class="px-5 py-3.5 text-right font-bold text-teal-600">{{ $d->ar_sessions_count }}</td>
                            <td class="px-5 py-3.5 text-right font-bold text-emerald-600">{{ $d->bookings_count }}</td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('portal.vr', $d->slug) }}" class="text-xs font-semibold text-orange-600 hover:underline">VR</a>
                                <a href="{{ route('portal.ar', $d->slug) }}" class="text-xs font-semibold text-teal-600 hover:underline">AR</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Bookings --}}
    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100">
            <h2 class="text-lg font-bold text-slate-900">Riwayat Reservasi Terbaru</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-5 py-3">Pengunjung</th>
                        <th class="px-5 py-3">Destinasi</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Sumber XR</th>
                        <th class="px-5 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bookings as $b)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-mono text-xs font-bold text-orange-600">{{ $b->booking_code }}</td>
                            <td class="px-5 py-3 text-slate-900">{{ $b->visitor_name }} <span class="text-xs text-slate-500">({{ $b->quantity }}x)</span></td>
                            <td class="px-5 py-3 text-slate-700">{{ $b->destination->name ?? '-' }}</td>
                            <td class="px-5 py-3 text-slate-500 text-xs">{{ $b->visit_date->format('d M Y') }}</td>
                            <td class="px-5 py-3 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 font-medium">{{ $b->experience_source }}</span>
                            </td>
                            <td class="px-5 py-3 text-right font-bold text-emerald-600">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada reservasi. Coba buat reservasi dari halaman detail destinasi, VR, atau AR!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{-- Chatbot AI Question Analytics --}}
    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-lg font-bold text-slate-900">🤖 Analitik Pertanyaan Chatbot PraWisata AI</h2>
                <p class="text-xs text-slate-500">Destinasi &amp; topik yang paling sering ditanyakan pengunjung.</p>
            </div>
            <div class="flex gap-2 text-xs font-semibold">
                <span class="px-3 py-1 rounded-full bg-amber-50 text-orange-700 border border-amber-200">Total Chat: {{ $chatbotStats['total'] }}</span>
                <span class="px-3 py-1 rounded-full bg-teal-50 text-teal-700 border border-teal-200">Gemini AI: {{ $chatbotStats['gemini'] }}</span>
            </div>
        </div>
        <div class="p-5 grid md:grid-cols-2 gap-6 border-b border-slate-100">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Top Destinasi Paling Sering Ditanya</h3>
                <div class="space-y-2">
                    @forelse($chatbotStats['top_destinations'] as $row)
                        <div class="flex items-center justify-between text-sm bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2">
                            <span class="font-semibold text-slate-800">{{ $row->destination->name ?? '-' }}</span>
                            <span class="text-xs font-bold text-orange-600">{{ $row->total }}x ditanya</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada pertanyaan terkait destinasi tertentu.</p>
                    @endforelse
                </div>
            </div>
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Distribusi Topik Pertanyaan</h3>
                <div class="flex flex-wrap gap-2">
                    @forelse($chatbotStats['topics'] as $topic => $cnt)
                        <span class="px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700">
                            {{ strtoupper($topic) }}: <strong class="text-teal-700">{{ $cnt }}</strong>
                        </span>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada data topik.</p>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3">Pertanyaan Pengunjung</th>
                        <th class="px-5 py-3">Destinasi</th>
                        <th class="px-5 py-3">Topik</th>
                        <th class="px-5 py-3">Mode</th>
                        <th class="px-5 py-3">Bahasa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($chatbotStats['recent'] as $log)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 text-slate-800">{{ $log->question }}</td>
                            <td class="px-5 py-3 text-slate-600 text-xs">{{ $log->destination->name ?? '-' }}</td>
                            <td class="px-5 py-3 text-xs"><span class="px-2 py-0.5 rounded-full bg-amber-50 text-orange-700 font-semibold">{{ $log->topic }}</span></td>
                            <td class="px-5 py-3 text-xs text-slate-600">{{ $log->mode }}</td>
                            <td class="px-5 py-3 text-xs uppercase text-slate-500">{{ $log->language }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-6 text-center text-slate-500">Belum ada riwayat chat pengunjung.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection