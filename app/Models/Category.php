<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function post()
    {
       // return $this->hasMany(Post::class);   ====error====
       return $this->belongsToMany(Post::class,'category_post');
    }
}
