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
            $imageName = $this->uploadFile($request->file('image'));
            $data->image = $imageName;
        }

        $data->facebook  = $request->facebook;
        $data->instagram = $request->instagram;
        $data->linkedin  = $request->linkedin;

        $data->save();

        return redirect()->back()->with('success', 'Panel saved successfully!');
    }


    /* =========================
       CURRENT PANEL (LATEST 5)
    ==========================*/
    public function fetch_s_panel()
    {
        $data = AdminMember::orderBy('id', 'desc')
                    ->take(5)
                    ->get();

        return view('student-current-panel', compact('data'));
    }


    /* =========================
       PREVIOUS PANEL (EXCEPT LATEST 5)
    ==========================*/
    public function fetch_s_p_panel()
    {
        $data = AdminMember::orderBy('id', 'desc')
                    ->skip(5)
                    ->get();

        return view('student-previous-panel', compact('data'));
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
       UPDATE PANEL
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
            $imageName = $this->uploadFile($request->file('image'));
            $data->image = $imageName;
        }

        $data->facebook  = $request->facebook;
        $data->instagram = $request->instagram;
        $data->linkedin  = $request->linkedin;

        $data->save();

        return redirect()->route('uploadform')->with('success', 'Panel updated successfully!');
    }


    /* =========================
       DELETE PANEL
    ==========================*/
    public function destroy($id)
    {
        $data = AdminMember::findOrFail($id);

        // image delete if needed (optional)
        if ($data->image && file_exists(public_path('uploads/admin/'.$data->image))) {
            unlink(public_path('uploads/admin/'.$data->image));
        }

        $data->delete();

        return redirect()->back()->with('success', 'Panel deleted successfully!');
    }
}
