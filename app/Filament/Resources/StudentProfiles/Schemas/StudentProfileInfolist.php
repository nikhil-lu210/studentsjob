<?php

namespace App\Filament\Resources\StudentProfiles\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StudentProfileInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Student')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('user.name')->label('Name'),
                        TextEntry::make('user.email')->label('Email'),
                        TextEntry::make('student_status')->badge(),
                        TextEntry::make('student_id'),
                    ]),
                Section::make('Document review')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('documents_status')->badge(),
                        TextEntry::make('documents_reviewed_at')->dateTime(),
                        TextEntry::make('documentsReviewedBy.name')->label('Reviewed by'),
                        TextEntry::make('documents_rejection_reason')
                            ->label('Rejection reason')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
