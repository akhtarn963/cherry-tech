<?php

namespace App\Exports;

use App\Cards; 
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DataExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Cards::select('card_no','expiry_date','status')->get();
    }

    public function headings() :array
    {
        return ["Card Number", "Expiry Date", "Status"];
    }
}
