@extends('layouts.app')

@section('title', 'Masuk Portal RBAC — NusantaraXR')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid lg:grid-cols-12 gap-8 items-stretch">
        {{-- Left Copywriting & Demo RBAC Cards --}}
        <div class="lg:col-span-7 rounded-3xl bg-gradient-to-br from-amber-50 via-white to-teal-50 border border-slate-200 overflow-hidden relative p-7 sm:p-9 flex flex-col justify-between shadow-sm">
            <div class="relative z-10 space-y-4">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-100 border border-amber-200 text-orange-700 text-xs font-bold">
                    🔐 Role-Based Access Control (RBAC)
                </span>
                <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 leading-tight">
                    Satu Portal Terpadu untuk <span class="text-orange-600">Wisatawan, Pengelola XR, &amp; Petugas Loket</span>
                </h1>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Kelola aset Virtual Reality 360°, model Augmented Reality 3D, validasi E-Ticket QR, hingga pantau konversi pemasaran pariwisata sesuai peran Anda.
                </p>
            </div>

            <div class="relative z-10 mt-8 space-y-3">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">
                    Akun Demo Cepat (Password semua akun: <code class="bg-amber-100 text-orange-700 px-1.5 py-0.5 rounded">1234567890</code>)
                </div>
                <div class="grid sm:grid-cols-2 gap-3">
                    @php
                        $demos = [
                            ['email' => 'admin@nusantaraxr.id', 'role' => 'Super Admin', 'desc' => 'Akses penuh: Destinasi, User RBAC, Analitik & Booking', 'badge' => 'bg-rose-100 text-rose-700 border-rose-200', 'border' => 'border-l-4 border-l-rose-500'],
                            ['email' => 'pengelola@nusantaraxr.id', 'role' => 'Pengelola Destinasi XR', 'desc' => 'Upload Panorama 360°, Model .GLB & Hotspot VR', 'badge' => 'bg-amber-100 text-orange-700 border-amber-200', 'border' => 'border-l-4 border-l-orange-500'],
                            ['email' => 'loket@nusantaraxr.id', 'role' => 'Petugas Loket', 'desc' => 'Verifikasi E-Ticket QR & Konfirmasi Reservasi', 'badge' => 'bg-teal-100 text-teal-700 border-teal-200', 'border' => 'border-l-4 border-l-teal-500'],
                            ['email' => 'wisatawan@nusantaraxr.id', 'role' => 'Wisatawan', 'desc' => 'Dompet E-Ticket QR & Riwayat Perjalanan', 'badge' => 'bg-emerald-100 text-emerald-700 border-emerald-200', 'border' => 'border-l-4 border-l-emerald-500'],
                        ];
                    @endphp
                    @foreach($demos as $d)
                        <button type="button" onclick="fillDemo('{{ $d['email'] }}')" class="text-left p-3.5 rounded-2xl bg-white hover:bg-amber-50/50 border border-slate-200 {{ $d['border'] }} hover:border-orange-300 shadow-sm transition group">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $d['badge'] }}">{{ $d['role'] }}</span>
                                <span class="text-[10px] text-orange-600 opacity-0 group-hover:opacity-100 transition font-semibold">Pilih →</span>
                            </div>
                            <div class="text-xs font-mono font-semibold text-slate-900 mt-1.5">{{ $d['email'] }}</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">{{ $d['desc'] }}</div>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right Login Form --}}
        <div class="lg:col-span-5 rounded-3xl bg-white border border-slate-200 p-7 sm:p-9 flex flex-col justify-center space-y-6 shadow-md">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900">Masuk ke Akun Anda</h2>
                <p class="text-xs text-slate-500 mt-1">Klik salah satu kartu akun demo di samping atau masukkan kredensial Anda.</p>
            </div>

            @if($errors->any())
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                    <input id="login-email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@nusantaraxr.id"
                           class="w-full px-4 py-3 rounded-xl bg-white border border-slate-300 text-sm text-slate-900 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                    <input id="login-password" type="password" name="password" required placeholder="••••••••••"
                           class="w-full px-4 py-3 rounded-xl bg-white border border-slate-300 text-sm text-slate-900 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 focus:outline-none">
                </div>
                <label class="flex items-center gap-2 text-xs text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 accent-orange-500">
                    Ingat sesi saya di perangkat ini
                </label>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-extrabold text-sm shadow-md transition">
                    Masuk Sekarang
                </button>
            </form>

            <div class="pt-4 border-t border-slate-100 text-center text-xs text-slate-500">
                Belum punya akun wisatawan?
                <a href="{{ route('register') }}" class="text-orange-600 font-bold hover:underline">Daftar Gratis di Sini</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fillDemo(email) {
        document.getElementById('login-email').value = email;
        document.getElementById('login-password').value = '1234567890';
    }
</script>
@endpush