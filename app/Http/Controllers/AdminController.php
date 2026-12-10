<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Destination;
use App\Models\DestinationHotspot;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        $destinations = Destination::withCount(['hotspots', 'bookings'])->orderBy('id')->get();
        $bookings = Booking::with('destination')->latest()->limit(30)->get();
        $users = User::orderBy('id')->get();

        return view('admin.index', compact('destinations', 'bookings', 'users'));
    }

    public function store(Request $request)
    {
        $data = $this->validateDestination($request);

        $categoryLabels = [
            'alam' => 'Wisata Alam',
            'budaya' => 'Situs Budaya & Sejarah',
            'museum' => 'Museum',
            'desa_wisata' => 'Desa Wisata',
            'resor' => 'Resor & Hotel',
        ];

        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(4));
        $data['category_label'] = $categoryLabels[$data['category']] ?? 'Wisata Alam';
        $data['highlights'] = array_values(array_filter(array_map('trim', explode(',', (string) $request->input('highlights_text', '')))));
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail_image')) {
            $data['thumbnail_image'] = $request->file('thumbnail_image')->store('thumbnails', 'public');
        }
        if ($request->hasFile('panorama_image')) {
            $data['panorama_image'] = $request->file('panorama_image')->store('panoramas', 'public');
        }
        if ($request->hasFile('ar_glb_file')) {
            $data['ar_glb_file'] = $request->file('ar_glb_file')->store('models', 'public');
        }

        Destination::create($data);
        Cache::forget('nxr_chatbot_knowledge');

        return redirect()->route('admin.index')->with('success', 'Destinasi baru berhasil ditambahkan.');
    }

    public function edit(Destination $destination)
    {
        $destination->load('hotspots');
        return view('admin.edit', compact('destination'));
    }

    public function update(Request $request, Destination $destination)
    {
        $data = $this->validateDestination($request);

        $categoryLabels = [
            'alam' => 'Wisata Alam',
            'budaya' => 'Situs Budaya & Sejarah',
            'museum' => 'Museum',
            'desa_wisata' => 'Desa Wisata',
            'resor' => 'Resor & Hotel',
        ];

        $data['category_label'] = $categoryLabels[$data['category']] ?? $destination->category_label;
        $data['highlights'] = array_values(array_filter(array_map('trim', explode(',', (string) $request->input('highlights_text', '')))));
        $data['is_featured'] = $request->boolean('is_featured');

        foreach (['thumbnail_image' => 'thumbnails', 'panorama_image' => 'panoramas', 'ar_glb_file' => 'models'] as $field => $dir) {
            if ($request->hasFile($field)) {
                if ($destination->{$field}) {
                    Storage::disk('public')->delete($destination->{$field});
                }
                $data[$field] = $request->file($field)->store($dir, 'public');
            }
        }

        $destination->update($data);
        Cache::forget('nxr_chatbot_knowledge');

        return redirect()->route('admin.index')->with('success', "Destinasi {$destination->name} berhasil diperbarui.");
    }

    public function destroy(Destination $destination)
    {
        $name = $destination->name;
        foreach (['thumbnail_image', 'panorama_image', 'ar_glb_file'] as $field) {
            if ($destination->{$field}) {
                Storage::disk('public')->delete($destination->{$field});
            }
        }
        $destination->delete();
        Cache::forget('nxr_chatbot_knowledge');

        return redirect()->route('admin.index')->with('success', "Destinasi {$name} telah dihapus.");
    }

    public function updateBookingStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed',
        ]);
        $booking->update($validated);

        return back()->with('success', "Status booking {$booking->booking_code} diperbarui.");
    }

    public function verifyQrBooking(Request $request)
    {
        $raw = trim((string) $request->input('booking_code', ''));
        // Support scanning full ticket URL (.../tiket/NXR-XXXXXX) or plain code
        if (str_contains($raw, '/tiket/')) {
            $raw = basename(parse_url($raw, PHP_URL_PATH) ?: $raw);
        }

        $booking = Booking::with('destination')->where('booking_code', strtoupper($raw))->first();
        if (! $booking) {
            return back()->withErrors(['booking_code' => "Kode booking '{$raw}' tidak ditemukan di database."]);
        }

        $booking->update(['status' => 'confirmed']);

        return back()->with('success', "✅ E-Ticket {$booking->booking_code} ({$booking->visitor_name} - {$booking->destination->name}, {$booking->quantity} tiket) VALID & DIKONFIRMASI!");
    }

    public function storeHotspot(Request $request, Destination $destination)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'type' => 'required|in:info,history,ticket,photo',
            'description' => 'required|string|max:400',
            'position_x' => 'required|numeric',
            'position_y' => 'required|numeric',
            'position_z' => 'required|numeric',
            'color' => 'nullable|string|max:20',
        ]);

        DestinationHotspot::create([
            'destination_id' => $destination->id,
            'title' => $validated['title'],
            'type' => $validated['type'],
            'description' => $validated['description'],
            'position_x' => $validated['position_x'],
            'position_y' => $validated['position_y'],
            'position_z' => $validated['position_z'],
            'color' => $validated['color'] ?: '#f59e0b',
        ]);
        Cache::forget('nxr_chatbot_knowledge');

        return back()->with('success', 'Hotspot VR baru berhasil ditambahkan.');
    }

    public function destroyHotspot(DestinationHotspot $hotspot)
    {
        $hotspot->delete();
        Cache::forget('nxr_chatbot_knowledge');
        return back()->with('success', 'Hotspot VR berhasil dihapus.');
    }

    public function updateUserRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => 'required|in:super_admin,destination_manager,ticket_officer,visitor',
        ]);
        $user->update($validated);

        return back()->with('success', "Role untuk {$user->name} diubah menjadi {$user->roleLabel()}.");
    }

    private function validateDestination(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'required|in:alam,budaya,museum,desa_wisata,resor',
            'province' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'address' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'tagline' => 'required|string|max:200',
            'description' => 'required|string',
            'opening_hours' => 'required|string|max:150',
            'ticket_domestic' => 'required|integer|min:0',
            'ticket_foreign' => 'required|integer|min:0',
            'unesco_status' => 'nullable|string|max:150',
            'official_source' => 'nullable|string|max:150',
            'vr_scene_type' => 'nullable|string|max:50',
            'ar_model_type' => 'nullable|string|max:50',
            'thumbnail_image' => 'nullable|image|max:5120',
            'panorama_image' => 'nullable|image|max:10240',
            'ar_glb_file' => 'nullable|file|max:20480',
        ]);
    }
}
