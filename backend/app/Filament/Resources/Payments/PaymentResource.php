<?php

namespace App\Filament\Resources\Payments;

use App\Enums\PaymentStatus;
use App\Filament\Resources\Bookings\BookingResource;
use App\Filament\Resources\Payments\Pages\ListPayments;
use App\Models\Payment;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static ?string $modelLabel = 'paiement';

    protected static ?string $pluralModelLabel = 'paiements';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static string|UnitEnum|null $navigationGroup = 'Réservations';

    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['user', 'business', 'package', 'booking']);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('reference')->label('Réf. paiement')->searchable()->copyable()->toggleable(),
                TextColumn::make('booking.reference')->label('Réservation')->searchable()
                    ->url(fn (Payment $r) => $r->booking ? BookingResource::getUrl('view', ['record' => $r->booking]) : null),
                TextColumn::make('business.name')->label('Business')->searchable(),
                TextColumn::make('package.name')->label('Formule'),
                TextColumn::make('amount')->label('Montant')
                    ->formatStateUsing(fn ($state, Payment $r) => $r->formattedAmount())
                    ->summarize(Sum::make()->label('Total')->formatStateUsing(fn ($state) => \App\Support\Money::format((int) $state))),
                TextColumn::make('provider')->label('Canal')->badge()->color('gray'),
                TextColumn::make('method')->label('Moyen')->formatStateUsing(fn ($state) => Payment::METHODS[$state] ?? $state)->placeholder('—'),
                TextColumn::make('payer_reference')->label('Réf. Mobile Money')->searchable()->copyable()->placeholder('—'),
                TextColumn::make('payer_phone')->label('Payeur')->searchable()->placeholder('—')->toggleable(),
                TextColumn::make('status')->label('Statut')->badge()->sortable(),
                TextColumn::make('paid_at')->label('Payé le')->dateTime('d/m/Y H:i', BookingResource::TZ)->sortable()->placeholder('—'),
                TextColumn::make('created_at')->label('Créé le')->dateTime('d/m/Y H:i', BookingResource::TZ)->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->label('Statut')->options(collect(PaymentStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->getLabel()])),
                SelectFilter::make('method')->label('Moyen')->options(Payment::METHODS),
            ])
            ->recordActions([
                Action::make('booking')
                    ->label('Réservation')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->visible(fn (Payment $r) => $r->booking !== null)
                    ->url(fn (Payment $r) => BookingResource::getUrl('view', ['record' => $r->booking])),
            ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return ['index' => ListPayments::route('/')];
    }
}
