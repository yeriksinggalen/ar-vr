<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ChatbotLog;
use App\Models\Destination;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PortalController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('kategori', 'semua');
        $search = trim((string) $request->query('cari', ''));

        $query = Destination::withCount(['hotspots', 'reviews']);

        if ($category !== 'semua' && in_array($category, ['alam', 'budaya', 'museum', 'desa_wisata', 'resor'], true)) {
            $query->where('category', $category);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('province', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('tagline', 'like', "%{$search}%");
            });
        }

        $destinations = $query->orderByDesc('is_featured')->orderBy('id')->get();

        $categoryCounts = [
            'semua' => Destination::count(),
            'alam' => Destination::where('category', 'alam')->count(),
            'budaya' => Destination::where('category', 'budaya')->count(),
            'museum' => Destination::where('category', 'museum')->count(),
            'desa_wisata' => Destination::where('category', 'desa_wisata')->count(),
            'resor' => Destination::where('category', 'resor')->count(),
        ];

        $stats = [
            'total_destinations' => $categoryCounts['semua'],
            'total_vr_sessions' => (int) Destination::sum('vr_sessions_count'),
            'total_ar_sessions' => (int) Destination::sum('ar_sessions_count'),
            'total_bookings' => Booking::count(),
        ];

        return view('portal.index', compact('destinations', 'category', 'search', 'categoryCounts', 'stats'));
    }

    public function show(Destination $destination)
    {
        $destination->increment('view_count');
        $destination->load([
            'hotspots',
            'reviews' => fn ($q) => $q->latest(),
        ]);

        $related = Destination::where('category', $destination->category)
            ->where('id', '!=', $destination->id)
            ->limit(3)
            ->get();

        return view('portal.show', compact('destination', 'related'));
    }

    public function vr(Destination $destination)
    {
        $destination->increment('vr_sessions_count');
        $destination->load('hotspots');
        $allDestinations = Destination::select('id', 'name', 'slug', 'category_label', 'province')->orderBy('name')->get();

        return view('portal.vr', compact('destination', 'allDestinations'));
    }

    public function ar(Destination $destination)
    {
        $destination->increment('ar_sessions_count');
        $destination->load('hotspots');
        $allDestinations = Destination::select('id', 'name', 'slug', 'category_label', 'province')->orderBy('name')->get();

        return view('portal.ar', compact('destination', 'allDestinations'));
    }

    public function storeBooking(Request $request, Destination $destination)
    {
        $validated = $request->validate([
            'visitor_name' => 'required|string|max:120',
            'visitor_email' => 'required|email|max:120',
            'visitor_phone' => 'required|string|max:30',
            'visitor_type' => 'required|in:domestik,mancanegara',
            'visit_date' => 'required|date|after_or_equal:today',
            'quantity' => 'required|integer|min:1|max:50',
            'experience_source' => 'nullable|in:portal,vr_tour,ar_preview',
            'notes' => 'nullable|string|max:500',
        ]);

        $unitPrice = $validated['visitor_type'] === 'domestik'
            ? $destination->ticket_domestic
            : $destination->ticket_foreign;

        $totalPrice = $unitPrice * $validated['quantity'];

        $booking = Booking::create([
            'destination_id' => $destination->id,
            'booking_code' => 'NXR-' . strtoupper(Str::random(6)),
            'visitor_name' => $validated['visitor_name'],
            'visitor_email' => $validated['visitor_email'],
            'visitor_phone' => $validated['visitor_phone'],
            'visitor_type' => $validated['visitor_type'],
            'visit_date' => $validated['visit_date'],
            'quantity' => $validated['quantity'],
            'total_price' => $totalPrice,
            'experience_source' => $validated['experience_source'] ?? 'portal',
            'notes' => $validated['notes'] ?? null,
            'status' => $totalPrice === 0 ? 'confirmed' : 'pending',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'booking' => $booking,
                'formatted_total' => $totalPrice === 0 ? 'Gratis' : 'Rp ' . number_format($booking->total_price, 0, ',', '.'),
                'ticket_url' => $totalPrice === 0
                    ? route('portal.ticket', $booking->booking_code)
                    : route('portal.payment', $booking->booking_code),
            ]);
        }

        if ($totalPrice > 0) {
            return redirect()->route('portal.payment', $booking->booking_code);
        }

        return back()->with('booking_success', $booking);
    }

    public function payment(string $bookingCode)
    {
        $booking = Booking::with('destination')->where('booking_code', $bookingCode)->firstOrFail();

        if ($booking->status === 'confirmed') {
            return redirect()->route('portal.ticket', $booking->booking_code);
        }

        return view('portal.payment', compact('booking'));
    }

    public function confirmPayment(string $bookingCode)
    {
        $booking = Booking::where('booking_code', $bookingCode)->firstOrFail();
        $booking->update(['status' => 'confirmed']);

        return redirect()->route('portal.ticket', $booking->booking_code)
            ->with('payment_confirmed', 'Pembayaran berhasil dikonfirmasi! E-Ticket QR Anda siap digunakan.');
    }

    public function ticket(string $bookingCode)
    {
        $booking = Booking::with('destination')->where('booking_code', $bookingCode)->firstOrFail();
        return view('portal.ticket', compact('booking'));
    }

    public function brochure(Destination $destination)
    {
        return view('portal.brochure', compact('destination'));
    }

    public function switchLang(string $lang)
    {
        if (in_array($lang, ['id', 'en'], true)) {
            session(['app_lang' => $lang]);
        }
        return back();
    }

    public function storeReview(Request $request, Destination $destination)
    {
        $validated = $request->validate([
            'reviewer_name' => 'required|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'experience_type' => 'required|in:kunjungan,vr_tour,ar_preview',
            'comment' => 'required|string|max:600',
        ]);

        Review::create([
            'destination_id' => $destination->id,
            'reviewer_name' => $validated['reviewer_name'],
            'rating' => $validated['rating'],
            'experience_type' => $validated['experience_type'],
            'comment' => $validated['comment'],
        ]);

        $avg = round((float) $destination->reviews()->avg('rating'), 1);
        if ($avg > 0) {
            $destination->update(['rating' => $avg]);
        }

        return back()->with('review_success', 'Terima kasih! Ulasan dan rating Anda telah disimpan.');
    }

    public function analytics()
    {
        $destinations = Destination::withCount('bookings')
            ->orderByDesc('vr_sessions_count')
            ->get();

        $bookings = Booking::with('destination')
            ->latest()
            ->limit(25)
            ->get();

        $sourceBreakdown = [
            'portal' => Booking::where('experience_source', 'portal')->count(),
            'vr_tour' => Booking::where('experience_source', 'vr_tour')->count(),
            'ar_preview' => Booking::where('experience_source', 'ar_preview')->count(),
        ];

        $chatbotStats = [
            'total' => ChatbotLog::count(),
            'gemini' => ChatbotLog::where('mode', 'gemini')->count(),
            'top_destinations' => ChatbotLog::selectRaw('destination_id, COUNT(*) as total')
                ->whereNotNull('destination_id')
                ->groupBy('destination_id')
                ->orderByDesc('total')
                ->with('destination:id,name,slug,province')
                ->limit(5)
                ->get(),
            'topics' => ChatbotLog::selectRaw('topic, COUNT(*) as total')
                ->groupBy('topic')
                ->orderByDesc('total')
                ->pluck('total', 'topic'),
            'recent' => ChatbotLog::with('destination:id,name')->latest()->limit(15)->get(),
        ];

        return view('portal.analytics', compact('destinations', 'bookings', 'sourceBreakdown', 'chatbotStats'));
    }

    public function sitemap()
    {
        $destinations = Destination::select('slug', 'updated_at')->orderBy('id')->get();
        $urls = [
            ['loc' => route('portal.index'), 'lastmod' => now()->toAtomString(), 'priority' => '1.0'],
        ];

        foreach ($destinations as $d) {
            $lastmod = ($d->updated_at ?? now())->toAtomString();
            $urls[] = ['loc' => route('portal.show', $d->slug), 'lastmod' => $lastmod, 'priority' => '0.9'];
            $urls[] = ['loc' => route('portal.vr', $d->slug), 'lastmod' => $lastmod, 'priority' => '0.8'];
            $urls[] = ['loc' => route('portal.ar', $d->slug), 'lastmod' => $lastmod, 'priority' => '0.8'];
            $urls[] = ['loc' => route('portal.brochure', $d->slug), 'lastmod' => $lastmod, 'priority' => '0.7'];
        }

        $xml = view('portal.sitemap', compact('urls'))->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
