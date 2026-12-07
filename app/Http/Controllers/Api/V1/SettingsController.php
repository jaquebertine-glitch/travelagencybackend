<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;

class SettingsController extends Controller
{
    /** GET /api/v1/settings/contact : adresse, téléphone, e-mail et lien de carte. */
    public function contact()
    {
        return response()->json(['data' => config('lotus.contact')]);
    }
}
