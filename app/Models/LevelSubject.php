<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Per Group C: explicit Eloquent pivot model so coefficient is queryable
 * as a first-class attribute (used heavily in Phase 7's GradingService).
 */
class LevelSubject extends Pivot
{
    public $incrementing = true;

    protected $table = 'level_subject';

    protected $fillable = [
        'level_id', 'subject_id', 'coefficient', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'coefficient' => 'integer',
            'is_active'   => 'boolean',
        ];
    }
}
