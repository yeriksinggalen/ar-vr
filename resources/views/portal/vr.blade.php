<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>VR 360° {{ $destination->name }} — NusantaraXR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://aframe.io/releases/1.6.0/aframe.min.js"></script>
    <style>
        html, body { margin: 0; padding: 0; width: 100%; height: 100%; overflow: hidden; background: #020617; }
        a-scene { width: 100%; height: 100%; }
    </style>
</head>
<body class="text-slate-100 select-none">
    {{-- Top HUD --}}
    <div class="fixed top-0 inset-x-0 z-30 p-3 sm:p-4 flex flex-wrap items-center justify-between gap-2 bg-gradient-to-b from-slate-950/90 via-slate-950/60 to-transparent pointer-events-none">
        <div class="flex items-center gap-2 sm:gap-3 pointer-events-auto">
            <a href="{{ route('portal.show', $destination->slug) }}" class="px-3 py-2 rounded-xl bg-slate-900/90 hover:bg-slate-800 border border-slate-700 text-xs font-semibold text-white backdrop-blur-md transition">
                ← Kembali
            </a>
            <div class="px-3.5 py-1.5 rounded-xl bg-slate-900/85 border border-slate-700/80 backdrop-blur-md">
                <div class="text-[10px] uppercase tracking-wider text-amber-400 font-bold">VR 360° &bull; {{ $destination->category_label }}</div>
                <div class="text-sm sm:text-base font-extrabold text-white leading-tight">{{ $destination->name }}</div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 pointer-events-auto">
            <select onchange="if(this.value) window.location.href=this.value" class="px-3 py-2 rounded-xl bg-slate-900/90 border border-slate-700 text-xs font-semibold text-white backdrop-blur-md focus:outline-none">
                @foreach($allDestinations as $item)
                    <option value="{{ route('portal.vr', $item->slug) }}" {{ $item->id === $destination->id ? 'selected' : '' }}>
                        📍 {{ $item->name }}
                    </option>
                @endforeach
            </select>

            <button id="btn-narration" onclick="toggleNarration()" class="px-3 py-2 rounded-xl bg-slate-900/90 hover:bg-slate-800 border border-slate-700 text-xs font-semibold text-cyan-300 backdrop-blur-md transition">
                🔊 Narasi Suara
            </button>

            <button onclick="document.querySelector('a-scene').enterVR()" class="px-3 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-extrabold shadow-lg transition">
                🥽 Mode Headset VR
            </button>

            <button onclick="openVrBooking()" class="px-3.5 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-extrabold shadow-lg transition">
                🎟️ Pesan Tiket
            </button>
        </div>
    </div>

    {{-- Hotspot Info Card Overlay --}}
    <div id="hotspot-card" class="hidden fixed right-4 top-20 z-30 w-80 max-w-[calc(100vw-2rem)] rounded-2xl bg-slate-900/95 border border-amber-500/40 p-4 shadow-2xl backdrop-blur-md">
        <div class="flex items-start justify-between gap-2">
            <div>
                <span id="hs-badge" class="inline-block px-2 py-0.5 rounded bg-amber-500/20 text-amber-300 text-[10px] font-bold uppercase">Hotspot</span>
                <h3 id="hs-title" class="text-base font-extrabold text-white mt-1"></h3>
            </div>
            <button onclick="closeHotspotCard()" class="text-slate-400 hover:text-white text-sm font-bold px-2">✕</button>
        </div>
        <p id="hs-desc" class="text-xs text-slate-300 mt-2 leading-relaxed"></p>
        <div class="mt-3 pt-2 border-t border-slate-800 flex justify-between items-center">
            <button onclick="speakCurrentHotspot()" class="text-xs text-cyan-300 hover:underline font-semibold">🔊 Bacakan Info</button>
            <a href="{{ route('portal.ar', $destination->slug) }}" class="text-xs text-amber-400 hover:underline font-semibold">Lihat di AR 3D →</a>
        </div>
    </div>

    {{-- Bottom Hotspot Quick Bar --}}
    <div class="fixed bottom-4 inset-x-0 z-30 px-4 flex justify-center pointer-events-none">
        <div class="pointer-events-auto flex flex-wrap items-center justify-center gap-2 p-2 rounded-2xl bg-slate-950/85 border border-slate-800 backdrop-blur-md max-w-4xl">
            <span class="text-[11px] text-slate-400 px-2 hidden sm:inline">Klik Hotspot 360°:</span>
            @foreach($destination->hotspots as $idx => $hs)
                <button onclick="selectHotspot({{ $idx }})"
                        class="px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-700 text-xs font-semibold text-white transition flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full" style="background: {{ $hs->color }}"></span>
                    {{ $hs->title }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- Quick Booking Modal inside VR --}}
    <div id="vr-booking-modal" class="hidden fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-md rounded-2xl bg-slate-900 border border-slate-700 p-6 space-y-4 shadow-2xl">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-extrabold text-white">Pesan Tiket {{ $destination->name }}</h3>
                <button onclick="closeVrBooking()" class="text-slate-400 hover:text-white font-bold">✕</button>
            </div>
            <div id="vr-booking-result" class="hidden p-3 rounded-xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-200 text-xs"></div>
            <form id="vr-booking-form" class="space-y-3">
                <input type="hidden" name="experience_source" value="vr_tour">
                <input type="text" name="visitor_name" required placeholder="Nama Lengkap" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                <div class="grid grid-cols-2 gap-2">
                    <input type="email" name="visitor_email" required placeholder="Email" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                    <input type="text" name="visitor_phone" required placeholder="No. WhatsApp" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <select name="visitor_type" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                        <option value="domestik">WNI ({{ $destination->formattedDomesticPrice() }})</option>
                        <option value="mancanegara">WNA ({{ $destination->formattedForeignPrice() }})</option>
                    </select>
                    <input type="number" name="quantity" min="1" value="2" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                </div>
                <input type="date" name="visit_date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+3 days')) }}" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-extrabold text-sm">
                    Konfirmasi Booking dari VR
                </button>
            </form>
        </div>
    </div>

    {{-- A-Frame 360 VR Scene --}}
    <a-scene cursor="rayOrigin: mouse" raycaster="objects: .clickable" vr-mode-ui="enabled: false">
        @if($destination->panorama_image)
            <a-sky src="{{ asset('storage/' . $destination->panorama_image) }}" rotation="0 -90 0"></a-sky>
        @else
            <a-sky color="{{ $destination->vr_sky_color }}"></a-sky>
        @endif
        <a-light type="ambient" color="#ffffff" intensity="0.7"></a-light>
        <a-light type="directional" color="#fde68a" intensity="0.9" position="4 8 3"></a-light>

        {{-- Ground / Water Plane --}}
        <a-circle rotation="-90 0 0" radius="45" color="{{ $destination->vr_ground_color }}" roughness="0.85"></a-circle>
        <a-ring rotation="-90 0 0" radius-inner="2.2" radius-outer="2.35" color="{{ $destination->vr_accent_color }}" position="0 0.02 0"></a-ring>

        {{-- Procedural 360 Environment tailored per destination type --}}
        @php $scene = $destination->vr_scene_type; @endphp

        @if($scene === 'candi_borobudur')
            {{-- Stepped Borobudur Monument + Surrounding Stupas --}}
            <a-entity position="0 0 -10">
                <a-box width="10" height="1.2" depth="10" position="0 0.6 0" color="#57534e"></a-box>
                <a-box width="8" height="1.2" depth="8" position="0 1.8 0" color="#78716c"></a-box>
                <a-box width="6" height="1.2" depth="6" position="0 3.0 0" color="#57534e"></a-box>
                <a-cylinder radius="2.4" height="0.8" position="0 4.0 0" color="#78716c"></a-cylinder>
                <a-cone radius-bottom="1.2" radius-top="0.15" height="2.4" position="0 5.6 0" color="#a8a29e"></a-cone>
                @for($i = 0; $i < 6; $i++)
                    @php $ang = $i * 60; $rx = cos(deg2rad($ang)) * 3.2; $rz = sin(deg2rad($ang)) * 3.2; @endphp
                    <a-cone radius-bottom="0.45" radius-top="0.1" height="1.1" position="{{ $rx }} 4.1 {{ $rz }}" color="#d6d3d1"></a-cone>
                @endfor
            </a-entity>
        @elseif($scene === 'candi_prambanan')
            {{-- Towering Prambanan Spires --}}
            <a-entity position="0 0 -11">
                <a-box width="4" height="2" depth="4" position="0 1 0" color="#57534e"></a-box>
                <a-cone radius-bottom="1.8" radius-top="0.2" height="7.5" position="0 5.7 0" color="#44403c"></a-cone>
                <a-cone radius-bottom="1.3" radius-top="0.15" height="5.5" position="-4.5 3.7 0.5" color="#57534e"></a-cone>
                <a-cone radius-bottom="1.3" radius-top="0.15" height="5.5" position="4.5 3.7 0.5" color="#57534e"></a-cone>
            </a-entity>
        @elseif(in_array($scene, ['bromo_volcano', 'kawah_ijen']))
            {{-- Volcanic Caldera + Glowing Crater / Sunrise --}}
            <a-entity position="0 0 -14">
                <a-cone radius-bottom="9" radius-top="3" height="6" position="0 3 0" color="#451a03" open-ended="true"></a-cone>
                <a-cone radius-bottom="6" radius-top="1.8" height="4.5" position="-10 2.2 3" color="#292524"></a-cone>
                <a-cone radius-bottom="7" radius-top="2.2" height="5" position="11 2.5 2" color="#1c1917"></a-cone>
                <a-sphere radius="2.2" position="4 7 -8" color="{{ $scene === 'kawah_ijen' ? '#38bdf8' : '#fb923c' }}" material="emissive: {{ $scene === 'kawah_ijen' ? '#2563eb' : '#ea580c' }}; emissiveIntensity: 0.9"></a-sphere>
            </a-entity>
        @elseif(in_array($scene, ['raja_ampat', 'komodo_island', 'danau_toba']))
            {{-- Karst Islands & Turquoise Lagoon --}}
            <a-entity position="0 0 -12">
                <a-cone radius-bottom="3.5" radius-top="1.2" height="4.5" position="0 2.2 0" color="#15803d"></a-cone>
                <a-cone radius-bottom="2.8" radius-top="0.8" height="3.6" position="-6 1.8 -2" color="#166534"></a-cone>
                <a-cone radius-bottom="3.0" radius-top="1.0" height="4.0" position="6.5 2.0 -1" color="#14532d"></a-cone>
                <a-sphere radius="1.8" position="-8 8 -10" color="#fef08a" material="emissive: #facc15; emissiveIntensity: 0.7"></a-sphere>
            </a-entity>
        @elseif($scene === 'museum_interior')
            {{-- Museum Exhibition Hall with Pedestals --}}
            <a-entity position="0 0 -7">
                <a-box width="14" height="0.3" depth="12" position="0 5.5 0" color="#1e293b"></a-box>
                <a-cylinder radius="0.7" height="1.4" position="0 0.7 0" color="#475569"></a-cylinder>
                <a-dodecahedron radius="0.6" position="0 2.1 0" color="#eab308" animation="property: rotation; to: 0 360 0; loop: true; dur: 9000"></a-dodecahedron>
                <a-cylinder radius="0.5" height="1.2" position="-4 0.6 1" color="#475569"></a-cylinder>
                <a-octahedron radius="0.45" position="-4 1.8 1" color="#38bdf8" animation="property: rotation; to: 0 360 0; loop: true; dur: 7000"></a-octahedron>
                <a-cylinder radius="0.5" height="1.2" position="4 0.6 1" color="#475569"></a-cylinder>
                <a-torus-knot radius="0.35" radius-tubular="0.08" position="4 1.8 1" color="#34d399" animation="property: rotation; to: 360 360 0; loop: true; dur: 11000"></a-torus-knot>
            </a-entity>
        @elseif(in_array($scene, ['desa_bali', 'desa_waerebo']))
            {{-- Traditional Village Houses / Mbaru Niang / Angkul-angkul --}}
            <a-entity position="0 0 -9">
                @if($scene === 'desa_waerebo')
                    <a-cone radius-bottom="2.8" radius-top="0.1" height="5.2" position="0 2.6 0" color="#451a03"></a-cone>
                    <a-cone radius-bottom="2.2" radius-top="0.1" height="4.2" position="-5.5 2.1 1" color="#78350f"></a-cone>
                    <a-cone radius-bottom="2.2" radius-top="0.1" height="4.2" position="5.5 2.1 1" color="#78350f"></a-cone>
                @else
                    <a-box width="1.2" height="3.2" depth="1.2" position="-1.5 1.6 0" color="#9a3412"></a-box>
                    <a-box width="1.2" height="3.2" depth="1.2" position="1.5 1.6 0" color="#9a3412"></a-box>
                    <a-cone radius-bottom="1.2" radius-top="0.1" height="1.5" position="-1.5 3.9 0" color="#d97706"></a-cone>
                    <a-cone radius-bottom="1.2" radius-top="0.1" height="1.5" position="1.5 3.9 0" color="#d97706"></a-cone>
                @endif
            </a-entity>
        @else
            {{-- Resort Villa & Beachfront Pavilion --}}
            <a-entity position="0 0 -9">
                <a-box width="6" height="0.4" depth="4" position="0 0.2 0" color="#d6d3d1"></a-box>
                <a-cylinder radius="0.12" height="2.6" position="-2.5 1.5 -1.5" color="#78350f"></a-cylinder>
                <a-cylinder radius="0.12" height="2.6" position="2.5 1.5 -1.5" color="#78350f"></a-cylinder>
                <a-cone radius-bottom="4.5" radius-top="0.2" height="2.0" position="0 3.7 0" color="#b45309"></a-cone>
            </a-entity>
        @endif

        {{-- Interactive 360° Hotspots from XAMPP Database --}}
        @foreach($destination->hotspots as $idx => $hs)
            <a-entity position="{{ $hs->position_x }} {{ $hs->position_y }} {{ $hs->position_z }}">
                <a-sphere class="clickable"
                          radius="0.32"
                          color="{{ $hs->color }}"
                          material="emissive: {{ $hs->color }}; emissiveIntensity: 0.45"
                          animation="property: scale; from: 1 1 1; to: 1.18 1.18 1.18; dir: alternate; loop: true; dur: 1100"
                          onclick="selectHotspot({{ $idx }})">
                </a-sphere>
                <a-ring radius-inner="0.42" radius-outer="0.48" color="#ffffff" look-at="[camera]"></a-ring>
                <a-text value="{{ $hs->title }}" align="center" color="#ffffff" width="4.5" position="0 0.68 0" look-at="[camera]"></a-text>
            </a-entity>
        @endforeach

        {{-- Camera Rig --}}
        <a-entity id="rig" position="0 1.6 0">
            <a-camera look-controls="reverseMouseDrag: false" wasd-controls="enabled: true"></a-camera>
        </a-entity>
    </a-scene>

    <script>
        const hotspots = @json($destination->hotspots->values());
        let activeHotspot = null;
        let isNarrating = false;

        function selectHotspot(index) {
            const hs = hotspots[index];
            if (!hs) return;
            activeHotspot = hs;
            document.getElementById('hs-badge').textContent = hs.type.toUpperCase();
            document.getElementById('hs-title').textContent = hs.title;
            document.getElementById('hs-desc').textContent = hs.description;
            document.getElementById('hotspot-card').classList.remove('hidden');
        }

        function closeHotspotCard() {
            document.getElementById('hotspot-card').classList.add('hidden');
        }

        function speakText(text) {
            if (!('speechSynthesis' in window)) return;
            window.speechSynthesis.cancel();
            const utter = new SpeechSynthesisUtterance(text);
            utter.lang = @json(session('app_lang', 'id') === 'en' ? 'en-US' : 'id-ID');
            utter.rate = 1.0;
            window.speechSynthesis.speak(utter);
        }

        function speakCurrentHotspot() {
            if (activeHotspot) {
                speakText(activeHotspot.title + '. ' + activeHotspot.description);
            }
        }

        function toggleNarration() {
            const btn = document.getElementById('btn-narration');
            if (isNarrating) {
                window.speechSynthesis.cancel();
                isNarrating = false;
                btn.textContent = '🔊 Narasi Suara';
            } else {
                isNarrating = true;
                btn.textContent = '⏹️ Stop Narasi';
                speakText(@json($destination->name . '. ' . $destination->tagline . '. ' . $destination->description));
            }
        }

        function openVrBooking() {
            document.getElementById('vr-booking-modal').classList.remove('hidden');
        }

        function closeVrBooking() {
            document.getElementById('vr-booking-modal').classList.add('hidden');
        }

        document.getElementById('vr-booking-form').addEventListener('submit', async function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            const res = await fetch(@json(route('portal.booking', $destination->slug)), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            });
            const data = await res.json();
            if (data.success) {
                const box = document.getElementById('vr-booking-result');
                box.innerHTML = `✅ Berhasil! Kode Booking: <strong>${data.booking.booking_code}</strong> &bull; Total: <strong>${data.formatted_total}</strong> <a href="${data.ticket_url}" target="_blank" class="underline font-bold ml-2">Buka E-Ticket QR →</a>`;
                box.classList.remove('hidden');
                this.reset();
            }
        });
    </script>
</body>
</html>
