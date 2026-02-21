<?php

namespace App\Http\Controllers;

use App\Http\Resources\CommentResource;
use App\Services\CommentService;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    protected CommentService $commentService;

    public function __construct(CommentService $commentService)
    {
        $this->commentService = $commentService;
    }

    public function index(){

        $data = $this->commentService->getAllData();

        return response()->json([
            'success' => true,
            'message' => 'berhasil mengambil data',
            'data' => CommentResource::collection($data)
        ]);
    }

    public function show($id){

        $data = $this->commentService->showData($id);

        return response()->json([
            'success' => true,
            'message' => 'data berhasil ditampilkan',
            'data' => new CommentResource($data)
        ]);
    }

    public function store(Request $request){

        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'post_id'=> 'required|exists:posts,id',
            'parent_id' => 'nullable|exists:comments,id',
            'content' => 'required|string',
        ]);

        $newData = $this->commentService->storeDate($data);

        return response()->json([
            'success' => true,
            'message' => 'data berhasil di tambahkan',
            'data' => new CommentResource($newData)
        ]);
    }

    public function update($id, Request $request){

        $data = $request->validate([
            'parent_id' => 'nullable|exists:comments,id',
            'content' => 'required|string',
            'is_approved' => 'nullable|boolean',
        ]);

        $newData = $this->commentService->updateData($id, $data);

        return response()->json([
            'success' => true,
            'message' => 'data berhasil di ubah',
            'data' => new CommentResource($newData)
        ]);
    }

    public function destroy($id){

        $data = $this->commentService->deleteData($id);

        return response([
            'success' =>true,
            'message' => 'data berhasil dihapus'
        ]);
    }


}
