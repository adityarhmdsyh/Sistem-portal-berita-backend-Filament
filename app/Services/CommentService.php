<?php

namespace App\Services;

use App\Models\Comment;

class CommentService{

    public function getAllData(){

        $data = Comment::with(['user','post.category','post.user', 'parent'])->get();

        return $data;
    }

    public function showData($id){

        $data = Comment::with(['user','post.category','post.user', 'parent'])->findOrFail($id);

        return $data;

    }

    public function storeDate($data){

        $data['is_approved'] = true;

        return Comment::create($data);
    }

    public function updateData($id, $newData){

        $data = Comment::findOrFail($id);
        $data->update($newData);

        return $data;
    }

    public function deleteData($id){
        $data = Comment::findOrFail($id);

        return $data->delete();
    }


}