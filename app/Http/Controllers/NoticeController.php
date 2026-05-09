<?php

namespace App\Http\Controllers;

use App\Models\NoticeModel;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    function uploadNotice(Request $request){
        
        // 🌿 Validation rules
        $request->validate([
            'title'       => 'required|string',
            'date'        => 'required|date',
            'priority'    => 'required|string',
            'description' => 'required|string',
        ]);

        $noticeData = new NoticeModel();
        $noticeData->title = $request->title;
        $noticeData->date = $request->date;
        $noticeData->priority = $request->priority;
        $noticeData->description = $request->description;
        $noticeData->save();

        return redirect()->back()->with('upload_success','Event Uploaded Successfully!');
    }

    function fetchNotice(){
        $noticeData = NoticeModel::latest()->take('3')->get();

        return view('editNotice', compact('noticeData'));
    }


    function deleteNotice($id){
        NoticeModel::destroy($id);

        return back();
    }


    function updateNotice(Request $request,$id){

        $noticeData = NoticeModel::find($id);

        $request->validate([
            'title'       => 'required|string',
            'date'        => 'required|date',
            'priority'    => 'required|string',
            'description' => 'required|string',
        ]);

        $noticeData = new NoticeModel();
        $noticeData->title = $request->title;
        $noticeData->date = $request->date;
        $noticeData->priority = $request->priority;
        $noticeData->description = $request->description;
        $noticeData->save();


        return redirect('editNotice')->with('Success', 'Notice updated successfully!');
    }



}
