<?php

namespace App\Filament\Resources\Blackouts;

use App\Filament\Resources\Blackouts\Pages\ManageBlackouts;
use App\Models\Blackout;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class BlackoutResource extends Resource
{
    protected static ?string $model = Blackout::class;

    protected static ?string $modelLabel = 'fermeture';

    protected static ?string $pluralModelLabel = 'fermetures du studio';

    protected static ?string $navigationLabel = 'Fermetures';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNoSymbol;

    protected static string|UnitEnum|null $navigationGroup = 'Studio';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            DatePicker::make('starts_on')->label('Du')->native(false)->displayFormat('d/m/Y')->required(),
            DatePicker::make('ends_on')->label('Au (inclus)')->native(false)->displayFormat('d/m/Y')->required()->afterOrEqual('starts_on'),
            TextInput::make('reason')->label('Motif')->placeholder('Jour férié, maintenance…'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('starts_on', 'desc')
            ->columns([
                TextColumn::make('starts_on')->label('Du')->date('D d/m/Y'),
                TextColumn::make('ends_on')->label('Au')->date('D d/m/Y'),
                TextColumn::make('reason')->label('Motif')->placeholder('—'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageBlackouts::route('/')];
    }
}
