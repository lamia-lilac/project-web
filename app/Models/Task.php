<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Project;
use App\Models\User;
use Carbon\Carbon;

class Task extends Model
{
    protected $fillable = [
        'project_id',
        'title',
        'description',
        'assigned_to',
        'priority',
        'deadline',
        'status',
    ];

    protected $casts = [
        'deadline' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Task belongs to Project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // Task belongs to User (assigned_to)
    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    // Check if task is overdue
    public function getIsOverdueAttribute()
    {
        return $this->deadline < Carbon::today()
            && $this->status !== 'completed';
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes (For Filters)
    |--------------------------------------------------------------------------
    */

    // Filter by status
    public function scopeStatus($query, $status)
    {
        if ($status) {
            return $query->where('status', $status);
        }
        return $query;
    }

    // Filter by priority
    public function scopePriority($query, $priority)
    {
        if ($priority) {
            return $query->where('priority', $priority);
        }
        return $query;
    }

    // Filter by project
    public function scopeProject($query, $projectId)
    {
        if ($projectId) {
            return $query->where('project_id', $projectId);
        }
        return $query;
    }

    // Filter by assigned user
    public function scopeAssigned($query, $userId)
    {
        if ($userId) {
            return $query->where('assigned_to', $userId);
        }
        return $query;
    }

    // Filter by deadline range
    public function scopeDeadlineBetween($query, $from, $to)
    {
        if ($from && $to) {
            return $query->whereBetween('deadline', [$from, $to]);
        }
        return $query;
    }
}
