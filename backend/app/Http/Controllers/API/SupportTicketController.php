<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\SupportTicket; 
use Validator;

class SupportTicketController extends Controller
{
    public $successStatus = 200;

    public function addSupportTicket(Request $request, SupportTicket $SupportTicket) 
    { 
        $validator = Validator::make($request->all(), [  
            'category' => 'required', 
            'comments' => 'required',
        ]);
        if ($validator->fails()) { 
                    return response()->json(['success'=>0,'message'=>$validator->errors(),'error'=>$validator->errors()], $this-> successStatus);            
                }                
                $input = $request->all(); 
                SupportTicket::create($input); 
        return response()->json(['success'=>1,'message'=>"Support Ticket created successfully!",'response'=>"Support Ticket created successfully!",], $this-> successStatus); 
    }
}
