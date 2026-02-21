<?php

namespace App\Http\Controllers;

use App\Http\Resources\LikeResource;
use App\Services\LikeService;
use Illuminate\Http\Request;


class LikeController extends Controller
{

    protected LikeService $likeService;

    public function __construct(LikeService $likeService)
    {
        $this->likeService = $likeService;
    }

    public function index()
    {

        $data = $this->likeService->getAllData();

        return response()->json([
            'success' => true,
            'message' => 'data berhasil diambil',
            'data' => LikeResource::collection($data)
        ]);
    }

    public function show($id){

        $data = $this->likeService->showData($id);

        return response()->json([
            'success' => true,
            'message' => 'data berhasil diambil',
            'data' => new LikeResource($data)
        ]);
    }

    public function store(Request $request)
    {

        $typeMap = [
            'post' => \App\Models\Post::class,
            'comment' => \App\Models\Comment::class,
        ];

        $dataValid = $request->validate([
            'user_id' => 'required|exists:users,id',
            'likeable_id' => 'required|integer',
            'likeable_type' => 'required|in:post,comment',
            'likeable' => 'nullable',
        ]);

        $dataValid['likeable_type'] = $typeMap[$dataValid['likeable_type']];


        $newData = $this->likeService->storeData($dataValid);

        return response()->json([
            'success' => true,
            'message' => 'data berhasil ditambahkan',
            'data' => new LikeResource($newData)
        ]);
    }

    public function destroy($id){

        $data = $this->likeService->deleteData($id);

        return response()->json([
            'success' => true,
            'message' => 'data berhasil dihapus'
        ]);
    }

   


}
