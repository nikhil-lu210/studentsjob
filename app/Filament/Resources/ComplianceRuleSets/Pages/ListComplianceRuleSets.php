<?php

namespace App\Filament\Resources\ComplianceRuleSets\Pages;

use App\Filament\Resources\ComplianceRuleSets\ComplianceRuleSetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListComplianceRuleSets extends ListRecords
{
    protected static string $resource = ComplianceRuleSetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
