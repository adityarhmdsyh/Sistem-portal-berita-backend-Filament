<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Support\Str;
 use Illuminate\Http\Request;


class PostService {

public function getAllData(Request $request)
    {
        $query = Post::query()->with('category');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        return $query
            ->latest()
            ->paginate($request->get('per_page', 10));
    }
    

    public function GetDataById($id){
        
        return Post::with('category')->findOrFail($id);

    }

    public function storeData(array $data)
{
    $data['slug'] = Str::slug($data['title']);
    $data['views_count'] = 0;

    if ($request->hasFile('feature_image')) {
    $data['feature_image'] = $request->file('feature_image')
        ->store('posts', 'public');
}


    return Post::create($data);
}



    public function UpdateData($id, array $data){

        $post = Post::findOrFail($id);

        $post -> Update($data);
        return $post ->load(['category','user']);
    }

     public function deleteById($id)
    {
        $post = Post::findOrFail($id); 
        return $post->delete(); 
    }

    
}
