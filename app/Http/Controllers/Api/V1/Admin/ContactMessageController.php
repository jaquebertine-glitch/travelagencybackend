<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactMessageController extends Controller
{
    /** GET /api/v1/admin/contact-messages?status=&search= */
    public function index(Request $request)
    {
        $query = ContactMessage::query()->latest();

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        if ($search = $request->query('search')) {
            $like = '%'.$search.'%';
            $query->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('email', 'like', $like)->orWhere('message', 'like', $like));
        }

        return response()->json($query->paginate(min(100, (int) $request->query('per_page', 25)))->withQueryString());
    }

    public function show(ContactMessage $contactMessage)
    {
        return response()->json(['data' => $contactMessage]);
    }

    /** PATCH /api/v1/admin/contact-messages/{id} : status = new | read | replied */
    public function update(Request $request, ContactMessage $contactMessage)
    {
        $data = $request->validate(['status' => ['required', Rule::in(['new', 'read', 'replied'])]]);
        $contactMessage->update($data);

        return response()->json(['data' => $contactMessage->fresh()]);
    }

    public function destroy(ContactMessage $contactMessage)
    {
        $contactMessage->delete();

        return response()->noContent();
    }
}
