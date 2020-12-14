<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB;
use App\User; 
use App\CompanyStaff; 

class CompanyStaffController extends Controller
{
    public $successStatus = 200;

    public function get_staff( Request $request ) {

        $company_id = Auth::User()->id;
        $staff = DB::table('company_staffs as s')
            ->join('users as u', 'u.id', '=', 's.user_id')
            ->select('s.*','u.first_name', 'u.last_name', 'u.email','u.phone','u.status','u.user_type')
            ->where('s.company_id',$company_id)
           // ->where('u.user_type','individual')
            ->get();
            return response()->json(['success'=>1,'message'=>"",'response' => $staff], $this-> successStatus); 
     }

     public function get_staff_by_id( $id ) {

        $company_id = Auth::User()->id;
        $staff = DB::table('company_staffs as s')
            ->join('users as u', 'u.id', '=', 's.user_id')
            ->select('s.*','u.first_name', 'u.last_name', 'u.email','u.phone','u.status','u.user_type')
            ->where('s.company_id',$company_id)
            ->where('u.id',$id)
            ->get()->first();

        $applications = DB::table('card_applications as ca')
            ->leftjoin('company_cards as cc', 'cc.user_id', '=', 'ca.user_id')
            ->where('ca.user_id',$id)
            ->where('ca.application_type','company')
            ->where('ca.status','!=','reject')
            ->select('ca.*','cc.no_of_cards',DB::raw('DATE_FORMAT(ca.application_date, "%d %b,%Y") as application_date'))->get(); 

            return response()->json(['success'=>1,'message'=>"",'response' => $staff,'applications'=>$applications], $this-> successStatus); 
     }

     public function block_staff( $id ) {

       $data = array('status'=>'blocked');
       User::where('id',$id)->update($data);

        return response()->json(['success'=>1,'message'=>"Company Staff deleted successfully.",'response' => 'Company Staff deleted successfully.'], $this-> successStatus); 
     }

    public function updateStaff($id, Request $request) 
    { 
        $user_data = array(
            'first_name'=>$request->first_name,
            'last_name'=>$request->last_name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'country_code'=>$request->country_code,
        );

        $update = User::where('id', $id)->update($user_data);

        if($update==1){
            return response()->json(['success'=>1,'message'=>"Staff updated successfully",'response' => "Staff updated successfully"], $this-> successStatus); 
        }elseif($update==0){
            return response()->json(['success'=>1,'message'=>"Nothing changed.",'response' => "Nothing changed."], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Something went wrong.",'error'=>'Something went wrong.'], 401); 
        }
        
    }

    public function createStaff(Request $request) 
    {
        try{

            $user_data = array(
                'first_name'=>$request->first_name,
                'last_name'=>$request->last_name,
                'email'=>$request->email,
                'phone'=>$request->phone,
                'user_type'=> 'staff',
            );

            $user = User::create($user_data);
            
            $company_id = Auth::User()->id;
            $data = array(
                'company_id'=>$company_id,
                'user_id'=>$user->id,
            );

            $create =  CompanyStaff::create($data);
            if($create==1){
                // Activity('Profile')->withProperties($data)->log('Updated');
                return response()->json(['success'=>1,'message'=>"Staff created successfully",'response' => "Staff created successfully"], $this-> successStatus); 
            }elseif($update==0){
                return response()->json(['success'=>1,'message'=>"Nothing changed.",'response' => "Nothing changed."], $this-> successStatus); 
            }else{
                return response()->json(['success'=>0,'message'=>"Something went wrong.",'error'=>'Something went wrong.'], 401); 
            }
        }
        catch(\Illuminate\Database\QueryException $e){
            return response()->json(['success'=>0,'message'=> $e->getMessage(),'error'=> $e->getMessage()], 401); 
        }
        
    }
    
}


