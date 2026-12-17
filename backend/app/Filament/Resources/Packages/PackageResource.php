<?php

namespace App\Filament\Resources\Packages;

use App\Filament\Resources\Packages\Pages\CreatePackage;
use App\Filament\Resources\Packages\Pages\EditPackage;
use App\Filament\Resources\Packages\Pages\ListPackages;
use App\Models\Package;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class PackageResource extends Resource
{
    protected static ?string $model = Package::class;

    protected static ?string $modelLabel = 'formule';

    protected static ?string $pluralModelLabel = 'formules';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Catalogue';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Offre')->columns(2)->columnSpanFull()->schema([
                TextInput::make('name')->label('Nom')->required()->maxLength(120)->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, $set, ?Package $record) => $record ? null : $set('slug', Str::slug((string) $state))),
                TextInput::make('slug')->label('Identifiant (URL)')->required()->unique(ignoreRecord: true)->alphaDash(),
                TextInput::make('tagline')->label('Accroche')->maxLength(255)->columnSpanFull(),
                Textarea::make('description')->label('Description')->rows(3)->columnSpanFull(),
                TagsInput::make('features')->label('Points inclus (affichés sur la carte)')->columnSpanFull(),
            ]),
            Section::make('Prix et séances')->columns(3)->columnSpanFull()->schema([
                TextInput::make('price')->label('Prix total')->numeric()->minValue(0)->required()->suffix('FCFA')
                    ->helperText('Multiple de 5 recommandé pour le Mobile Money.'),
                TextInput::make('sessions_count')->label('Nombre de participations')->numeric()->minValue(1)->default(1)->required(),
                TextInput::make('validity_days')->label('Validité (jours)')->numeric()->minValue(1)->helperText('Vide = sans expiration'),
                TextInput::make('currency')->label('Devise')->default('XOF')->required()->maxLength(3),
                CheckboxList::make('modes')->label('Modes proposés')->required()->options([
                    'presentiel' => 'Sur place',
                    'distance' => 'En ligne',
                ])->default(['presentiel', 'distance']),
                TextInput::make('sort_order')->label('Ordre d’affichage')->numeric()->default(0),
            ]),
            Section::make('Options')->columns(3)->columnSpanFull()->schema([
                Toggle::make('includes_announcement')->label('Annonce vidéo / communication'),
                Toggle::make('is_featured')->label('Mise en avant (« populaire »)'),
                Toggle::make('is_active')->label('En vente')->default(true),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('name')->label('Formule')->description(fn (Package $r) => $r->tagline)->searchable(),
                TextColumn::make('price')->label('Prix')->formatStateUsing(fn ($state, Package $r) => $r->formattedPrice())->sortable(),
                TextColumn::make('sessions_count')->label('Participations'),
                TextColumn::make('validity_days')->label('Validité')->suffix(' j')->placeholder('—'),
                TextColumn::make('modes')->label('Modes')->badge()->formatStateUsing(fn ($state) => $state === 'presentiel' ? 'Sur place' : 'En ligne'),
                IconColumn::make('includes_announcement')->label('Annonce')->boolean(),
                IconColumn::make('is_featured')->label('Populaire')->boolean(),
                ToggleColumn::make('is_active')->label('En vente'),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPackages::route('/'),
            'create' => CreatePackage::route('/create'),
            'edit' => EditPackage::route('/{record}/edit'),
        ];
    }
}
