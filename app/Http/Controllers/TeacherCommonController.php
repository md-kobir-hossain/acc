<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\teacherModel;

class TeacherCommonController extends Controller
{
    //--================ Throw data edit student panel ===============---

    public function fetch_t_panel()
    {


        $item = teacherModel::latest()->first(); 
        return view('teacher-current-panel', compact('item'));
    }

    public function fetch_teacher_panel()
    {
        $item = teacherModel::latest()->first(); 
        return view('edit-teacher-panel', compact('item'));
    }

    public function fetch_t_p_panel() 
    {
        $count = teacherModel::count();
        
        if ($count <= 1) {
            $item = collect(); 
        } else {
            $item = teacherModel::latest()->skip(1)->take($count - 1)->get();
        }
        
        return view('teacher-previous-panel', compact('item'));
    }
}     