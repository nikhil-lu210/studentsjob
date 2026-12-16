<?php

namespace App\Filament\Resources\Sectors;

use App\Enums\Role;
use App\Filament\Resources\Sectors\Pages\ManageSectors;
use App\Models\Sector;
use BackedEnum;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SectorResource extends Resource
{
    protected static ?string $model = Sector::class;

    protected static ?string $navigationLabel = 'Sectors';

    protected static ?string $modelLabel = 'Sector';

    protected static ?string $pluralModelLabel = 'Sectors';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    public static function canAccess(): bool
    {
        return Auth::user()?->hasRole(Role::Superadmin->value) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true)
                    ->required(),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('slug')->searchable(),
                IconColumn::make('is_active')->boolean()->label('Active'),
                TextColumn::make('sort_order')->sortable(),
                TextColumn::make('job_listings_count')
                    ->counts('jobListings')
                    ->label('Listings'),
            ])
            ->defaultSort('sort_order')
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->action(function (Sector $record, DeleteAction $action): void {
                        try {
                            $record->delete();
                        } catch (ValidationException $exception) {
                            $message = collect($exception->errors())->flatten()->first()
                                ?: __('This sector still has job listings. Move or remove those listings first.');

                            Notification::make()
                                ->title((string) $message)
                                ->danger()
                                ->send();

                            $action->halt();
                        }
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSectors::route('/'),
        ];
    }
}
