<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CustCompany extends Model
{
    protected $fillable = [
        'company_name','reg_no','company_phone', 'address', 'city','post_code','country'
        ];
}
