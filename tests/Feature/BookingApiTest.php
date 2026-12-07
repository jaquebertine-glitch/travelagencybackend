<?php

namespace Tests\Feature;

use App\Mail\BookingAdminAlert;
use App\Mail\BookingReceived;
use App\Models\Booking;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'activity' => 'dauphins-volcans',
            'formula' => 'shared',
            'travel_date' => now()->addDays(10)->toDateString(),
            'slot' => '07:30',
            'travellers' => 2,
            'first_name' => 'Marie',
            'last_name' => 'Dupont',
            'email' => 'marie@example.com',
            'phone' => '+230 5900 0000',
            'hotel' => 'Hôtel Exemple, Grand Baie',
            'notes' => 'Allergie aux arachides',
            'locale' => 'fr',
            'accept_terms' => true,
        ], $override);
    }

    public function test_it_creates_a_shared_booking_and_computes_the_total(): void
    {
        Mail::fake();

        $this->postJson('/api/v1/bookings', $this->payload())
            ->assertCreated()
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.unit_price', 204)
            ->assertJsonPath('data.total', 408)
            ->assertJsonPath('data.formula', 'shared');

        $this->assertDatabaseCount('bookings', 1);
        $this->assertStringStartsWith('LH-', Booking::first()->reference);

        Mail::assertQueued(BookingReceived::class);
        Mail::assertQueued(BookingAdminAlert::class);
    }

    public function test_private_formula_uses_the_group_price(): void
    {
        Mail::fake();

        $this->postJson('/api/v1/bookings', $this->payload(['formula' => 'private', 'travellers' => 4]))
            ->assertCreated()
            ->assertJsonPath('data.total', 549);
    }

    public function test_private_formula_is_rejected_when_not_offered(): void
    {
        $this->postJson('/api/v1/bookings', $this->payload(['activity' => 'tour-prive-nord', 'formula' => 'private', 'slot' => null]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('formula');
    }

    public function test_it_rejects_past_dates_unknown_slots_and_missing_consent(): void
    {
        $this->postJson('/api/v1/bookings', $this->payload(['travel_date' => now()->subDay()->toDateString()]))
            ->assertUnprocessable()->assertJsonValidationErrors('travel_date');

        $this->postJson('/api/v1/bookings', $this->payload(['slot' => '23:00']))
            ->assertUnprocessable()->assertJsonValidationErrors('slot');

        $this->postJson('/api/v1/bookings', $this->payload(['accept_terms' => false]))
            ->assertUnprocessable()->assertJsonValidationErrors('accept_terms');
    }

    public function test_it_rejects_too_many_travellers(): void
    {
        $this->postJson('/api/v1/bookings', $this->payload(['travellers' => 13]))
            ->assertUnprocessable()->assertJsonValidationErrors('travellers');
    }

    public function test_a_booking_can_be_found_with_reference_and_email(): void
    {
        Mail::fake();

        $reference = $this->postJson('/api/v1/bookings', $this->payload())->json('data.reference');

        $this->postJson('/api/v1/bookings/lookup', ['reference' => $reference, 'email' => 'marie@example.com'])
            ->assertOk()->assertJsonPath('data.reference', $reference);

        $this->postJson('/api/v1/bookings/lookup', ['reference' => $reference, 'email' => 'autre@example.com'])
            ->assertNotFound();
    }
}
