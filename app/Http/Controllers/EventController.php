<?php

namespace App\Http\Controllers;

use App\Models\EventModel;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function uploadEvent(Request $request)
    {
        $request->validate([
            'title'       => 'required|string',
            'date'        => 'required|date',
            'description' => 'required|string',
            'image'       => 'required|image|mimes:jpg,jpeg,png'
        ]);

        if ($request->hasFile('image')) {
            $imageName = $this->uploadFile($request->file('image'));
            
        $event = new EventModel();
        $event->title = $request->title;
        $event->date = $request->date;
        $event->description= $request->description;
        $event->image = $imageName;
        $event->save();
        }




        return redirect()->back()->with('upload_success', 'Event uploaded successfully!');
    }


    function fetchData() {
        $data = EventModel::orderBy('created_at', 'desc')->get();
        return view('editEvent', compact('data'));  
    }
    


    public function deleteData($id)
    {
        EventModel::destroy($id);
        return back()->with('success', 'Event deleted successfully!');
    }
    
    


       public function updateEvent(Request $request, $id)
       {
           $event = EventModel::findOrFail($id); 
           // Validation rules
           $request->validate([
               'title'       => 'string',
               'date'        => 'date',
               'description' => 'string',
               'image'       => 'nullable|image|mimes:jpg,jpeg,png'
           ]);
       
           $event->title = $request->title;
           $event->date = $request->date;
           $event->description = $request->description;
       
           if ($request->hasFile('image')) {
            $imageName = $this->uploadFile($request->file('image'));
            
               $event->image = $imageName;
           }

       
           $event->save();

           return redirect('editEvent')->with('success', 'Event updated successfully!');
        }
    

    
}