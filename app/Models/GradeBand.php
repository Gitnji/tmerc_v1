<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GradeBand extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id', 'min_score', 'max_score',
        'letter', 'mention', 'is_pass', 'display_order',
    ];

    protected function casts(): array
    {
        return [
            'min_score'     => 'decimal:2',
            'max_score'     => 'decimal:2',
            'is_pass'       => 'boolean',
            'display_order' => 'integer',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Per Group C — resolve the band for a given score.
     * Used by the Phase 7 GradingService.
     */
    public static function resolveFor(School $school, float $score): ?self
    {
        return static::where('school_id', $school->id)
            ->where('min_score', '<=', $score)
            ->where('max_score', '>=', $score)
            ->orderBy('display_order')
            ->first();
    }
}
