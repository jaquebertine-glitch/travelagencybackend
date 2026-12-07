<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubscribeRequest;
use App\Mail\NewsletterWelcome;
use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    /** POST /api/v1/newsletter */
    public function subscribe(SubscribeRequest $request)
    {
        $data = $request->validated();

        if (! empty($data['website'])) {
            return response()->json(['message' => 'ok'], 201);
        }

        $email = strtolower(trim($data['email']));
        $subscriber = NewsletterSubscriber::firstOrNew(['email' => $email]);
        $isNew = ! $subscriber->exists || ! $subscriber->isActive();

        $subscriber->locale = $data['locale'] ?? app()->getLocale();
        $subscriber->unsubscribed_at = null;
        if ($subscriber->exists && $isNew) {
            $subscriber->subscribed_at = now();
        }
        $subscriber->save();

        // Mail de bienvenue seulement à la première inscription (ou réinscription)
        if ($isNew) {
            try {
                Mail::to($subscriber->email)->queue(new NewsletterWelcome($subscriber));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return response()->json(['message' => 'ok'], 201);
    }
}
