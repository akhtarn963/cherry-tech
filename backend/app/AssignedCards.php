<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AssignedCards extends Model
{
    protected $fillable = [
        'user_id','application_id','card_id','status',
        ];
}
