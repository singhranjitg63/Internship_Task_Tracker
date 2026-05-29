<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Intern extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'joining_date',
        'status',
        'image',
    ];
    protected $dates = [
        'deleted_at',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
