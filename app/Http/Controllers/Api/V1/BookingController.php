<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\BookingStatus;
use App\Enums\Formula;
use App\Http\Controllers\Controller;
use App\Http\Requests\LookupBookingRequest;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Resources\BookingResource;
use App\Mail\BookingAdminAlert;
use App\Mail\BookingReceived;
use App\Models\Activity;
use App\Models\Booking;
use App\Services\BookingPricing;
use App\Support\ReferenceGenerator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    /**
     * POST /api/v1/bookings
     * Crée une demande de réservation (statut « pending »). Le prix est recalculé ici.
     */
    public function store(StoreBookingRequest $request, BookingPricing $pricing, ReferenceGenerator $references)
    {
        $data = $request->validated();

        $activity = Activity::active()->where('slug', $data['activity'])->firstOrFail();
        $formula = Formula::from($data['formula'] ?? 'shared');
        $quote = $pricing->quote($activity, $formula, (int) $data['travellers']);

        $booking = DB::transaction(fn () => Booking::create([
            'reference' => $references->generate(),
            'activity_id' => $activity->id,
            'formula' => $formula,
            'travel_date' => $data['travel_date'],
            'slot' => $data['slot'] ?? ($activity->availableSlots()[0] ?? null),
            'travellers' => $data['travellers'],
            'unit_price' => $quote['unit_price'],
            'total' => $quote['total'],
            'currency' => config('lotus.currency'),
            'status' => BookingStatus::Pending,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'hotel' => $data['hotel'],
            'notes' => $data['notes'] ?? null,
            'locale' => $data['locale'] ?? app()->getLocale(),
            'ip' => $request->ip(),
        ]));

        $booking->load('activity');

        // Un échec d'envoi ne doit pas faire perdre la réservation : on journalise seulement
        try {
            Mail::to($booking->email)->queue(new BookingReceived($booking));
            Mail::to(config('lotus.admin_email'))->queue(new BookingAdminAlert($booking));
        } catch (\Throwable $e) {
            report($e);
        }

        return (new BookingResource($booking))->response()->setStatusCode(201);
    }

    /** POST /api/v1/bookings/lookup : retrouver une réservation avec sa référence et son e-mail. */
    public function lookup(LookupBookingRequest $request)
    {
        $booking = Booking::with('activity')
            ->where('reference', strtoupper(trim($request->input('reference'))))
            ->where('email', $request->input('email'))
            ->first();

        abort_if($booking === null, 404, 'Réservation introuvable.');

        return new BookingResource($booking);
    }
}
