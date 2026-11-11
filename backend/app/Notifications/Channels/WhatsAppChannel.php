<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        $to = $notifiable->routeNotificationFor('whatsapp', $notification);
        if (! $to || ! method_exists($notification, 'toWhatsApp')) {
            return;
        }

        /** @var WhatsAppMessage $message */
        $message = $notification->toWhatsApp($notifiable);
        $to = preg_replace('/\D+/', '', (string) $to);

        $cfg = config('services.whatsapp');
        if (! ($cfg['enabled'] ?? false) || ! filled($cfg['token'] ?? null) || ! filled($cfg['phone_number_id'] ?? null)) {
            Log::info('[WhatsApp désactivé] '.$to.' : '.$message->text);

            return;
        }

        $payload = $message->template
            ? [
                'type' => 'template',
                'template' => [
                    'name' => $message->template,
                    'language' => ['code' => $message->language],
                    'components' => [[
                        'type' => 'body',
                        'parameters' => array_map(fn ($p) => ['type' => 'text', 'text' => (string) $p], $message->parameters),
                    ]],
                ],
            ]
            : ['type' => 'text', 'text' => ['preview_url' => true, 'body' => $message->text]];

        $response = Http::timeout(15)
            ->withToken($cfg['token'])
            ->post(sprintf('https://graph.facebook.com/%s/%s/messages', $cfg['version'] ?? 'v21.0', $cfg['phone_number_id']),
                ['messaging_product' => 'whatsapp', 'to' => $to] + $payload);

        if ($response->failed()) {
            // Un échec WhatsApp ne doit pas bloquer l'e-mail ni la réservation.
            Log::warning('WhatsApp : envoi échoué', ['to' => $to, 'status' => $response->status(), 'body' => $response->json()]);
        }
    }
}
