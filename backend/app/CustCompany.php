<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CustCompany extends Model
{
    protected $fillable = [
        'user_id','company_name','reg_no','company_phone', 'address', 'city','post_code','country'
        ];
}
