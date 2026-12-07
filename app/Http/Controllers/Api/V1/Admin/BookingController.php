<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBookingStatusRequest;
use App\Http\Resources\AdminBookingResource;
use App\Mail\BookingStatusChanged;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    /**
     * GET /api/v1/admin/bookings
     * Filtres : status, from, to (date du voyage), activity (slug), search ; sort=travel_date|created_at.
     */
    public function index(Request $request)
    {
        $request->validate([
            'status' => ['nullable', Rule::enum(BookingStatus::class)],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
            'sort' => ['nullable', Rule::in(['travel_date', 'created_at'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);

        $query = Booking::query()->with('activity');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        if ($from = $request->query('from')) {
            $query->whereDate('travel_date', '>=', $from);
        }
        if ($to = $request->query('to')) {
            $query->whereDate('travel_date', '<=', $to);
        }
        if ($slug = $request->query('activity')) {
            $query->whereHas('activity', fn ($a) => $a->where('slug', $slug));
        }
        if ($search = $request->query('search')) {
            $query->search($search);
        }

        $query->orderBy($request->query('sort', 'created_at'), $request->query('direction', 'desc'));

        return AdminBookingResource::collection($query->paginate(min(100, (int) $request->query('per_page', 25)))->withQueryString());
    }

    public function show(Booking $booking)
    {
        return new AdminBookingResource($booking->load('activity'));
    }

    /** PATCH /api/v1/admin/bookings/{booking}/status */
    public function updateStatus(UpdateBookingStatusRequest $request, Booking $booking)
    {
        $status = BookingStatus::from($request->validated('status'));

        $booking->status = $status;
        $booking->admin_note = $request->validated('admin_note') ?? $booking->admin_note;
        $booking->confirmed_at = $status === BookingStatus::Confirmed ? ($booking->confirmed_at ?? now()) : $booking->confirmed_at;
        $booking->cancelled_at = $status === BookingStatus::Cancelled ? now() : null;
        $booking->save();
        $booking->load('activity');

        $notify = $request->boolean('notify', true);

        if ($notify && in_array($status, [BookingStatus::Confirmed, BookingStatus::Cancelled], true)) {
            try {
                Mail::to($booking->email)->queue(new BookingStatusChanged($booking));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return new AdminBookingResource($booking);
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return response()->noContent();
    }
}
