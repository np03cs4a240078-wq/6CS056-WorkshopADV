<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'user_id',
        'code',
        'title',
        'credits',
        'description',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}