<?php

namespace App\Mail;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Confirmation ou annulation envoyée au client. */
class BookingStatusChanged extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking)
    {
    }

    public function envelope(): Envelope
    {
        $key = $this->booking->status === BookingStatus::Cancelled ? 'cancelled_subject' : 'confirmed_subject';

        return new Envelope(
            subject: __('mail.booking_status.'.$key, ['ref' => $this->booking->reference], $this->booking->locale),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.booking-status', with: ['locale' => $this->booking->locale]);
    }
}
