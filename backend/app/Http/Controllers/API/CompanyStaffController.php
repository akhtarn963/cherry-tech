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

        return response()->json(['success'=>1,'message'=>"Company staff member is blocked.",'response' => 'Company staff member is blocked.'], $this-> successStatus); 
     }
}


