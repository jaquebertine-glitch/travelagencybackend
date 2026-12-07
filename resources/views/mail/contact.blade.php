@extends('mail.layout')

@section('content')
    <p><strong>{{ __('mail.contact.subjects.'.$contact->subject, [], 'fr') }}</strong></p>
    <p>
        {{ $contact->name }}<br>
        <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>@if($contact->phone) · {{ $contact->phone }}@endif
    </p>
    <p style="white-space:pre-line; background:#eef6f7; padding:14px;">{{ $contact->message }}</p>
@endsection
