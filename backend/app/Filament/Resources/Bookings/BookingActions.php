<?php

namespace App\Filament\Resources\Bookings;

use App\Enums\BookingStatus;
use App\Exceptions\SlotUnavailableException;
use App\Models\Booking;
use App\Services\Booking\AvailabilityService;
use App\Services\Booking\BookingService;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/** Actions de l’équipe sur une inscription (tableau + fiche). */
final class BookingActions
{
    /** @return list<Action> */
    public static function all(): array
    {
        return [
            self::confirmPayment(),
            self::rejectPayment(),
            self::validate(),
            self::refuse(),
            self::reschedule(),
            self::transition('markReady', 'Marquer prête', BookingStatus::Ready, 'heroicon-o-check-badge', [BookingStatus::Confirmed]),
            self::transition('markLive', 'Démarrer l’événement', BookingStatus::Live, 'heroicon-o-signal', [BookingStatus::Confirmed, BookingStatus::Ready]),
            self::transition('markCompleted', 'Terminer', BookingStatus::Completed, 'heroicon-o-flag', [BookingStatus::Live, BookingStatus::Ready, BookingStatus::Confirmed]),
            self::note(),
            self::cancel(),
        ];
    }

    public static function group(): ActionGroup
    {
        return ActionGroup::make(self::all())->label('Actions')->button()->color('gray');
    }

    public static function confirmPayment(): Action
    {
        return Action::make('confirmPayment')
            ->label('Confirmer le paiement')
            ->icon('heroicon-o-banknotes')
            ->color('success')
            ->visible(fn (Booking $record) => $record->status === BookingStatus::PaymentSubmitted)
            ->requiresConfirmation()
            ->modalHeading('Paiement retrouvé sur le relevé ?')
            ->modalDescription(fn (Booking $record) => sprintf(
                '%s · %s · réf. %s · payé depuis %s. Ne confirmez qu’après vérification sur le relevé du compte, jamais sur une capture d’écran.',
                $record->payment?->formattedAmount(),
                $record->payment?->methodLabel(),
                $record->payment?->payer_reference,
                $record->payment?->payer_phone,
            ))
            ->action(fn (Booking $record) => self::run($record, fn () => app(BookingService::class)->confirmPayment($record->payment, Auth::user()), 'Paiement confirmé : inscription à valider.'));
    }

    public static function rejectPayment(): Action
    {
        return Action::make('rejectPayment')
            ->label('Paiement introuvable')
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->visible(fn (Booking $record) => $record->status === BookingStatus::PaymentSubmitted)
            ->schema([
                Textarea::make('reason')->label('Motif (envoyé au participant)')->default('Référence introuvable sur notre relevé')->required(),
            ])
            ->action(fn (Booking $record, array $data) => self::run($record, fn () => app(BookingService::class)->rejectPayment($record->payment, Auth::user(), $data['reason']), 'Paiement rejeté, place libérée.'));
    }

    public static function validate(): Action
    {
        return Action::make('validate')
            ->label('Valider l’inscription')
            ->icon('heroicon-o-check-circle')
            ->color('success')
            ->visible(fn (Booking $record) => $record->status === BookingStatus::ToValidate)
            ->requiresConfirmation()
            ->modalHeading('Valider cette inscription ?')
            ->modalDescription(fn (Booking $record) => 'Précisions : '.$record->products)
            ->action(fn (Booking $record) => self::run($record, fn () => app(BookingService::class)->validate($record, Auth::user()), 'Inscription confirmée, le participant est prévenu.'));
    }

    public static function refuse(): Action
    {
        return Action::make('refuse')
            ->label('Refuser')
            ->icon('heroicon-o-no-symbol')
            ->color('danger')
            ->visible(fn (Booking $record) => in_array($record->status, [BookingStatus::ToValidate, BookingStatus::Confirmed, BookingStatus::Ready], true))
            ->schema([
                Textarea::make('reason')->label('Motif (envoyé au participant)')->placeholder('Ex. informations incomplètes ou place indisponible')->required(),
            ])
            ->action(fn (Booking $record, array $data) => self::run($record, fn () => app(BookingService::class)->refuse($record, Auth::user(), $data['reason']), 'Inscription refusée, crédit recrédité.'));
    }

    public static function reschedule(): Action
    {
        return Action::make('reschedule')
            ->label('Replanifier')
            ->icon('heroicon-o-arrow-path')
            ->color('warning')
            ->visible(fn (Booking $record) => $record->status->holdsSlot() && ! in_array($record->status, [BookingStatus::Live, BookingStatus::Completed], true))
            ->schema([
                DatePicker::make('date')->label('Nouveau jour')->native(false)->displayFormat('d/m/Y')->required()->live(),
                Select::make('starts_at')
                    ->label('Horaire libre (heure de Lomé)')
                    ->required()
                    ->options(function (Get $get) {
                        if (! $get('date')) {
                            return [];
                        }
                        $options = [];
                        foreach (app(AvailabilityService::class)->slotsForDate($get('date')) as $slot) {
                            if ($slot['available']) {
                                $options[$slot['starts_at']->toIso8601ZuluString()] = $slot['local_start'].' – '.$slot['local_end'];
                            }
                        }

                        return $options;
                    }),
            ])
            ->action(fn (Booking $record, array $data) => self::run($record, fn () => app(BookingService::class)->reschedule($record, $data['starts_at']), 'Événement déplacé, le participant est prévenu.'));
    }

    /** @param  list<BookingStatus>  $from */
    public static function transition(string $name, string $label, BookingStatus $to, string $icon, array $from): Action
    {
        return Action::make($name)
            ->label($label)
            ->icon($icon)
            ->color($to === BookingStatus::Live ? 'danger' : 'primary')
            ->visible(fn (Booking $record) => in_array($record->status, $from, true))
            ->requiresConfirmation()
            ->action(fn (Booking $record) => self::run($record, fn () => app(BookingService::class)->transition($record, $to), 'Statut : '.$to->getLabel()));
    }

    public static function note(): Action
    {
        return Action::make('note')
            ->label('Note interne')
            ->icon('heroicon-o-pencil-square')
            ->color('gray')
            ->fillForm(fn (Booking $record) => ['admin_notes' => $record->admin_notes])
            ->schema([Textarea::make('admin_notes')->label('Note visible uniquement par l’équipe')->rows(4)])
            ->action(fn (Booking $record, array $data) => $record->update(['admin_notes' => $data['admin_notes']]));
    }

    public static function cancel(): Action
    {
        return Action::make('cancelBooking')
            ->label('Annuler')
            ->icon('heroicon-o-trash')
            ->color('danger')
            ->visible(fn (Booking $record) => $record->status->isCancellable())
            ->schema([
                Textarea::make('reason')->label('Motif (envoyé au participant)')->required(),
            ])
            ->action(fn (Booking $record, array $data) => self::run($record, fn () => app(BookingService::class)->cancel($record, $data['reason']), 'Inscription annulée, place libérée.'));
    }

    /** Exécute une action métier et traduit les refus en notification lisible. */
    private static function run(Booking $record, callable $callback, string $success): void
    {
        try {
            $callback();
            // Le service travaille sur des instances fraîches : on recharge la fiche affichée.
            $record->refresh();
            Notification::make()->title($success)->success()->send();
        } catch (ValidationException $e) {
            Notification::make()->title(collect($e->errors())->flatten()->first() ?? 'Action impossible')->danger()->send();
        } catch (SlotUnavailableException $e) {
            Notification::make()->title($e->getMessage())->danger()->send();
        }
    }
}
