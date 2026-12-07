@extends('mail.layout')

@section('content')
    <p>{{ __('mail.greeting', ['name' => $booking->first_name], $locale) }}</p>
    <p>
        <strong>
            {{ $booking->status === \App\Enums\BookingStatus::Cancelled
                ? __('mail.booking_status.cancelled', [], $locale)
                : __('mail.booking_status.confirmed', [], $locale) }}
        </strong>
    </p>
    @if($booking->admin_note)
        <p>{{ __('mail.booking_status.note', [], $locale) }} {{ $booking->admin_note }}</p>
    @endif
    @include('mail.partials-summary')
    <p>{{ __('mail.signature', [], $locale) }}</p>
@endsection
