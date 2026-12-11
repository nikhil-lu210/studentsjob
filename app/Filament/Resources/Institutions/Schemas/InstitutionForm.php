<?php

namespace App\Filament\Resources\Institutions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class InstitutionForm
{
    public static function configure(Schema $schema): Schema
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
                TextInput::make('domain')
                    ->label('Student email domain')
                    ->required()
                    ->maxLength(255)
                    ->helperText('Changing this rewrites emails for institute users still on the old domain.')
                    ->unique(ignoreRecord: true),
                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true)
                    ->required(),
                TextInput::make('support_email')
                    ->label('Support email')
                    ->email()
                    ->maxLength(255),
                TextInput::make('support_label')
                    ->label('Support label')
                    ->helperText('Shown when this institution is inactive but its domain is known.')
                    ->maxLength(255),
            ]);
    }
}
