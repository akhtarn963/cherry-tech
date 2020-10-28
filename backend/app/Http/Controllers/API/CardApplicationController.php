<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\CardApplications; 
use App\User; 
use App\CompanyStaff; 
use Illuminate\Support\Facades\Auth; 
use Validator;
use Illuminate\Support\Facades\DB;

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

                $ref_no =   CardApplications::latest()->take(1)->first()->ref_no;   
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

    public function company_card_application(Request $request, User $User) 
    { 

        $validator = Validator::make($request->all(), [  
            'meeting_time_from' => 'required',  
            'meeting_time_to' =>'required' 
        ]);
        if ($validator->fails()) { 
                    return response()->json(['status'=>'error','error'=>$validator->errors()], 401);            
                }  
                // create staff
                $data = array(
                    'first_name'=>$request->first_name,
                    'last_name'=>$request->last_name,
                    'company_id'=>Auth::User()->ref_model_id,
                    'designation'=>$request->designation,
                    'birth_date'=>$request->birth_date,
                    'gender'=>$request->gender,
                    'present_address'=>$request->present_address,
                    'present_country'=>$request->present_country,
                    'perm_country'=>$request->perm_country,
                );    
                CompanyStaff::create($data);   

                
                $ref_no =   CardApplications::latest()->take(1)->first()->ref_no;   
                if($ref_no){
                    $ref_no_str = explode('-',$ref_no);
                    ++$ref_no_str[1] ;
                    $new_ref_no = $ref_no_str[0].'-'.str_pad($ref_no_str[1],7,"0",STR_PAD_LEFT); 
                }else{
                    $new_ref_no = 'APL-0000001';
                }
                $input = array(
                    'application_type'=>'company',
                    'ref_model_id'=>Auth::User()->ref_model_id,
                    'ref_no'=>$new_ref_no,
                    'application_date'=>date("Y-m-d"),
                    'meeting_time_from'=>date("Y-m-d H:i:s",strtotime($request->meeting_time_from)),
                    'meeting_time_to'=>date("Y-m-d H:i:s",strtotime($request->meeting_time_to))
                );    
               
                CardApplications::create($input); 
        return response()->json(['status'=>'success','response'=>"Your Application sent successfully!",], $this-> successStatus); 
    }

    public function get_user_applications() 
    { 
        $ref_model_id = Auth::User()->ref_model_id;
        $user_type = Auth::User()->user_type;
        //$applications = CardApplications::where('ref_model_id',$ref_model_id)->where('application_type',$user_type)->get(); 
        $applications = DB::table('card_applications as ca')
             ->where('ca.ref_model_id',$ref_model_id)
             ->where('ca.application_type',$user_type)
             ->select('*',DB::raw('DATE_FORMAT(ca.application_date, "%d %b,%Y") as application_date'))->get(); 
        if($applications){
            return response()->json(['status'=>'success','response' => $applications], $this-> successStatus); 
        }else{
            return response()->json(['status'=>'error','error'=>'User not found.'], 401); 
        }
        
    } 

    public function card_applications_list( Request $request ) {

        $query = DB::table('card_applications as ca')
                   // ->leftJoin('users as u', 'u.ref_model_id', '=', 'ca.ref_model_id')
                    ->leftJoin('users as u', function($join)
                         {
                             $join->on('u.ref_model_id', '=', 'ca.ref_model_id');
                            $join->on('u.user_type', '=', 'ca.application_type');
                         })
                    ->select('ca.*','u.first_name', 'u.last_name', 'u.email','u.phone')
                    ->groupBy('ca.id');
                    if ($request->has('application_type')) {
                        $query->where('ca.application_type', '=', $request->application_type);
                    }
                    if ($request->has('status')) {
                        $query->where('ca.status', '=', $request->status);
                    }
                    if ($request->has('meeting_status')) {
                        $query->where('ca.meeting_status', '=', $request->meeting_status);
                    }
        
        $applications = $query->paginate($request->perPage);       
        // Total Records 
        $countRecords = $applications->total();    

        $data =   (object) array();        

        foreach($applications as $key=>$value){
            $data->$key = $value;
            $from_time = Date("H:i",strtotime($value->meeting_time_from));
            $from_to = Date("H:i",strtotime($value->meeting_time_to));
            $data->$key->meeting_date = Date("Y-m-d",strtotime($value->meeting_time_from));
            $data->$key->meeting_time = $from_time.' - '.$from_to;
            $data->$key->action = ''; 
        }

        return response()->json(
            [
                'status'=>'success',
                'response' => $data,
                'countRecords'=>$countRecords,
            ],             
            $this-> successStatus
        ); 
     }

     public function view_application( $id ) {

        $application = DB::table('card_applications as ca')
                        ->leftJoin('users as u', function($join)
                        {
                            $join->on('u.ref_model_id', '=', 'ca.ref_model_id');
                        $join->on('u.user_type', '=', 'ca.application_type');
                        })
                    ->select('ca.*','u.first_name', 'u.last_name', 'u.email','u.phone')
                    ->where('ca.id',$id)
                    ->groupBy('ca.id')
                    ->get()->first();
                    
                    
                    $from_time = Date("H:i",strtotime($application->meeting_time_from));
                    $from_to = Date("H:i",strtotime($application->meeting_time_to));
                    $application->application_date = Date("M d,Y",strtotime($application->application_date));
                    $application->meeting_date = Date("M d,Y",strtotime($application->meeting_time_from));
                    $application->meeting_time = $from_time.' - '.$from_to;
        return response()->json(
            [
                'status'=>'success',
                'response' => $application,
            ],             
            $this-> successStatus
        ); 
     }
}
