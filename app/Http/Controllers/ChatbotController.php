<?php

namespace App\Http\Controllers;

use App\Models\ChatbotLog;
use App\Models\Destination;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    /**
     * Handle visitor chat questions grounded on NusantaraXR destinations,
     * directions (how to get there), VR/AR products, ticketing, and FAQ.
     */
    public function ask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => 'required|string|max:500',
            'history' => 'nullable|array|max:10',
            'current_slug' => 'nullable|string|max:120',
        ]);

        $userMessage = trim($validated['message']);
        $currentSlug = $validated['current_slug'] ?? null;
        $destinations = Destination::withCount(['hotspots', 'reviews'])->get();
        $currentDestination = $currentSlug ? $destinations->firstWhere('slug', $currentSlug) : null;

        $apiKey = (string) config('services.gemini.key');
        $primaryModel = (string) config('services.gemini.model', 'gemini-flash-lite-latest');

        $reply = null;
        $mode = 'local';

        if ($apiKey !== '') {
            $models = array_values(array_unique([$primaryModel, 'gemini-flash-lite-latest', 'gemini-3.6-flash']));
            foreach ($models as $model) {
                $geminiReply = $this->askGemini($apiKey, $model, $userMessage, $validated['history'] ?? [], $destinations, $currentDestination);
                if ($geminiReply !== null) {
                    $reply = $geminiReply;
                    $mode = 'gemini';
                    break;
                }
            }
        }

        if ($reply === null) {
            $reply = $this->localGroundedAnswer($userMessage, $destinations, $currentDestination);
        }

        $this->recordLog($userMessage, $destinations, $currentDestination, $mode);

        return response()->json([
            'reply' => $reply,
            'mode' => $mode,
        ]);
    }

    private function recordLog(string $message, $destinations, ?Destination $currentDestination, string $mode): void
    {
        $q = mb_strtolower($message);
        $matched = $this->matchDestinationInQuery($q, $destinations) ?? $currentDestination;
        $topic = 'umum';
        if (str_contains($q, 'rute') || str_contains($q, 'cara ke') || str_contains($q, 'menuju') || str_contains($q, 'alamat') || str_contains($q, 'lokasi') || str_contains($q, 'how to get') || str_contains($q, 'get to') || str_contains($q, 'direction') || str_contains($q, 'route')) {
            $topic = 'rute';
        } elseif (str_contains($q, 'harga') || str_contains($q, 'tiket') || str_contains($q, 'biaya') || str_contains($q, 'price') || str_contains($q, 'ticket')) {
            $topic = 'tiket';
        } elseif (str_contains($q, 'jam') || str_contains($q, 'buka') || str_contains($q, 'open') || str_contains($q, 'hours')) {
            $topic = 'jam_buka';
        } elseif (str_contains($q, 'vr') || str_contains($q, 'ar') || str_contains($q, 'oculus') || str_contains($q, 'headset')) {
            $topic = 'vr_ar';
        }

        ChatbotLog::create([
            'destination_id' => $matched?->id,
            'question' => mb_substr($message, 0, 500),
            'topic' => $topic,
            'mode' => $mode,
            'language' => $this->isEnglishQuery($q) ? 'en' : 'id',
        ]);
    }

    private function matchDestinationInQuery(string $q, $destinations): ?Destination
    {
        return $destinations->first(function ($d) use ($q) {
            $name = mb_strtolower($d->name);
            $city = mb_strtolower($d->city);
            $prov = mb_strtolower($d->province);
            $words = array_filter(explode(' ', $name), fn ($w) => mb_strlen($w) >= 4);
            foreach ($words as $w) {
                if (str_contains($q, $w)) {
                    return true;
                }
            }
            return str_contains($q, $city) || str_contains($q, $prov);
        });
    }

    private function askGemini(string $apiKey, string $model, string $message, array $history, $destinations, ?Destination $currentDestination = null): ?string
    {
        $knowledge = Cache::remember('nxr_chatbot_knowledge', 300, function () use ($destinations) {
            return $this->buildKnowledgeContext($destinations);
        });
        $pageContext = $currentDestination
            ? "\n[KONTEKS HALAMAN AKTIF: Pengunjung sedang membuka halaman destinasi \"{$currentDestination->name}\" ({$currentDestination->city}, {$currentDestination->province}). Jika pengunjung bertanya tanpa menyebut nama destinasi (misal 'tiketnya berapa?' atau 'cara ke sana?'), prioritaskan destinasi ini.]\n"
            : '';

        $contents = [];
        foreach ($history as $item) {
            if (! isset($item['role'], $item['text'])) {
                continue;
            }
            $role = $item['role'] === 'model' ? 'model' : 'user';
            $contents[] = [
                'role' => $role,
                'parts' => [['text' => mb_substr((string) $item['text'], 0, 1000)]],
            ];
        }
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $message]],
        ];

        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        try {
            $response = Http::timeout(10)
                ->withOptions(['force_ip_resolve' => 'v4'])
                ->post($endpoint, [
                    'systemInstruction' => [
                        'parts' => [[
                            'text' => "Kamu adalah Asisten PraWisata AI resmi dari NusantaraXR (Portal PraWisata AR & VR Indonesia).\n"
                                . "ATURAN KETAT:\n"
                                . "1. Jawab HANYA berdasarkan data website NusantaraXR di bawah ini (destinasi, rute/alamat/Google Maps, harga tiket, jam buka, produk VR/AR, dan FAQ).\n"
                                . "2. GAYA PERCAKAPAN SATU PER SATU (PENTING): Jangan langsung membuang semua informasi sekaligus (seperti link VR, link AR, harga, jam buka, dan rute dalam satu jawaban).\n"
                                . "   - Jika pengunjung menyebut nama destinasi tanpa pertanyaan spesifik, beri pengantar singkat (1 kalimat) lalu TANYAKAN informasi spesifik apa yang dibutuhkan (misalnya: rute/cara ke sana, harga tiket, jam buka, atau tautan Tur VR/AR).\n"
                                . "   - Jika pengunjung menanyakan satu topik spesifik (misal hanya rute, atau hanya harga tiket), jawab HANYA topik tersebut dengan singkat dan jelas, lalu tawarkan apakah ingin lanjut ke informasi lainnya.\n"
                                . "   - HANYA jika pengunjung meminta 'semuanya', 'sekalian', atau 'lengkap', barulah tampilkan seluruh detail destinasi termasuk link VR 360°, WebAR 3D, dan rute Google Maps.\n"
                                . "3. Gunakan bahasa yang sama dengan pengunjung (Indonesia atau Inggris) dengan nada ramah dan ringkas.\n"
                                . "4. Jika ada pertanyaan di luar data NusantaraXR, sampaikan dengan sopan bahwa kamu hanya membantu informasi seputar destinasi, rute, tur VR/AR, dan tiket NusantaraXR.\n\n"
                                . $pageContext . $knowledge,
                        ]],
                    ],
                    'contents' => $contents,
                    'generationConfig' => [
                        'temperature' => 0.3,
                        'maxOutputTokens' => 500,
                    ],
                ]);

            if (! $response->successful()) {
                Log::warning('Gemini API error', ['model' => $model, 'status' => $response->status(), 'body' => $response->body()]);
                return null;
            }

            $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
            return is_string($text) && trim($text) !== '' ? trim($text) : null;
        } catch (\Throwable $e) {
            Log::warning('Gemini API exception', ['model' => $model, 'error' => $e->getMessage()]);
            return null;
        }
    }

    private function buildKnowledgeContext($destinations): string
    {
        $lines = ["=== DATA PRODUK DESTINASI & RUTE (HOW TO GET THERE) ==="];
        foreach ($destinations as $d) {
            $mapsUrl = ($d->latitude && $d->longitude)
                ? "https://www.google.com/maps/dir/?api=1&destination={$d->latitude},{$d->longitude}"
                : 'https://www.google.com/maps/search/?api=1&query=' . urlencode("{$d->name} {$d->province}");

            $highlights = ! empty($d->highlights) ? implode(', ', $d->highlights) : '-';
            $lines[] = "- {$d->name} ({$d->category_label}) | Lokasi: {$d->city}, {$d->province} | Alamat: {$d->address}"
                . " | Jam Buka: {$d->opening_hours} | Tiket WNI: {$d->formattedDomesticPrice()} | Tiket WNA: {$d->formattedForeignPrice()}"
                . " | Rating: {$d->rating}/5 ({$d->reviews_count} ulasan) | Hotspot VR: {$d->hotspots_count}"
                . " | Highlights: {$highlights}"
                . " | Rute Google Maps: {$mapsUrl}"
                . " | Halaman Detail & Pesan Tiket: " . route('portal.show', $d->slug)
                . " | Tur VR 360°: " . route('portal.vr', $d->slug)
                . " | WebAR 3D: " . route('portal.ar', $d->slug)
                . " | Ringkasan: {$d->tagline}. {$d->description}";
        }

        $lines[] = "\n=== FAQ & CARA KERJA NUSANTARAXR ===";
        $lines[] = "1. Headset VR: Tidak wajib punya Oculus/Meta Quest; Tur VR 360° bisa langsung dibuka di browser HP/laptop, dan mendukung Mode Headset VR jika punya perangkatnya.";
        $lines[] = "2. WebAR 3D: Berjalan langsung di browser tanpa instal aplikasi tambahan (Three.js & WebGL), bisa memutar miniatur 3D dan mengambil Foto AR dengan kamera.";
        $lines[] = "3. Mengapa beli tiket sebelum berangkat: Destinasi prioritas (seperti naik struktur Candi Borobudur, Gunung Bromo TNBTS, Kawah Ijen) memiliki kuota harian. Memesan lebih awal menjamin kuota masuk dengan tarif resmi tanpa antre loket.";
        $lines[] = "4. Pembayaran & E-Ticket QR: Setelah memesan di halaman destinasi, pengunjung memilih pembayaran QRIS, Transfer Bank, atau Tunai di loket. Setelah dikonfirmasi, E-Ticket QR Code langsung terbit dan bisa dipindai Petugas Loket di pintu masuk.";
        $lines[] = "5. 3 Langkah Mudah: (1) Jelajah VR / AR -> (2) Pesan Tiket Online -> (3) Scan QR di Lokasi.";

        return implode("\n", $lines);
    }

    private function isEnglishQuery(string $q): bool
    {
        if (session('app_lang', 'id') === 'en') {
            return true;
        }
        $enMarkers = ['how ', 'what ', 'where ', 'when ', 'price', 'ticket', 'route', 'direction', 'open', 'hours', 'need ', 'do i ', 'can i ', 'everything', 'show all', 'install', 'get there', 'get to'];
        foreach ($enMarkers as $marker) {
            if (str_contains($q, $marker)) {
                return true;
            }
        }
        return false;
    }

    private function localGroundedAnswer(string $message, $destinations, ?Destination $currentDestination = null): string
    {
        $q = mb_strtolower($message);
        $isEn = $this->isEnglishQuery($q);
        $wantsAll = str_contains($q, 'semua') || str_contains($q, 'sekalian') || str_contains($q, 'lengkap')
            || str_contains($q, 'everything') || str_contains($q, 'all detail') || str_contains($q, 'show all');

        $matched = $destinations->first(function ($d) use ($q) {
            $name = mb_strtolower($d->name);
            $city = mb_strtolower($d->city);
            $prov = mb_strtolower($d->province);
            $words = array_filter(explode(' ', $name), fn ($w) => mb_strlen($w) >= 4);
            foreach ($words as $w) {
                if (str_contains($q, $w)) {
                    return true;
                }
            }
            return str_contains($q, $city) || str_contains($q, $prov);
        }) ?? $currentDestination;

        if ($matched) {
            $mapsUrl = ($matched->latitude && $matched->longitude)
                ? "https://www.google.com/maps/dir/?api=1&destination={$matched->latitude},{$matched->longitude}"
                : 'https://www.google.com/maps/search/?api=1&query=' . urlencode("{$matched->name} {$matched->province}");

            if ($wantsAll) {
                return $isEn
                    ? "**{$matched->name}** ({$matched->category_label}) — {$matched->city}, {$matched->province}\n"
                        . "• **Address / Route:** {$matched->address}\n"
                        . "• **Google Maps:** {$mapsUrl}\n"
                        . "• **Tickets:** Domestic {$matched->formattedDomesticPrice()} | Foreign {$matched->formattedForeignPrice()}\n"
                        . "• **Opening Hours:** {$matched->opening_hours} | **Rating:** ★ {$matched->rating}/5 ({$matched->reviews_count} reviews)\n"
                        . "• **360° VR Tour:** " . route('portal.vr', $matched->slug) . "\n"
                        . "• **3D WebAR:** " . route('portal.ar', $matched->slug) . "\n"
                        . "• **Details & Book Tickets:** " . route('portal.show', $matched->slug)
                    : "**{$matched->name}** ({$matched->category_label}) — {$matched->city}, {$matched->province}\n"
                        . "• **Alamat / Rute:** {$matched->address}\n"
                        . "• **Google Maps:** {$mapsUrl}\n"
                        . "• **Tiket:** WNI {$matched->formattedDomesticPrice()} | WNA {$matched->formattedForeignPrice()}\n"
                        . "• **Jam Buka:** {$matched->opening_hours} | **Rating:** ★ {$matched->rating}/5 ({$matched->reviews_count} ulasan)\n"
                        . "• **Tur VR 360°:** " . route('portal.vr', $matched->slug) . "\n"
                        . "• **WebAR 3D:** " . route('portal.ar', $matched->slug) . "\n"
                        . "• **Info & Pesan Tiket:** " . route('portal.show', $matched->slug);
            }

            if (str_contains($q, 'rute') || str_contains($q, 'cara ke') || str_contains($q, 'menuju') || str_contains($q, 'alamat') || str_contains($q, 'lokasi') || str_contains($q, 'how to get') || str_contains($q, 'get to') || str_contains($q, 'direction') || str_contains($q, 'route') || str_contains($q, 'where')) {
                return $isEn
                    ? "To reach **{$matched->name}**, it is located at **{$matched->address}** ({$matched->city}, {$matched->province}).\nGoogle Maps Directions: {$mapsUrl}\n\nWould you also like to know the ticket prices or opening hours?"
                    : "Untuk menuju **{$matched->name}**, lokasinya berada di **{$matched->address}** ({$matched->city}, {$matched->province}).\nRute Google Maps: {$mapsUrl}\n\nApakah Anda juga ingin tahu harga tiket atau jam bukanya?";
            }

            if (str_contains($q, 'harga') || str_contains($q, 'tiket') || str_contains($q, 'biaya') || str_contains($q, 'price') || str_contains($q, 'ticket') || str_contains($q, 'cost')) {
                return $isEn
                    ? "Official ticket prices for **{$matched->name}**: Domestic (WNI) **{$matched->formattedDomesticPrice()}**, Foreign (WNA) **{$matched->formattedForeignPrice()}**.\n\nWould you like opening hours, directions, or the booking page link?"
                    : "Harga tiket resmi **{$matched->name}**: WNI **{$matched->formattedDomesticPrice()}**, WNA **{$matched->formattedForeignPrice()}**.\n\nApakah Anda ingin info jam buka, rute ke lokasi, atau halaman pemesanannya?";
            }

            if (str_contains($q, 'jam') || str_contains($q, 'buka') || str_contains($q, 'tutup') || str_contains($q, 'open') || str_contains($q, 'hours')) {
                return $isEn
                    ? "Opening hours for **{$matched->name}**: **{$matched->opening_hours}**.\n\nIs there anything else you need (such as ticket prices or directions)?"
                    : "Jam operasional **{$matched->name}**: **{$matched->opening_hours}**.\n\nApakah ada informasi lain yang Anda perlukan (seperti harga tiket atau rute)?";
            }

            if (str_contains($q, 'vr') || str_contains($q, 'ar')) {
                return $isEn
                    ? "For **{$matched->name}**, you can try the 360° VR Tour (" . route('portal.vr', $matched->slug) . ") and 3D WebAR (" . route('portal.ar', $matched->slug) . ").\n\nWould you like directions or ticket pricing as well?"
                    : "Untuk **{$matched->name}**, tersedia Tur VR 360° (" . route('portal.vr', $matched->slug) . ") dan WebAR 3D (" . route('portal.ar', $matched->slug) . ").\n\nApakah Anda ingin info rute atau harga tiketnya juga?";
            }

            return $isEn
                ? "**{$matched->name}** is located in {$matched->city}, {$matched->province}.\n\nWhat specific info do you need? (e.g., **directions/route**, **ticket prices**, **opening hours**, or say **\"show all\"**)"
                : "**{$matched->name}** berada di {$matched->city}, {$matched->province} ({$matched->tagline}).\n\nInformasi spesifik apa yang Anda perlukan? (misalnya: **rute/cara ke sana**, **harga tiket**, **jam buka**, atau ketik **\"tampilkan semuanya\"**)";
        }

        if (str_contains($q, 'vr') || str_contains($q, 'oculus') || str_contains($q, 'quest') || str_contains($q, 'headset')) {
            return $isEn
                ? "You **do not need** a VR headset (Oculus/Meta Quest) to try our 360° VR Tours — they run directly in any phone or laptop browser. If you have a headset, just click **Mode Headset VR** inside the tour.\n\nWhich destination would you like to explore?"
                : "Anda **tidak wajib** memiliki headset VR (Oculus/Meta Quest) untuk mencoba Tur VR 360° — cukup gunakan browser HP atau laptop. Jika punya headset VR, tersedia tombol **Mode Headset VR** di dalam tur.\n\nDestinasi mana yang ingin Anda coba?";
        }

        if (str_contains($q, 'ar') || str_contains($q, 'aplikasi') || str_contains($q, 'install') || str_contains($q, 'instal')) {
            return $isEn
                ? "**WebAR 3D** on NusantaraXR runs directly in your browser without installing any app.\n\nWhich destination would you like to preview in AR?"
                : "**WebAR 3D** NusantaraXR berjalan langsung di browser tanpa perlu instal aplikasi tambahan.\n\nApakah Anda ingin mencoba AR di destinasi tertentu?";
        }

        if (str_contains($q, 'tiket') || str_contains($q, 'bayar') || str_contains($q, 'qris') || str_contains($q, 'pesan') || str_contains($q, 'qr') || str_contains($q, 'ticket') || str_contains($q, 'book') || str_contains($q, 'pay')) {
            return $isEn
                ? "To book tickets: choose a destination, fill out the booking form, and complete payment (QRIS / Bank Transfer / Counter) to receive your instant **QR E-Ticket**.\n\nWhich destination would you like to visit?"
                : "Untuk memesan tiket: pilih destinasi yang diinginkan, isi form pemesanan, lalu selesaikan pembayaran (QRIS / Transfer / Tunai) untuk langsung mendapatkan **E-Ticket QR**.\n\nDestinasi mana yang ingin Anda kunjungi?";
        }

        return $isEn
            ? "Hello! I am the **NusantaraXR Pre-Visit AI Assistant**. What specific information are you looking for — a **destination**, **directions**, **ticket prices**, or **how VR/AR works**?"
            : "Halo! Saya **Asisten PraWisata AI NusantaraXR**. Informasi spesifik apa yang sedang Anda cari — **destinasi tertentu**, **rute perjalanan**, **harga tiket**, atau **cara pakai VR/AR**?";
    }
}
