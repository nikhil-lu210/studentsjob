<?php

namespace App\Filament\Resources\ComplianceRuleSets;

use App\Enums\Role;
use App\Filament\Resources\ComplianceRuleSets\Pages\EditComplianceRuleSet;
use App\Filament\Resources\ComplianceRuleSets\Pages\ListComplianceRuleSets;
use App\Filament\Resources\ComplianceRuleSets\RelationManagers\RulesRelationManager;
use App\Models\ComplianceRuleSet;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ComplianceRuleSetResource extends Resource
{
    protected static ?string $model = ComplianceRuleSet::class;

    protected static ?string $navigationLabel = 'Compliance rules';

    protected static ?string $modelLabel = 'Compliance rule set';

    protected static ?string $pluralModelLabel = 'Compliance rule sets';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    public static function canAccess(): bool
    {
        return Auth::user()?->hasRole(Role::Superadmin->value) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('version')->required()->maxLength(80)->unique(ignoreRecord: true),
            TextInput::make('label')->required()->maxLength(160),
            DatePicker::make('effective_from')->required(),
            DatePicker::make('effective_to'),
            Toggle::make('is_active')->default(true)->required(),
            Textarea::make('notes')->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('version')->searchable()->sortable(),
                TextColumn::make('label')->searchable(),
                TextColumn::make('effective_from')->date()->sortable(),
                TextColumn::make('effective_to')->date()->placeholder('Open'),
                IconColumn::make('is_active')->boolean()->label('Active'),
                TextColumn::make('rules_count')->counts('rules')->label('Rules'),
                TextColumn::make('unverified_count')
                    ->label('Unverified')
                    ->state(fn (ComplianceRuleSet $record): int => $record->rules()->where('is_verified', false)->count())
                    ->badge()
                    ->color(fn (int $state): string => $state > 0 ? 'warning' : 'success'),
            ])
            ->defaultSort('effective_from', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            RulesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListComplianceRuleSets::route('/'),
            'edit' => EditComplianceRuleSet::route('/{record}/edit'),
        ];
    }
}
