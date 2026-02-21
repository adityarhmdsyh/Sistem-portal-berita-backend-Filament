<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookmarkResource;
use Illuminate\Http\Request;
use App\Services\BookmarkService;

class BookmarkController extends Controller
{
     protected BookmarkService $bookmarkService;

     public function __construct(BookmarkService $bookmarkService){

        $this -> bookmarkService = $bookmarkService;
     }

     public function index(){

        $data = $this->bookmarkService->getData();


        return response()->json([
            'succes' => true,
            'message' => 'data berhasil diambil',
            'data' => BookmarkResource::collection($data)
        ]);
     }

     public function show($id){

        $data = $this->bookmarkService->showData($id);

        return response()->json([
            'succes' =>true,
            'message' => 'data berhasil diambil',
            'data' => new BookmarkResource($data)
        ]);
     }

     public function store(Request $request){

        $data = $request->validate([
            'user_id' => 'required',
            'post_id' => 'required',
        ]);

        $newData = $this->bookmarkService->createData($data);

        return response()->json([
            'succes' => true,
            'message' => 'berhasil menambahkan data',
            'data' => new BookmarkResource($newData)
        ]);

     }

     public function update(Request $request, $id){

        $data = $request->validate([
            'user_id' => 'nullable',
            'post_id' => 'nullable'
        ]);

        $updateData = $this->bookmarkService->updateData($id, $data);

        return response()->json([
            'success' => true,
            'message' => 'berhasil mengubah data',
            'data'  => new BookmarkResource($updateData)
        ]);
     }

     public function destroy($id){

        $data = $this->bookmarkService->deleteData($id);

        return response()->json([
            'sucess' => true,
            'message' => 'data berhasil dihapus'
        ]);
     }
    
}
