<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'class_section_id', 'matricule', 'first_name', 'last_name',
        'gender', 'date_of_birth', 'place_of_birth',
        'parent_name', 'parent_phone', 'parent_email',
        'photo_path', 'enrolled_on', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'enrolled_on'   => 'date',
            'is_active'     => 'boolean',
        ];
    }

    public function classSection(): BelongsTo
    {
        return $this->belongsTo(ClassSection::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    public function currentEnrollment(): HasOne
    {
        return $this->hasOne(StudentEnrollment::class)->where('is_current', true);
    }

    public function fullName(): string
    {
        return strtoupper($this->last_name) . ' ' . $this->first_name;
    }

    public function genderLabel(): string
    {
        return match ($this->gender) {
            'male'   => 'Male',
            'female' => 'Female',
            default  => '—',
        };
    }
}
