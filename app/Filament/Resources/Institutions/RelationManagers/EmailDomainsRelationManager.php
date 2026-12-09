<?php

namespace App\Filament\Resources\Institutions\RelationManagers;

use App\Support\Auth\UniversityEmailGate;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\ValidationException;

class EmailDomainsRelationManager extends RelationManager
{
    protected static string $relationship = 'emailDomains';

    protected static ?string $title = 'Email domains';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('domain')
                    ->label('Domain host')
                    ->helperText('Exact host only, e.g. harbour-uni.test — no @ and no subdomains unless listed separately.')
                    ->required()
                    ->maxLength(255),
                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true)
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('domain')
            ->columns([
                TextColumn::make('domain')
                    ->searchable()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateFormDataUsing(fn (array $data): array => $this->normalizeDomainData($data)),
            ])
            ->recordActions([
                EditAction::make()
                    ->mutateFormDataUsing(fn (array $data): array => $this->normalizeDomainData($data)),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function normalizeDomainData(array $data): array
    {
        $normalized = app(UniversityEmailGate::class)->normalizeDomain((string) ($data['domain'] ?? ''));

        if ($normalized === null) {
            throw ValidationException::withMessages([
                'domain' => __('Enter a valid email domain host (letters, numbers, dots, hyphens).'),
            ]);
        }

        $data['domain'] = $normalized;

        return $data;
    }
}
