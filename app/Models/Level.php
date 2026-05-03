<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Level extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id', 'name', 'display_order',
    ];

    protected function casts(): array
    {
        return [
            'display_order' => 'integer',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function classSections(): HasMany
    {
        return $this->hasMany(ClassSection::class);
    }

    /**
     * Subjects taught at this level, with per-level coefficient via the explicit
     * LevelSubject pivot. Per CHANGE #9.
     */
    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'level_subject')
            ->using(LevelSubject::class)
            ->withPivot(['coefficient', 'is_active'])
            ->withTimestamps();
    }

    public function activeSubjects(): BelongsToMany
    {
        return $this->subjects()->wherePivot('is_active', true);
    }
}
