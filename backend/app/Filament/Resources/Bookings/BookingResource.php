<?php

namespace App\Filament\Resources\Bookings;

use App\Enums\BookingMode;
use App\Enums\BookingStatus;
use App\Filament\Resources\Bookings\Pages\ListBookings;
use App\Filament\Resources\Bookings\Pages\ViewBooking;
use App\Models\Booking;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $modelLabel = 'inscription';

    protected static ?string $pluralModelLabel = 'inscriptions';

    protected static ?string $recordTitleAttribute = 'reference';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Inscriptions';

    protected static ?int $navigationSort = 1;

    public const TZ = 'Africa/Lome';

    public static function getNavigationBadge(): ?string
    {
        $count = Booking::query()->whereIn('status', [BookingStatus::PaymentSubmitted->value, BookingStatus::ToValidate->value])->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): string
    {
        return 'Paiements à vérifier et inscriptions à valider';
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['reference', 'business.name', 'user.name', 'user.phone', 'user.email'];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['business', 'user', 'package', 'payment']);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('starts_at')
            ->columns([
                TextColumn::make('reference')->label('Réf.')->searchable()->copyable()->weight('bold'),
                TextColumn::make('starts_at')->label('Date (heure de Lomé)')->dateTime('D d/m/Y · H:i', self::TZ)->sortable(),
                TextColumn::make('business.name')->label('Église locale / groupe')->description(fn (Booking $r) => $r->business->activity)->searchable(),
                TextColumn::make('user.phone')->label('Téléphone')->searchable()->toggleable(),
                TextColumn::make('mode')->label('Mode')->badge(),
                TextColumn::make('country')->label('Pays')->formatStateUsing(fn (string $state) => config('ocdlive.countries.'.$state, $state))->toggleable(),
                TextColumn::make('package.name')->label('Formule')->toggleable(),
                TextColumn::make('status')->label('Statut')->badge()->sortable(),
                TextColumn::make('payment.status')->label('Paiement')->badge()->placeholder('Crédit')->toggleable(),
                TextColumn::make('created_at')->label('Créée le')->since(self::TZ)->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->label('Statut')->options(BookingStatus::options())->multiple(),
                SelectFilter::make('mode')->label('Mode')->options([
                    BookingMode::Presentiel->value => 'Sur place',
                    BookingMode::Distance->value => 'En ligne',
                ]),
                Filter::make('period')
                    ->schema([
                        DatePicker::make('from')->label('Du')->native(false),
                        DatePicker::make('until')->label('Au')->native(false),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['from'] ?? null, fn ($q, $d) => $q->where('starts_at', '>=', $d))
                        ->when($data['until'] ?? null, fn ($q, $d) => $q->where('starts_at', '<=', $d.' 23:59:59'))),
            ])
            ->recordActions([
                ViewAction::make()->label('Ouvrir'),
                BookingActions::group(),
            ])
            ->recordUrl(fn (Booking $record) => static::getUrl('view', ['record' => $record]))
            ->poll('30s');
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(3)->columnSpanFull()->schema([
                Section::make('L’événement')->columnSpan(2)->columns(2)->schema([
                    TextEntry::make('status')->label('Statut')->badge(),
                    TextEntry::make('mode')->label('Participation')->badge(),
                    TextEntry::make('starts_at')->label('Début (Lomé)')->dateTime('l d F Y · H:i', self::TZ),
                    TextEntry::make('ends_at')->label('Fin (Lomé)')->dateTime('H:i', self::TZ),
                    TextEntry::make('package.name')->label('Formule'),
                    TextEntry::make('country')->label('Depuis')->formatStateUsing(fn (string $state) => config('ocdlive.countries.'.$state, $state)),
                    TextEntry::make('products')->label('Précisions')->columnSpanFull(),
                    TextEntry::make('notes')->label('Message du participant')->placeholder('—')->columnSpanFull(),
                    TextEntry::make('admin_notes')->label('Note interne')->placeholder('—')->columnSpanFull(),
                ]),
                Section::make('Participant')->columnSpan(1)->schema([
                    TextEntry::make('user.name')->label('Contact'),
                    TextEntry::make('user.phone')->label('Téléphone')->url(fn (Booking $r) => 'tel:'.$r->user->phone),
                    TextEntry::make('user.email')->label('E-mail')->copyable(),
                    TextEntry::make('business.name')->label('Église locale / groupe'),
                    TextEntry::make('business.activity')->label('Ministère / fonction'),
                    TextEntry::make('business.address')->label('Ville / adresse')->placeholder('—'),
                    TextEntry::make('business.public_phone')->label('Téléphone'),
                    TextEntry::make('business.whatsapp')->label('WhatsApp')->placeholder('—')
                        ->url(fn (Booking $r) => $r->business->whatsapp ? 'https://wa.me/'.preg_replace('/\D/', '', $r->business->whatsapp) : null, true),
                ]),
            ]),
            Grid::make(3)->columnSpanFull()->schema([
                Section::make('Paiement')->columnSpan(2)->columns(2)->schema([
                    TextEntry::make('payment.status')->label('Statut')->badge()->placeholder('Payé avec un crédit'),
                    TextEntry::make('payment.amount')->label('Montant')->formatStateUsing(fn ($state, Booking $r) => $r->payment?->formattedAmount())->placeholder('—'),
                    TextEntry::make('payment.method')->label('Moyen')->formatStateUsing(fn ($state, Booking $r) => $r->payment?->methodLabel())->placeholder('—'),
                    TextEntry::make('payment.payer_reference')->label('Référence Mobile Money')->copyable()->placeholder('—'),
                    TextEntry::make('payment.payer_phone')->label('Numéro payeur')->placeholder('—'),
                    TextEntry::make('payment.paid_at')->label('Payé le')->dateTime('d/m/Y H:i', self::TZ)->placeholder('—'),
                ]),
                Section::make('Préparation')->columnSpan(1)->schema([
                    IconEntry::make('consent_recording_at')->label('Consentement image')->boolean()->state(fn (Booking $r) => (bool) $r->consent_recording_at),
                    TextEntry::make('connection_tested_at')->label('Test de connexion')->dateTime('d/m/Y H:i', self::TZ)->placeholder('Pas encore fait'),
                    TextEntry::make('reminders_sent')->label('Rappels envoyés')->formatStateUsing(fn ($state) => is_array($state) ? strtoupper(implode(', ', $state)) : $state)->placeholder('Aucun'),
                    TextEntry::make('validated_at')->label('Validé le')->dateTime('d/m/Y H:i', self::TZ)->placeholder('—'),
                    TextEntry::make('refusal_reason')->label('Motif de refus')->placeholder('—'),
                    TextEntry::make('cancellation_reason')->label('Motif d’annulation')->placeholder('—'),
                ]),
            ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBookings::route('/'),
            'view' => ViewBooking::route('/{record}'),
        ];
    }
}
