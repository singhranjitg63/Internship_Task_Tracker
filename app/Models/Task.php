<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TaskReview;

class Task extends Model
{
    protected $fillable = [

        'user_id',
        'title',
        'description',
        'priority',
        'deadline',
        'status',
        'attachment',
    ];

    public function intern()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function submissions()
    {
        return $this->hasMany(TaskSubmission::class);
    }

    public function latestSubmission()
    {
        return $this->hasOne(TaskSubmission::class)->latestOfMany();
    }
    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }
    public function reviews()
    {
        return $this->hasMany(TaskReview::class);
    }

    public function latestReview()
    {
        return $this->hasOne(TaskReview::class)->latestOfMany();
    }
}
