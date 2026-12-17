<?php

namespace App\Filament\Resources\Businesses;

use App\Filament\Resources\Businesses\Pages\EditBusiness;
use App\Filament\Resources\Businesses\Pages\ListBusinesses;
use App\Models\Business;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class BusinessResource extends Resource
{
    protected static ?string $model = Business::class;

    protected static ?string $modelLabel = 'église locale / groupe';

    protected static ?string $pluralModelLabel = 'églises locales & groupes';

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    protected static string|UnitEnum|null $navigationGroup = 'Participants';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('user')->withCount('bookings');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label('Nom de l’église locale / du groupe')->required(),
            TextInput::make('activity')->label('Ministère / fonction')->required(),
            Textarea::make('description')->label('Description')->columnSpanFull(),
            TextInput::make('address')->label('Ville / adresse'),
            TextInput::make('city')->label('Ville'),
            Select::make('country')->label('Pays')->options(config('ocdlive.countries'))->required(),
            TextInput::make('public_phone')->label('Téléphone')->required(),
            TextInput::make('whatsapp')->label('WhatsApp'),
            KeyValue::make('socials')->label('Réseaux sociaux')->keyLabel('Réseau')->valueLabel('Lien')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('Église locale / groupe')->description(fn (Business $r) => $r->activity)->searchable(),
                TextColumn::make('user.name')->label('Contact')->description(fn (Business $r) => $r->user->email)->searchable(),
                TextColumn::make('public_phone')->label('Téléphone')->searchable(),
                TextColumn::make('country')->label('Pays')->formatStateUsing(fn ($state) => config('ocdlive.countries.'.$state, $state)),
                TextColumn::make('bookings_count')->label('Inscriptions')->sortable(),
                TextColumn::make('created_at')->label('Inscrit le')->date('d/m/Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('country')->label('Pays')->options(config('ocdlive.countries')),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBusinesses::route('/'),
            'edit' => EditBusiness::route('/{record}/edit'),
        ];
    }
}
