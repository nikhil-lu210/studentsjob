<?php

namespace App\Filament\Resources\StudentProfiles\Schemas;

use App\Models\StudentProfile;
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
                        TextEntry::make('institution.name')->label('Institution')->placeholder('—'),
                        TextEntry::make('is_first_semester')
                            ->label('First semester (Career Office)')
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Yes' : 'No')
                            ->badge(),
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
                Section::make('Identity documents')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('passport_document_path')
                            ->label('Passport document')
                            ->formatStateUsing(fn (?string $state): string => filled($state) ? 'Download' : '—')
                            ->url(fn (StudentProfile $record): ?string => filled($record->passport_document_path)
                                ? route('staff.documents.download', ['studentProfile' => $record, 'kind' => 'passport'])
                                : null)
                            ->openUrlInNewTab(),
                        TextEntry::make('residence_document_path')
                            ->label('Residence document')
                            ->formatStateUsing(fn (?string $state): string => filled($state) ? 'Download' : '—')
                            ->url(fn (StudentProfile $record): ?string => filled($record->residence_document_path)
                                ? route('staff.documents.download', ['studentProfile' => $record, 'kind' => 'residence'])
                                : null)
                            ->openUrlInNewTab(),
                    ]),
            ]);
    }
}
