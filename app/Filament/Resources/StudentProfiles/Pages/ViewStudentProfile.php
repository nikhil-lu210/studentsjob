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
