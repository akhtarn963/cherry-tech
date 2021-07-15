<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TopUp extends Model
{
    protected $fillable = [
        'currency','payment_method','card_id','user_id','amount','status','service_charge','amount_received','service_charges_value'
        ];
}
