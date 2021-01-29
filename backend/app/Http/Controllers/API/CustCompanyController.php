<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\CustCompany; 
use App\User; 
use App\CompanyStaff; 
use Illuminate\Support\Facades\Auth; 
use Validator;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;

class CustCompanyController extends Controller
{
    public $successStatus = 200;
    public function checkVerifiedCompanyDocs(){
        $id = Auth::User()->id;
        $user_type = Auth::User()->user_type;
        $verified_application = '';
        $message = '';
        if($user_type=='company'){
            $verified_application = DB::table('card_applications as ca')
            ->leftjoin('company_staffs as cs', 'cs.user_id', '=', 'ca.user_id')
            ->select('ca.meeting_status','ca.status','ca.is_completed',DB::raw('DATE_FORMAT(ca.completion_date, "%d %b,%Y") as completion_date'),'ca.ref_no','ca.id')
            ->where('cs.company_id',$id)
            //->where('ca.status','success')
            //->where('ca.meeting_status','done')
            ->get()->first();
        }
        $data = ($verified_application) ? $verified_application : 0;
        if($verified_application && $verified_application->is_completed ==1 && $verified_application->status=='success'){
            $message = "The company verfication process is completed. You can apply for cards."; 
        }elseif($verified_application && $verified_application->is_completed ==1 && $verified_application->status!='success'){
            $message = "The company verfication process is completed. Waiting for approval."; 
        }elseif($verified_application && $verified_application->is_completed ==0){
            $message = "The company verfication process is not completed. Please complete the process."; 
        }else{
            $message = "This is not verified company. Please fill the verification form.";
        }
        if($message){
            return response()->json(['success'=>2,'message'=>$message,'response' => $data], $this-> successStatus); 
        }else{
            return response()->json(['success'=>1,'message'=>$message,'response' => $data], $this-> successStatus); 
        }
        
        
    }
    public function editProfile() 
    { 
        $id = Auth::User()->id;
        $user_type = Auth::User()->user_type;
        $user = DB::table('cust_companies as cust')
            ->join('users as u', 'u.id', '=', 'cust.user_id')
            ->select('cust.*','u.first_name', 'u.last_name', 'u.email','u.phone','u.status','u.user_type')
            ->where('u.id',$id)
            ->where('u.user_type','company')
            ->get()->first();

        $logs = Activity::select(DB::raw("COUNT(*) as total_log"),DB::raw("(select COUNT(*) from activity_log where log_name='Login' and DATE(created_at) = CURRENT_DATE() AND causer_id='$id') as today_logs"))->where('log_name' , 'Login')->where('causer_id',$id)->get()->first(); 
        $last_log =  Activity::select('created_at')->where('log_name' , 'Login')->where('causer_id',$id)->get()->last(); //returns 'other-log';
        if($last_log){
            $logs['last_login'] =  Date("d F,Y h:i A",strtotime($last_log->created_at));; 
        }else{
            $logs['last_login'] =  ''; 
        }
    
        if($user){
            return response()->json(['success'=>1,'message'=>"",'response' => $user,'cards'=>'','logs'=>$logs], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"User not found.",'error'=>''], $this-> successStatus); 
        }
        
    } 

    public function updateProfile(Request $request) 
    { 
        $requested_data = $request->all();
        $id = Auth::User()->id;
        $user_type = Auth::User()->user_type;
         /* $user_data = array(
            'first_name'=>$request->first_name,
            'last_name'=>$request->last_name,
            
        );
        User::where('id',$id)->where('user_type',$user_type)->update($user_data);   */

        $data = array(
            'company_name'=>$request->company_name,
            'reg_no'=>$request->reg_no, 
            'company_phone'=>$request->company_phone,    
            'country_code'=>$request->country_code,        
            'address'=>$request->address,
            'city'=>$request->city,
            'post_code'=>$request->post_code,
            'country'=>$request->country
        );

        $update =  CustCompany::where('user_id',$id)->update($data);
        if($update==1){
            Activity('Profile')->withProperties($data)->log('Updated');
            return response()->json(['success'=>1,'message'=>"Profile updated successfully",'response' => $requested_data], $this-> successStatus); 
        }elseif($update==0){
            return response()->json(['success'=>1,'message'=>"Nothing changed.",'response' => $requested_data], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Something went wrong.",'error'=>'Something went wrong.'], $this-> successStatus); 
        }
        
    }
}
