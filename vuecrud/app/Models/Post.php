<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['title', 'body'];

    public function getTitleAttribute($value)
    {
        return ucfirst($value);
    }

    public function getBodyAttribute($value)
    {
        return nl2br($value);
    }

    //if we implement user has a posts relationship
//     protected $fillable = ['title', 'body', 'user_id'];

// public function user()
// {
//     return $this->belongsTo(User::class);
// }
}
