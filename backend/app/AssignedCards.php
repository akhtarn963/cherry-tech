<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AssignedCards extends Model
{
    protected $fillable = [
        'assigned_type','ref_model_id','card_id','status',
        ];
}
