<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    /**
     * 1:1 relationship to Teacher (only present when role='teacher').
     */
    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class);
    }

    /**
     * Returns the role-appropriate post-login route.
     * Used by Auth\LoginForm::login() and the root redirect in routes/web.php.
     */
    public function dashboardRoute(): string
    {
        if ($this->hasRole('admin'))     return '/admin/dashboard';
        if ($this->hasRole('principal')) return '/principal/dashboard';
        if ($this->hasRole('teacher'))   return '/teacher/dashboard';
        return '/login';
    }
}