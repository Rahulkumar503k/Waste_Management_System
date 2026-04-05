<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $guarded = [];

    protected $casts = [
        'anonymous' => 'boolean',
        'assigned_at' => 'datetime',
        'started_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedWorker()
    {
        return $this->belongsTo(User::class, 'assigned_worker_id');
    }

    public function getWorkerAttribute()
    {
        return $this->assignedWorker ? $this->assignedWorker->email : null;
    }

    public function feedback()
    {
        return $this->hasOne(Feedback::class);
    }
}
