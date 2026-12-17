<?php

namespace App\Filament\Resources\Actualites;

use App\Filament\Resources\Actualites\Pages\CreateActualite;
use App\Filament\Resources\Actualites\Pages\EditActualite;
use App\Filament\Resources\Actualites\Pages\ListActualites;
use App\Models\Actualite;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class ActualiteResource extends Resource
{
    protected static ?string $model = Actualite::class;

    protected static ?string $modelLabel = 'actualité';

    protected static ?string $pluralModelLabel = 'actualités';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Contenus';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Article')->columns(2)->columnSpanFull()->schema([
                TextInput::make('title')->label('Titre')->required()->maxLength(160)->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, $set, ?Actualite $record) => $record ? null : $set('slug', Str::slug((string) $state))),
                TextInput::make('slug')->label('Identifiant (URL)')->required()->unique(ignoreRecord: true)->alphaDash()
                    ->helperText('Adresse de l’article : /actualites/identifiant'),
                TextInput::make('category')->label('Rubrique')->maxLength(60)->placeholder('Annonce, Événement, Vie d’église…'),
                DateTimePicker::make('published_at')->label('Date de publication')->seconds(false)->default(now()),
                Textarea::make('excerpt')->label('Chapô / résumé')->rows(3)->maxLength(500)->columnSpanFull()
                    ->helperText('Affiché sur la liste des actualités et sur la page d’accueil.'),
                Textarea::make('body')->label('Contenu')->rows(12)->required()->columnSpanFull()
                    ->helperText('Laissez une ligne vide entre deux paragraphes. Les lignes commençant par « - » forment une liste ; « **texte** » met en gras.'),
                FileUpload::make('cover_image')->label('Image de couverture')->disk('public')->directory('actualites')
                    ->image()->maxSize(4096)->columnSpanFull()
                    ->helperText('JPG, PNG ou WebP (4 Mo max, 1200 px de large conseillé). Vide = image par défaut du site.'),
            ]),
            Section::make('Publication')->columns(2)->columnSpanFull()->schema([
                Toggle::make('is_featured')->label('À la une (bandeau d’annonce en haut du site)'),
                Toggle::make('is_published')->label('Publiée sur le site')->default(true),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                ImageColumn::make('cover_image')->label('Image')->disk('public')->height(46)->width(70),
                TextColumn::make('title')->label('Titre')->description(fn (Actualite $r) => Str::limit((string) $r->excerpt, 90))->searchable()->wrap(),
                TextColumn::make('category')->label('Rubrique')->badge()->placeholder('—'),
                TextColumn::make('published_at')->label('Publication')->dateTime('d/m/Y H:i')->sortable()->placeholder('Brouillon'),
                IconColumn::make('is_featured')->label('À la une')->boolean(),
                ToggleColumn::make('is_published')->label('Publiée'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActualites::route('/'),
            'create' => CreateActualite::route('/create'),
            'edit' => EditActualite::route('/{record}/edit'),
        ];
    }
}
