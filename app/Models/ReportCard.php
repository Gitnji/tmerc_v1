<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ReportCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'term_id',
        'pdf_path', 'mark_signature',
        'generated_at', 'generated_by_user_id',
    ];

    protected $casts = [
        'generated_at' => 'datetime',
    ];

    public function student(): BelongsTo  { return $this->belongsTo(Student::class); }
    public function term(): BelongsTo     { return $this->belongsTo(Term::class); }
    public function generatedBy(): BelongsTo { return $this->belongsTo(User::class, 'generated_by_user_id'); }

    public function fileExists(): bool
    {
        return Storage::disk('local')->exists($this->pdf_path);
    }

    public function fileSizeKb(): ?int
    {
        if (! $this->fileExists()) return null;
        return (int) round(Storage::disk('local')->size($this->pdf_path) / 1024);
    }
}
