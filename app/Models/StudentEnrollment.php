<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentEnrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'class_section_id', 'academic_year_id',
        'enrolled_on', 'ended_on', 'reason', 'is_current',
    ];

    protected function casts(): array
    {
        return [
            'enrolled_on' => 'date',
            'ended_on'    => 'date',
            'is_current'  => 'boolean',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function classSection(): BelongsTo
    {
        return $this->belongsTo(ClassSection::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public const REASONS = [
        'initial'   => 'Initial enrollment',
        'promotion' => 'Promotion',
        'repeat'    => 'Repeat year',
        'transfer'  => 'Transfer',
    ];
}
