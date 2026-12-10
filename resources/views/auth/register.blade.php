@extends('layouts.app')

@section('title', 'Daftar Akun Wisatawan — NusantaraXR')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="rounded-3xl bg-white border border-slate-200 p-8 space-y-6 shadow-md">
        <div class="text-center space-y-2">
            <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold">
                Akun Wisatawan NusantaraXR
            </span>
            <h1 class="text-2xl font-extrabold text-slate-900">Mulai Petualangan Anda</h1>
            <p class="text-xs text-slate-500">Daftar untuk menyimpan E-Ticket QR Code dan riwayat reservasi destinasi wisata Anda.</p>
        </div>

        @if($errors->any())
            <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                @foreach($errors->all() as $err)
                    <div>• {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-sm text-slate-900 focus:border-orange-400 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-sm text-slate-900 focus:border-orange-400 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-sm text-slate-900 focus:border-orange-400 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" required class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-sm text-slate-900 focus:border-orange-400 focus:outline-none">
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-extrabold text-sm shadow transition">
                Buat Akun Wisatawan
            </button>
        </form>

        <div class="text-center text-xs text-slate-500">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-orange-600 font-bold hover:underline">Masuk di sini</a>
        </div>
    </div>
</div>
@endsection