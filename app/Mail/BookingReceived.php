<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Accusé de réception envoyé au client (dans sa langue). */
class BookingReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('mail.booking_received.subject', ['ref' => $this->booking->reference], $this->booking->locale),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.booking-received', with: ['locale' => $this->booking->locale]);
    }
}
