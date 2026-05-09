<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class teacherModel extends Model
{
    protected $table = 'faculty_panel';

    protected $fillable = [
        'timeperiod',
        'name',
        'image',
        'role_on_club',
        'department',
        'role_on_dept',
        'message',
    ];

}
