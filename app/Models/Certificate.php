<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
     protected $fillable = [
        'project_id',
        'developer_id',
        'owner_id',
        'full_name',
        'email',
        'skills',
        'remarks',
        'status',
    ];

    public function project()
    {
        return $this->belongsTo(AddProject::class, 'project_id');
    }

    public function developer()
    {
        return $this->belongsTo(User::class, 'developer_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
