<?php

namespace App\Filament\Resources\AcademicTerms;

use App\Enums\AcademicPeriodKind;
use App\Enums\Role;
use App\Filament\Resources\AcademicTerms\Pages\ManageAcademicTerms;
use App\Models\AcademicTerm;
use App\Models\Institution;
use BackedEnum;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class AcademicTermResource extends Resource
{
    protected static ?string $model = AcademicTerm::class;

    protected static ?string $navigationLabel = 'Academic calendar';

    protected static ?string $modelLabel = 'Academic term';

    protected static ?string $pluralModelLabel = 'Academic terms';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    public static function canAccess(): bool
    {
        return Auth::user()?->hasAnyRole([
            Role::Institute->value,
            Role::Superadmin->value,
        ]) ?? false;
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = Auth::user();

        if ($user?->hasRole(Role::Superadmin->value)) {
            return $query;
        }

        if ($user?->hasRole(Role::Institute->value)) {
            if ($user->institution_id === null) {
                return $query->whereRaw('1 = 0');
            }

            return $query->where('institution_id', $user->institution_id);
        }

        return $query->whereRaw('1 = 0');
    }

    public static function form(Schema $schema): Schema
    {
        $user = Auth::user();
        $lockedInstitution = $user?->hasRole(Role::Institute->value) ? $user->institution_id : null;

        return $schema->components([
            Select::make('institution_id')
                ->label('Institution')
                ->options(fn () => Institution::query()->orderBy('name')->pluck('name', 'id'))
                ->required()
                ->searchable()
                ->default($lockedInstitution)
                ->disabled($lockedInstitution !== null)
                ->dehydrated(),
            TextInput::make('name')->required()->maxLength(160),
            DatePicker::make('starts_on')->required(),
            DatePicker::make('ends_on')->required(),
            Toggle::make('is_active')->default(true)->required(),
            Repeater::make('periods')
                ->relationship()
                ->schema([
                    TextInput::make('label')->required()->maxLength(120),
                    Select::make('kind')
                        ->options(collect(AcademicPeriodKind::cases())->mapWithKeys(
                            fn (AcademicPeriodKind $kind): array => [$kind->value => $kind->label()]
                        ))
                        ->required(),
                    DatePicker::make('starts_on')->required(),
                    DatePicker::make('ends_on')->required(),
                ])
                ->columns(2)
                ->defaultItems(0)
                ->collapsible(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('institution.name')->searchable()->sortable(),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('starts_on')->date()->sortable(),
                TextColumn::make('ends_on')->date()->sortable(),
                IconColumn::make('is_active')->boolean(),
                TextColumn::make('periods_count')->counts('periods')->label('Periods'),
            ])
            ->defaultSort('starts_on', 'desc')
            ->headerActions([
                CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $user = Auth::user();
                        if ($user?->hasRole(Role::Institute->value) && $user->institution_id !== null) {
                            $data['institution_id'] = $user->institution_id;
                        }

                        return $data;
                    }),
            ])
            ->recordActions([
                EditAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $user = Auth::user();
                        if ($user?->hasRole(Role::Institute->value) && $user->institution_id !== null) {
                            $data['institution_id'] = $user->institution_id;
                        }

                        return $data;
                    }),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAcademicTerms::route('/'),
        ];
    }
}
