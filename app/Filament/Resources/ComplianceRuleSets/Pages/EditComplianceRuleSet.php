<?php

namespace App\Filament\Resources\ComplianceRuleSets\Pages;

use App\Filament\Resources\ComplianceRuleSets\ComplianceRuleSetResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditComplianceRuleSet extends EditRecord
{
    protected static string $resource = ComplianceRuleSetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
