<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Term extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year_id', 'term_number', 'name',
        'start_date', 'end_date', 'is_locked', 'locked_at', 'locked_by',
    ];

    protected function casts(): array
    {
        return [
            'term_number' => 'integer',
            'start_date'  => 'date',
            'end_date'    => 'date',
            'is_locked'   => 'boolean',
            'locked_at'   => 'datetime',
        ];
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function lockedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'locked_by');
    }

    /**
     * Per Group F Rule T1 — lock/unlock are admin-only and audited.
     * The audit log entry is added in Phase 6 when the activity log lands;
     * for now we just track who+when.
     */
    public function lock(User $admin): void
    {
        $this->update([
            'is_locked' => true,
            'locked_at' => now(),
            'locked_by' => $admin->id,
        ]);
    }

    public function unlock(): void
    {
        $this->update([
            'is_locked' => false,
            'locked_at' => null,
            'locked_by' => null,
        ]);
    }

    /**
     * Sequence labels per CHANGE #15 — continuous numbering across the year.
     * Term 1 → "1st" + "2nd Examination", Term 2 → "3rd" + "4th Examination", etc.
     */
    public function sequenceLabel(): string
    {
        $n = $this->term_number * 2 - 1;
        return $this->ordinal($n) . ' Sequence';
    }

    public function examinationLabel(): string
    {
        $n = $this->term_number * 2;
        return $this->ordinal($n) . ' Sequence Examination';
    }

    private function ordinal(int $n): string
    {
        $suffix = ['th','st','nd','rd','th','th','th','th','th','th'];
        if (($n % 100) >= 11 && ($n % 100) <= 13) {
            return $n . 'th';
        }
        return $n . $suffix[$n % 10];
    }
}
