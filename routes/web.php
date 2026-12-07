<?php

use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'name' => config('app.name'),
    'api' => url('/api/v1'),
    'docs' => 'Voir docs/API.md',
]));

// Lien de désinscription présent dans les e-mails de la newsletter
Route::get('/newsletter/unsubscribe/{token}', function (string $token) {
    $subscriber = NewsletterSubscriber::where('token', $token)->firstOrFail();

    if ($subscriber->isActive()) {
        $subscriber->update(['unsubscribed_at' => now()]);
    }

    return view('newsletter.unsubscribed', ['locale' => $subscriber->locale]);
})->name('newsletter.unsubscribe');
