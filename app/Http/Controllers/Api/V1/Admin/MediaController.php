<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /**
     * POST /api/v1/admin/media (multipart, champ « image »)
     * Enregistre une photo sur le disque public (lancez `php artisan storage:link`).
     */
    public function store(Request $request)
    {
        $request->validate(['image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120']]);

        $path = $request->file('image')->store('uploads', 'public');

        return response()->json(['url' => Storage::disk('public')->url($path), 'path' => $path], 201);
    }
}
