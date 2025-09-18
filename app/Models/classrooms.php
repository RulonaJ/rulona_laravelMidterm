<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class classrooms extends Model
{
    protected $fillable = ['id','room_number','teacher_id','capacity']; // Mass assignment

    // Many-to-Many: A Post has many Tags
    public function teacher()
    {
        return $this->belongsToMany(classrooms::class);
    }

    // One-to-Many (example, if you add comments later)
    public function calss()
    {
        return $this->hasMany(subjects::class);
}
}