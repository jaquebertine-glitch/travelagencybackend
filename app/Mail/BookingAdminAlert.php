<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Alerte envoyée à l'équipe à chaque nouvelle demande. */
class BookingAdminAlert extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('mail.admin_booking.subject', ['ref' => $this->booking->reference], 'fr'),
            replyTo: [$this->booking->email],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.booking-admin', with: ['locale' => 'fr']);
    }
}
