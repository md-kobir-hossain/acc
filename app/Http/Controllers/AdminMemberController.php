<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdminMember;

class AdminMemberController extends Controller
{


    /* =========================
       STORE DATA
    ==========================*/
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'role' => 'required',
            'image' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = new AdminMember();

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




    /* =========================
       PANEL BY SESSION (WITH DROPDOWN SELECTION)
    ==========================*/
    public function fetch_s_p_panel(Request $request)
    {
        // Get all unique time periods/sessions, ordered newest to oldest
        $allSessions = AdminMember::select('timeperiod')
                            ->distinct()
                            ->orderBy('timeperiod', 'desc')
                            ->pluck('timeperiod');

        // Get selected session from request, or default to most recent
        $selectedSession = $request->input('session', $allSessions->first());

        // Get all members from the selected session
        $data = AdminMember::where('timeperiod', $selectedSession)->get();

        // Extract specific positions from selected session
        $president = $data->where('role', 'President')->first();
        $vicePresident = $data->where('role', 'Vice President')->first();
        $treasurer = $data->where('role', 'Treasurer')->first();
        $generalSecretary = $data->where('role', 'General Secretary')->first();
        $jointGeneralSecretary = $data->where('role', 'Joint General Secretary')->first();

        return view('student-previous-panel', compact(
            'president',
            'vicePresident', 
            'treasurer',
            'generalSecretary',
            'jointGeneralSecretary',
            'allSessions',
            'selectedSession'
        ));
    }



    /* =========================
       EDIT PANEL
    ==========================*/
    public function edit($id)
    {
        $data = AdminMember::findOrFail($id);
        return view('admin.edit-panel', compact('data'));
    }


    /* =========================
       UPDATE PANEL (Modified for AJAX)
    ==========================*/
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'role' => 'required',
            'image' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = AdminMember::findOrFail($id);

        $data->timeperiod = $request->timeperiod;
        $data->name = $request->name;
        $data->role = $request->role;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($data->image && file_exists(public_path($data->image))) {
                unlink(public_path($data->image));
            }
            
            $data->image = $this->uploadFile($request->file('image'));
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
                    'image' => asset($data->image),
                    'facebook' => $data->facebook,
                    'instagram' => $data->instagram,
                    'linkedin' => $data->linkedin,
                ]
            ]);
        }

        return redirect()->route('uploadform')->with('success', 'Panel updated successfully!');
    }


    /* =========================
       DELETE PANEL
    ==========================*/
    public function destroy($id)
    {
        $data = AdminMember::findOrFail($id);

        // Delete image if exists
        if ($data->image && file_exists(public_path($data->image))) {
            unlink(public_path($data->image));
        }

        $data->delete();

        return redirect()->back()->with('success', 'Panel deleted successfully!');
    }
}