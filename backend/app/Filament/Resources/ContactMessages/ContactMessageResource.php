<?php

namespace App\Filament\Resources\ContactMessages;

use App\Filament\Resources\ContactMessages\Pages\ManageContactMessages;
use App\Models\ContactMessage;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static ?string $modelLabel = 'message';

    protected static ?string $pluralModelLabel = 'messages';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static string|UnitEnum|null $navigationGroup = 'Participants';

    public static function getNavigationBadge(): ?string
    {
        $count = ContactMessage::query()->whereNull('handled_at')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('name')->label('Nom'),
            TextEntry::make('email')->label('E-mail')->copyable()->placeholder('—'),
            TextEntry::make('phone')->label('Téléphone')->placeholder('—'),
            TextEntry::make('subject')->label('Sujet')->placeholder('—'),
            TextEntry::make('message')->label('Message')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                IconColumn::make('handled_at')->label('Traité')->boolean()->state(fn (ContactMessage $r) => (bool) $r->handled_at),
                TextColumn::make('name')->label('Nom')->searchable(),
                TextColumn::make('subject')->label('Sujet')->limit(40)->placeholder('—'),
                TextColumn::make('phone')->label('Téléphone')->placeholder('—'),
                TextColumn::make('created_at')->label('Reçu')->since()->sortable(),
            ])
            ->filters([
                TernaryFilter::make('handled_at')->label('Traité')->nullable(),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('handled')
                    ->label('Marquer traité')
                    ->icon('heroicon-o-check')
                    ->visible(fn (ContactMessage $r) => ! $r->handled_at)
                    ->action(fn (ContactMessage $r) => $r->update(['handled_at' => now()])),
                DeleteAction::make(),
            ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return ['index' => ManageContactMessages::route('/')];
    }
}
