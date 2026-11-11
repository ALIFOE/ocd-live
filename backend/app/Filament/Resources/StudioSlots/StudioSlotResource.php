<?php

namespace App\Filament\Resources\StudioSlots;

use App\Filament\Resources\StudioSlots\Pages\ManageStudioSlots;
use App\Models\StudioSlot;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;
use UnitEnum;

class StudioSlotResource extends Resource
{
    protected static ?string $model = StudioSlot::class;

    protected static ?string $modelLabel = 'créneau du studio';

    protected static ?string $pluralModelLabel = 'horaires du studio';

    protected static ?string $navigationLabel = 'Horaires du studio';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static string|UnitEnum|null $navigationGroup = 'Studio';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('weekday')->label('Jour')->options(StudioSlot::WEEKDAYS)->required(),
            TextInput::make('start_time')
                ->label('Heure de début (Lomé)')
                ->placeholder('14:00')
                ->regex('/^([01]\d|2[0-3]):[0-5]\d$/')
                ->required()
                ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule, callable $get) => $rule->where('weekday', $get('weekday')))
                ->helperText('Une séance dure '.config('ocdlive.session_minutes').' min + '.config('ocdlive.buffer_minutes').' min de mise en place.'),
            Toggle::make('is_active')->label('Ouvert à la réservation')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('start_time')
            ->defaultGroup(Group::make('weekday')->label('Jour')->getTitleFromRecordUsing(fn (StudioSlot $r) => StudioSlot::WEEKDAYS[$r->weekday])->orderQueryUsing(fn ($query, string $direction) => $query->orderBy('weekday', $direction)))
            ->columns([
                TextColumn::make('weekday')->label('Jour')->formatStateUsing(fn ($state) => StudioSlot::WEEKDAYS[$state] ?? $state),
                TextColumn::make('start_time')->label('Début')->sortable(),
                TextColumn::make('end_time')->label('Fin du live')->state(fn (StudioSlot $r) => \Carbon\Carbon::createFromFormat('H:i', $r->start_time)->addMinutes((int) config('ocdlive.session_minutes'))->format('H:i')),
                ToggleColumn::make('is_active')->label('Ouvert'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->paginated(false);
    }

    public static function getPages(): array
    {
        return ['index' => ManageStudioSlots::route('/')];
    }
}
