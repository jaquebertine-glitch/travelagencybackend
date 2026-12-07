<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\AdminBookingResource;
use App\Models\Activity;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;

class DashboardController extends Controller
{
    /** GET /api/v1/admin/dashboard */
    public function __invoke()
    {
        $count = fn (BookingStatus $s) => Booking::where('status', $s)->count();

        return response()->json(['data' => [
            'bookings' => [
                'total' => Booking::count(),
                'pending' => $count(BookingStatus::Pending),
                'confirmed' => $count(BookingStatus::Confirmed),
                'cancelled' => $count(BookingStatus::Cancelled),
                'completed' => $count(BookingStatus::Completed),
                'upcoming' => Booking::whereIn('status', [BookingStatus::Pending, BookingStatus::Confirmed])
                    ->whereDate('travel_date', '>=', now()->toDateString())->count(),
            ],
            'revenue_confirmed' => (float) Booking::whereIn('status', [BookingStatus::Confirmed, BookingStatus::Completed])->sum('total'),
            'messages_new' => ContactMessage::where('status', 'new')->count(),
            'subscribers_active' => NewsletterSubscriber::whereNull('unsubscribed_at')->count(),
            'activities' => [
                'active' => Activity::where('is_active', true)->count(),
                'inactive' => Activity::where('is_active', false)->count(),
            ],
            'recent_bookings' => AdminBookingResource::collection(
                Booking::with('activity')->latest()->limit(5)->get()
            ),
        ]]);
    }
}
