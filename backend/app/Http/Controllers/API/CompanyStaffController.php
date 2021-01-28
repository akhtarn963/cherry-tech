<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB;
use App\User; 
use App\CompanyStaff; 
use Validator;
use Spatie\Activitylog\Models\Activity;
use Mail;
use App\Mail\CherryMailer;
use App\CustIndividual; 

class CompanyStaffController extends Controller
{
    public $successStatus = 200;

    public function get_staff( Request $request ) {

        $company_id = (Auth::User()->user_type=='super-admin') ? $request->company_id :Auth::User()->id;
        $staff = DB::table('company_staffs as s')
            ->join('users as u', 'u.id', '=', 's.user_id')
            ->select('s.*','u.first_name', 'u.last_name', 'u.email','u.phone','u.status','u.user_type',DB::raw("(select count(id) from assigned_cards where user_id=u.id AND company_id=$company_id) as count"),DB::raw("CONCAT(u.first_name,' ',u.last_name) as staff_name"))
            ->where('s.company_id',$company_id)
            ->having('count','<',2)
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

        $cards = DB::table('assigned_cards as ac')
        ->leftjoin('cards as c', 'ac.card_id', '=', 'c.id')
        ->leftJoin('top_ups as t', function($join)
            {                           
                $join->on('t.card_id', '=', 'ac.card_id')->where('t.status', 'success');
            })
        ->select('c.card_no',DB::raw("COALESCE(sum(t.amount),0) as top_up"),DB::raw("(select COALESCE(sum(amount),0) from top_ups where card_id=ac.card_id and status='success' and MONTH(updated_at) = MONTH(CURRENT_DATE()) ) as top_up_month"),DB::raw("0 as transfer_month"))
        ->where('ac.user_id',$id)
        ->where('ac.company_id',$company_id)
        ->groupby('c.id')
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
            return response()->json(['success'=>0,'message'=>"Something went wrong.",'error'=>'Something went wrong.'], $this-> successStatus); 
        }
        
    }

    public function createStaff(Request $request) 
    {
        $validator = Validator::make($request->all(), [  
            'first_name' => 'required', 
            'last_name' => 'required', 
            'phone' => 'required', 
            'user_type' => 'required', 
            'email' => 'required|email|unique:users|email', 
        ]);
        if ($validator->fails()) { 
            return response()->json(['success'=>0,'message'=>'','error'=>$validator->errors()], $this-> successStatus);            
        }

        try{
            $user_data = array(
                'first_name'=>$request->first_name,
                'last_name'=>$request->last_name,
                'email'=>$request->email,
                'phone'=>$request->phone,
                'password' => bcrypt('abc123')
            );

            if($request->user_type == "individual"){
                $user_data['user_type'] = "individual";
            }
            else{
                $user_data['user_type'] = "staff";
            }

            $user = User::create($user_data);
            if($request->user_type == "individual"){
                $user_data['user_id'] = $user->id;
                $CustIndividual = CustIndividual::create($user_data);
            }
            
            if($request->user_type == "company"){
                // $company_id = Auth::User()->id;
                $data = array(
                    'company_id'=>$request->user_id['id'],
                    'user_id'=>$user->id,
                );
                $create =  CompanyStaff::create($data);
            }

            Mail::to($request->email)
            ->send(new CherryMailer($user, 7));

            if($create){
                // Activity('Profile')->withProperties($data)->log('Updated');
                return response()->json(['success'=>1,'message'=>"Staff created successfully",'response' => "Staff created successfully"], $this-> successStatus); 
            }elseif($update==0){
                return response()->json(['success'=>1,'message'=>"Nothing changed.",'response' => "Nothing changed."], $this-> successStatus); 
            }else{
                return response()->json(['success'=>0,'message'=>"Something went wrong.",'error'=>'Something went wrong.'], $this-> successStatus); 
            }
        }
        catch(\Illuminate\Database\QueryException $e){
            return response()->json(['success'=>0,'message'=> $e->getMessage(),'error'=> $e->getMessage()], $this-> successStatus); 
        }
        
    }
    
}


