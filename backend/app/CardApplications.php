<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Spatie\MediaLibrary\HasMedia\HasMedia;

class CardApplications extends Model implements HasMedia
{
    use HasMediaTrait;
    protected $fillable = [
        'application_type','user_id','ref_no','application_date','meeting_time_from','meeting_time_to','meeting_status','status',
        ];
}
