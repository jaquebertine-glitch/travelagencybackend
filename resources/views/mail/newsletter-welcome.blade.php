@extends('mail.layout')

@section('content')
    <p>{{ __('mail.newsletter.intro', [], $locale) }}</p>
    <p>{{ __('mail.signature', [], $locale) }}</p>
    <p style="font-size:12px;"><a href="{{ $unsubscribeUrl }}">{{ __('mail.newsletter.unsubscribe', [], $locale) }}</a></p>
@endsection
