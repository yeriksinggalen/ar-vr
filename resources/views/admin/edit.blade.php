@extends('layouts.app')

@section('title', 'Edit ' . $destination->name . ' — Admin NusantaraXR')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-extrabold text-slate-900">Edit Destinasi: {{ $destination->name }}</h1>
        <a href="{{ route('admin.index') }}" class="text-sm font-semibold text-slate-600 hover:text-orange-600">← Kembali ke Admin</a>
    </div>

    <form method="POST" action="{{ route('admin.update', $destination->slug) }}" enctype="multipart/form-data" class="rounded-2xl bg-white border border-slate-200 shadow-sm p-6 grid sm:grid-cols-2 gap-4 text-sm">
        @csrf @method('PUT')
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Destinasi</label>
            <input type="text" name="name" value="{{ old('name', $destination->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:border-orange-400 outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
            <select name="category" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:border-orange-400 outline-none">
                @foreach(['alam' => 'Wisata Alam', 'budaya' => 'Situs Budaya & Sejarah', 'museum' => 'Museum', 'desa_wisata' => 'Desa Wisata', 'resor' => 'Resor & Hotel'] as $k => $v)
                    <option value="{{ $k }}" {{ $destination->category === $k ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Provinsi</label>
            <input type="text" name="province" value="{{ old('province', $destination->province) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:border-orange-400 outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Kota / Kabupaten</label>
            <input type="text" name="city" value="{{ old('city', $destination->city) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:border-orange-400 outline-none">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Alamat Lengkap</label>
            <input type="text" name="address" value="{{ old('address', $destination->address) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:border-orange-400 outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Latitude</label>
            <input type="number" step="any" name="latitude" value="{{ old('latitude', $destination->latitude) }}" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:border-orange-400 outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Longitude</label>
            <input type="number" step="any" name="longitude" value="{{ old('longitude', $destination->longitude) }}" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:border-orange-400 outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Tiket Domestik WNI (Rp)</label>
            <input type="number" name="ticket_domestic" value="{{ old('ticket_domestic', $destination->ticket_domestic) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:border-orange-400 outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Tiket Mancanegara WNA (Rp)</label>
            <input type="number" name="ticket_foreign" value="{{ old('ticket_foreign', $destination->ticket_foreign) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:border-orange-400 outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Jam Operasional</label>
            <input type="text" name="opening_hours" value="{{ old('opening_hours', $destination->opening_hours) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:border-orange-400 outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Highlights (pisahkan koma)</label>
            <input type="text" name="highlights_text" value="{{ old('highlights_text', implode(', ', $destination->highlights ?? [])) }}" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:border-orange-400 outline-none">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Tagline</label>
            <input type="text" name="tagline" value="{{ old('tagline', $destination->tagline) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:border-orange-400 outline-none">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Deskripsi</label>
            <textarea name="description" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:border-orange-400 outline-none">{{ old('description', $destination->description) }}</textarea>
        </div>

        <div class="sm:col-span-2 p-4 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center gap-4">
            <img src="{{ $destination->thumbnailUrl() }}" alt="{{ $destination->name }}" class="w-24 h-16 object-cover rounded-lg border border-slate-200 shrink-0">
            <div class="flex-1">
                <label class="block text-xs font-bold text-slate-700 mb-1">Upload Foto Thumbnail Destinasi (JPG/PNG, maks 5 MB)</label>
                <input type="file" name="thumbnail_image" accept="image/*" class="text-xs text-slate-600">
                @if($destination->thumbnail_image)
                    <div class="text-[11px] text-emerald-700 font-semibold mt-1">✓ Custom terpasang: {{ $destination->thumbnail_image }}</div>
                @endif
            </div>
        </div>
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200">
            <label class="block text-xs font-bold text-orange-700 mb-1">Upload Foto Panorama 360° (Equirectangular)</label>
            <input type="file" name="panorama_image" accept="image/*" class="text-xs text-slate-600">
            @if($destination->panorama_image)
                <div class="text-[11px] text-emerald-700 font-semibold mt-1">✓ Terpasang: {{ $destination->panorama_image }}</div>
            @endif
        </div>
        <div class="p-4 rounded-xl bg-teal-50 border border-teal-200">
            <label class="block text-xs font-bold text-teal-700 mb-1">Upload Model 3D AR (.glb / .gltf)</label>
            <input type="file" name="ar_glb_file" accept=".glb,.gltf" class="text-xs text-slate-600">
            @if($destination->ar_glb_file)
                <div class="text-[11px] text-teal-700 font-semibold mt-1">✓ Terpasang: {{ $destination->ar_glb_file }}</div>
            @endif
        </div>

        <div class="sm:col-span-2 flex justify-end pt-2">
            <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 text-white font-extrabold text-sm shadow hover:shadow-md transition">
                Simpan Perubahan
            </button>
        </div>
    </form>

    {{-- Hotspot VR Manager --}}
    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-6 space-y-5">
        <h2 class="text-lg font-bold text-slate-900">Kelola Hotspot VR 360° ({{ $destination->hotspots->count() }})</h2>

        <form method="POST" action="{{ route('admin.hotspot.store', $destination->slug) }}" class="grid sm:grid-cols-3 gap-3 text-sm p-4 rounded-xl bg-slate-50 border border-slate-200">
            @csrf
            <input type="text" name="title" required placeholder="Judul Hotspot" class="px-3 py-2 rounded-xl bg-white border border-slate-300 text-slate-900 text-xs">
            <select name="type" required class="px-3 py-2 rounded-xl bg-white border border-slate-300 text-slate-900 text-xs">
                <option value="info">Info</option>
                <option value="history">Sejarah</option>
                <option value="ticket">Tiket</option>
                <option value="photo">Spot Foto</option>
            </select>
            <input type="color" name="color" value="#f59e0b" title="Warna Hotspot" class="h-9 w-full rounded-xl bg-white border border-slate-300 p-1">
            <input type="number" step="0.1" name="position_x" value="0" required placeholder="Posisi X" class="px-3 py-2 rounded-xl bg-white border border-slate-300 text-slate-900 text-xs">
            <input type="number" step="0.1" name="position_y" value="1.8" required placeholder="Posisi Y" class="px-3 py-2 rounded-xl bg-white border border-slate-300 text-slate-900 text-xs">
            <input type="number" step="0.1" name="position_z" value="-4.5" required placeholder="Posisi Z" class="px-3 py-2 rounded-xl bg-white border border-slate-300 text-slate-900 text-xs">
            <textarea name="description" rows="2" required placeholder="Deskripsi informasi hotspot..." class="sm:col-span-3 px-3 py-2 rounded-xl bg-white border border-slate-300 text-slate-900 text-xs"></textarea>
            <div class="sm:col-span-3 flex justify-end">
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs">+ Tambah Hotspot VR</button>
            </div>
        </form>

        <div class="space-y-2">
            @foreach($destination->hotspots as $hs)
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-bold text-orange-600">{{ $hs->title }} <span class="text-slate-500 font-normal">({{ $hs->type }} &bull; X:{{ $hs->position_x }} Y:{{ $hs->position_y }} Z:{{ $hs->position_z }})</span></div>
                        <p class="text-xs text-slate-600 mt-0.5">{{ $hs->description }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.hotspot.destroy', $hs->id) }}" onsubmit="return confirm('Hapus hotspot ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-3 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection