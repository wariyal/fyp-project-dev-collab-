<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AddProject extends Model
{
    protected $table = 'add_projects';

    protected $fillable = [
        'owner_id',
        'project_name',
        'project_type',
        'project_language',
        'project_description',
        'project_status',
        'project_team',
        'project_duration',
    ];

    // Relation: project belongs to owner (user)
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    // Relation: project has many tasks (optional)
    public function tasks()
    {
        return $this->hasMany(Task::class, 'project_id');
    }

    // Relation: project has many apply projects (contributors applied)
    public function applyprojects()
    {
        return $this->hasMany(ApplyProject::class, 'add_project_id');
    }

    // Relation: project has many team members
    public function teamMembers()
    {
        return $this->hasMany(Team::class, 'project_id');
    }
}
