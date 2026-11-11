<?php

namespace App\Services\Auth;

use App\Enums\UserRole;
use App\Models\LoginCode;
use App\Models\User;
use App\Notifications\LoginCodeNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

/**
 * Connexion sans mot de passe (site et application mobile) :
 * un code à 6 chiffres envoyé par e-mail, valable 10 minutes, 5 essais.
 */
class LoginCodeService
{
    public const TTL_MINUTES = 10;

    public const MAX_ATTEMPTS = 5;

    public function send(string $email): void
    {
        $email = $this->normalize($email);
        $code = (string) random_int(100000, 999999);

        LoginCode::query()->where('email', $email)->whereNull('consumed_at')->delete();
        LoginCode::create([
            'email' => $email,
            'code_hash' => $this->hash($email, $code),
            'expires_at' => now()->addMinutes(self::TTL_MINUTES),
        ]);

        Notification::route('mail', $email)->notify(new LoginCodeNotification($code));
    }

    public function verify(string $email, string $code): ?User
    {
        $email = $this->normalize($email);
        $record = LoginCode::query()
            ->where('email', $email)
            ->whereNull('consumed_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        if (! $record || $record->attempts >= self::MAX_ATTEMPTS) {
            return null;
        }

        if (! hash_equals($record->code_hash, $this->hash($email, preg_replace('/\D/', '', $code)))) {
            $record->increment('attempts');

            return null;
        }

        $record->update(['consumed_at' => now()]);

        $user = User::query()->firstOrCreate(['email' => $email], [
            'name' => Str::of($email)->before('@')->replace(['.', '_', '-'], ' ')->title()->toString(),
            'role' => UserRole::Vendor,
        ]);

        $user->forceFill([
            'last_login_at' => now(),
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        return $user;
    }

    private function hash(string $email, string $code): string
    {
        return hash_hmac('sha256', $email.'|'.$code, (string) config('app.key'));
    }

    private function normalize(string $email): string
    {
        return strtolower(trim($email));
    }
}
