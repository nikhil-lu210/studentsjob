<?php

namespace App\Filament\Resources\StudentProfiles\Pages;

use App\Enums\DocumentsStatus;
use App\Filament\Resources\StudentProfiles\StudentProfileResource;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\Student\StudentDocumentReviewer;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Gate;

class ViewStudentProfile extends ViewRecord
{
    protected static string $resource = StudentProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadPassport')
                ->label('Download passport')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->visible(fn (StudentProfile $record): bool => filled($record->passport_document_path))
                ->url(fn (StudentProfile $record): string => route('staff.documents.download', [
                    'studentProfile' => $record,
                    'kind' => 'passport',
                ]))
                ->openUrlInNewTab(),
            Action::make('downloadResidence')
                ->label('Download residence')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->visible(fn (StudentProfile $record): bool => filled($record->residence_document_path))
                ->url(fn (StudentProfile $record): string => route('staff.documents.download', [
                    'studentProfile' => $record,
                    'kind' => 'residence',
                ]))
                ->openUrlInNewTab(),
            Action::make('approve')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn (StudentProfile $record): bool => Gate::allows('reviewDocuments', $record)
                    && $record->documents_status !== DocumentsStatus::Approved)
                ->action(function (StudentProfile $record): void {
                    app(StudentDocumentReviewer::class)->approve($this->getReviewer(), $record);
                }),
            Action::make('reject')
                ->color('danger')
                ->visible(fn (StudentProfile $record): bool => Gate::allows('reviewDocuments', $record)
                    && $record->documents_status !== DocumentsStatus::Rejected)
                ->schema([
                    Textarea::make('reason')
                        ->label('Rejection reason')
                        ->required()
                        ->maxLength(2000)
                        ->rows(4),
                ])
                ->action(function (StudentProfile $record, array $data): void {
                    app(StudentDocumentReviewer::class)->reject(
                        $this->getReviewer(),
                        $record,
                        (string) $data['reason'],
                    );
                }),
            Action::make('toggleFirstSemester')
                ->label(fn (StudentProfile $record): string => $record->is_first_semester
                    ? 'Clear first-semester flag'
                    : 'Mark first semester')
                ->color('gray')
                ->requiresConfirmation()
                ->visible(fn (StudentProfile $record): bool => Gate::allows('reviewDocuments', $record))
                ->action(function (StudentProfile $record): void {
                    $record->forceFill([
                        'is_first_semester' => ! $record->is_first_semester,
                    ])->save();

                    activity()
                        ->performedOn($record)
                        ->causedBy($this->getReviewer())
                        ->withProperties([
                            'is_first_semester' => $record->is_first_semester,
                        ])
                        ->log('student.first_semester_updated');
                }),
        ];
    }

    protected function getReviewer(): User
    {
        $user = auth()->user();

        if ($user === null) {
            abort(403);
        }

        return $user;
    }
}
