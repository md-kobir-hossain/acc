<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EventModel;
use App\Models\GroupPhotoModel;
use App\Models\AboutModel;
use App\Models\NoticeModel;
use App\Models\CourseModel;
use App\Models\AdminMember;


class HomeController extends Controller
{
    public function index()
    {
        //================= Throwing event data to index ===================

        $eventData = EventModel::latest()->take(9)->get();

        //=================== throwing group photo to index =======================

        $groupPhoto = GroupPhotoModel::latest()->take(3)->get();

        //===================== throwing about data to index  ==================

        $aboutData = AboutModel::latest()->first();

        //======================== throwing notice data to index  =======================

        $noticeData = NoticeModel::latest()->take(3)->get();


        //======================== throwing course data to index  =======================


        $courseData = CourseModel::latest()->take(3)->get();
    $latestTimePeriod = AdminMember::orderBy('timeperiod', 'desc')
                                   ->value('timeperiod'); //


    return view('index', compact('eventData', 'groupPhoto', 'aboutData','noticeData','courseData','latestTimePeriod'));
    }

}
