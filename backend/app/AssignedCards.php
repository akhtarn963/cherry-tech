<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AssignedCards extends Model
{
    protected $fillable = [
        'user_id', 'company_id', 'application_id', 'card_id', 'status', 'is_reported',
    ];
}
