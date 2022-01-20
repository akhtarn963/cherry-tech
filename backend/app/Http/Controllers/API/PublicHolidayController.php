<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Validator;
use App\PublicHoliday; 


class PublicHolidayController extends Controller
{
    public $successStatus = 200;
    public $exchangeRate = 1;

    public function add_holiday(Request $request) 
    {         
        $input = $request->all(); 
        //$input['updated_at'] = $date;
        $PublicHoliday = PublicHoliday::create($input);

        return response()->json(['success'=>1,'message'=>"Public Holiday is created successfully!",'response'=>"",], $this-> successStatus); 
    }

    public function get_public_holidays() 
    { 

        $holidays = PublicHoliday::get();
        
        if($holidays){
            return response()->json(['success'=>1,'message'=>"",'response' => $holidays], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"No holiday found.",'error'=>'No holiday found.'], $this-> successStatus); 
        }        
    }

    public function getHoliday($id) 
    { 
        $holiday = PublicHoliday::find($id); 
        if($holiday){
            return response()->json(['success'=>1,'message'=>"",'response' => $holiday], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Holiday not found.",'error'=>'Holiday not found.'], $this-> successStatus); 
        }        
    } 

    public function deleteHoliday($id) 
    { 
        //$card = Cards::find($id);
       $delete =  DB::table('public_holidays')->where('id',$id)->delete();
        if($delete){
            return response()->json(['success'=>1,'message'=>"Holiday deleted successfull",'response' => ""], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Something went wrong",'error'=>'Something went wrong.'], $this-> successStatus); 
        }
        
    }

    public function update_holiday(Request $request) 
    { 
        $validator = Validator::make($request->all(), [  
            'holiday_title' => 'required',  
            'holiday_date' =>'required'
        ]);
        if ($validator->fails()) { 
                    return response()->json(['success'=>0,'message'=>$validator->errors(),'error'=>$validator->errors()], $this-> successStatus);            
                }                 
                $input = $request->all(); 
              
               $rules =  PublicHoliday::where('id',$request->id)->update($input);             
            return response()->json(['success'=>1,'message'=>"Public Holiday updated successfully!",'response'=>"",], $this-> successStatus); 
    }

    public function get_monthly_holiday() 
    { 
        $from = date('Y-m-01');
        $to  = date('Y-m-t');
        $holidays = PublicHoliday::select('holiday_title',DB::raw('DATE_FORMAT(holiday_date, "%d %b,%Y") as holiday_date'))
        ->whereBetween('holiday_date', [$from, $to])
        ->get();       
            return response()->json(['success'=>1,'message'=>"",'response'=>$holidays,], $this-> successStatus); 
    }
    
}
