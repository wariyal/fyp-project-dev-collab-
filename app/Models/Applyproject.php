<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApplyProject extends Model
{
    use HasFactory;

    protected $table = 'apply_projects';

    protected $fillable = [
        'add_project_id',
        'developer_id',
        'project_name',
        'project_porposal',
        'project_language',
        'project_skill',
        'project_duration',
        'profile_link',
        'project_apply_date',
        'project_apply_time',
        'status',
    ];

    // Relation: belongs to project
    public function project()
    {
        return $this->belongsTo(AddProject::class, 'add_project_id');
    }

    // Relation: belongs to developer (user)
    public function developer()
    {
        return $this->belongsTo(User::class, 'developer_id');
    }
}
