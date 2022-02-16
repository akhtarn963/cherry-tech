<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PendingTopUp extends Model
{
    protected $fillable = [
        'amount', 'company_id', 'is_visible',
    ];
}
