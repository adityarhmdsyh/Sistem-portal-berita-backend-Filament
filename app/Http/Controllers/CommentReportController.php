<?php

namespace App\Http\Controllers;

use App\Http\Resources\CommentReportResource;
use App\Services\CommentReportService;
use Illuminate\Http\Request;

class CommentReportController extends Controller
{
    protected CommentReportService $commentReportService;

    public function __construct(CommentReportService $commentReportService)
    {
        $this->commentReportService = $commentReportService;
    }

    public function index()
    {

        $data = $this->commentReportService->getAllData();

        return response()->json([
            'Success' => true,
            'message' => 'data berhasil diambil',
            'data' => CommentReportResource::collection($data)
        ]);
    }

    public function show($id)
    {
        $data = $this->commentReportService->showData($id);

        return response()->json([
            'success' => true,
            'message' => 'data berhasil diambil',
            'data' => new CommentReportResource($data)
        ]);
    }

    public function store(Request $request)
    {

        $data = $request->validate([
            'user_id'    => 'required|exists:users,id',
            'comment_id' => 'required|exists:comments,id',
            'category'   => 'required|in:Hate Speech,Provokasi,Mengandung Iklan,Bahasa Kasar,Hoaks,Di Luar Topik',
            'reason'     => 'required|string|max:255',
        ]);


        $newData = $this->commentReportService->storeData($data);

        return response()->json([
            'success' => true,
            'message' => 'berhasil menambahkan data',
            'data' => new CommentReportResource($newData)
        ]);
    }

    public function update(Request $request, $id){

        $data = $request->validate([
            'category'   => 'nullable|in:Hate Speech,Provokasi,Mengandung Iklan,Bahasa Kasar,Hoaks,Di Luar Topik',
            'reason'     => 'required|string|max:255',
        ]);

        $newData = $this->commentReportService->updateData($id, $data);

        return response()->json([
            'success' => true,
            'message' => 'berhasil ubah data',
            'data' => new CommentReportResource($newData)
        ]);
    }

    public function destroy($id){

        $data = $this->commentReportService->deleteData($id);

        return response()->json([
            'success' => true,
            'message' => 'berhasil menghapus data'
        ]);
    }
}
