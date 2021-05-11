<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CompanyStaff extends Model
{
    protected $fillable = [
        'user_id','company_id','designation','birth_date','gender','present_address', 'present_city', 'present_post_code','present_country','perm_address','perm_city','perm_post_code','perm_country','is_verified','verified_date','chinese_name','id_passport','expiry_date','fund_source','occupation_industry','occupation_position'
        ];
}
