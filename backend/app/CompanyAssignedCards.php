<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CompanyAssignedCards extends Model
{
    protected $fillable = [
        'user_id','company_id','card_id','status',
        ];
}
