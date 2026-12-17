<?php

namespace App\Services\Booking;

use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\User;
use App\Notifications\BookingUpdate;
use App\Notifications\NewBookingAlert;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\Notification as BaseNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Throwable;

/** Point unique d'envoi : participant d'un côté, équipe de l'église de l'autre. */
class BookingNotifier
{
    public function vendor(Booking $booking, string $event, ?string $detail = null): void
    {
        $this->safely(fn () => $booking->user->notify(new BookingUpdate($booking, $event, $detail)));
    }

    public function staff(Booking $booking, string $context): void
    {
        $this->toStaff(new NewBookingAlert($booking, $context));
    }

    /** Tableau de bord (cloche Filament) + e-mail et WhatsApp de l'équipe. */
    public function toStaff(BaseNotification $notification): void
    {
        $this->safely(function () use ($notification) {
            $staff = User::query()->whereIn('role', [UserRole::Admin->value, UserRole::Regisseur->value])->get();
            if ($staff->isNotEmpty()) {
                Notification::send($staff, $notification);
            }

            $anonymous = new AnonymousNotifiable;
            if ($email = config('ocdlive.admin_notifications.email')) {
                $anonymous->route('mail', $email);
            }
            if ($whatsapp = config('ocdlive.admin_notifications.whatsapp')) {
                $anonymous->route('whatsapp', $whatsapp);
            }
            if ($anonymous->routes !== []) {
                $anonymous->notify($notification);
            }
        });
    }

    /** Une notification ratée ne doit jamais annuler une inscription ou un paiement. */
    private function safely(callable $send): void
    {
        try {
            $send();
        } catch (Throwable $e) {
            Log::error('Notification non envoyée : '.$e->getMessage(), ['exception' => $e]);
            report($e);
        }
    }
}
