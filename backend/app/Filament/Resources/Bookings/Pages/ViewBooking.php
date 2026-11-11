<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Filament\Resources\Bookings\BookingActions;
use App\Filament\Resources\Bookings\BookingResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewBooking extends ViewRecord
{
    protected static string $resource = BookingResource::class;

    public function getTitle(): string
    {
        return 'Réservation '.$this->record->reference;
    }

    public function getSubheading(): string
    {
        return $this->record->business->name.' · '.$this->record->scheduleLabel();
    }

    protected function getHeaderActions(): array
    {
        return [
            ...BookingActions::all(),
            Action::make('whatsapp')
                ->label('WhatsApp')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('gray')
                ->url(fn () => 'https://wa.me/'.preg_replace('/\D/', '', $this->record->business->whatsapp ?: $this->record->user->phone), true),
        ];
    }
}
