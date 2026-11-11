<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\Blackout;
use App\Models\Booking;
use App\Models\Credit;
use App\Models\Payment;
use App\Models\TrackingEvent;
use App\Models\User;
use App\Notifications\BookingReminder;
use App\Notifications\BookingUpdate;
use App\Notifications\NewBookingAlert;
use App\Services\Booking\BookingService;
use App\Services\Payments\PaymentGateway;
use App\Services\Payments\PaymentManager;
use App\Services\Payments\WebhookResult;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    /** Mardi 1er décembre 2026, 14:00 heure de Lomé (= UTC). */
    private const SLOT = '2026-12-01T14:00:00Z';

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-11-20 10:00:00');
        $this->seed(DatabaseSeeder::class);
        Notification::fake();
    }

    private function payload(array $overrides = []): array
    {
        return array_replace_recursive([
            'mode' => 'presentiel',
            'starts_at' => self::SLOT,
            'package' => 'seance-unique',
            'country' => 'TG',
            'products' => 'Beurre de karité, savon noir',
            'contact' => ['name' => 'Ama Mensah', 'email' => 'ama@example.com', 'phone' => '+228 90 11 22 33'],
            'business' => [
                'name' => 'Ama Beauté', 'activity' => 'Cosmétiques', 'address' => 'Bè, Lomé',
                'public_phone' => '+228 90 11 22 33',
            ],
            'consent_recording' => true,
            'accept_terms' => true,
        ], $overrides);
    }

    private function book(array $overrides = []): Booking
    {
        $response = $this->postJson('/api/v1/bookings', $this->payload($overrides))->assertCreated();

        return Booking::where('reference', $response->json('data.reference'))->firstOrFail();
    }

    public function test_calendar_opens_on_launch_day_only(): void
    {
        $november = $this->getJson('/api/v1/availability/month?month=2026-11')->assertOk();
        $this->assertSame([], collect($november->json('days'))->where('status', 'available')->values()->all());

        $december = $this->getJson('/api/v1/availability/month?month=2026-12')->assertOk();
        $first = collect($december->json('days'))->firstWhere('date', '2026-12-01');
        $this->assertSame('available', $first['status']);
        $this->assertSame(5, $first['available']);

        // Dimanche fermé dans le gabarit par défaut.
        $this->assertSame('closed', collect($december->json('days'))->firstWhere('date', '2026-12-06')['status']);
    }

    public function test_hold_blocks_the_slot_for_everyone_else(): void
    {
        $booking = $this->book();

        $this->assertSame(BookingStatus::PendingPayment, $booking->status);
        $this->assertNotNull($booking->hold_expires_at);
        $this->assertSame(15000, $booking->payment->amount);

        // Un autre vendeur sur le même créneau : refus propre.
        $this->postJson('/api/v1/bookings', $this->payload(['contact' => ['email' => 'koffi@example.com']]))
            ->assertStatus(409)
            ->assertJsonPath('code', 'slot_taken');

        $day = $this->getJson('/api/v1/availability/day?date=2026-12-01')->json('slots');
        $this->assertFalse(collect($day)->firstWhere('starts_at', self::SLOT)['available']);

        Notification::assertSentTo($booking->user, BookingUpdate::class, fn ($n) => $n->event === 'held');
    }

    public function test_expired_hold_releases_the_slot(): void
    {
        $first = $this->book();
        $this->travel(11)->minutes();

        $second = $this->book(['contact' => ['email' => 'koffi@example.com']]);

        $this->assertSame(BookingStatus::Expired, $first->refresh()->status);
        $this->assertNull($first->slot_lock);
        $this->assertSame(BookingStatus::PendingPayment, $second->status);
    }

    public function test_scheduler_sweeps_expired_holds(): void
    {
        $booking = $this->book();
        $this->travel(11)->minutes();

        $this->artisan('bookings:expire-holds')->assertSuccessful();

        $this->assertSame(BookingStatus::Expired, $booking->refresh()->status);
        $this->assertSame(PaymentStatus::Expired, $booking->payment->refresh()->status);
    }

    public function test_bookings_respect_minimum_notice_and_blackouts(): void
    {
        Blackout::create(['starts_on' => '2026-12-24', 'ends_on' => '2026-12-26', 'reason' => 'Noël']);

        $this->postJson('/api/v1/bookings', $this->payload(['starts_at' => '2026-12-25T14:00:00Z']))
            ->assertStatus(409)->assertJsonPath('code', 'slot_closed');

        $this->postJson('/api/v1/bookings', $this->payload(['starts_at' => '2026-12-01T15:00:00Z']))
            ->assertStatus(409)->assertJsonPath('code', 'slot_not_a_slot');

        $this->travelTo('2026-12-01 13:00:00');
        $this->postJson('/api/v1/bookings', $this->payload())->assertStatus(409)->assertJsonPath('code', 'slot_too_soon');
    }

    public function test_full_manual_payment_and_editorial_validation(): void
    {
        $booking = $this->book(['package' => 'pack-4-seances']);
        $admin = User::where('role', UserRole::Admin)->first();

        $this->postJson("/api/v1/bookings/{$booking->reference}/payments/manual", [
            'method' => 'tmoney', 'payer_phone' => '+228 90 11 22 33', 'payer_reference' => 'MP261201.1530.B98765',
        ], ['X-Booking-Key' => $booking->access_key])
            ->assertOk()
            ->assertJsonPath('data.status.value', 'payment_submitted');

        Notification::assertSentTo($admin, NewBookingAlert::class, fn ($n) => $n->context === 'payment_submitted');

        // La même référence Mobile Money ne peut pas servir deux fois.
        $other = $this->book(['starts_at' => '2026-12-01T16:00:00Z', 'contact' => ['email' => 'koffi@example.com']]);
        $this->postJson("/api/v1/bookings/{$other->reference}/payments/manual", [
            'method' => 'tmoney', 'payer_phone' => '+228 91 00 00 00', 'payer_reference' => 'MP261201.1530.B98765',
        ], ['X-Booking-Key' => $other->access_key])->assertStatus(422)->assertJsonValidationErrors('payer_reference');

        $service = app(BookingService::class);
        $service->confirmPayment($booking->payment, $admin);
        $service->confirmPayment($booking->payment->refresh(), $admin); // idempotent

        $booking->refresh();
        $this->assertSame(BookingStatus::ToValidate, $booking->status);
        $this->assertSame(1, Credit::count());
        $credit = $booking->credit;
        $this->assertSame(4, $credit->sessions_total);
        $this->assertSame(1, $credit->sessions_used);

        $service->validate($booking, $admin);
        $this->assertSame(BookingStatus::Confirmed, $booking->refresh()->status);
        Notification::assertSentTo($booking->user, BookingUpdate::class, fn ($n) => $n->event === 'confirmed');
    }

    public function test_vendor_books_next_session_with_pack_credit(): void
    {
        $booking = $this->book(['package' => 'pack-4-seances']);
        app(BookingService::class)->confirmPayment($booking->payment);
        $credit = $booking->refresh()->credit;

        Sanctum::actingAs($booking->user);
        $this->getJson('/api/v1/me/credits')->assertOk()->assertJsonPath('data.0.remaining', 3);

        $next = $this->postJson('/api/v1/bookings', $this->payload([
            'starts_at' => '2026-12-08T14:00:00Z', 'package' => null, 'credit_id' => $credit->id,
        ]))->assertCreated();

        $this->assertSame('to_validate', $next->json('data.status.value'));
        $this->assertNull($next->json('data.payment'));
        $this->assertSame(2, $credit->refresh()->sessions_used);
    }

    public function test_refusal_and_cancellation_give_the_session_back(): void
    {
        $booking = $this->book();
        $admin = User::where('role', UserRole::Admin)->first();
        $service = app(BookingService::class);
        $service->confirmPayment($booking->payment, $admin);

        $service->refuse($booking->refresh(), $admin, 'Produit non autorisé');

        $booking->refresh();
        $this->assertSame(BookingStatus::Refused, $booking->status);
        $this->assertNull($booking->slot_lock);
        $this->assertSame(0, $booking->credit->sessions_used);

        // Le créneau est de nouveau réservable.
        $this->book(['contact' => ['email' => 'koffi@example.com']]);
    }

    public function test_admin_can_reschedule_to_a_free_slot_only(): void
    {
        $booking = $this->book();
        $taken = $this->book(['starts_at' => '2026-12-02T09:00:00Z', 'contact' => ['email' => 'koffi@example.com']]);
        $service = app(BookingService::class);

        $this->expectException(\App\Exceptions\SlotUnavailableException::class);
        try {
            $service->reschedule($booking, $taken->starts_at->toIso8601ZuluString());
        } finally {
            $service->reschedule($booking->refresh(), '2026-12-03T11:00:00Z');
            $this->assertSame('studio:2026-12-03T11:00Z', $booking->refresh()->slot_lock);
        }
    }

    public function test_tracking_requires_owner_or_key(): void
    {
        $booking = $this->book();

        $this->getJson("/api/v1/bookings/{$booking->reference}")->assertNotFound();
        $this->getJson("/api/v1/bookings/{$booking->reference}?cle=wrong")->assertNotFound();
        $this->getJson("/api/v1/bookings/{$booking->reference}", ['X-Booking-Key' => $booking->access_key])->assertOk();
        $this->get($booking->trackingUrl())->assertOk()->assertSee($booking->reference);
    }

    public function test_payment_webhook_is_verified_and_processed_once(): void
    {
        $booking = $this->book();
        $booking->payment->update(['provider' => 'fake']);

        app(PaymentManager::class)->extend('fake', fn () => new class implements PaymentGateway
        {
            public function name(): string { return 'fake'; }
            public function supportsCheckout(): bool { return true; }
            public function createCheckout($payment, $booking): string { return 'https://pay.test'; }
            public function parseWebhook(Request $request): ?WebhookResult
            {
                return new WebhookResult($request->input('id').':ACCEPTED', $request->input('id'), true, (int) $request->input('amount'), 'XOF', 'OP-1', 'flooz');
            }
        });

        $reference = $booking->payment->reference;
        $this->postJson('/api/webhooks/payments/fake', ['id' => $reference, 'amount' => 15000])->assertOk();
        $this->postJson('/api/webhooks/payments/fake', ['id' => $reference, 'amount' => 15000])->assertOk()->assertJsonPath('duplicate', true);

        $this->assertSame(BookingStatus::ToValidate, $booking->refresh()->status);
        $this->assertSame(1, Credit::count());
        $this->assertSame('flooz', $booking->payment->method);
    }

    public function test_underpaid_webhook_does_not_confirm(): void
    {
        $booking = $this->book();
        $booking->payment->update(['provider' => 'fake']);
        app(PaymentManager::class)->extend('fake', fn () => new class implements PaymentGateway
        {
            public function name(): string { return 'fake'; }
            public function supportsCheckout(): bool { return true; }
            public function createCheckout($payment, $booking): string { return ''; }
            public function parseWebhook(Request $request): ?WebhookResult
            {
                return new WebhookResult('x:1', $request->input('id'), true, 100, 'XOF');
            }
        });

        $this->postJson('/api/webhooks/payments/fake', ['id' => $booking->payment->reference])->assertOk();
        $this->assertSame(BookingStatus::PendingPayment, $booking->refresh()->status);
    }

    public function test_otp_login_gives_a_mobile_token(): void
    {
        $this->book();
        $this->postJson('/api/v1/auth/code', ['email' => 'ama@example.com'])->assertOk();

        $code = null;
        Notification::assertSentOnDemand(\App\Notifications\LoginCodeNotification::class, function ($n) use (&$code) {
            $code = $n->code;

            return true;
        });

        $this->postJson('/api/v1/auth/verify', ['email' => 'ama@example.com', 'code' => '000000'])->assertStatus(422);
        $token = $this->postJson('/api/v1/auth/verify', ['email' => 'ama@example.com', 'code' => $code, 'device_name' => 'Pixel'])
            ->assertOk()->json('token');

        $this->withToken($token)->getJson('/api/v1/me/bookings')->assertOk()->assertJsonCount(1, 'data');
        // Code à usage unique.
        $this->postJson('/api/v1/auth/verify', ['email' => 'ama@example.com', 'code' => $code])->assertStatus(422);
    }

    public function test_reminders_are_sent_once_and_only_the_closest_one(): void
    {
        $booking = $this->book();
        $service = app(BookingService::class);
        $admin = User::where('role', UserRole::Admin)->first();
        $service->confirmPayment($booking->payment, $admin);
        $service->validate($booking->refresh(), $admin);

        $this->travelTo('2026-11-30 15:00:00'); // J-1 (23 h avant)
        $this->artisan('bookings:send-reminders')->assertSuccessful();
        $this->artisan('bookings:send-reminders')->assertSuccessful();

        Notification::assertSentToTimes($booking->user, BookingReminder::class, 1);
        Notification::assertSentTo($booking->user, BookingReminder::class, fn ($n) => $n->key === 'j1');
        $this->assertEqualsCanonicalizing(['j1', 'j3'], $booking->refresh()->reminders_sent);
    }

    public function test_validation_errors_are_in_french(): void
    {
        $this->postJson('/api/v1/bookings', ['mode' => 'presentiel'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['starts_at', 'contact.email', 'consent_recording'])
            ->assertJsonPath('errors.consent_recording.0', 'Vous devez accepter l’enregistrement et la diffusion de votre image pour passer en direct.');
    }

    public function test_public_pages_render(): void
    {
        foreach (['/', '/le-concept', '/tarifs', '/faq', '/contact', '/reserver', '/connexion', '/conditions-generales', '/confidentialite', '/test-connexion'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/mon-espace')->assertRedirect('/connexion');
        $this->getJson('/api/v1/config')->assertOk()->assertJsonPath('brand', 'OCD Live');
        $this->getJson('/api/v1/packages?mode=distance')->assertOk()->assertJsonCount(6, 'data');
    }

    public function test_home_opens_with_logo_intro_then_both_choices(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="ocd-intro"', false)
            ->assertSee('id="ocd-choice"', false)
            ->assertSee(route('booking.wizard', ['mode' => 'distance']), false)
            ->assertSee(route('booking.wizard', ['mode' => 'presentiel']), false)
            ->assertSeeText('15 000');

        // L'intro n'est jouée que sur l'accueil ; les deux choix restent accessibles partout.
        $this->get('/tarifs')->assertOk()->assertDontSee('id="ocd-intro"', false)->assertSee('id="ocd-choice"', false);
    }

    public function test_vendor_space_lists_bookings_and_credits(): void
    {
        $booking = $this->book(['package' => 'pack-4-seances']);
        app(BookingService::class)->confirmPayment($booking->payment);

        $this->actingAs($booking->user)
            ->get('/mon-espace')
            ->assertOk()
            ->assertSee($booking->reference)
            ->assertSeeText('Pack 4 séances')
            ->assertSeeText('3 restantes');
    }

    public function test_click_signals_are_recorded(): void
    {
        $this->postJson('/api/v1/events', ['type' => 'cta_whatsapp', 'properties' => ['page' => '/', 'from' => 'question']])
            ->assertNoContent();
        $this->assertDatabaseHas(TrackingEvent::class, ['type' => 'cta_whatsapp']);

        $this->postJson('/api/v1/events', ['type' => 'cta_call', 'properties' => ['page' => ['nested']]])
            ->assertUnprocessable();
    }

    public function test_contact_form_stores_message(): void
    {
        $this->post('/contact', ['name' => 'Kossi', 'phone' => '+228 90 00 00 01', 'message' => 'Bonjour, je veux un live.'])
            ->assertRedirect()->assertSessionHas('status');
        $this->assertDatabaseHas('contact_messages', ['name' => 'Kossi']);
    }
}
