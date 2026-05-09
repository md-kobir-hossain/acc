<?php

namespace App\Http\Controllers;

use App\Models\GroupPhotoModel;
use Illuminate\Http\Request;

class GroupPhotoController extends Controller
{
    public function uploadPhotos(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $imageName = $this->uploadFile($request->file('image'));
            
            $data = new GroupPhotoModel();
            $data->image = $imageName;
            $data->save();
        }

        return redirect('editGroupPhoto')->withErrors(['image' => 'No image selected.']);
    }

    function fetchData(){
        $groupPhoto = GroupPhotoModel::latest()->take(3)->get();

        return view('editGroupPhoto', compact('groupPhoto'));
   }



   function deletData($id){

    GroupPhotoModel::destroy($id);

        return back();
   }


   function editData($id){

    $data= GroupPhotoModel::find($id);

    return view('editGroupPhoto', compact('data'));

   }


    public function updateData(Request $request, $id)
    {
        $data = GroupPhotoModel::find($id);

        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

       /* if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('../../images'), $imageName);

            $data->image = $imageName;
            $data->save();

            return redirect('editGroupPhoto')->with('success', 'Photo uploaded successfully!');
        }*/

        if ($request->hasFile('image')) {
            $imageName = $this->uploadFile($request->file('image'));

            $data->image = $imageName;
            $data->save();
        }

        return redirect('editGroupPhoto')->withErrors(['image' => 'No image selected.']);
    }

}
