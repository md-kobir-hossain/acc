<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminSubMember extends Model
{
    protected $table = 's_member';

    protected $fillable = [
        'name',
        'role',
        'image',
        'facebook',
        'instagram',
        'linkedin',
    ];
}
