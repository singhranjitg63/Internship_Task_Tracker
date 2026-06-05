<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}