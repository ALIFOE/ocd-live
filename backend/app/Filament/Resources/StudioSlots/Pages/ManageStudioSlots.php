<?php

namespace App\Filament\Resources\StudioSlots\Pages;

use App\Filament\Resources\StudioSlots\StudioSlotResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageStudioSlots extends ManageRecords
{
    protected static string $resource = StudioSlotResource::class;

    public function getSubheading(): string
    {
        return 'Gabarit hebdomadaire : chaque ligne devient un horaire d’événement chaque semaine, à partir du '
            .\Carbon\Carbon::parse(config('ocdlive.opens_on'))->translatedFormat('j F Y').'.';
    }

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Ajouter un horaire')];
    }
}
