<?php

namespace App\Imports;

use App\Cards;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class DataImport implements ToModel,WithStartRow,WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function rules(): array
    {
        return [
            '0' => Rule::unique('cards', 'card_no')
        ];
    }
    public function model(array $row)
    {

        if(!Cards::where('card_no', '=', str_replace('-',' ',$row[0]))->exists()) {
        return new Cards([
            'card_no'     => str_replace('-',' ',$row[0]),
            //'expiry_date'    =>$this->transformDate($row[1]),
         ]);
        }
    }

    public function startRow(): int
    {
        return 2;
    }

    /* public function customValidationMessages()
    {
        return [
            '0.unique' => 'Custom message for :attribute.',
        ];
    }
    public function customValidationAttributes()
    {
        return ['0' => 'card_no'];
    } */

    public function transformDate($value, $format = 'Y-m-d')
    {
        try {
            return Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value));
        } catch (\ErrorException $e) {
            return Carbon::createFromFormat($format, $value);
        }
    }
}
