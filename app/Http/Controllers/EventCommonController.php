<?php

namespace App\Http\Controllers;

use App\Models\EventModel;


class EventCommonController extends Controller
{

    function showAllEvent() {
        $data = EventModel::orderBy('created_at', 'desc')->get();
        return view('all-event', compact('data'));  
    }


}