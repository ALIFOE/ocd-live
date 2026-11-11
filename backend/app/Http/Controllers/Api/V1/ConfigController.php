<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\BookingMode;
use App\Http\Controllers\Controller;
use App\Services\Payments\ManualGateway;
use App\Services\Payments\PaymentManager;
use Illuminate\Http\JsonResponse;

/** Amorçage de l'application mobile : tout ce qui est paramétrable côté serveur. */
class ConfigController extends Controller
{
    public function __invoke(PaymentManager $payments): JsonResponse
    {
        $gateway = $payments->default();

        return response()->json([
            'brand' => config('ocdlive.brand'),
            'operator' => config('ocdlive.operator'),
            'channel' => config('ocdlive.channel'),
            'timezone' => config('ocdlive.studio_timezone'),
            'currency' => config('ocdlive.currency'),
            'opens_on' => config('ocdlive.opens_on'),
            'session_minutes' => (int) config('ocdlive.session_minutes'),
            'hold_minutes' => (int) config('ocdlive.hold_minutes'),
            'min_notice_hours' => (int) config('ocdlive.min_notice_hours'),
            'modes' => array_map(fn (BookingMode $m) => [
                'value' => $m->value,
                'label' => $m->getLabel(),
                'description' => $m->description(),
            ], BookingMode::cases()),
            'countries' => collect(config('ocdlive.countries'))->map(fn ($name, $code) => ['code' => $code, 'name' => $name])->values(),
            'contact' => config('ocdlive.contact'),
            'social' => config('ocdlive.social'),
            'payment' => [
                'driver' => $gateway->name(),
                'checkout' => $gateway->supportsCheckout(),
                'manual' => ManualGateway::instructions(),
            ],
            'app' => [
                'min_version' => config('services.mobile.min_version'),
                'store_urls' => config('services.mobile.store_urls'),
            ],
        ]);
    }
}
