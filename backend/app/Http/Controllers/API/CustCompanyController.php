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
    public function editProfile() 
    { 
        $id = Auth::User()->ref_model_id;
        $user = DB::table('cust_companies as cust')
            ->join('users as u', 'u.ref_model_id', '=', 'cust.id')
            ->select('cust.*','u.first_name', 'u.last_name', 'u.email','u.phone','u.status','u.user_type')
            ->where('cust.id',$id)
            ->where('u.user_type','company')
            ->get()->first();
        if($user){
            return response()->json(['status'=>'success','response' => $user], $this-> successStatus); 
        }else{
            return response()->json(['status'=>'error','error'=>'User not found.'], 401); 
        }
        
    } 

    public function updateProfile(Request $request) 
    { 
        $id = Auth::User()->ref_model_id;
        $user_type = Auth::User()->user_type;
         $user_data = array(
            'first_name'=>$request->first_name,
            'last_name'=>$request->last_name,
            
        );
        User::where('ref_model_id',$id)->where('user_type',$user_type)->update($user_data);  

        $data = array(
            'company_name'=>$request->company_name,
            'reg_no'=>$request->reg_no, 
            'company_phone'=>$request->company_phone,           
            'address'=>$request->address,
            'city'=>$request->city,
            'post_code'=>$request->post_code,
            'country'=>$request->country,
        );

        $update =  CustCompany::where('id',$id)->update($data);
        if($update==1){
            return response()->json(['status'=>'success','response' => "Profile updated successfully"], $this-> successStatus); 
        }elseif($update==0){
            return response()->json(['status'=>'success','response' => "Nothing changed."], $this-> successStatus); 
        }else{
            return response()->json(['status'=>'error','error'=>'Something went wrong.'], 401); 
        }
        
    }
}
