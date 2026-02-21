<?php

namespace App\Http\Resources;



use App\Http\Resources\UserResource;
use App\Http\Resources\PostResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{

    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'user' => new UserResource($this->whenLoaded('user')),
            'post' => new PostResource($this->whenLoaded('post')),
            'parent_id' => new CommentResource($this->whenLoaded('parent')),
            'content' => $this->content,
            'is_approved' => (bool) $this->is_approved
        ];
    }
}
