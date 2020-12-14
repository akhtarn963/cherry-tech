<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB;
use App\User; 
use App\CompanyStaff; 
use Spatie\Activitylog\Models\Activity;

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

        $cards = DB::table('company_assigned_cards as ac')
        ->leftjoin('cards as c', 'ac.card_id', '=', 'c.id')
        ->leftJoin('top_ups as t', function($join)
            {                           
                $join->on('t.card_id', '=', 'ac.card_id')->where('t.status', 'success');
            })
        ->select('c.card_no',DB::raw("COALESCE(sum(t.amount),0) as top_up"),DB::raw("(select COALESCE(sum(amount),0) from top_ups where card_id=ac.card_id and status='success' and MONTH(updated_at) = MONTH(CURRENT_DATE()) ) as top_up_month"),DB::raw("0 as transfer_month"))
        ->where('ac.user_id',$id)
        ->where('ac.company_id',$company_id)
        ->get();
        
        $logs = Activity::select(DB::raw("COUNT(*) as total_log"),DB::raw("(select COUNT(*) from activity_log where log_name='Login' and DATE(created_at) = CURRENT_DATE() AND causer_id='$id') as today_logs"))->where('log_name' , 'Login')->where('causer_id',$id)->get()->first(); 
        $last_log =  Activity::select('created_at')->where('log_name' , 'Login')->where('causer_id',$id)->get()->last(); //returns 'other-log';
        if($last_log){
            $logs['last_login'] =  Date("d F,Y h:i A",strtotime($last_log->created_at));; 
        }else{
            $logs['last_login'] =  ''; 
        }
            return response()->json(['success'=>1,'message'=>"",'response' => $staff,'cards'=>$cards,'logs'=>$logs], $this-> successStatus); 
     }

     public function block_staff( $id ) {

       $data = array('status'=>'blocked');
       User::where('id',$id)->update($data);

        return response()->json(['success'=>1,'message'=>"Company staff member is blocked.",'response' => 'Company staff member is blocked.'], $this-> successStatus); 
     }
}


