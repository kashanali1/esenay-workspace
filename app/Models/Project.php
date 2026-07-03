<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
    'name',
    'client_name',
    'platform',
    'priority',
    'status',
    'deadline',
    'description',
    'created_by',
    'assigned_to',
    'progress',
];
}