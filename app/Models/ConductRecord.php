<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConductRecord extends Model
{
    use HasFactory;

    public const RATING_EXCELLENT = 'excellent';
    public const RATING_GOOD      = 'good';
    public const RATING_AVERAGE   = 'average';
    public const RATING_POOR      = 'poor';

    public const RATINGS = [
        self::RATING_EXCELLENT => 'Excellent',
        self::RATING_GOOD      => 'Good',
        self::RATING_AVERAGE   => 'Average',
        self::RATING_POOR      => 'Poor',
    ];

    protected $fillable = [
        'student_id', 'term_id',
        'conduct_rating', 'absences_hours', 'lateness_count',
        'discipline_notes', 'recorded_by_user_id',
    ];

    protected $casts = [
        'absences_hours' => 'integer',
        'lateness_count' => 'integer',
    ];

    public function student(): BelongsTo  { return $this->belongsTo(Student::class); }
    public function term(): BelongsTo     { return $this->belongsTo(Term::class); }
    public function recordedBy(): BelongsTo { return $this->belongsTo(User::class, 'recorded_by_user_id'); }

    public function ratingLabel(): string
    {
        return self::RATINGS[$this->conduct_rating] ?? '—';
    }
}
