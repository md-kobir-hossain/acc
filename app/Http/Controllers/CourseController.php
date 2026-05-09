<?php

namespace App\Http\Controllers;

use App\Models\CourseModel;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function uploadCourse(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png',
            'title' => 'required|string',
            's_date' => 'required|date',
            'e_date' => 'required|date|after_or_equal:s_date',
            'week' => 'required|numeric',
            'description' => 'required|string',
            'price' => 'required|numeric',
        ]);

        //$imageName = time() . '.' . $request->image->extension();
        //$request->image->move(public_path('images'), $imageName);
        if ($request->hasFile('image')) {
            $imageName = $this->uploadFile($request->file('image'));
            
        $course = new CourseModel();
        $course->image = $imageName;
        $course->image = $imageName;
        $course->title = $request->title;
        $course->s_date = $request->s_date;
        $course->e_date = $request->e_date;
        $course->week = $request->week;
        $course->description = $request->description;
        $course->price = $request->price;
            $course->save();
        }

        return redirect()->back()->with('success', 'Course uploaded successfully!');
    }

    public function fetchCourse()
    {
        $courseData = CourseModel::latest()->get();
        return view('editCourse', compact('courseData'));
    }

    public function deleteCourse($id)
    {
        $course = CourseModel::findOrFail($id);
        if (file_exists(public_path('images/' . $course->image))) {
            unlink(public_path('images/' . $course->image));
        }
        $course->delete();
        return back()->with('success', 'Course deleted successfully!');
    }

    public function updateCourse(Request $request, $id)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'title' => 'string',
            's_date' => 'date',
            'e_date' => 'date|after_or_equal:s_date',
            'week' => 'numeric',
            'description' => 'string',
            'price' => 'numeric',
        ]);

        $course = CourseModel::findOrFail($id);

        if ($request->hasFile('image')) {
            if (file_exists(public_path('images/' . $course->image))) {
                unlink(public_path('images/' . $course->image));
            }
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $course->image = $imageName;

        }

        $course->title = $request->title;
        $course->s_date = $request->s_date;
        $course->e_date = $request->e_date;
        $course->week = $request->week;
        $course->description = $request->description;
        $course->price = $request->price;
        $course->save();

        return redirect()->route('courses.fetchAll')->with('success', 'Course updated successfully!');
    }
}
