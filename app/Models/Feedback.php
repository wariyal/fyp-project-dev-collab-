<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table ="feedbacks";
       protected $fillable = [
        'owner_id',
        'contributor_id',
        'project_id',
        'task_id',
        'feedback',
        'rating',
    ];

    // ✅ Relations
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
        return $this->belongsTo(Task::class, 'task_id');
    }
}
