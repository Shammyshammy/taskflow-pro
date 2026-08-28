<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name', 'description', 'manager_id', 'department_id',
        'start_date', 'end_date', 'budget', 'status', 'priority'
    ];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function team()
    {
        return $this->belongsToMany(User::class, 'project_team')->withPivot('role');
    }

    public function getProgressAttribute()
    {
        $total = $this->tasks->count();
        if ($total == 0) return 0;
        $completed = $this->tasks->where('status', 'completed')->count();
        return round(($completed / $total) * 100);
    }

    public function getDaysRemainingAttribute()
    {
        if (!$this->end_date) return null;
        $today = now()->startOfDay();
        $end = \Carbon\Carbon::parse($this->end_date)->startOfDay();
        return $today->diffInDays($end, false);
    }
}