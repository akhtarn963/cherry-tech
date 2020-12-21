<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\TopUp; 
use App\Cards; 
use App\AssignedCards; 
use Validator;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public $successStatus = 200;

    public function get_reports(Request $request) 
    {         
        $report_type = $request->report_type;
        $data = '';
        if($report_type=='topup'){
            $data = $this->get_top_up_report($request);
        }elseif($report_type=='transfer'){
            $data = $this->get_transfer_report($request);
        }elseif($report_type=='all'){
            $data = $this->get_all_transaction_report($request);
        }elseif($report_type=='statement'){
            $data = $this->get_statement_report($request);
        }
        
        if($data){
            return response()->json(
                [
                    'success'=>1,
                    'message'=>"",                
                    'response' => $data
                ],             
                $this-> successStatus
            ); 
        }else
        {
            return response()->json(['success'=>0,'message'=>"No Report found.",'response'=>''], $this-> successStatus);  
        }

    } 

    public function get_top_up_report( Request $request ) {
        $user_id = (Auth::User()->user_type!='super-admin') ? Auth::User()->id : $request->user_id;
        $user_type = Auth::User()->user_type;
        $from_date = date("Y-m-d",strtotime($request->from_date));
        $to_date = date("Y-m-d",strtotime($request->to_date));
        $card_id = $request->card_id;

        $query = DB::table('top_ups as tu') 
                    ->leftJoin('cards as c', 'c.id', '=', 'tu.card_id')                     
                    ->select('tu.*','c.card_no',DB::raw("Date(tu.updated_at) as date"))
                    ->where('tu.user_id',$user_id)
                    ->whereBetween('tu.updated_at', [$from_date, $to_date]);
                    if($card_id!='all'){
                        $query->where('tu.card_id',$card_id);
                    }
            $data = $query->get();

        return $data;
     }

     public function get_transfer_report( Request $request ) {
        $user_id = (Auth::User()->user_type!='super-admin') ? Auth::User()->id : $request->user_id;
        $user_type = Auth::User()->user_type;
        $from_date = date("Y-m-d",strtotime($request->from_date));
        $to_date = date("Y-m-d",strtotime($request->to_date));
        $card_id = $request->card_id;
        return '';  
     }

     public function get_all_transaction_report( Request $request ) {
        $user_id = (Auth::User()->user_type!='super-admin') ? Auth::User()->id : $request->user_id;
        $user_type = Auth::User()->user_type;
        $from_date = date("Y-m-d",strtotime($request->from_date));
        $to_date = date("Y-m-d",strtotime($request->to_date));
        $card_id = $request->card_id;

        $query = DB::table('top_ups as tu') 
                    ->leftJoin('cards as c', 'c.id', '=', 'tu.card_id')                     
                    ->select('tu.*','c.card_no',DB::raw("Date(tu.updated_at) as date"))
                    ->where('tu.user_id',$user_id)
                    ->whereBetween('tu.updated_at', [$from_date, $to_date]);
                    if($card_id!='all'){
                        $query->where('tu.card_id',$card_id);
                    }
            $data = $query->get();

        return $data;
     }

     public function get_statement_report( Request $request ) {
        $user_id = (Auth::User()->user_type!='super-admin') ? Auth::User()->id : $request->user_id;
        $user_type = Auth::User()->user_type;
        $from_date = date("Y-m-d",strtotime($request->from_date));
        $to_date = date("Y-m-d",strtotime($request->to_date));
        $card_id = $request->card_id;
        return '';  
     }


     public function get_graphs_data(){
        $user_id = Auth::User()->id;
        $user_type = Auth::User()->id;
        $from_date = date("Y-m-d",strtotime("-1 month"));
        $to_date = date("Y-m-d");
        $topUp = DB::table('top_ups as tu')                    
                    ->select('tu.*',DB::raw("date(tu.updated_at) as updated_at"))
                    ->where('tu.user_id',$user_id)
                    ->where('tu.status','success')
                    ->whereBetween('tu.updated_at', [$from_date, $to_date])
                   ->get();
        $top_up = [];
        foreach($topUp as $key=>$val){
            $top_up[] = array('date'=>$val->updated_at,'amount'=>$val->amount);
        }
        $data =   (object) array();        
        $data->top_up = $top_up;
        $data->spending = array('date'=>$from_date,'amount'=>0);
        $data->transfer = array('date'=>$from_date,'amount'=>0);
        $data->start_date = date("d M Y",strtotime($from_date));
            return response()->json(
                [
                    'success'=>1,
                    'message'=>"",                
                    'response' => $data
                ],             
                $this-> successStatus
            ); 
     }


}
