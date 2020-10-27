<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\CardApplications; 
use App\User; 
use Illuminate\Support\Facades\Auth; 
use Validator;

class CardApplicationController extends Controller
{
    public $successStatus = 200;

    /** 
     * Cards application api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function card_application(Request $request, User $User) 
    { 

        $validator = Validator::make($request->all(), [  
            'meeting_time_from' => 'required',  
            'meeting_time_to' =>'required' 
        ]);
        if ($validator->fails()) { 
                    return response()->json(['status'=>'error','error'=>$validator->errors()], 401);            
                }                 
                $input = $request->all(); 

                $ref_no =   CardApplications::latest()->take(1)->first();   
                if($ref_no){
                    $ref_no_str = explode('-',$ref_no);
                    ++$ref_no_str[1] ;
                    $new_ref_no = $ref_no_str[0].'-'.str_pad($ref_no_str[1],7,"0",STR_PAD_LEFT);
                  $input['ref_no'] = $new_ref_no;  
                }else{
                    $input['ref_no'] = 'APL-0000001';
                }
                $input['meeting_time_from'] = date("Y-m-d H:i:s",strtotime($request->meeting_time_from));
                $input['meeting_time_to'] = date("Y-m-d H:i:s",strtotime($request->meeting_time_to));
                $input['ref_model_id'] = Auth::User()->ref_model_id;
                $input['application_date'] = date("Y-m-d");
               
                CardApplications::create($input); 
        return response()->json(['status'=>'success','response'=>"Your Application sent successfully!",], $this-> successStatus); 
    }

    public function get_applications() 
    { 
        $ref_model_id = Auth::User()->ref_model_id;
        $user_type = Auth::User()->user_type;
        $applications = CardApplications::where('ref_model_id',$ref_model_id)->where('application_type',$user_type)->get(); 
        if($applications){
            return response()->json(['status'=>'success','response' => $applications], $this-> successStatus); 
        }else{
            return response()->json(['status'=>'error','error'=>'User not found.'], 401); 
        }
        
    } 
}
