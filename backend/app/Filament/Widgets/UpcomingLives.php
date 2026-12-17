<?php

namespace App\Filament\Widgets;

use App\Enums\BookingStatus;
use App\Filament\Resources\Bookings\BookingResource;
use App\Models\Booking;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class UpcomingLives extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Prochains événements';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Booking::query()
                    ->with(['business', 'package', 'user'])
                    ->whereIn('status', array_map(fn ($s) => $s->value, BookingStatus::scheduled()))
                    ->where('ends_at', '>=', now())
                    ->orderBy('starts_at')
            )
            ->columns([
                TextColumn::make('starts_at')->label('Quand (Lomé)')->dateTime('D d/m · H:i', BookingResource::TZ),
                TextColumn::make('business.name')->label('Église locale / groupe')->description(fn (Booking $r) => $r->business->activity),
                TextColumn::make('mode')->label('Mode')->badge(),
                TextColumn::make('country')->label('Depuis')->formatStateUsing(fn ($state) => config('ocdlive.countries.'.$state, $state)),
                TextColumn::make('package.name')->label('Formule'),
                TextColumn::make('status')->label('Statut')->badge(),
                TextColumn::make('user.phone')->label('Téléphone'),
            ])
            ->recordUrl(fn (Booking $record) => BookingResource::getUrl('view', ['record' => $record]))
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('Aucun événement programmé pour l’instant');
    }
}
