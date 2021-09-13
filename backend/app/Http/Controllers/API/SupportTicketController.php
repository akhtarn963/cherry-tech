<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\SupportTicket; 
use Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\User; 
use Mail;
use App\Mail\CherryMailer;

class SupportTicketController extends Controller
{
    public $successStatus = 200;

    public function addSupportTicket(Request $request, SupportTicket $SupportTicket) 
    { 
        $user_id = Auth::User()->id;

        $validator = Validator::make($request->all(), [  
            'category' => 'required', 
            'comments' => 'required',
        ]);
        if ($validator->fails()) { 
                    return response()->json(['success'=>0,'message'=>$validator->errors(),'error'=>$validator->errors()], $this-> successStatus);            
                }                
                $input = $request->all(); 
                $input['user_id'] = $user_id;
                $ticket_id_q =   SupportTicket::latest()->take(1)->first();   
                if($ticket_id_q){
                    $ticket_id = $ticket_id_q->ticket_id;
                    $ticket_id_str = explode('-',$ticket_id);
                    ++$ticket_id_str[1] ;
                    $new_ticket_id = $ticket_id_str[0].'-'.str_pad($ticket_id_str[1],7,"0",STR_PAD_LEFT);
                    $input['ticket_id'] = $new_ticket_id;  
                }else{
                    $input['ticket_id'] = 'Ticket-0000001';
                }

                SupportTicket::create($input);

                $user = User::find($user_id);
                $user->ticket_id = $input['ticket_id'];
                $user->category = $request->category;
                $admin = "ops@cherrytech.sg";
                Mail::to($user->email)
                ->cc($admin)
                ->send(new CherryMailer($user, 21));

        return response()->json(['success'=>1,'message'=>"Support Ticket created successfully!",'response'=>"Support Ticket created successfully!",], $this-> successStatus); 
    }

    public function getSupportTicket(Request $request ) {

        $query = DB::table('support_tickets as st')
            ->Join('users as u', 'u.id', '=', 'st.user_id') 
            ->select('st.*','u.first_name','u.last_name','u.email');
            
            if ($request->has('status') && $request->status) {
                $query->where('st.status', '=', $request->status);
            }
            if ($request->has('category') && $request->category) {
                $query->where('st.category', '=', $request->category);
            }
            if ($request->has('ticket_id') && $request->ticket_id) {
                $query->where('st.ticket_id', '=', $request->ticket_id);
            }
            if ($request->has('sort') && $request->sort) {
                $sorting = json_decode($request->sort);
                $query->orderBy('updated_at', $sorting[0]->type);
            }else{
                $query->orderBy('updated_at', 'desc');
            }
        
        $supports = $query->paginate($request->perPage);       
        // Total Records 
        $countRecords = $supports->total();    

        $data =   (object) array();        
        $mids = [];
        foreach($supports as $key=>$value){
            $data->$key = $value;
            $data->$key->category = ucfirst($value->category);
            $data->$key->updated_at = Date("Y-m-d",strtotime($value->updated_at));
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

     public function viewSupportTicket( $id , Request $request) {
        // return $header = $request->header('Authorization');exit;
        $user_id = SupportTicket::where("id",$id)->first()->user_id;
        $ticket = DB::table('support_tickets as st')
                    ->leftJoin('users as u', 'u.id', '=', 'st.user_id') 
                    ->select('st.*','u.first_name', 'u.last_name', 'u.email')
                    ->where('st.id',$id)
                    ->groupBy('st.id')
                    ->get()->first();
    
        $ticket->updated_at = Date("Y-m-d",strtotime($ticket->updated_at));

        return response()->json(
            [
                'success'=>1,
                'message'=>"",                
                'response' => $ticket,
            ],             
            $this-> successStatus
        ); 
      }

      public function updateSupportTicket($id, Request $request) { 

            $data = array(
                'status'=>$request->status,
                'handled_by'=>$request->handled_by,
            );

            $ticket = SupportTicket::find($id);  

            $user_id = $ticket->user_id;  

            $update =  SupportTicket::where('id',$id)->update($data);  

            if($update==1){
                $user = User::find($user_id);
                $ticket->handled_by = $request->handled_by;
                $user->ticket_id = $request->ticket_id;
                $user->category = $request->category;
                if($request['status']=='close'){
                    Mail::to($user->email)
                    ->send(new CherryMailer($user, 20));
                }
                return response()->json(['success'=>1,'message'=>"Application status updated successfully",'response' => $user], $this-> successStatus); 
            }elseif($update==0){
                return response()->json(['success'=>1,'message'=>"Nothing changed.",'response' => "Nothing changed."], $this-> successStatus); 
            }else{
                return response()->json(['success'=>0,'message'=>"Something went wrong.",'error'=>'Something went wrong.'], $this-> successStatus); 
            }
            
        }

    //  public function updateSupportTicket($id,Request $request) 
    // { 
    //     $input = array('status'=>$request['status']); 

    //     TopUp::where('id',$id)->update($input);  
    //     $user_id = TopUp::where('id',$id)->get()->first()->user_id;  
    //     $user = User::where('id',$user_id)->get()->first();
    //     if($request['status']=='success'){
    //         Mail::to($user->email)
    //     ->send(new CherryMailer($user, 18));
    //     }
    //     if($request['status']=='failed'){
    //         Mail::to($user->email)
    //     ->send(new CherryMailer($user, 19));
    //     }
        
    //     return response()->json(['success'=>1,'message'=>"Top Up updated successfully!",'response'=>$user], $this-> successStatus); 
    // } 
}
