<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /** POST /api/v1/admin/login : renvoie un jeton à envoyer en « Authorization: Bearer … ». */
    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->input('email'))->first();

        if (! $user || ! $user->is_admin || ! Hash::check($request->input('password'), $user->password)) {
            throw ValidationException::withMessages(['email' => ['Identifiants incorrects.']]);
        }

        $token = $user->createToken('admin', ['admin']);

        return response()->json([
            'token' => $token->plainTextToken,
            'user' => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email],
        ]);
    }

    /** POST /api/v1/admin/logout */
    public function logout()
    {
        request()->user()->currentAccessToken()->delete();

        return response()->noContent();
    }

    /** GET /api/v1/admin/me */
    public function me()
    {
        $user = request()->user();

        return response()->json(['id' => $user->id, 'name' => $user->name, 'email' => $user->email]);
    }
}
