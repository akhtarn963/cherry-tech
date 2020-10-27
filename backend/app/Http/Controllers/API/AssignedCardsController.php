<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\CardApplications; 
use App\User; 
use App\AssignedCards; 
use Illuminate\Support\Facades\Auth; 
use Validator;
use Illuminate\Support\Facades\DB;

class AssignedCardsController extends Controller
{
    public $successStatus = 200;

    /** 
     * Cards application api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function assign_card(Request $request, User $User) 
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
                    $ref_no_str = explode('_',$ref_no);
                    ++$ref_no_str[1] ;
                    $new_ref_no = $ref_no_str[0].'_'.str_pad($ref_no_str[1],7,"0",STR_PAD_LEFT);
                  $input['ref_no'] = $new_ref_no;  
                }else{
                    $input['ref_no'] = 'APL_0000001';
                }
                $input['meeting_time_from'] = date("Y-m-d H:i:s",strtotime($request->meeting_time_from));
                $input['meeting_time_to'] = date("Y-m-d H:i:s",strtotime($request->meeting_time_to));
                $input['ref_model_id'] = Auth::User()->ref_model_id;
                $input['application_date'] = date("Y-m-d");
               
                CardApplications::create($input); 
        return response()->json(['status'=>'success','response'=>"Your Application sent successfully!",], $this-> successStatus); 
    }

    public function get_assigned_cards() 
    { 
        $ref_model_id = Auth::User()->ref_model_id;
        $user_type = Auth::User()->user_type;

        $cards = DB::table('assigned_cards as ac')
            ->join('cards as c', 'ac.card_id', '=', 'c.id')
            ->select('ac.*','c.card_no', 'c.status', 'c.expiry_date')
            ->where('ac.ref_model_id',$ref_model_id)
            ->where('ac.assigned_type',$user_type)
            ->get();

        $aplications =   CardApplications::where('ref_model_id',$ref_model_id)->where('application_type',$user_type)->count(); 
        if($cards){
            return response()->json(['status'=>'success','response' => $cards,'aplication_count'=>$aplications], $this-> successStatus); 
        }else{
            return response()->json(['status'=>'error','error'=>'No card assigned.'], 401); 
        }
        
    } 
}
