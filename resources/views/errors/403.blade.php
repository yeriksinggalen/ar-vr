@extends('layouts.app')

@section('title', '403 Akses Dibatasi — NusantaraXR')

@section('content')
<div class="max-w-xl mx-auto px-4 py-20 text-center">
    <div class="bg-white border border-slate-200 rounded-3xl p-8 sm:p-10 shadow-sm space-y-4">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-rose-50 border border-rose-200 text-3xl">🔒</div>
        <h1 class="text-3xl font-black text-slate-900">403 — Akses Dibatasi</h1>
        <p class="text-sm text-slate-600 leading-relaxed">
            Maaf, peran akun Anda saat ini tidak memiliki izin untuk membuka halaman ini. Silakan kembali ke portal atau masuk dengan akun yang sesuai.
        </p>
        <div class="flex flex-wrap justify-center gap-3 pt-2">
            <a href="{{ route('portal.index') }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 text-white font-bold text-sm shadow">
                ← Kembali ke Portal
            </a>
            <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm">
                Ganti Akun
            </a>
        </div>
    </div>
</div>
@endsection
