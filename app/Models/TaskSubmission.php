<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskSubmission extends Model
{
    protected $fillable = [
        'task_id',
        'project_id',
        'owner_id',
        'contributor_id',
        'task_details',
        'zip_file',
        'status'
    ];
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
    public function contributor()
    {
        return $this->belongsTo(User::class, 'contributor_id');
    }
    public function project()
    {
        return $this->belongsTo(AddProject::class, 'project_id');
    }

    public function task()
    {
        return $this->belongsTo(Task::class,'task_id');
    }

}
