<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>WebAR 3D {{ $destination->name }} — NusantaraXR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.146.0/build/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.146.0/examples/js/controls/OrbitControls.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.146.0/examples/js/loaders/GLTFLoader.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.146.0/examples/js/loaders/DRACOLoader.js"></script>
    <style>
        html, body { margin: 0; padding: 0; width: 100%; height: 100%; overflow: hidden; background: #020617; }
        #ar-stage { position: fixed; inset: 0; }
        #camera-video { position: fixed; inset: 0; width: 100%; height: 100%; object-fit: cover; display: none; z-index: 1; }
        #webgl-canvas { position: fixed; inset: 0; width: 100%; height: 100%; z-index: 2; }
    </style>
</head>
<body class="text-slate-100 select-none">
    <video id="camera-video" autoplay playsinline muted></video>
    <div id="ar-stage"></div>

    {{-- Top HUD --}}
    <div class="fixed top-0 inset-x-0 z-30 p-3 sm:p-4 flex flex-wrap items-center justify-between gap-2 bg-gradient-to-b from-slate-950/90 via-slate-950/60 to-transparent pointer-events-none">
        <div class="flex items-center gap-2 sm:gap-3 pointer-events-auto">
            <a href="{{ route('portal.show', $destination->slug) }}" class="px-3 py-2 rounded-xl bg-slate-900/90 hover:bg-slate-800 border border-slate-700 text-xs font-semibold text-white backdrop-blur-md">
                ← Kembali
            </a>
            <div class="px-3.5 py-1.5 rounded-xl bg-slate-900/85 border border-cyan-500/30 backdrop-blur-md">
                <div class="text-[10px] uppercase tracking-wider text-cyan-400 font-bold">WebAR 3D &bull; {{ $destination->category_label }}</div>
                <div class="text-sm sm:text-base font-extrabold text-white leading-tight">{{ $destination->name }}</div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 pointer-events-auto">
            <select onchange="if(this.value) window.location.href=this.value" class="px-3 py-2 rounded-xl bg-slate-900/90 border border-slate-700 text-xs font-semibold text-white backdrop-blur-md focus:outline-none">
                @foreach($allDestinations as $item)
                    <option value="{{ route('portal.ar', $item->slug) }}" {{ $item->id === $destination->id ? 'selected' : '' }}>
                        📱 {{ $item->name }}
                    </option>
                @endforeach
            </select>

            <button id="btn-camera" onclick="toggleCameraAR()" class="px-3.5 py-2 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 text-xs font-extrabold shadow-lg transition">
                📷 Aktifkan Kamera AR
            </button>

            <button onclick="takeSnapshot()" class="px-3 py-2 rounded-xl bg-slate-900/90 hover:bg-slate-800 border border-slate-700 text-xs font-semibold text-white backdrop-blur-md">
                📸 Foto AR
            </button>

            <button onclick="openArBooking()" class="px-3.5 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-extrabold shadow-lg transition">
                🎟️ Pesan Tiket
            </button>
        </div>
    </div>

    {{-- Bottom Controls --}}
    <div class="fixed bottom-4 inset-x-0 z-30 px-4 flex justify-center pointer-events-none">
        <div class="pointer-events-auto flex flex-wrap items-center justify-center gap-3 px-4 py-2.5 rounded-2xl bg-slate-950/85 border border-slate-800 backdrop-blur-md">
            <div class="flex items-center gap-2 text-xs">
                <span class="text-slate-400">Skala 3D:</span>
                <input id="scale-slider" type="range" min="0.5" max="2.0" step="0.1" value="1.0" class="w-24 accent-cyan-400">
            </div>
            <button id="btn-rotate" onclick="toggleAutoRotate()" class="px-3 py-1.5 rounded-xl bg-slate-800 text-xs font-semibold text-amber-300">
                ⟳ Auto-Rotate: ON
            </button>
            <button onclick="toggleWireframe()" class="px-3 py-1.5 rounded-xl bg-slate-800 text-xs font-semibold text-slate-200">
                🕸️ Wireframe
            </button>
            <a href="{{ route('portal.vr', $destination->slug) }}" class="px-3 py-1.5 rounded-xl bg-amber-500/20 border border-amber-500/30 text-amber-300 text-xs font-bold">
                🥽 Pindah ke VR 360°
            </a>
        </div>
    </div>

    {{-- Camera Error / Info Toast --}}
    <div id="ar-toast" class="hidden fixed top-20 left-1/2 -translate-x-1/2 z-40 px-4 py-2.5 rounded-xl bg-slate-900 border border-cyan-500/40 text-xs text-cyan-200 shadow-xl"></div>

    {{-- Quick Booking Modal inside AR --}}
    <div id="ar-booking-modal" class="hidden fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-md rounded-2xl bg-slate-900 border border-slate-700 p-6 space-y-4 shadow-2xl">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-extrabold text-white">Pesan Tiket {{ $destination->name }}</h3>
                <button onclick="closeArBooking()" class="text-slate-400 hover:text-white font-bold">✕</button>
            </div>
            <div id="ar-booking-result" class="hidden p-3 rounded-xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-200 text-xs"></div>
            <form id="ar-booking-form" class="space-y-3">
                <input type="hidden" name="experience_source" value="ar_preview">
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
                    Konfirmasi Booking dari AR
                </button>
            </form>
        </div>
    </div>

    <script>
        const modelType = @json($destination->ar_model_type);
        const customGlbUrl = @json($destination->ar_glb_file ? asset('storage/' . $destination->ar_glb_file) : null);
        const accentColor = @json($destination->vr_accent_color);

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(50, window.innerWidth / window.innerHeight, 0.1, 100);
        camera.position.set(0, 2.5, 6.5);

        const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, preserveDrawingBuffer: true });
        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.domElement.id = 'webgl-canvas';
        document.getElementById('ar-stage').appendChild(renderer.domElement);

        const controls = new THREE.OrbitControls(camera, renderer.domElement);
        controls.enableDamping = true;
        controls.autoRotate = true;
        controls.autoRotateSpeed = 1.6;

        // Lighting
        scene.add(new THREE.AmbientLight(0xffffff, 0.75));
        const dirLight = new THREE.DirectionalLight(0xfffbeb, 1.1);
        dirLight.position.set(5, 10, 7);
        scene.add(dirLight);
        const rimLight = new THREE.DirectionalLight(0x38bdf8, 0.5);
        rimLight.position.set(-6, 4, -5);
        scene.add(rimLight);

        // AR Ground Reticle Ring
        const ringGeo = new THREE.RingGeometry(1.9, 2.05, 48);
        const ringMat = new THREE.MeshBasicMaterial({ color: accentColor, side: THREE.DoubleSide, transparent: true, opacity: 0.75 });
        const reticle = new THREE.Mesh(ringGeo, ringMat);
        reticle.rotation.x = -Math.PI / 2;
        reticle.position.y = -0.02;
        scene.add(reticle);

        // Build Procedural 3D Indonesian Landmark Group
        const landmarkGroup = new THREE.Group();
        const meshes = [];
        function addMesh(geo, color, x, y, z, rx = 0, ry = 0, rz = 0) {
            const mat = new THREE.MeshStandardMaterial({ color, roughness: 0.55, metalness: 0.15 });
            const m = new THREE.Mesh(geo, mat);
            m.position.set(x, y, z);
            m.rotation.set(rx, ry, rz);
            landmarkGroup.add(m);
            meshes.push(m);
            return m;
        }

        if (modelType === 'borobudur') {
            addMesh(new THREE.BoxGeometry(3.2, 0.35, 3.2), 0x57534e, 0, 0.17, 0);
            addMesh(new THREE.BoxGeometry(2.5, 0.35, 2.5), 0x78716c, 0, 0.52, 0);
            addMesh(new THREE.BoxGeometry(1.8, 0.35, 1.8), 0x57534e, 0, 0.87, 0);
            addMesh(new THREE.CylinderGeometry(0.75, 0.85, 0.3, 24), 0x78716c, 0, 1.2, 0);
            addMesh(new THREE.ConeGeometry(0.45, 0.9, 24), 0xa8a29e, 0, 1.8, 0);
            for (let i = 0; i < 6; i++) {
                const a = (i / 6) * Math.PI * 2;
                addMesh(new THREE.ConeGeometry(0.14, 0.35, 12), 0xd6d3d1, Math.cos(a) * 1.0, 1.25, Math.sin(a) * 1.0);
            }
        } else if (modelType === 'prambanan') {
            addMesh(new THREE.BoxGeometry(2.4, 0.3, 1.8), 0x57534e, 0, 0.15, 0);
            addMesh(new THREE.ConeGeometry(0.55, 2.4, 4), 0x44403c, 0, 1.5, 0, 0, Math.PI / 4, 0);
            addMesh(new THREE.ConeGeometry(0.4, 1.8, 4), 0x57534e, -0.9, 1.2, 0.2, 0, Math.PI / 4, 0);
            addMesh(new THREE.ConeGeometry(0.4, 1.8, 4), 0x57534e, 0.9, 1.2, 0.2, 0, Math.PI / 4, 0);
        } else if (modelType === 'bromo' || modelType === 'kawah_ijen') {
            addMesh(new THREE.CylinderGeometry(0.7, 1.8, 1.4, 24, 1, true), 0x78350f, 0, 0.7, 0);
            addMesh(new THREE.CylinderGeometry(0.65, 0.65, 0.15, 24), modelType === 'kawah_ijen' ? 0x38bdf8 : 0xf97316, 0, 1.15, 0);
            addMesh(new THREE.ConeGeometry(0.9, 1.2, 16), 0x451a03, -1.3, 0.6, 0.5);
        } else if (modelType === 'mbaru_niang') {
            addMesh(new THREE.CylinderGeometry(1.3, 1.3, 0.15, 24), 0x15803d, 0, 0.08, 0);
            addMesh(new THREE.ConeGeometry(0.85, 1.9, 16), 0x451a03, 0, 1.05, 0);
            addMesh(new THREE.ConeGeometry(0.55, 1.3, 16), 0x78350f, -1.1, 0.75, 0.5);
            addMesh(new THREE.ConeGeometry(0.55, 1.3, 16), 0x78350f, 1.1, 0.75, 0.5);
        } else if (modelType === 'pura_bali') {
            addMesh(new THREE.BoxGeometry(2.6, 0.2, 2.2), 0x78716c, 0, 0.1, 0);
            addMesh(new THREE.BoxGeometry(0.45, 1.4, 0.45), 0x9a3412, -0.65, 0.9, 0);
            addMesh(new THREE.BoxGeometry(0.45, 1.4, 0.45), 0x9a3412, 0.65, 0.9, 0);
            addMesh(new THREE.ConeGeometry(0.42, 0.7, 4), 0xd97706, -0.65, 1.95, 0, 0, Math.PI / 4, 0);
            addMesh(new THREE.ConeGeometry(0.42, 0.7, 4), 0xd97706, 0.65, 1.95, 0, 0, Math.PI / 4, 0);
        } else if (modelType === 'museum_gajah' || modelType === 'ullen_sentalu') {
            addMesh(new THREE.BoxGeometry(2.6, 0.25, 2.0), 0x334155, 0, 0.12, 0);
            addMesh(new THREE.BoxGeometry(2.2, 1.0, 1.6), 0xe2e8f0, 0, 0.75, 0);
            addMesh(new THREE.ConeGeometry(1.5, 0.8, 4), 0xb45309, 0, 1.65, 0, 0, Math.PI / 4, 0);
            addMesh(new THREE.DodecahedronGeometry(0.28), 0xeab308, 0, 0.65, 1.1);
        } else if (modelType === 'resort_villa') {
            addMesh(new THREE.CylinderGeometry(1.7, 1.7, 0.15, 32), 0x06b6d4, 0, 0.08, 0);
            addMesh(new THREE.BoxGeometry(1.6, 0.55, 1.2), 0xfef3c7, 0, 0.45, 0);
            addMesh(new THREE.ConeGeometry(1.3, 0.75, 4), 0xb45309, 0, 1.1, 0, 0, Math.PI / 4, 0);
        } else {
            // Raja Ampat / Komodo / Danau Toba Archipelago
            addMesh(new THREE.CylinderGeometry(1.8, 1.8, 0.12, 32), 0x0ea5e9, 0, 0.06, 0);
            addMesh(new THREE.ConeGeometry(0.65, 1.3, 12), 0x15803d, 0, 0.72, 0);
            addMesh(new THREE.ConeGeometry(0.45, 0.9, 12), 0x166534, -0.9, 0.52, 0.4);
            addMesh(new THREE.ConeGeometry(0.5, 1.0, 12), 0x14532d, 0.85, 0.57, -0.3);
        }

        scene.add(landmarkGroup);

        if (customGlbUrl && typeof THREE.GLTFLoader !== 'undefined') {
            const loader = new THREE.GLTFLoader();
            if (typeof THREE.DRACOLoader !== 'undefined') {
                const dracoLoader = new THREE.DRACOLoader();
                dracoLoader.setDecoderPath('https://cdn.jsdelivr.net/npm/three@0.146.0/examples/js/libs/draco/gltf/');
                loader.setDRACOLoader(dracoLoader);
            }
            loader.load(
                customGlbUrl,
                (gltf) => {
                    while (landmarkGroup.children.length > 0) {
                        landmarkGroup.remove(landmarkGroup.children[0]);
                    }
                    const model = gltf.scene;
                    const box = new THREE.Box3().setFromObject(model);
                    const size = box.getSize(new THREE.Vector3()).length() || 1;
                    const scale = 2.8 / size;
                    const center = box.getCenter(new THREE.Vector3());
                    model.scale.setScalar(scale);
                    model.position.set(
                        -center.x * scale,
                        -box.min.y * scale - 0.6,
                        -center.z * scale
                    );
                    landmarkGroup.add(model);
                    showToast('Model 3D .GLB custom berhasil dimuat!');
                },
                undefined,
                (err) => {
                    console.error('Gagal memuat model .GLB:', err);
                    showToast('Gagal memuat .GLB custom — menampilkan model 3D bawaan.');
                }
            );
        }

        function animate() {
            requestAnimationFrame(animate);
            controls.update();
            renderer.render(scene, camera);
        }
        animate();

        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });

        document.getElementById('scale-slider').addEventListener('input', (e) => {
            const s = parseFloat(e.target.value);
            landmarkGroup.scale.set(s, s, s);
        });

        function toggleAutoRotate() {
            controls.autoRotate = !controls.autoRotate;
            document.getElementById('btn-rotate').textContent = '⟳ Auto-Rotate: ' + (controls.autoRotate ? 'ON' : 'OFF');
        }

        let wireframeOn = false;
        function toggleWireframe() {
            wireframeOn = !wireframeOn;
            meshes.forEach(m => m.material.wireframe = wireframeOn);
        }

        let cameraStream = null;
        async function toggleCameraAR() {
            const video = document.getElementById('camera-video');
            const btn = document.getElementById('btn-camera');
            if (cameraStream) {
                cameraStream.getTracks().forEach(t => t.stop());
                cameraStream = null;
                video.style.display = 'none';
                btn.textContent = '📷 Aktifkan Kamera AR';
                return;
            }
            try {
                cameraStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false });
                video.srcObject = cameraStream;
                video.style.display = 'block';
                btn.textContent = '⏹️ Matikan Kamera AR';
                showToast('Kamera AR aktif! Putar & perbesar objek 3D di dunia nyata.');
            } catch (err) {
                showToast('Izin kamera ditolak atau tidak tersedia. Mode Studio 3D tetap aktif.');
            }
        }

        function showToast(msg) {
            const t = document.getElementById('ar-toast');
            t.textContent = msg;
            t.classList.remove('hidden');
            setTimeout(() => t.classList.add('hidden'), 4000);
        }

        function takeSnapshot() {
            const canvas = document.createElement('canvas');
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            const ctx = canvas.getContext('2d');
            const video = document.getElementById('camera-video');
            if (cameraStream && video.readyState >= 2) {
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            } else {
                ctx.fillStyle = '#020617';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
            }
            ctx.drawImage(renderer.domElement, 0, 0, canvas.width, canvas.height);
            const link = document.createElement('a');
            link.download = 'NusantaraXR-AR-{{ $destination->slug }}.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        }

        function openArBooking() {
            document.getElementById('ar-booking-modal').classList.remove('hidden');
        }
        function closeArBooking() {
            document.getElementById('ar-booking-modal').classList.add('hidden');
        }

        document.getElementById('ar-booking-form').addEventListener('submit', async function (e) {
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
                const box = document.getElementById('ar-booking-result');
                box.innerHTML = `✅ Berhasil! Kode Booking: <strong>${data.booking.booking_code}</strong> &bull; Total: <strong>${data.formatted_total}</strong> <a href="${data.ticket_url}" target="_blank" class="underline font-bold ml-2">Buka E-Ticket QR →</a>`;
                box.classList.remove('hidden');
                this.reset();
            }
        });
    </script>
</body>
</html>
