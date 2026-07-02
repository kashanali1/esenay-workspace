<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [

        'client_name',

        'project_name',

        'platform',

        'status',

        'priority',

        'assigned_to',

        'created_by',

        'start_date',

        'completed_date',

        'progress',

        'notes',

    ];

    protected $casts = [

        'start_date' => 'date',

        'completed_date' => 'date',

    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}