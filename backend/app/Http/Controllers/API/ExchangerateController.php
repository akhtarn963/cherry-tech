<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Exchangerate; 
use Validator;

class ExchangerateController extends Controller
{
    public $successStatus = 200;

    public function gettExchnageRate() 
    { 
        $rate = Exchangerate::get()->first();
            return response()->json(['success'=>1,'message'=>"",'response' => $rate], $this-> successStatus); 
        
    } 
    public function updateRate(Request $request) 
    { 
        $validator = Validator::make($request->all(), [  
            'hkdvalue' => 'required'
        ]);
        if ($validator->fails()) { 
                    return response()->json(['success'=>0,'message'=>$validator->errors(),'error'=>$validator->errors()], $this-> successStatus);            
                }                 
                $input = $request->all(); 
              
               $rules =  Exchangerate::where('id',$request->id)->update($input);             
            return response()->json(['success'=>1,'message'=>"Exchnage Rate  updated successfully!",'response'=>"",], $this-> successStatus); 
        
    }
}
