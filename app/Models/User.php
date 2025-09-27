<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'skill',
        'experience_level',
        'github_link',
        'linkedin_link',
        'bio',
        'project_type',
        'role',
        'status',
        'otp',
        'otp_expires_at',
        'email_verified_at',
        'image',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'otp',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'password' => 'hashed',
        'email_verified_at' => 'datetime',
        'otp_expires_at' => 'datetime',
        'status' => 'boolean',
    ];

     // ✅ Relations

    // Owner ke projects
    public function projects()
    {
        return $this->hasMany(AddProject::class, 'owner_id');
    }

    // Contributor ki applications
    public function applications()
    {
        return $this->hasMany(ApplyProject::class, 'developer_id');
    }
    public function teams()
{
    return $this->hasMany(Team::class, 'developer_id');
}

}
