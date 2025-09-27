<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;

class Task extends Model
{
    use HasFactory;

    protected $table = 'add_tasks';

    protected $fillable = [
        'project_id',
        'team_id',
        'owner_id',
        'title',
        'description',
        'assigned_at',
        'deadline',
        'status',
        'submitted_file',
    ];

    protected $dates = [
        'assigned_at',
        'deadline',
    ];

    // Project relation
    public function project()
    {
        return $this->belongsTo(AddProject::class, 'project_id');
    }

    // Team relation
    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    // Owner relation
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    // Submissions relation (fix for your error)
    public function submissions()
    {
        return $this->hasMany(TaskSubmission::class, 'task_id');
    }

    // Accessor: check if task is overdue
    public function getIsOverdueAttribute()
    {
        return $this->status === 'pending' && $this->deadline && $this->deadline->isPast();
    }
}
