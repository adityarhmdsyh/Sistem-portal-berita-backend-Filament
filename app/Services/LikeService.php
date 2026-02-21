<?php

namespace App\Services;

use App\Models\Like;

class LikeService
{

    public function getAllData()
    {

        $data = Like::with(['user', 'likeable'])->get();

        return $data;
    }

    public function showData($id){

        $data = Like::with(['user', 'likeable'])->findOrFail($id);

        return $data;
    }

    public function storeData(array $data)
    {
        $newData = Like::create($data);

        $newData->load(['user', 'likeable']);

        return $newData;
    }

    public function deleteData($id){

        $data = Like::findOrFail($id);

        return $data->delete();
    }
}
