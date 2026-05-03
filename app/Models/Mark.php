<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Mark extends Model
{
    use HasFactory, LogsActivity;

    public const SEQ_SEQUENCE    = 'sequence';
    public const SEQ_EXAMINATION = 'examination';

    public const PASS_MARK = 10.0;
    public const MAX_SCORE = 20.0;

    protected $fillable = [
        'student_id', 'subject_id', 'term_id',
        'sequence_type', 'score',
        'entered_by_user_id', 'entered_at',
    ];

    protected $casts = [
        'score'      => 'decimal:2',
        'entered_at' => 'datetime',
    ];

    /**
     * Per CHANGE #8 — Mark mutations are the ONLY audit-logged entity in v1.
     * Logs only the score field; ignores blank pre-creation (logOnlyDirty + dontSubmitEmptyLogs).
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['score'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('marks');
    }

    public function tapActivity(\Spatie\Activitylog\Contracts\Activity $activity, string $eventName): void
    {
        // Capture the (student, subject, term, seq) context on every log entry
        $properties = $activity->properties->toArray();
        $properties['context'] = [
            'student_id'    => $this->student_id,
            'subject_id'    => $this->subject_id,
            'term_id'       => $this->term_id,
            'sequence_type' => $this->sequence_type,
        ];
        $activity->properties = $properties;
    }

    // Relationships
    public function student(): BelongsTo  { return $this->belongsTo(Student::class); }
    public function subject(): BelongsTo  { return $this->belongsTo(Subject::class); }
    public function term(): BelongsTo     { return $this->belongsTo(Term::class); }
    public function enteredBy(): BelongsTo { return $this->belongsTo(User::class, 'entered_by_user_id'); }

    // Helpers
    public function isPassing(): bool
    {
        return $this->score !== null && (float) $this->score >= self::PASS_MARK;
    }
}
