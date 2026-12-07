<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriberController extends Controller
{
    /** GET /api/v1/admin/newsletter-subscribers?active=1&search= */
    public function index(Request $request)
    {
        $query = NewsletterSubscriber::query()->latest('subscribed_at');

        if ($request->has('active')) {
            $request->boolean('active') ? $query->whereNull('unsubscribed_at') : $query->whereNotNull('unsubscribed_at');
        }
        if ($search = $request->query('search')) {
            $query->where('email', 'like', '%'.$search.'%');
        }

        return response()->json($query->paginate(min(100, (int) $request->query('per_page', 25)))->withQueryString());
    }

    /** GET /api/v1/admin/newsletter-subscribers/export : CSV des abonnés actifs. */
    public function export(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['email', 'langue', 'inscrit_le']);

            NewsletterSubscriber::whereNull('unsubscribed_at')->orderBy('id')->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $s) {
                    fputcsv($out, [$s->email, $s->locale, $s->subscribed_at?->toDateTimeString()]);
                }
            });

            fclose($out);
        }, 'abonnes-newsletter.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function destroy(NewsletterSubscriber $subscriber)
    {
        $subscriber->delete();

        return response()->noContent();
    }
}
