<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Remark extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'term_id', 'subject_id',
        'body', 'author_user_id', 'author_role',
    ];

    public function student(): BelongsTo  { return $this->belongsTo(Student::class); }
    public function term(): BelongsTo     { return $this->belongsTo(Term::class); }
    public function subject(): BelongsTo  { return $this->belongsTo(Subject::class); }
    public function author(): BelongsTo   { return $this->belongsTo(User::class, 'author_user_id'); }

    public function scopePrincipal($query)
    {
        return $query->whereNull('subject_id');
    }
}
