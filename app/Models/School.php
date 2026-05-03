<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'short_name', 'motto', 'address', 'phone', 'email',
        'region', 'logo_path', 'principal_name', 'pass_mark', 'max_mark',
    ];

    protected function casts(): array
    {
        return [
            'pass_mark' => 'integer',
            'max_mark'  => 'integer',
        ];
    }

    /**
     * The 10 Cameroon regions per CHANGE #14 — single source of truth for dropdowns.
     */
    public const REGIONS = [
        'adamawa'    => 'Adamawa',
        'centre'     => 'Centre',
        'east'       => 'East',
        'far-north'  => 'Far North',
        'littoral'   => 'Littoral',
        'north'      => 'North',
        'north-west' => 'North-West',
        'south'      => 'South',
        'south-west' => 'South-West',
        'west'       => 'West',
    ];

    public function academicYears(): HasMany
    {
        return $this->hasMany(AcademicYear::class);
    }

    public function levels(): HasMany
    {
        return $this->hasMany(Level::class);
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }

    public function gradeBands(): HasMany
    {
        return $this->hasMany(GradeBand::class)->orderBy('display_order');
    }

    public function currentAcademicYear(): ?AcademicYear
    {
        return $this->academicYears()->where('is_current', true)->first();
    }
}
