<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Comment extends Model
{

    use HasFactory;
    protected $fillable = [
        'user_id',
        'post_id',
        'parent_id',
        'content',
        'is_approved',
    ];

    public function user()
    {
        return $this->belongsTo(User::class,);
    }

    public function post()
    {
        return $this->belongsTo(Post::class,);
    }

    public function parent()
    {
        return $this->belongsTo(Comment::class,);
    }

    public function replies()
    {
        return $this->hasMany(Comment::class);
    }

     public function report(){
        return $this->hasMany(Comment_report::class);
    }

     public function likes(){
    return $this->morphMany(Like::class, 'likeable');
  }
}
