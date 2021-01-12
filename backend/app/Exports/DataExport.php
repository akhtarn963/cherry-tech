<?php

namespace App\Exports;

use App\Cards; 
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DataExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //return Cards::select('card_no','expiry_date','status')->get();
       return DB::table('cards as c')
        ->leftjoin('assigned_cards as ac', 'ac.card_id', '=', 'c.id')
        ->leftjoin('users as u', 'u.id', '=', 'ac.user_id')
        ->select('c.card_no',DB::raw("IF(ac.user_id,CONCAT(u.first_name,' ',u.last_name),'Not Assigned') as assigned_to"),'c.expiry_date','c.status')->get();
    }

    public function headings() :array
    {
        return ["Card Number","Assigned To", "Expiry Date", "Status"];
    }
}
