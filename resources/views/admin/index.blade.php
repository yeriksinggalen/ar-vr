@extends('layouts.app')

@section('title', 'Panel Kerja RBAC — NusantaraXR')

@section('content')
@php $user = auth()->user(); @endphp
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="rounded-2xl bg-gradient-to-r from-amber-50 via-white to-teal-50 border border-slate-200 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
        <div>
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-100 text-orange-700 text-[11px] font-bold border border-amber-200 mb-2">
                Masuk sebagai: {{ $user->name }} ({{ $user->roleLabel() }})
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Panel Kerja Terpadu NusantaraXR</h1>
            <p class="text-sm text-slate-600 mt-1">
                @if($user->hasRole('super_admin'))
                    Kendali penuh atas destinasi wisata, aset VR/AR, reservasi E-Ticket, dan hak akses pengguna.
                @elseif($user->hasRole('destination_manager'))
                    Kelola informasi destinasi, unggah Foto Panorama 360° &amp; Model 3D (.glb), serta atur Hotspot VR.
                @else
                    Validasi E-Ticket QR Code pengunjung dan perbarui status check-in reservasi wisata.
                @endif
            </p>
        </div>
        <a href="{{ route('portal.index') }}" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold shrink-0 shadow-sm">
            ← Lihat Portal Publik
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
            @foreach($errors->all() as $err)
                <div>• {{ $err }}</div>
            @endforeach
        </div>
    @endif

    {{-- Super Admin Only: Add Destination --}}
    @if($user->hasRole('super_admin'))
    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-6 space-y-4">
        <h2 class="text-lg font-bold text-slate-900">+ Tambah Destinasi Wisata Baru</h2>
        <form method="POST" action="{{ route('admin.store') }}" enctype="multipart/form-data" class="grid md:grid-cols-3 gap-4 text-sm">
            @csrf
            <input type="text" name="name" required placeholder="Nama Destinasi" class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-800 focus:border-orange-400 outline-none">
            <select name="category" required class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-800 focus:border-orange-400 outline-none">
                <option value="alam">Wisata Alam</option>
                <option value="budaya">Situs Budaya &amp; Sejarah</option>
                <option value="museum">Museum</option>
                <option value="desa_wisata">Desa Wisata</option>
                <option value="resor">Resor &amp; Hotel</option>
            </select>
            <input type="text" name="province" required placeholder="Provinsi" class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-800 focus:border-orange-400 outline-none">
            <input type="text" name="city" required placeholder="Kota / Kabupaten" class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-800 focus:border-orange-400 outline-none">
            <input type="text" name="address" required placeholder="Alamat Lengkap" class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-800 focus:border-orange-400 outline-none">
            <input type="text" name="opening_hours" required placeholder="Jam Buka" class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-800 focus:border-orange-400 outline-none">
            <input type="number" step="any" name="latitude" placeholder="Latitude" class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-800 focus:border-orange-400 outline-none">
            <input type="number" step="any" name="longitude" placeholder="Longitude" class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-800 focus:border-orange-400 outline-none">
            <input type="text" name="tagline" required placeholder="Tagline Singkat" class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-800 focus:border-orange-400 outline-none">
            <input type="number" name="ticket_domestic" required value="50000" placeholder="Tiket WNI (Rp)" class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-800 focus:border-orange-400 outline-none">
            <input type="number" name="ticket_foreign" required value="150000" placeholder="Tiket WNA (Rp)" class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-800 focus:border-orange-400 outline-none">
            <input type="text" name="highlights_text" placeholder="Highlights (pisahkan koma)" class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-800 focus:border-orange-400 outline-none">
            <textarea name="description" required rows="2" placeholder="Deskripsi lengkap destinasi..." class="md:col-span-3 px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-800 focus:border-orange-400 outline-none"></textarea>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Foto Thumbnail Destinasi (Opsional)</label>
                <input type="file" name="thumbnail_image" accept="image/*" class="text-xs text-slate-600">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Foto Panorama 360° (Opsional)</label>
                <input type="file" name="panorama_image" accept="image/*" class="text-xs text-slate-600">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Model 3D AR (.glb / .gltf, Opsional)</label>
                <input type="file" name="ar_glb_file" accept=".glb,.gltf" class="text-xs text-slate-600">
            </div>
            <div class="md:col-span-3 flex items-center justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 text-white font-extrabold text-sm shadow hover:shadow-md transition">Simpan Destinasi</button>
            </div>
        </form>
    </div>
    @endif

    {{-- Super Admin & Destination Manager: Destinations & XR Assets --}}
    @if($user->hasRole('super_admin', 'destination_manager'))
    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100">
            <h2 class="text-lg font-bold text-slate-900">Daftar Destinasi &amp; Aset XR ({{ $destinations->count() }})</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3">Destinasi</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3">Aset VR 360°</th>
                        <th class="px-5 py-3">Aset AR .GLB</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($destinations as $d)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3.5 font-semibold text-slate-900">
                                {{ $d->name }}
                                <div class="text-xs font-normal text-slate-500">{{ $d->province }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ $d->category_label }}</td>
                            <td class="px-5 py-3.5 text-xs">
                                @if($d->panorama_image)
                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-medium">Foto 360° Custom</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600">Prosedural ({{ $d->vr_scene_type }})</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs">
                                @if($d->ar_glb_file)
                                    <span class="px-2.5 py-0.5 rounded-full bg-teal-100 text-teal-700 font-medium">GLB Custom</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600">Prosedural ({{ $d->ar_model_type }})</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.edit', $d->slug) }}" class="px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-orange-700 border border-amber-200 text-xs font-semibold">Edit / Hotspot / Aset</a>
                                @if($user->hasRole('super_admin'))
                                    <form method="POST" action="{{ route('admin.destroy', $d->slug) }}" class="inline" onsubmit="return confirm('Hapus destinasi ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Super Admin & Ticket Officer: Bookings & E-Ticket Verification --}}
    @if($user->hasRole('super_admin', 'ticket_officer'))
    <div class="rounded-2xl bg-white border border-teal-200 shadow-sm p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-slate-900">📷 Verifikasi Cepat &amp; Scan QR E-Ticket</h2>
                <p class="text-xs text-slate-500">Masukkan kode booking secara manual atau pindai QR Code E-Ticket pengunjung lewat kamera.</p>
            </div>
            <button type="button" id="btn-toggle-qr-cam" onclick="toggleQrScanner()" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-extrabold text-xs shrink-0 shadow-sm">
                📷 Buka Kamera Scanner QR
            </button>
        </div>

        <div id="qr-reader-wrap" class="hidden max-w-sm mx-auto rounded-2xl overflow-hidden border border-slate-200 bg-slate-50 p-2">
            <div id="qr-reader" class="w-full"></div>
        </div>

        <form id="verify-qr-form" method="POST" action="{{ route('admin.booking.verify') }}" class="flex flex-col sm:flex-row gap-3">
            @csrf
            <input id="verify-booking-code" type="text" name="booking_code" required placeholder="Masukkan Kode Booking (misal: NXR-AB12CD)"
                   class="flex-1 px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-sm font-mono text-slate-900 focus:border-teal-500 focus:outline-none">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm shadow-sm">
                ✓ Cek &amp; Validasi Tiket
            </button>
        </form>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100">
            <h2 class="text-lg font-bold text-slate-900">Verifikasi E-Ticket &amp; Manajemen Reservasi</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-5 py-3">Pengunjung</th>
                        <th class="px-5 py-3">Destinasi</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">E-Ticket</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bookings as $b)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-mono text-xs font-bold text-orange-600">{{ $b->booking_code }}</td>
                            <td class="px-5 py-3 text-slate-900">{{ $b->visitor_name }} <span class="text-xs text-slate-500">({{ $b->quantity }}x)</span></td>
                            <td class="px-5 py-3 text-slate-700">{{ $b->destination->name ?? '-' }}</td>
                            <td class="px-5 py-3">
                                <form method="POST" action="{{ route('admin.booking.status', $b->id) }}" class="inline-flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="px-2.5 py-1 rounded-lg bg-white border border-slate-300 text-xs text-slate-800">
                                        <option value="confirmed" {{ $b->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                        <option value="pending" {{ $b->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('portal.ticket', $b->booking_code) }}" class="text-xs text-emerald-600 hover:underline font-semibold">Lihat QR Ticket →</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-6 text-center text-slate-500">Belum ada booking.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Super Admin Only: User & Role Management --}}
    @if($user->hasRole('super_admin'))
    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100">
            <h2 class="text-lg font-bold text-slate-900">Manajemen Pengguna &amp; Role RBAC</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3">Nama</th>
                        <th class="px-5 py-3">Email</th>
                        <th class="px-5 py-3">Role Saat Ini</th>
                        <th class="px-5 py-3 text-right">Ubah Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $u)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-semibold text-slate-900">{{ $u->name }}</td>
                            <td class="px-5 py-3 font-mono text-xs text-slate-600">{{ $u->email }}</td>
                            <td class="px-5 py-3 text-xs"><span class="px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-orange-700 font-semibold">{{ $u->roleLabel() }}</span></td>
                            <td class="px-5 py-3 text-right">
                                <form method="POST" action="{{ route('admin.user.role', $u->id) }}" class="inline-flex">
                                    @csrf @method('PATCH')
                                    <select name="role" onchange="this.form.submit()" class="px-2.5 py-1 rounded-lg bg-white border border-slate-300 text-xs text-slate-800">
                                        <option value="super_admin" {{ $u->role === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                                        <option value="destination_manager" {{ $u->role === 'destination_manager' ? 'selected' : '' }}>Pengelola Destinasi XR</option>
                                        <option value="ticket_officer" {{ $u->role === 'ticket_officer' ? 'selected' : '' }}>Petugas Loket</option>
                                        <option value="visitor" {{ $u->role === 'visitor' ? 'selected' : '' }}>Wisatawan</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
@if($user->hasRole('super_admin', 'ticket_officer'))
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let qrScanner = null;
    async function toggleQrScanner() {
        const wrap = document.getElementById('qr-reader-wrap');
        const btn = document.getElementById('btn-toggle-qr-cam');
        if (qrScanner) {
            await qrScanner.stop();
            qrScanner = null;
            wrap.classList.add('hidden');
            btn.textContent = '📷 Buka Kamera Scanner QR';
            return;
        }
        wrap.classList.remove('hidden');
        btn.textContent = '⏹️ Tutup Kamera Scanner';
        qrScanner = new Html5Qrcode('qr-reader');
        try {
            await qrScanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                (decodedText) => {
                    document.getElementById('verify-booking-code').value = decodedText;
                    qrScanner.stop().then(() => {
                        qrScanner = null;
                        document.getElementById('verify-qr-form').submit();
                    });
                }
            );
        } catch (err) {
            wrap.classList.add('hidden');
            btn.textContent = '📷 Buka Kamera Scanner QR';
            alert('Kamera tidak tersedia atau izin ditolak. Silakan ketik kode booking secara manual.');
        }
    }
</script>
@endif
@endpush