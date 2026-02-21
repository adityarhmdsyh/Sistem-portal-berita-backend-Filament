<?php

namespace App\Http\Resources;
use App\Http\Resources\CommentResource;
use App\Http\Resources\PostResource;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;




class LikeResource extends JsonResource {

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'user' => new UserResource($this->whenLoaded('user')),

            'likeable_type' => class_basename($this->likeable_type),

            'likeable' => $this->whenLoaded('likeable', function () {
                if ($this->likeable instanceof \App\Models\Post) {
                    return new PostResource($this->likeable);
                }

                if ($this->likeable instanceof \App\Models\Comment) {
                    return new CommentResource($this->likeable);
                }

                return null;
            }),
        ];
    }
}

