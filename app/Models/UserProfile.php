<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $fillable = [

        'user_id',
        'phone',
        'joining_date',
        'image',

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
