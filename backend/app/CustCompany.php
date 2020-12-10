<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CustCompany extends Model
{
    protected $fillable = [
        'user_id','company_name','reg_no','company_phone','country_code', 'address', 'city','post_code','country','is_phone_verified','is_otp'
        ];
}
