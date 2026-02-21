<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Http\Resources\PostResource;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected CategoryService $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index()
    {
        $data = $this->categoryService->getAll();

        return response()->json([
            'success'=> true,
            'message' => 'Berhasil ambil data',
            'data' => CategoryResource::collection($data),
        ]);
    }

    public function show($id){

        $data = $this->categoryService->showData($id);

        return response()->json([
            'success' => true,
            'message' => 'data berhasil diambil',
            'data' =>  new CategoryResource($data)
        ]);
    }

    public function postsByCategory($id){

        $posts = $this->categoryService->getPostByCategory($id);

        return response()->json([
            'succes'=> true,
            'data' => PostResource::collection($posts)
        ]);
    }

    public function store(Request $request){

        $data = $request->validate([
        'name' => 'required|max:64',
        'description' => 'nullable'
        ]);

        $newCategory = $this->categoryService->storeData($data);

        return response()->json([
            'succes'=>true,
            'data' => new CategoryResource($newCategory)
        ]);

    }

    public function update(Request $request, $id){

        $data = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable'
        ]);


     $category =  $this->categoryService->updateData($id, $data);

     return response() -> json([
        'succes' => true,
        'message' => 'berhasil ubah data',
        'data' => new CategoryResource($category)
      ]);
    }

    public function destroy($id){

        $data = $this->categoryService->deleteData($id);

        return response()->json([
            'success' => true,
            'message' => 'data berhasil dihapus',
            
        ]);
    }


}
