<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    public function comments():HasMany
    {
       return $this->hasMany(Comment::class);
    }

    public function categories():BelongsToMany
    {
       return $this->belongsToMany(Category::class,'category_post');
    }

    //the function's name without s
    public function user()
    {
      return $this->belongsTo(User::class);
    }
}
