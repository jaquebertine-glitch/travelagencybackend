<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /** POST /api/v1/contact */
    public function store(StoreContactRequest $request)
    {
        $data = $request->validated();

        // Champ piège rempli : c'est un robot, on répond « ok » sans rien enregistrer
        if (! empty($data['website'])) {
            return response()->json(['message' => 'ok'], 201);
        }

        $contact = ContactMessage::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'subject' => $data['subject'],
            'message' => $data['message'],
            'locale' => $data['locale'] ?? app()->getLocale(),
            'status' => 'new',
            'ip' => $request->ip(),
        ]);

        try {
            Mail::to(config('lotus.admin_email'))->queue(new ContactMessageReceived($contact));
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json(['message' => 'ok', 'id' => $contact->id], 201);
    }
}
