<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;



class EventPhotoModel extends Model
{
    protected $table = 'eventphoto';

    public $timestamps = false;

    protected $fillable = [
        'title',
        'date',
        'image1',
        'image2',
        'image3',
    ];
}


?>