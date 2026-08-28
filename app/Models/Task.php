<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'project_id', 'title', 'description', 'assigned_to', 'created_by',
        'status', 'priority', 'due_date', 'estimated_hours', 'actual_hours'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function timeLogs()
    {
        return $this->hasMany(TimeLog::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }

    public function getIsOverdueAttribute()
    {
        if (!$this->due_date) return false;
        if ($this->status == 'completed') return false;
        return now()->startOfDay()->gt(\Carbon\Carbon::parse($this->due_date)->startOfDay());
    }
}