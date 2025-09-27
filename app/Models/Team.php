<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $table = 'add_teams';

    protected $fillable = [
        'project_id',
        'developer_id',
        'owner_id',
        'role',
        'joining_date',
        'status',
    ];

    // Relation: team belongs to a project
    public function project()
    {
        return $this->belongsTo(AddProject::class, 'project_id');
    }

    // Relation: team belongs to a developer
    public function developer()
    {
        return $this->belongsTo(User::class, 'developer_id');
    }

    public function tasks()
{
    return $this->hasMany(Task::class, 'team_id');
}

}
