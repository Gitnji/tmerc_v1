<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClassSection extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'level_id', 'name', 'form_master_id', 'exam_center',
    ];

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function formMaster(): BelongsTo
    {
        return $this->belongsTo(User::class, 'form_master_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    /**
     * Display name for UI: "Form 3 — Commercial A" rather than just "A".
     */
    public function fullName(): string
    {
        return ($this->level?->name ?? '?') . ' — ' . $this->name;
    }
}
