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

class CustCompanyController extends Controller
{
    public $successStatus = 200;
    public function checkVerifiedCompanyDocs(){
        $id = Auth::User()->id;
        $user_type = Auth::User()->user_type;
        $verified_application = 0;
        if($user_type=='company'){
            $verified_application = DB::table('card_applications as ca')
            ->leftjoin('company_staffs as cs', 'cs.user_id', '=', 'ca.user_id')
            ->select(DB::raw("count(ca.id) as verified_application"))
            ->where('cs.company_id',$id)
            ->where('ca.status','success')
            ->where('ca.meeting_status','done')
            ->get()->first()->verified_application;
        }
        return response()->json(['success'=>1,'message'=>"",'response' => $verified_application], $this-> successStatus); 
        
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
    
        if($user){
            return response()->json(['success'=>1,'message'=>"",'response' => $user], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"User not found.",'error'=>''], 401); 
        }
        
    } 

    public function updateProfile(Request $request) 
    { 
        $id = Auth::User()->id;
        $user_type = Auth::User()->user_type;
         $user_data = array(
            'first_name'=>$request->first_name,
            'last_name'=>$request->last_name,
            
        );
        User::where('id',$id)->where('user_type',$user_type)->update($user_data);  

        $data = array(
            'company_name'=>$request->company_name,
            'reg_no'=>$request->reg_no, 
            'company_phone'=>$request->company_phone,           
            'address'=>$request->address,
            'city'=>$request->city,
            'post_code'=>$request->post_code,
            'country'=>$request->country,
        );

        $update =  CustCompany::where('user_id',$id)->update($data);
        if($update==1){
            return response()->json(['success'=>1,'message'=>"Profile updated successfully",'response' => "Profile updated successfully"], $this-> successStatus); 
        }elseif($update==0){
            return response()->json(['success'=>1,'message'=>"Nothing changed.",'response' => "Nothing changed."], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Something went wrong.",'error'=>'Something went wrong.'], 401); 
        }
        
    }
}
