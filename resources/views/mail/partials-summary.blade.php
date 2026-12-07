@php
    $t = fn ($key, $replace = []) => __('mail.summary.'.$key, $replace, $locale);
    $activityName = \App\Support\Localizer::localize($booking->activity->name, $locale);
@endphp
<table role="presentation" width="100%" cellpadding="8" cellspacing="0" style="background:#eef6f7; margin:16px 0; font-size:14px;">
    <tr><td style="color:#7a9399;">{{ $t('reference') }}</td><td><strong>{{ $booking->reference }}</strong></td></tr>
    <tr><td style="color:#7a9399;">{{ $t('activity') }}</td><td><strong>{{ $activityName }}</strong></td></tr>
    <tr><td style="color:#7a9399;">{{ $t('date') }}</td><td>{{ $booking->travel_date->format('d/m/Y') }}@if($booking->slot) · {{ $booking->slot }}@endif</td></tr>
    <tr><td style="color:#7a9399;">{{ $t('travellers') }}</td><td>{{ $booking->travellers }}</td></tr>
    <tr><td style="color:#7a9399;">{{ $t('formula') }}</td><td>{{ $booking->formula === \App\Enums\Formula::Exclusive ? $t('private') : $t('shared') }}</td></tr>
    <tr><td style="color:#7a9399;">{{ $t('pickup') }}</td><td>{{ $booking->hotel }}</td></tr>
    <tr><td style="color:#7a9399;">{{ $t('total') }}</td><td><strong>{{ $booking->formattedTotal($locale) ?? $t('on_request') }}</strong></td></tr>
</table>
