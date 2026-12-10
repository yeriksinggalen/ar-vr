@extends('layouts.app')

@section('title', '404 Halaman Tidak Ditemukan — NusantaraXR')

@section('content')
<div class="max-w-xl mx-auto px-4 py-20 text-center">
    <div class="bg-white border border-slate-200 rounded-3xl p-8 sm:p-10 shadow-sm space-y-4">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-amber-50 border border-amber-200 text-3xl">🧭</div>
        <h1 class="text-3xl font-black text-slate-900">404 — Halaman Tidak Ditemukan</h1>
        <p class="text-sm text-slate-600 leading-relaxed">
            Destinasi atau halaman yang Anda cari tidak tersedia atau telah dipindahkan. Yuk kembali jelajahi destinasi NusantaraXR!
        </p>
        <div class="flex flex-wrap justify-center gap-3 pt-2">
            <a href="{{ route('portal.index') }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 text-white font-bold text-sm shadow">
                🌏 Jelajahi Destinasi
            </a>
        </div>
    </div>
</div>
@endsection
