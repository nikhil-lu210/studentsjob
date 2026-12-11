<?php

namespace App\Filament\Resources\Institutions\Pages;

use App\Actions\Institution\UpdateInstitutionDomain;
use App\Filament\Resources\Institutions\InstitutionResource;
use App\Models\Institution;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditInstitution extends EditRecord
{
    protected static string $resource = InstitutionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        /** @var Institution $record */
        $domain = (string) ($data['domain'] ?? '');
        unset($data['domain']);

        $record->update($data);

        app(UpdateInstitutionDomain::class)($record, $domain);

        return $record->refresh();
    }
}
