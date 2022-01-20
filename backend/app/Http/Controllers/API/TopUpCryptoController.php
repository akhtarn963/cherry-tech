<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\TopUpCrypto; 
use App\Cards; 
use App\User; 
use App\AssignedCards; 
use Validator;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;
use Spatie\MediaLibrary\Models\Media;
use Mail;
use App\Mail\CherryMailer;
use App\Exchangerate; 
use Carbon\Carbon;
use App\Exports\CryptoDataExport;
use Maatwebsite\Excel\Facades\Excel;

class TopUpCryptoController extends Controller
{
    public $successStatus = 200;
    public $exchangeRate = 1;

    public function crypto_topup_request(Request $request) 
    {         
        $user_type = Auth::User()->user_type;
        if($user_type=='super-admin'){
            $user_id = AssignedCards::where('card_id',$request->card_id)->get()->first()->user_id;
        }else{
            $user_id = Auth::User()->id;
        }

        $tz = date("Y-m-d H:i:s");
        $date = Carbon::createFromFormat('Y-m-d H:i:s', $tz, 'UTC');      
        $date->setTimezone('Asia/Singapore');

        $input = $request->all(); 
        $input['user_id'] = $user_id;
        $input['sgt_time'] = $date;
        //$input['updated_at'] = $date;
        $topup = TopUpCrypto::create($input);
        Activity('CryptoTopUp')->withProperties($input)->log('Crypto TopUp request'); 
        $user = User::where('id',$user_id)->get()->first();
        ////
        $this->exchangeRate = Exchangerate::skip(1)->take(1)->get()->first()->hkdvalue;
        //////////
        $user->type = $request->type;
        $user->crypto_network = $request->crypto_network;
        $user->receiving_address = $request->receiving_address;
        $user->amount = $request->amount;
        $user->service_charge = $request->service_charge;
        $user->service_charges_value = $request->service_charges_value;
        $user->amount_received = $request->amount_received;
        $user->amount_received_usd = $request->amount_received_usd;
        $user->transaction_hash = $request->transaction_hash;
        $user->sending_wallet_address = $request->sending_wallet_address;
        $user->card_number = Cards::where('id',$request->card_id)->get()->first()->card_no;
        // notify to admin
        Mail::to('ops@cherrytech.sg')
        ->send(new CherryMailer($user, 24));//
        //notify to user
        Mail::to($user->email)
        ->send(new CherryMailer($user, 23));
        return response()->json(['success'=>1,'message'=>"Crypto Top Up request is sent successfully!",'response'=>"",], $this-> successStatus); 
    }

    public function get_saved_addresses(Request $request) 
    {         
        $user_type = Auth::User()->user_type;
        $user_id = Auth::User()->id;

        $topup = TopUpCrypto::select('name',DB::raw("sending_wallet_address as address"))->where("is_saved",1)->where('user_id',$user_id)->get();
        return response()->json(['success'=>1,'message'=>"",'response'=>$topup,], $this-> successStatus); 
    }

    public function topup_update($id,Request $request) 
    { 
        $tz = date("Y-m-d H:i:s");
        $date = Carbon::createFromFormat('Y-m-d H:i:s', $tz, 'UTC');      
        $date->setTimezone('Asia/Singapore');

        if($request['verification_status']){
            $input = array(
                'verification_status'=>$request['verification_status'],
                'reason'=>$request['reason'],
                //'updated_at'=>$date
            ); 
        }
        if($request['top_up_status']){
            $input = array(
                'top_up_status'=>$request['top_up_status'],
                'reason'=>$request['reason'],
                //'updated_at'=>$date
            ); 
        }
        TopUpCrypto::where('id',$id)->update($input);  
        $user_id = TopUpCrypto::where('id',$id)->get()->first()->user_id;  
        $user = User::where('id',$user_id)->get()->first();
        if($request['verification_status']=='verified'){
            Mail::to($user->email)
        ->send(new CherryMailer($user, 25));
        }
        if($request['verification_status']=='rejected'){
            $user->remarks = $request['reason'];
            Mail::to($user->email)
        ->send(new CherryMailer($user, 26));
        } 
        if($request['top_up_status']=='Completed'){
            Mail::to($user->email)
        ->send(new CherryMailer($user, 27));
        }
        
        return response()->json(['success'=>1,'message'=>"Crypto Top Up updated successfully!",'response'=>$input], $this-> successStatus); 
    }

    public function get_crypto_top_ups() 
    { 
        $user_id = Auth::User()->id;

        $cards = DB::table('top_up_cryptos as tu')
            ->leftjoin('cards as c', 'tu.card_id', '=', 'c.id')
            ->select('tu.*','c.card_no')
            ->where('tu.user_id',$user_id)
            ->get();
        
        if($cards){
            return response()->json(['success'=>1,'message'=>"",'response' => $cards], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"No Crypto Top Up found.",'error'=>'No Crypto top up found.'], $this-> successStatus); 
        }        
    }

    public function crypto_top_up_list( Request $request ) {

        $query = DB::table('top_up_cryptos as tu')
            ->Join('users as u', 'u.id', '=', 'tu.user_id')   
            ->leftJoin('cards as c', 'c.id', '=', 'tu.card_id')
            ->select('tu.*','u.first_name', 'u.last_name', 'c.card_no');
            
            if ($request->has('crypto_network') && $request->crypto_network) {
                $query->where('tu.crypto_network', '=', $request->crypto_network);
            }
            if ($request->has('verification_status') && $request->verification_status) {
                $query->where('tu.verification_status', '=', $request->verification_status);
            }
            if ($request->has('top_up_status') && $request->top_up_status) {
                $query->where('tu.top_up_status', '=', $request->top_up_status);
            }
            if ($request->has('sort') && $request->sort) {
                $sorting = json_decode($request->sort);
                $query->orderBy('sgt_time', $sorting[0]->type);
            }else{
                $query->orderBy('sgt_time', 'desc');
            }
        
        $topups = $query->paginate($request->perPage);       
        // Total Records 
        $countRecords = $topups->total();    

        $data =   (object) array();        
        $mids = [];
        $this->exchangeRate = Exchangerate::skip(1)->take(1)->get()->first()->hkdvalue;
        foreach($topups as $key=>$value){
            $data->$key = $value;
            //$data->$key->payment_method = ucfirst($value->payment_method);
            //$data->$key->currency = strtoupper($value->currency);
            $data->$key->amount_received_hkd = round($value->amount_received_usd * $this->exchangeRate,2) ;
            $data->$key->request_date = Date("Y-m-d H:i:s",strtotime($value->created_at));
            $data->$key->v_action = ''; 
            $data->$key->action = ''; 
        }

        return response()->json(
            [
                'success'=>1,
                'message'=>$this->exchangeRate,                
                'response' => $data,
                'countRecords'=>$countRecords,
            ],             
            $this-> successStatus
        ); 
     }

     public function export_crypto_data() 
    { 
        return Excel::download(new CryptoDataExport, 'crypto_data.xlsx');
    }

    
}
