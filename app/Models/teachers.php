<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class teachers extends Model
{
       protected $fillable = ['id','name', 'email', 'subject_id'];

    // Reverse relation: comment belongs to a post
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
