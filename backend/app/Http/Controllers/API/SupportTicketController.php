<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\SupportTicket; 
use Validator;

class SupportTicketController extends Controller
{
    public $successStatus = 200;

    public function getSupportTicket() 
    { 
        $rate = SupportTicket::get()->first();
            return response()->json(['success'=>1,'message'=>"",'response' => $rate], $this-> successStatus); 
        
    } 
    public function updateSupportTicket(Request $request) 
    { 
        $validator = Validator::make($request->all(), [  
            'category' => 'required',
            'message' => 'required'
        ]);
        if ($validator->fails()) { 
                    return response()->json(['success'=>0,'message'=>$validator->errors(),'error'=>$validator->errors()], $this-> successStatus);            
                }                 
                $input = $request->all(); 
              
               $rules =  SupportTicket::where('id',$request->id)->update($input);             
            return response()->json(['success'=>1,'message'=>"Support Ticket created successfully!",'response'=>"",], $this-> successStatus); 
        
    }
}
