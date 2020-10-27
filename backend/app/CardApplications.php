<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CardApplications extends Model
{
    protected $fillable = [
        'application_type','ref_model_id','ref_no','application_date','meeting_time_from','meeting_time_to','meeting_status','status',
        ];
}
