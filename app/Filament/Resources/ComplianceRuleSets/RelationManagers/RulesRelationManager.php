<?php

namespace App\Filament\Resources\ComplianceRuleSets\RelationManagers;

use App\Enums\AcademicPeriodKind;
use App\Enums\ComplianceCheckKey;
use App\Enums\StudentStatus;
use App\Models\Sector;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RulesRelationManager extends RelationManager
{
    protected static string $relationship = 'rules';

    protected static ?string $title = 'Rules — unverified rows stay marked';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('check_key')
                ->options(collect(ComplianceCheckKey::cases())->mapWithKeys(
                    fn (ComplianceCheckKey $key): array => [$key->value => $key->label()]
                ))
                ->required(),
            Select::make('student_status')
                ->options(collect(StudentStatus::cases())->mapWithKeys(
                    fn (StudentStatus $status): array => [$status->value => $status->value]
                ))
                ->placeholder('All statuses'),
            Select::make('period_kind')
                ->options(collect(AcademicPeriodKind::cases())->mapWithKeys(
                    fn (AcademicPeriodKind $kind): array => [$kind->value => $kind->label()]
                ))
                ->placeholder('Any period'),
            Select::make('sector_id')
                ->options(fn () => Sector::query()->orderBy('name')->pluck('name', 'id'))
                ->searchable()
                ->placeholder('Any / catch-all sector'),
            Textarea::make('config')
                ->label('Config JSON')
                ->rows(4)
                ->helperText('Examples: {"max_hours":20} · {"allowed":true} · {"may_work":true,"blocked_employment_types":["full_time"]} · {"enabled":true}')
                ->formatStateUsing(fn ($state): string => is_array($state) ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : (string) ($state ?? '{}'))
                ->dehydrateStateUsing(function (?string $state): array {
                    $decoded = json_decode((string) $state, true);

                    return is_array($decoded) ? $decoded : [];
                })
                ->required(),
            Toggle::make('is_verified')->label('Verified against current directives')->default(false),
            TextInput::make('unverified_label')->maxLength(160)->label('Unverified admin label'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('check_key')->formatStateUsing(fn ($state) => $state?->label() ?? (string) $state),
                TextColumn::make('student_status')->placeholder('All'),
                TextColumn::make('period_kind')->placeholder('Any'),
                TextColumn::make('sector.name')->placeholder('Any')->label('Sector'),
                IconColumn::make('is_verified')->boolean()->label('Verified'),
                TextColumn::make('unverified_label')
                    ->label('Unverified marker')
                    ->badge()
                    ->color(fn ($record) => $record->is_verified ? 'gray' : 'warning')
                    ->placeholder('—'),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
