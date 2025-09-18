<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class subjects extends Model
{
     protected $fillable = ['id','subjexts','subject_name','description']; // Mass assignment

    // Many-to-Many: A Post has many Tags
    public function teacher()
    {
        return $this->belongsToMany(teachers::class);
    }

    // One-to-Many (example, if you add comments later)
    public function comments()
    {
        return $this->hasMany(classrooms::class);
}
}