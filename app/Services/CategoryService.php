<?php

namespace App\Services;

use App\Models\Categories;
use Illuminate\Support\Str;

class CategoryService {

    public function getAll()
    {
        return Categories::latest()->get();
    }

    public function showData($id){

        return Categories::findOrFail($id);
    }

    public function getPostByCategory($id){

        $category = Categories::findOrFail($id);

        return $category->posts()->latest()->get();
    }

    public function storeData(array $data){

        $data['slug'] = Str::slug($data['name']);

        return Categories::create($data);
    }

    public function updateData($id, $data){

        $category = Categories::findOrFail($id);

        $category ->update($data);

        return $category;
    }

    public function deleteData($id){

        $data = Categories::findOrFail($id);

        return $data->delete();
    }

}
