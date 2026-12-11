<?php

namespace App\Models;

use Database\Factories\AcademicSessionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicSession extends Model
{
    /** @use HasFactory<AcademicSessionFactory> */
    use HasFactory;

    protected $fillable = [
        'institution_id',
        'name',
        'start_month',
        'end_month',
        'break_start_month',
        'break_end_month',
        'is_teaching',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'start_month' => 'integer',
            'end_month' => 'integer',
            'break_start_month' => 'integer',
            'break_end_month' => 'integer',
            'is_teaching' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function classRoutines(): HasMany
    {
        return $this->hasMany(InstitutionClassRoutine::class);
    }

    public function monthLabel(int $month): string
    {
        return self::monthOptions()[$month] ?? (string) $month;
    }

    public function rangeLabel(): string
    {
        return $this->monthLabel($this->start_month).' – '.$this->monthLabel($this->end_month);
    }

    public function breakRangeLabel(): ?string
    {
        if (! $this->break_start_month || ! $this->break_end_month) {
            return null;
        }

        return $this->monthLabel($this->break_start_month).' – '.$this->monthLabel($this->break_end_month);
    }

    /**
     * @return array<int, string>
     */
    public static function monthOptions(): array
    {
        return [
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ];
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function monthSelectOptions(): array
    {
        $options = [];
        foreach (self::monthOptions() as $value => $label) {
            $options[] = ['value' => (string) $value, 'label' => $label];
        }

        return $options;
    }
}
