<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\TopUp; 
use App\Cards; 
use App\User; 
use App\AssignedCards; 
use App\Exchangerate;
use Validator;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;
use Spatie\MediaLibrary\Models\Media;
use Mail;
use App\Mail\CherryMailer;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use App\Exports\TopupDataExport;

class TopUpController extends Controller
{
    public $successStatus = 200;

    public function customer_cards() 
    { 
        $user_id = Auth::User()->id;
        $user_type = Auth::User()->user_type;

        $cards = DB::table('assigned_cards as ac')
            ->join('cards as c', 'ac.card_id', '=', 'c.id')
            ->select('c.id','c.card_no')
            ->where('ac.user_id',$user_id)
            ->get();
        
        if($cards){
            return response()->json(['success'=>1,'message'=>"",'response' => $cards], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"No Card found.",'error'=>'No card found.'], $this-> successStatus); 
        }
        
    } 

    public function topup_request(Request $request) 
    {         
        $user_type = Auth::User()->user_type;
        if($user_type=='super-admin'){
            $user_id = AssignedCards::where('card_id',$request->card_id)->get()->first()->user_id;
        }else{
            $user_id = Auth::User()->id;
        }

        $input = $request->all(); 
        $input['user_id'] = $user_id;
        $topup = TopUp::create($input);
        Activity('TopUp')->withProperties($input)->log('TopUp request');
        /* if ($request->file()  &&  $request->file('transaction_snap') && $request->file('transaction_snap')->isValid()) {
            $media = Media::whereName('transaction_snap')->where('model_id', $topup->card_id)->first();
            if($media)
                $media->delete();
            $card = Cards::find($topup->card_id);
            $card->addMediaFromRequest('transaction_snap')->usingName('transaction_snap')->toMediaCollection('documents'); 
        } */   
        $user = User::where('id',$user_id)->get()->first();
        Mail::to('ops@cherrytech.sg')
        ->send(new CherryMailer($user, 22));
        return response()->json(['success'=>1,'message'=>"Top Up request is sent successfully!",'response'=>"Top Up request is sent successfully!",], $this-> successStatus); 
    } 

    public function hasTransMedia($card_id) 
    { 
        $card = Cards::find($card_id);
        if($card->hasMedia("documents")){
            return response()->json(['success'=>1,'message'=>"One Transaction record screenshot found!",'response'=>"One Transaction record screenshot found!",], $this-> successStatus); 
        }
        else{
            return response()->json(['success'=>0,'message'=>"No Transaction record screenshot found!",'response'=>"No Transaction record screenshot found!",], $this-> successStatus); 
        }
    } 

    public function topup_update($id,Request $request) 
    { 
        $input = array('status'=>$request['status']); 

        TopUp::where('id',$id)->update($input);  
        $user_id = TopUp::where('id',$id)->get()->first()->user_id;  
        $user = User::where('id',$user_id)->get()->first();
        if($request['status']=='success'){
            Mail::to($user->email)
        ->send(new CherryMailer($user, 18));
        }
        if($request['status']=='failed'){
            Mail::to($user->email)
        ->send(new CherryMailer($user, 19));
        }
        
        return response()->json(['success'=>1,'message'=>"Top Up updated successfully!",'response'=>$user], $this-> successStatus); 
    } 
    public function get_top_ups() 
    { 
        $user_id = Auth::User()->id;

        $cards = DB::table('top_ups as tu')
            ->leftjoin('cards as c', 'tu.card_id', '=', 'c.id')
            ->select('tu.*','c.card_no')
            ->where('tu.user_id',$user_id)
            ->get();
        
        if($cards){
            return response()->json(['success'=>1,'message'=>"",'response' => $cards], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"No Top Up found.",'error'=>'No top up found.'], $this-> successStatus); 
        }        
    } 

    public function top_up_list( Request $request ) {

        $query = DB::table('top_ups as tu')
            ->Join('users as u', 'u.id', '=', 'tu.user_id')   
            ->leftJoin('cards as c', 'c.id', '=', 'tu.card_id')
            /* ->leftJoin('media as m', function($join){
                $join->on('m.model_id', '=', 'tu.user_id');
                $join->where('m.model_type', '=', 'App\User');
            }) */
            ->select('tu.*','u.first_name', 'u.last_name', 'c.card_no');
            
            if ($request->has('status') && $request->status) {
                $query->where('tu.status', '=', $request->status);
            }
            if ($request->has('sort') && $request->sort) {
                $sorting = json_decode($request->sort);
                $query->orderBy('created_at', $sorting[0]->type);
            }else{
                $query->orderBy('created_at', 'desc');
            }
        
        $topups = $query->paginate($request->perPage);       
        // Total Records 
        $countRecords = $topups->total();    

        $data =   (object) array();        
        $mids = [];
        $exchangeRate = Exchangerate::skip(1)->take(1)->get()->first()->hkdvalue;
        foreach($topups as $key=>$value){
            $data->$key = $value;
            $data->$key->amounthkd = strval(round($value->amount_received * $exchangeRate,2));
            $data->$key->payment_method = ucfirst($value->payment_method);
            $data->$key->currency = strtoupper($value->currency);
            $data->$key->request_date = Date("Y-m-d",strtotime($value->created_at));
            /* if(!in_array($value->mid, $mids)){
                $mids[] = $value->mid;
                $data->$key->transaction_snap = url('/storage/'.$value->mid.'/'.$value->file_name);
            }
            else{
                $data->$key->transaction_snap = '';
            } */

            $data->$key->action = ''; 
        }

        return response()->json(
            [
                'success'=>1,
                'message'=>"",
                
                'response' => $data,
                'countRecords'=>$countRecords,
            ],             
            $this-> successStatus
        ); 
     }

    public function edit_top_up($id) 
    { 
        $cards = DB::table('top_ups as tu')
            ->leftjoin('cards as c', 'tu.card_id', '=', 'c.id')
            ->select('tu.*','c.card_no')
            ->where('tu.id',$id)
            ->get()->first();
        
        if($cards){
            return response()->json(['success'=>1,'message'=>"",'response' => $cards], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"No Top Up found.",'error'=>'No Top Up found.'], $this-> successStatus); 
        }        
    }

    public function card_top_up($id) 
    { 
        $cards = Cards::where('id',$id)->get()->first();
        $topUps = TopUp::where('card_id',$id)->get();
        $cards['top_ups'] = $topUps;
        
        if($cards){
            return response()->json(['success'=>1,'message'=>"",'response' => $cards], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"No Top Up found.",'error'=>'No Top Up found.'], $this-> successStatus); 
        }        
    }

    public function export_topup_data() 
    { 
        return Excel::download(new TopupDataExport, 'topup_fiat_data.xlsx');
    }
}
