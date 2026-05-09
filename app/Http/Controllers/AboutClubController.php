<?php


namespace App\Http\Controllers;
use App\Models\AboutModel;

use Illuminate\Http\Request;

class AboutClubController extends Controller
{
    function fetchData(){
        $aboutData = AboutModel::latest()->first();
    
        return view('editAboutData', compact('aboutData'));
    }


    public function update(Request $request, $id)
    {
        $about = AboutModel::findOrFail($id);
        $about->title = $request->title;
        $about->description = $request->description;
        $about->save();

        return back()->with('success', 'About information updated successfully!');
    }

}

