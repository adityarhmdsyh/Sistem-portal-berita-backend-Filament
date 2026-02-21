<?php

namespace App\Http\Controllers;

use App\Http\Resources\PostResource;
use App\Services\PostService;
 use Illuminate\Http\Request;


class PostController extends Controller
{
    protected PostService $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public function index(Request $request)
{
    $posts = $this->postService->getAllData($request);

    return response()->json([
        'success' => true,
        'message' => 'Daftar berita',
        'data'    => PostResource::collection($posts),
        'meta'    => [
            'current_page' => $posts->currentPage(),
            'per_page'     => $posts->perPage(),
            'total'        => $posts->total(),
            'last_page'    => $posts->lastPage(),
            'has_more'     => $posts->hasMorePages(),
            'next_page'    => $posts->hasMorePages()
                                ? $posts->currentPage() + 1
                                : null,
        ]
    ]);
}


    public function show($id)
{
    $post = $this->postService->GetDataById($id);


    return response()->json([
        'success' => true,
        'message' => 'Berhasil ambil data',
        'data' => new PostResource($post)
    ]);
}

public function store(Request $request)
{
    $data = $request->validate([
        'title'          => 'required|string|max:256',
        'user_id'        => 'required|exists:users,id',
        'category_id'    => 'required|exists:categories,id',
        'feature_image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'content'        => 'required|string',
        'status'         => 'required|in:draft,pending,publish',
    ]);

    $post = $this->postService->storeData($data);

    return response()->json([
        'success'=> true,
        'message' => 'Data tersimpan',
        'data' => new PostResource($post)
    ], 201);
}


public function update(Request $request, $id){
    
    $data = $request->validate([
        'title'       => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
    ]);

    $post = $this->postService->UpdateData($id, $data);

    return response()->json([
        'success' => true,
        'message' => 'Berhasil',
        'data'    => new PostResource($post)
    ]);
}

public function destroy($id)
{
    $this->postService->deleteById($id);

    return response()->json([
        'success' => true,
        'message' => 'Post berhasil dihapus'
    ]);
}


}
