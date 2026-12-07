@extends('mail.layout')

@section('content')
    <p><strong>{{ __('mail.admin_booking.intro', [], 'fr') }}</strong></p>
    @include('mail.partials-summary')
    <p>
        {{ $booking->first_name }} {{ $booking->last_name }}<br>
        <a href="mailto:{{ $booking->email }}">{{ $booking->email }}</a> · {{ $booking->phone }}
    </p>
    @if($booking->notes)
        <p><em>{{ $booking->notes }}</em></p>
    @endif
@endsection
