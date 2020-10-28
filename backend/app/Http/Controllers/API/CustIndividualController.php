<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\CustIndividual; 
use App\User; 
use Illuminate\Support\Facades\Auth; 
use Validator;
use Illuminate\Support\Facades\DB;

class CustIndividualController extends Controller
{
    public $successStatus = 200;
    public function editProfile() 
    { 
        $id = Auth::User()->ref_model_id;
        $user = DB::table('cust_individuals as cust')
            ->join('users as u', 'u.ref_model_id', '=', 'cust.id')
            ->select('cust.*','u.first_name', 'u.last_name', 'u.email','u.phone','u.status','u.user_type')
            ->where('cust.id',$id)
            ->where('u.user_type','individual')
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
            'birth_date'=>$request->birth_date,
            'gender'=>$request->gender,
            'present_address'=>$request->present_address,
            'present_city'=>$request->present_city,
            'present_post_code'=>$request->present_post_code,
            'present_country'=>$request->present_country,
            'perm_address'=>$request->perm_address,
            'perm_city'=>$request->perm_city,
            'perm_post_code'=>$request->perm_post_code,
            'perm_country'=>$request->perm_country,
        );

        $update =  CustIndividual::where('id',$id)->update($data);
        if($update==1){
            return response()->json(['status'=>'success','response' => "Profile updated successfully"], $this-> successStatus); 
        }elseif($update==0){
            return response()->json(['status'=>'success','response' => "Nothing changed."], $this-> successStatus); 
        }else{
            return response()->json(['status'=>'error','error'=>'Something went wrong.'], 401); 
        }
        
    }
}
