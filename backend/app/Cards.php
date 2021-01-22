<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Spatie\MediaLibrary\HasMedia\HasMedia;

class Cards extends Model implements HasMedia
{
    use HasMediaTrait;

    protected $fillable = [
        'card_no','status','expiry_date','remarks',
    ];
}
