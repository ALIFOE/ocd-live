<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Enums\BookingStatus;
use App\Filament\Resources\Bookings\BookingResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListBookings extends ListRecords
{
    protected static string $resource = BookingResource::class;

    // Attention : Filament injecte les paramètres par leur NOM ($query), pas seulement par leur type.
    public function getTabs(): array
    {
        return [
            'todo' => Tab::make('À traiter')
                ->icon('heroicon-o-bell-alert')
                ->badge(fn () => BookingResource::getNavigationBadge())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', [BookingStatus::PaymentSubmitted->value, BookingStatus::ToValidate->value])),
            'upcoming' => Tab::make('Planning à venir')
                ->icon('heroicon-o-video-camera')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', array_map(fn ($s) => $s->value, BookingStatus::scheduled()))->where('ends_at', '>=', now())),
            'pending' => Tab::make('Paiement en cours')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', BookingStatus::PendingPayment->value)),
            'all' => Tab::make('Toutes'),
        ];
    }

    public function getDefaultActiveTab(): string|int|null
    {
        return 'todo';
    }
}
