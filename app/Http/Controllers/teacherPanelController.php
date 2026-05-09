<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\teacherModel;

class teacherPanelController extends Controller
{
    /**
     * Store new faculty panel
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'timeperiod'    => 'required|string|max:255',
            'name'          => 'required|string|max:255',
            'image'         => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'role_on_club'  => 'required|string|max:255',
            'department'    => 'required|string|max:255',
            'role_on_dept'  => 'required|string|max:255',
            'message'       => 'nullable|string|max:1000',
        ]);

        // Upload image
        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadFile($request->file('image'));
        }

        $faculty = teacherModel::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Profile created successfully!',
            'data'    => $faculty,
        ]);
    }




    /**
     * Update faculty panel
     */
    public function update_teacher_panel(Request $request, $id)
    {



        // Get all members from the selected session
        $faculty = teacherModel::findOrFail($id);


        $validated = $request->validate([
            'timeperiod'    => 'required|string|max:255',
            'name'          => 'required|string|max:255',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'role_on_club'  => 'required|string|max:255',
            'department'    => 'required|string|max:255',
            'role_on_dept'  => 'required|string|max:255',
            'message'       => 'nullable|string|max:1000',
        ]);

        // Replace image if new uploaded
        if ($request->hasFile('image')) {

            // Delete old image
            if ($faculty->image && file_exists(public_path($faculty->image))) {
                unlink(public_path($faculty->image));
            }

            // Upload new image
            $validated['image'] = $this->uploadFile($request->file('image'));
        }

        $faculty->update($validated);

        return redirect()
            ->route('editTeacherPanel')
            ->with('success', 'Profile updated successfully!');
    }

    /**
 * Delete faculty panel
 */
public function destroy($id)
{
    $faculty = teacherModel::findOrFail($id);

    // Delete image from public folder
    if ($faculty->image && file_exists(public_path($faculty->image))) {
        unlink(public_path($faculty->image));
    }

    // Delete record from database
    $faculty->delete();

    return redirect()
        ->back()
        ->with('success', 'Profile deleted successfully!');
}

}
