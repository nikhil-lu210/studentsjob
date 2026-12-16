<?php

namespace App\Filament\Resources\StudentProfiles\Tables;

use App\Enums\DocumentsStatus;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class StudentProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Student')
                    ->searchable(),
                TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('documents_status')
                    ->badge(),
                TextColumn::make('profile_completed_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('profile_completed_at', 'desc')
            ->filters([
                SelectFilter::make('documents_status')
                    ->options(DocumentsStatus::class),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
