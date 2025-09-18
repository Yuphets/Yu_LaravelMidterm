<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    //protected $fillable = ['profile'];

    // Reverse relationship: Tag belongs to many Posts
    public function posts()
    {
        return $this->belongsToMany(Teacher::class);
    }
}
