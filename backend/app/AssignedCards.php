<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AssignedCards extends Model
{
    protected $fillable = [
        'user_id','ref_model_id','card_id','status',
        ];
}
