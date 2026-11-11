<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\Auth\LoginCodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/** Connexion de l'application mobile : code par e-mail → jeton Sanctum. */
class AuthController extends Controller
{
    public function __construct(private readonly LoginCodeService $codes) {}

    public function requestCode(Request $request): JsonResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:190']]);
        $this->codes->send($data['email']);

        return response()->json(['message' => 'Un code à 6 chiffres vient d’être envoyé à '.$data['email'].'.']);
    }

    public function verify(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'code' => ['required', 'string', 'max:10'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = $this->codes->verify($data['email'], $data['code']);
        if (! $user) {
            throw ValidationException::withMessages(['code' => 'Code incorrect ou expiré.']);
        }

        return response()->json([
            'token' => $user->createToken($data['device_name'] ?? 'mobile', ['vendor'])->plainTextToken,
            'user' => $this->userPayload($user),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Déconnecté.']);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['user' => $this->userPayload($request->user())]);
    }

    private function userPayload($user): array
    {
        $business = $user->business;

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'country' => $user->country,
            'role' => $user->role->value,
            'business' => $business ? [
                'name' => $business->name,
                'activity' => $business->activity,
                'address' => $business->address,
                'city' => $business->city,
                'country' => $business->country,
                'public_phone' => $business->public_phone,
                'whatsapp' => $business->whatsapp,
                'socials' => $business->socials,
            ] : null,
        ];
    }
}
