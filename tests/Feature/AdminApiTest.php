<?php

namespace Tests\Feature;

use App\Mail\BookingStatusChanged;
use App\Models\Activity;
use App\Models\Booking;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_endpoints_require_authentication_and_the_admin_role(): void
    {
        $this->getJson('/api/v1/admin/dashboard')->assertUnauthorized();

        Sanctum::actingAs(User::factory()->create());
        $this->getJson('/api/v1/admin/dashboard')->assertForbidden();
    }

    public function test_admin_can_log_in_and_use_the_token(): void
    {
        User::factory()->admin()->create(['email' => 'boss@example.com']);

        $token = $this->postJson('/api/v1/admin/login', ['email' => 'boss@example.com', 'password' => 'password'])
            ->assertOk()->json('token');

        $this->withToken($token)->getJson('/api/v1/admin/me')->assertOk()->assertJsonPath('email', 'boss@example.com');
        $this->postJson('/api/v1/admin/login', ['email' => 'boss@example.com', 'password' => 'faux'])->assertUnprocessable();
    }

    public function test_admin_can_confirm_a_booking_and_the_customer_is_notified(): void
    {
        Mail::fake();
        $this->seed(CatalogSeeder::class);
        Sanctum::actingAs(User::factory()->admin()->create());

        $activity = Activity::where('slug', 'dauphins-volcans')->first();
        $booking = Booking::create([
            'reference' => 'LH-TEST-0001', 'activity_id' => $activity->id, 'formula' => 'shared',
            'travel_date' => now()->addWeek()->toDateString(), 'slot' => '07:30', 'travellers' => 2,
            'unit_price' => 204, 'total' => 408, 'currency' => 'EUR', 'status' => 'pending',
            'first_name' => 'Marie', 'last_name' => 'Dupont', 'email' => 'marie@example.com',
            'phone' => '+230 5900 0000', 'hotel' => 'Hôtel', 'locale' => 'fr',
        ]);

        $this->patchJson("/api/v1/admin/bookings/{$booking->id}/status", ['status' => 'confirmed', 'admin_note' => 'Rendez-vous à 5h45'])
            ->assertOk()
            ->assertJsonPath('data.status', 'confirmed');

        $this->assertNotNull($booking->fresh()->confirmed_at);
        Mail::assertQueued(BookingStatusChanged::class);

        $this->getJson('/api/v1/admin/dashboard')->assertOk()->assertJsonPath('data.bookings.confirmed', 1);
    }

    public function test_admin_can_create_and_delete_an_activity(): void
    {
        $this->seed(CatalogSeeder::class);
        Sanctum::actingAs(User::factory()->admin()->create());

        $response = $this->postJson('/api/v1/admin/activities', [
            'type' => 'excursion',
            'slug' => 'nouvelle-sortie',
            'name' => ['fr' => 'Nouvelle sortie', 'en' => 'New trip'],
            'description' => ['fr' => 'Description', 'en' => 'Description'],
            'duration' => 'half',
            'kind' => 'mer',
            'price' => 99,
            'categories' => ['en-mer'],
            'primary_category' => 'en-mer',
        ])->assertCreated();

        $id = $response->json('data.id');
        $this->getJson('/api/v1/activities/nouvelle-sortie?lang=en')->assertOk()->assertJsonPath('data.name', 'New trip');

        $this->deleteJson("/api/v1/admin/activities/{$id}")->assertNoContent();
        $this->getJson('/api/v1/activities/nouvelle-sortie')->assertNotFound();
    }
}
