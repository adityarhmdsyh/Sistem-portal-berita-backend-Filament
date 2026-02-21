<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Spatie\Tags\HasTags;

class Post extends Model
{
    use HasFactory,HasTags;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'category_id',
        'user_id',
        'feature_image',
        'status',
        'views_count',
        'publish_at',
    ];

    public function category(){
        return $this->belongsTo(Categories::class, 'category_id');
    }

     public function user(){
        return $this->belongsTo(User::class);
    }
    

    public function bookmarkedBy()
    {
        return $this->belongsToMany(User::class, 'bookmarks', 'post_id', 'user_id');
    }

    public function comments()
  {
      return $this->hasMany(Comment::class,);
  }

  public function likes(){
    return $this->morphMany(Like::class, 'likeable');
  }


}
