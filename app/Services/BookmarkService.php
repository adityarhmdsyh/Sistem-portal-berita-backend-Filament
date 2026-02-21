<?php


namespace App\Services;

use App\Models\Bookmarks;

class BookmarkService {

    public function getData(){

    return Bookmarks::with(['user', 'post'])->get();

}

public function showData($id){

   $data = Bookmarks::with(['user', 'post'])->findOrFail($id);

   return $data;
}

public function createData($data){

  return Bookmarks::create($data);
}

public function updateData($id, $data){

    $updateData = Bookmarks::findOrFail($id);

    $updateData->update($data);

    return $updateData;
}

public function deleteData($id){

    $data = Bookmarks::findOrFail($id);

    return $data->delete();
}


}