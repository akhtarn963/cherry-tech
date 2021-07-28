<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Cards; 
use App\AssignedCards; 
use App\User; 
use Illuminate\Support\Facades\Auth; 
use Validator;
use App\Exports\DataExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DataImport;
use Illuminate\Support\Facades\DB;
use Mail;
use App\Mail\CherryMailer;

class CardController extends Controller
{
    public $successStatus = 200;

    /** 
     * Cards api 
     * 
     * @return \Illuminate\Http\Response 
     */ 

    public function card_already_exists(Request $request){
        $card_no =$request->card_no;
        if(isset($request->card_id)){
            $card = Cards::where('card_no',$card_no)->where('id', '<>', $request->card_id)->get()->first();
        }
        else{
            $card = Cards::where('card_no',$card_no)->get()->first(); 
        }
        if($card) {
            return response()->json(['success'=>0,'message'=>'Card number already exists, use another!','response'=>''], $this-> successStatus); 
        } else{
            return response()->json(['success'=>1,'message'=>'Card number does no exist','response' => ''], $this->successStatus);  
        }
    }
    public function addCard(Request $request, Cards $card) 
    { 
        $validator = Validator::make($request->all(), [  
            'card_no' => 'required',  
            //'status' =>'required',        
            'expiry_date' => 'required', 
        ]);
        if ($validator->fails()) { 
                    return response()->json(['success'=>0,'message'=>$validator->errors(),'error'=>$validator->errors()], $this-> successStatus);            
                }                
                $input = $request->all(); 
                $input['status'] = 'active';
                Cards::create($input); 
        return response()->json(['success'=>1,'message'=>"Card created successfully!",'response'=>"Card created successfully!",], $this-> successStatus); 
    }
    public function getRecords( Request $request ) {

        //$query = Cards::query();
        $query = DB::table('cards as c')
        ->leftjoin('assigned_cards as ac', 'ac.card_id', '=', 'c.id')
        ->leftjoin('users as u', 'u.id', '=', 'ac.user_id')
        ->select('c.*',DB::raw("IF(ac.user_id,CONCAT(u.first_name,' ',u.last_name),'Not Assigned') as assigned_to"));
        if ($request->has('status') && $request->status) {
            $query->where('c.status', '=', $request->status);
        }
        $cards = $query->paginate($request->perPage);       
        // Total Records 
            $countRecords = $cards->total();    

        $data =   (object) array();        

        foreach($cards as $key=>$value){
            $data->$key = $value;
            //$data->key->assigned_to = ($value->assigned_to) ? $value->assigned_to: 'Not Assigned';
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

     public function getCard($id) 
    { 
        $card = Cards::find($id); 
        if($card){
            return response()->json(['success'=>1,'message'=>"",'response' => $card], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Card not found.",'error'=>'Card not found.'], $this-> successStatus); 
        }
        
    } 

    public function updateCard($id, Request $request) 
    { 
        $data = $request->all(); 
        $update =  Cards::where('id',$id)->update($data);  
        if($update==1){
            $isAssinged = AssignedCards::where('card_id',$id)->exists();
            if($isAssinged){
                $card = Cards::find($id);
                $user_id = AssignedCards::where('card_id',$id)->get()->first()->user_id;  
                $user = User::find($user_id);
                $user->remarks = $request->remarks;
                $user->last_four_digits = substr($card->card_no, -4);
                // send email
                if($request->status=='freezed'){
                Mail::to($user->email)
                ->send(new CherryMailer($user, 16));
                } 
                if($request->status=='blocked'){
                    Mail::to($user->email)
                    ->send(new CherryMailer($user, 17));
                    }// second param is the template id, 3rd param is status
            }
            return response()->json(['success'=>1,'message'=>"Card updated successfull",'response' => $data], $this-> successStatus); 
        }elseif($update==0){
            return response()->json(['success'=>1,'message'=>"Nothing changed.",'response' => $data], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Something went wrong.",'error'=>'Something went wrong.'], $this-> successStatus); 
        }        
    }

    public function deleteCard($id) 
    { 
        //$card = Cards::find($id);
       $delete =  DB::table('cards')->where('id',$id)->delete();
        if($delete){
            return response()->json(['success'=>1,'message'=>"Card deleted successfull",'response' => "Card deleted successfully"], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Something went wrong",'error'=>'Something went wrong.'], $this-> successStatus); 
        }
        
    }

    public function export() 
    {
       return Excel::download(new DataExport, 'cards.xlsx');
       //Excel::store(new DataExport, 'cards.xlsx');
    }

    public function import(Request $request) 
    {
        try{
            Excel::import(new DataImport, $request->file('cards'));        
            return response()->json(['success'=>1,'message'=>"Cards imported successfully",'response' => "Cards imported successfully"], $this-> successStatus); 
        }
        catch (\Maatwebsite\Excel\Validators\ValidationException $failures)
        {
            return response()->json(['success'=>0,'message'=>"Failes",'error' =>$failures ], $this-> successStatus); 
        }
    }

    public function updateCardStatus($id, Request $request) 
    { 
        $data = $request->all(); 
        $update =  Cards::where('id',$id)->update($data);  
        if($update==1){
            $card = Cards::find($id);
            $user_id = AssignedCards::where('card_id',$id)->get()->first()->user_id;  
            $user = User::find($user_id);
            $user->remarks = $request->remarks;
            $user->last_four_digits = substr($card->card_no, -4);
            // send email
            if($request->status=='freezed'){
            Mail::to($user->email)
            ->send(new CherryMailer($user, 16));
            } 
            if($request->status=='blocked'){
                Mail::to($user->email)
                ->send(new CherryMailer($user, 17));
                }// second param is the template id, 3rd param is status
            return response()->json(['success'=>1,'message'=>"Card updated successfull",'response' => $data], $this-> successStatus); 
        }elseif($update==0){
            return response()->json(['success'=>1,'message'=>"Nothing changed.",'response' => $data], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Something went wrong.",'error'=>'Something went wrong.'], $this-> successStatus); 
        }        
    }

}
