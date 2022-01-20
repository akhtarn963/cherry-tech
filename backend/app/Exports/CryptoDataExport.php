<?php

namespace App\Exports;

use App\TopUpCrypto;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Exchangerate;

class CryptoDataExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $exchangeRate = Exchangerate::skip(1)->take(1)->get()->first()->hkdvalue;
        $topups = DB::table('top_up_cryptos as tu')
            ->Join('users as u', 'u.id', '=', 'tu.user_id')   
            ->leftJoin('cards as c', 'c.id', '=', 'tu.card_id')
            ->select('u.first_name','u.last_name','c.card_no',DB::raw("IF(tu.amount_received_usd!=0,ROUND(tu.amount_received_usd * ".$exchangeRate.",2),0) as amount_received_hkd"),'tu.sgt_time','tu.verification_status','tu.top_up_status')
            ->where('tu.top_up_status','To Process')
            ->where('tu.verification_status','verified')
            ->get();
    
        return $topups;
    }

    public function headings() :array
    {
        return ["First Name","Last Name", "Card No.", "Amount Received (HKD)","Request Date and Time","Verification Status","Top-up status"];
    }
}
