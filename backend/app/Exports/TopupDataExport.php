<?php

namespace App\Exports;

use App\TopUp;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Exchangerate;

class TopupDataExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $exchangeRate = Exchangerate::skip(1)->take(1)->get()->first()->hkdvalue;

        $topups = DB::table('top_ups as tu')
            ->Join('users as u', 'u.id', '=', 'tu.user_id')   
            ->leftJoin('cards as c', 'c.id', '=', 'tu.card_id')
            ->select('u.first_name','u.last_name','c.card_no',DB::raw("IF(tu.amount_received!=0,ROUND(tu.amount_received * ".$exchangeRate.",2),0) as amount_hkd"),'tu.updated_at','tu.status')
            ->where('tu.status','inprogress')
            ->orderBy('updated_at', 'desc')
            ->get();
    
        return $topups;
    }

    public function headings() :array
    {
        return ["First Name","Last Name", "Card No.", "Amount Received (HKD)","Request Date and Time","Status"];
    }
}
