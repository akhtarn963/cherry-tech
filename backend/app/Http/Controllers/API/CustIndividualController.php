<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\CustIndividual; 
use App\User; 
use App\CompanyStaff; 
use Illuminate\Support\Facades\Auth; 
use Validator;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;
use App\Exchangerate; 

class CustIndividualController extends Controller
{
    public $successStatus = 200;
    public $exchangeRate = 1;

    public $encode = '' ;
    public $key='' ;
    public $iv='';

    public function __construct()
    {
        $this->encode = config('app.enc_data.encode');
        $this->key = config('app.enc_data.key');
        $this->iv = config('app.enc_data.iv');
    }

    public function getCardBalance($cardNumber){
        $card_number = str_replace(' ','',$cardNumber);
        //echo $card_number;
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

        $encrypt = openssl_encrypt($card_number, $this->encode, $this->key,OPENSSL_RAW_DATA);
        //echo base64_encode($encrypt);
        $enc_card_number =  bin2hex($encrypt);
        //echo '---'. $enc_card_number;exit;
        $url = 'http://45.125.9.56/cherrytech/queryBalance';
        $payload = json_encode( array( "cardNumber"=> $enc_card_number) );

        $ch = curl_init( $url );
        # Setup request to send json via POST.        
        curl_setopt( $ch, CURLOPT_POSTFIELDS, $payload );
        curl_setopt( $ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
        # Return response instead of printing.
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
        # Send request.
        $response = curl_exec($ch);
        curl_close($ch);
        $result = json_decode($response);
        return $result->actualAmount;
    }
    public function editProfile() 
    { 
       //return  $this->getCardBalance('3776 8401 0277 933');exit;
        $id = Auth::User()->id;
        $user_type = Auth::User()->user_type;
        if($user_type=='staff'){
            $user = DB::table('company_staffs as cust')
            ->join('users as u', 'u.id', '=', 'cust.user_id')
            ->select('cust.*','u.first_name', 'u.last_name', 'u.email','u.phone','u.status','u.user_type')
            ->where('u.id',$id)
            ->where('u.user_type','staff')
            ->get()->first();
        }else{
            $user = DB::table('cust_individuals as cust')
            ->join('users as u', 'u.id', '=', 'cust.user_id')
            ->select('cust.*','u.first_name', 'u.last_name', 'u.email','u.phone','u.status','u.user_type')
            ->where('u.id',$id)
            ->where('u.user_type','individual')
            ->get()->first();
        }
        
        
        $cards = DB::table('assigned_cards as ac')
            ->join('cards as c', 'ac.card_id', '=', 'c.id')
            ->leftJoin('top_ups as t', function($join)
              {                           
                  $join->on('t.card_id', '=', 'ac.card_id')->where('t.status', 'success');
              })
            ->select('c.card_no',DB::raw("COALESCE(sum(t.amount_received),0) as top_up"),DB::raw("(select COALESCE(sum(amount_received),0) from top_ups where card_id=ac.card_id and status='success' and MONTH(updated_at) = MONTH(CURRENT_DATE()) ) as top_up_month"),DB::raw("0 as transfer_month"),DB::raw("0 as spending_month"))
            ->where('ac.user_id',$id)
            ->groupby('c.id')
            ->get();
        $exchangeRate = Exchangerate::get()->first()->hkdvalue;
        $cards_data=array();
        foreach($cards as $k=>$val){
            $cards_data[$k] = $val;
            $balance = $this->getCardBalance($val->card_no);
            $cards_data[$k]->balance_hkd = $balance;
            $cards_data[$k]->balance_usd = round($balance * $exchangeRate,2) ;
            $cards_data[$k]->top_up_month_hkd = round($val->top_up_month / $exchangeRate,2) ;
            $cards_data[$k]->transfer_month_hkd = round($val->transfer_month / $exchangeRate,2) ;
        }
        $logs = Activity::select(DB::raw("COUNT(*) as total_log"),DB::raw("(select COUNT(*) from activity_log where log_name='Login' and DATE(created_at) = CURRENT_DATE() AND causer_id='$id') as today_logs"))->where('log_name' , 'Login')->where('causer_id',$id)->get()->first(); 
        $last_log =  Activity::select('created_at')->where('log_name' , 'Login')->where('causer_id',$id)->get()->last(); //returns 'other-log';
        if($last_log){
            $logs['last_login'] =  Date("d F,Y h:i A",strtotime($last_log->created_at));; 
        }else{
            $logs['last_login'] =  ''; 
        }
       
        if($user){
            $user->image = '';
            return response()->json(['success'=>1,'message'=>"",'response' => $user,'cards'=>$cards_data,'logs'=>$logs,'exchangeRate'=>$exchangeRate], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"User not found.",'error'=>'User not found.'], $this-> successStatus); 
        }
        
    } 

    public function updateProfile(Request $request) 
    { 
        $requested_data = $request->all();
        $id = Auth::User()->id;
        $user_type = Auth::User()->user_type;
         $user_data = array(
            'first_name'=>$request->first_name,
            'last_name'=>$request->last_name,
        );
        User::where('id',$id)->where('user_type',$user_type)->update($user_data);  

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
            'perm_country'=>$request->perm_country
        );
        if($user_type=='staff'){
            $update =  CompanyStaff::where('user_id',$id)->update($data);
        }else{
            $update =  CustIndividual::where('user_id',$id)->update($data);
        }
        
        if($update==1){
            Activity('Profile')->withProperties($data)->log('Updated');
            return response()->json(['success'=>1,'message'=>"profile updated successfully!",'response' => $requested_data], $this-> successStatus); 
        }elseif($update==0){
            return response()->json(['success'=>1,'message'=>"Nothing changed",'response' => $requested_data], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Something went wrong",'error'=>'Something went wrong.'], $this-> successStatus); 
        }
        
    }
}
