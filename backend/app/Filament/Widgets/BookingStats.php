<?php

namespace App\Filament\Widgets;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\StudioSlot;
use App\Support\Money;
use Carbon\CarbonImmutable;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BookingStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $tz = config('ocdlive.studio_timezone');
        $today = CarbonImmutable::now($tz);
        $scheduled = array_map(fn ($s) => $s->value, BookingStatus::scheduled());

        $toReview = Booking::query()->whereIn('status', [BookingStatus::PaymentSubmitted->value, BookingStatus::ToValidate->value])->count();

        $todayLives = Booking::query()->whereIn('status', [...$scheduled, BookingStatus::Completed->value])
            ->whereBetween('starts_at', [$today->startOfDay()->utc(), $today->endOfDay()->utc()])->count();

        $weekLives = Booking::query()->whereIn('status', $scheduled)
            ->whereBetween('starts_at', [$today->startOfDay()->utc(), $today->addDays(7)->endOfDay()->utc()])->count();

        // Taux de remplissage des 7 prochains jours (créneaux du gabarit).
        $capacity = 0;
        for ($d = $today; $d->lte($today->addDays(6)); $d = $d->addDay()) {
            $capacity += StudioSlot::query()->where('is_active', true)->where('weekday', $d->isoWeekday())->count();
        }
        $fill = $capacity > 0 ? round($weekLives / $capacity * 100) : 0;

        $revenue = (int) Payment::query()->where('status', PaymentStatus::Paid->value)
            ->whereBetween('paid_at', [$today->startOfMonth()->utc(), $today->endOfMonth()->utc()])->sum('amount');

        return [
            Stat::make('À traiter', $toReview)
                ->description('Paiements à vérifier et inscriptions à valider')
                ->icon('heroicon-o-bell-alert')
                ->color($toReview > 0 ? 'warning' : 'success'),
            Stat::make('Inscriptions aujourd’hui', $todayLives)
                ->description(ucfirst($today->translatedFormat('l j F')))
                ->icon('heroicon-o-video-camera'),
            Stat::make('Inscriptions sur 7 jours', $weekLives)
                ->description("Taux de remplissage des places : {$fill} %")
                ->icon('heroicon-o-calendar-days')
                ->color($fill >= 70 ? 'success' : 'gray'),
            Stat::make('Encaissé ce mois', Money::format($revenue))
                ->description(ucfirst($today->translatedFormat('F Y')))
                ->icon('heroicon-o-banknotes')
                ->color('success'),
        ];
    }
}
