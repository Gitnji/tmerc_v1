<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'school_id', 'user_id', 'employee_id',
        'date_hired', 'qualification', 'specialty',
        'phone', 'is_active',
    ];

    protected $casts = [
        'date_hired' => 'date',
        'is_active'  => 'boolean',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(TeacherAssignment::class);
    }

    /**
     * Per CHANGE EC-1 — deactivating teacher should also lock out login.
     * Convenience accessor.
     */
    public function name(): string
    {
        return $this->user?->name ?? '(no user)';
    }

    public function email(): string
    {
        return $this->user?->email ?? '';
    }

    /** Class sections this teacher is form master of (joined through users). */
    public function formMasterOf()
    {
        return ClassSection::where('form_master_id', $this->user_id);
    }
}
