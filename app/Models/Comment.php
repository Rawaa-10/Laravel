<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    public function user(): BelongsToOne
    {
     return this->belongsTo(User::class);
    }

    public function post(): BelongsToOne
    {
     return this->belongsTo(Post::class);
    }
}
