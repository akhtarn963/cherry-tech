<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CompanyCard extends Model
{
    protected $fillable = [
        'user_id','no_of_cards'
        ];
}
