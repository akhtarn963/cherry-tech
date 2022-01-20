<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TopUpCrypto extends Model
{
    protected $fillable = [
        'type','crypto_network','receiving_address','card_id','user_id','amount','verification_status','service_charge','amount_received','amount_received_usd','service_charges_value','transaction_hash','sending_wallet_address','is_saved','name','top_up_status','reason','sgt_time'
        ];
}
