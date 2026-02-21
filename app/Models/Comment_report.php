<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Comment_report extends Model
{
     use HasFactory;

    protected $fillable = [
        'user_id',
        'comment_id',
        'category',
        'reason',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
    
    public function comment(){
        return $this->belongsTo(comment::class);
    }


}


    


