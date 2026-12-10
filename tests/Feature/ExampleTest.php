<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DestinationSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_portal_and_xr_routes_return_200(): void
    {
        $this->seed(DestinationSeeder::class);

        $this->get('/')->assertStatus(200)->assertSee('Candi Borobudur');
        $this->get('/destinasi/candi-borobudur')->assertStatus(200);
        $this->get('/vr/candi-borobudur')->assertStatus(200);
        $this->get('/ar/candi-borobudur')->assertStatus(200);
        $this->get('/brosur/candi-borobudur')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
    }

    public function test_rbac_access_control_enforced_for_all_roles(): void
    {
        $this->seed([UserSeeder::class, DestinationSeeder::class]);

        // Guest redirected to login
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/analitik')->assertRedirect('/login');

        // Visitor
        $visitor = User::where('role', 'visitor')->first();
        $this->actingAs($visitor)->get('/tiket-saya')->assertStatus(200);
        $this->actingAs($visitor)->get('/admin')->assertStatus(403);
        $this->actingAs($visitor)->get('/analitik')->assertStatus(403);

        // Ticket Officer
        $officer = User::where('role', 'ticket_officer')->first();
        $this->actingAs($officer)->get('/admin')->assertStatus(200);
        $this->actingAs($officer)->get('/analitik')->assertStatus(403);
        $this->actingAs($officer)->get('/admin/destinasi/candi-borobudur/edit')->assertStatus(403);

        // Destination Manager
        $manager = User::where('role', 'destination_manager')->first();
        $this->actingAs($manager)->get('/admin')->assertStatus(200);
        $this->actingAs($manager)->get('/analitik')->assertStatus(200);
        $this->actingAs($manager)->get('/admin/destinasi/candi-borobudur/edit')->assertStatus(200);

        // Super Admin
        $admin = User::where('role', 'super_admin')->first();
        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($admin)->get('/analitik')->assertStatus(200);
    }

    public function test_booking_and_eticket_qr_flow(): void
    {
        $this->seed([UserSeeder::class, DestinationSeeder::class]);

        $res = $this->postJson('/booking/candi-borobudur', [
            'visitor_name' => 'Budi Santoso',
            'visitor_email' => 'budi@example.com',
            'visitor_phone' => '08123456789',
            'visitor_type' => 'domestik',
            'visit_date' => now()->addDays(3)->toDateString(),
            'quantity' => 2,
            'experience_source' => 'vr_tour',
        ]);

        $res->assertStatus(200)->assertJson(['success' => true]);
        $code = $res->json('booking.booking_code');

        // Booking starts as pending & loads QRIS payment page
        $this->assertDatabaseHas('bookings', ['booking_code' => $code, 'status' => 'pending']);
        $this->get("/pembayaran/{$code}")->assertStatus(200)->assertSee('QRIS');

        // Confirm payment -> redirects to E-Ticket QR & status becomes confirmed
        $this->post("/pembayaran/{$code}/konfirmasi")->assertRedirect("/tiket/{$code}");
        $this->assertDatabaseHas('bookings', ['booking_code' => $code, 'status' => 'confirmed']);
        $this->get("/tiket/{$code}")->assertStatus(200)->assertSee($code);

        // Ticket officer verifies QR code
        $officer = User::where('role', 'ticket_officer')->first();
        $this->actingAs($officer)->post('/admin/booking/verify-qr', [
            'booking_code' => $code,
        ])->assertRedirect();
    }

    public function test_rating_and_review_recalculates_destination_rating(): void
    {
        $this->seed(DestinationSeeder::class);

        $this->post('/ulasan/candi-borobudur', [
            'reviewer_name' => 'Siti Aminah',
            'rating' => 4,
            'experience_type' => 'vr_tour',
            'comment' => 'Tur VR 360 stupa Borobudur sangat jelas dan informatif.',
        ])->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'reviewer_name' => 'Siti Aminah',
            'rating' => 4,
        ]);

        $this->assertDatabaseHas('destinations', [
            'slug' => 'candi-borobudur',
            'rating' => 4.0,
        ]);
    }

    public function test_chatbot_answers_grounded_on_destinations_and_faq(): void
    {
        $this->seed(DestinationSeeder::class);
        config(['services.gemini.key' => '']);

        // 1. Specific route question -> answers only route + asks follow-up (without dumping VR/AR links)
        $res = $this->postJson('/chatbot/ask', [
            'message' => 'Cara menuju Candi Borobudur?',
        ]);

        $res->assertStatus(200)
            ->assertJsonStructure(['reply', 'mode']);

        $this->assertStringContainsString('Candi Borobudur', $res->json('reply'));
        $this->assertStringContainsString('google.com/maps', $res->json('reply'));
        $this->assertStringNotContainsString('/vr/candi-borobudur', $res->json('reply'));

        // 2. Requesting all details -> shows complete info including VR/AR links
        $allRes = $this->postJson('/chatbot/ask', [
            'message' => 'Tampilkan semuanya tentang Candi Borobudur sekalian',
        ]);
        $allRes->assertStatus(200);
        $this->assertStringContainsString('/vr/candi-borobudur', $allRes->json('reply'));

        // 3. Page-aware context (current_slug) answers without repeating destination name
        $pageAware = $this->postJson('/chatbot/ask', [
            'message' => 'Harga tiketnya berapa?',
            'current_slug' => 'gunung-bromo',
        ]);
        $pageAware->assertStatus(200);
        $this->assertStringContainsString('Gunung Bromo', $pageAware->json('reply'));

        // 4. FAQ question
        $faqRes = $this->postJson('/chatbot/ask', [
            'message' => 'Apakah wajib punya headset VR?',
        ]);

        $faqRes->assertStatus(200);
        $this->assertStringContainsString('tidak wajib', mb_strtolower($faqRes->json('reply')));

        // 5. English question -> responds in English
        $enRes = $this->postJson('/chatbot/ask', [
            'message' => 'How do I get to Candi Borobudur?',
        ]);
        $enRes->assertStatus(200);
        $this->assertStringContainsString('Google Maps Directions', $enRes->json('reply'));
    }
}
