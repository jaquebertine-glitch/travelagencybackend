@extends('mail.layout')

@section('content')
    <p>{{ __('mail.greeting', ['name' => $booking->first_name], $locale) }}</p>
    <p>{{ __('mail.booking_received.intro', [], $locale) }}</p>
    @include('mail.partials-summary')
    <p>{{ __('mail.signature', [], $locale) }}</p>
@endsection
