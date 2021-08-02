<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    protected $fillable = [
		'user_id','ticket_id','category', 'comments', 'handled_by','status',
	];
}
