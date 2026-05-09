<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\EventPhotoModel;

class EventPhotoController extends Controller
{


    /**
     * Store a new event photo
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'image1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'title' => $validated['title'],
            'date' => $validated['date'],
        ];

        // Handle image uploads
        foreach (['image1', 'image2', 'image3'] as $imageField) {
            if ($request->hasFile($imageField)) {
                $imageName = $this->uploadFile($request->file($imageField));
                $data[$imageField] = $imageName;
            }
        }

        EventPhotoModel::create($data);

        return redirect()->route('showAllEventPhoto')
            ->with('success', 'Event photo uploaded successfully!');
    }

    /**
     * Display a single event photo
     */
    function show() {
        $data = EventPhotoModel::orderBy('id', 'desc')->get();
        return view('eventPhoto', compact('data'));  
    }

        function showEventPhoto() {
        $data = EventPhotoModel::orderBy('id', 'desc')->get();
        return view('editEventPhoto', compact('data'));  
    }

    /**
     * Delete an event photo
     */
    public function destroy($id)
    {
        $eventPhoto = EventPhotoModel::findOrFail($id);

        // Delete all images
        foreach (['image1', 'image2', 'image3'] as $imageField) {
            if ($eventPhoto->$imageField) {
                Storage::disk('public')->delete($eventPhoto->$imageField);
            }
        }

        $eventPhoto->delete();

        return redirect()->route('editEventPhoto')
            ->with('success', 'Event photo deleted successfully!');
    }


}