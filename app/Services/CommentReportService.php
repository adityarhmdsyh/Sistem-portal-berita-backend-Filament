<?php

namespace App\Services;

use App\Models\Comment_report;

class CommentReportService {

    public function getAllData(){
        
        $data = Comment_report::with(['user', 'comment'])->get();

        return $data;
    }

    public function showData($id){

        $data = Comment_report::with(['user', 'comment'])->findOrFail($id);

        return $data;
    }

    public function storeData($data){
        
        $data = Comment_report::create($data);

        $data->load(['user', 'comment']);

        return $data;
    }

    public function updateData($id, $newData){

        $data = Comment_report::findOrFail($id);
        $data->update($newData);

        return $data;
    }

    public function deleteData($id){

        $data = Comment_report::findOrFail($id);

        return $data->delete();
    }
}