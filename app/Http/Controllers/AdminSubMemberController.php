<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdminSubMember;

class AdminSubMemberController extends Controller
{
    // Show create form
    public function create()
    {
        return view('uploadNewWing');
    }

    // Store new sub-member
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'role' => 'required',
            'image' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = new AdminSubMember();
        $data->timeperiod = $request->timeperiod;
        $data->name = $request->name;
        $data->role = $request->role;

        if ($request->hasFile('image')) {
            $data->image = $this->uploadFile($request->file('image'));
        }

        $data->facebook  = $request->facebook;
        $data->instagram = $request->instagram;
        $data->linkedin  = $request->linkedin;

        $data->save();

        return redirect()->back()->with('success', 'Panel saved successfully!');
    }

    // Fetch wing data for a given timeperiod
    public function getWingData($timePeriod)
    {
        $wings = [
            'Organizing Wing',
            'Public Relationship Wing',
            'IT Wing',
            'R & D Wing',
            'Sports & Activities Wing',
            'Media & Outreach Wing',
            'Editorial Wing',
        ];

        $data = [];

        foreach ($wings as $wing) {
            $leaderRole = "Team Leader - $wing";
            $memberRole = "Team Member - $wing";

            // leader
            $leaderKey = str_replace(' ', '', $wing) . 'Leader';
            $data[$leaderKey] = AdminSubMember::where('role', $leaderRole)
                                              ->where('timeperiod', $timePeriod)
                                              ->latest()
                                              ->first();

            // members
            $memberKey = str_replace(' ', '', $wing) . 'Member';
            $data[$memberKey] = AdminSubMember::where('role', $memberRole)
                                              ->where('timeperiod', $timePeriod)
                                              ->get();
        }

        return $data;
    }

    // Edit sub-member
    public function edit($id)
    {
        $data = AdminSubMember::findOrFail($id);
        return view('admin.edit-panel', compact('data'));
    }

    // Update sub-member (Modified for AJAX)
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'role' => 'required',
            'image' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = AdminSubMember::findOrFail($id);
        $data->name = $request->name;
        $data->role = $request->role;
        $data->timeperiod = $request->timeperiod;

        if ($request->hasFile('image')) {
            // Pass old image path to uploadFile method for deletion
            $oldImagePath = $data->image ? 'uploads/admin/' . $data->image : null;
            $data->image = $this->uploadFile($request->file('image'), 'uploads/admin', $oldImagePath);
        }

        $data->facebook  = $request->facebook;
        $data->instagram = $request->instagram;
        $data->linkedin  = $request->linkedin;

        $data->save();

        // Check if it's an AJAX request (from modal)
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Panel updated successfully!',
                'data' => [
                    'id' => $data->id,
                    'name' => $data->name,
                    'role' => $data->role,
                    'image' => asset('uploads/admin/' . $data->image),
                    'facebook' => $data->facebook,
                    'instagram' => $data->instagram,
                    'linkedin' => $data->linkedin,
                ]
            ]);
        }

        return redirect()->route('uploadform')->with('success', 'Panel updated successfully!');
    }

    // Delete sub-member
    public function destroy($id)
    {
        $data = AdminSubMember::findOrFail($id);

        if ($data->image && file_exists(public_path('uploads/admin/' . $data->image))) {
            unlink(public_path('uploads/admin/' . $data->image));
        }

        $data->delete();

        return redirect()->back()->with('success', 'Panel deleted successfully!');
    }

}