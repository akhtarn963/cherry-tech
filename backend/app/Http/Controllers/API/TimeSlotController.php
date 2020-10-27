<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\TimeSlot; 
use Illuminate\Support\Facades\Auth; 
use Validator;

class TimeSlotController extends Controller
{
    public $successStatus = 200;

    /** 
     * details api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function addTimeslot(Request $request, TimeSlot $timeslot) 
    { 
        $validator = Validator::make($request->all(), [  
            'time_from' => 'required', 
            'time_to' => 'required',
        ]);
        if ($validator->fails()) { 
                    return response()->json(['status'=>'error','error'=>$validator->errors()], 401);            
                }                
                $input = $request->all(); 
                TimeSlot::create($input); 
        return response()->json(['status'=>'success','response'=>"Time Slot created successfully!",], $this-> successStatus); 
    }

    public function getRecords( Request $request ) {

        $timeslots = TimeSlot::paginate($request->perPage);
        if ($request->has('status')) {
            $query->where('status', '=', $request->status);
        }       
        // Total Records 
            $countRecords = $timeslots->total();    

        $data =   (object) array();        

        foreach($timeslots as $key=>$value){
            $data->$key = $value;
            $data->$key->days = 'Monday - Friday';
            $data->$key->time_from = date('h:i A', strtotime($value['time_from']));
            $data->$key->time_to = date('h:i A', strtotime($value['time_to']));
            $data->$key->action = ''; 
        }

        return response()->json(
            [
                'status'=>'success',
                'response' => $data,
                'countRecords'=>$countRecords,
            ],             
            $this-> successStatus
        ); 
     }

     public function getTimeslot($id) 
    { 
        $timeslot = TimeSlot::find($id); 
        if($timeslot){
            return response()->json(['status'=>'success','response' => $timeslot], $this-> successStatus); 
        }else{
            return response()->json(['status'=>'error','error'=>'Timeslot not found.'], 401); 
        }
        
    } 

    public function updateTimeslot($id, Request $request) 
    { 
        $data = $request->all(); 
        $update =  TimeSlot::where('id',$id)->update($data);  
        if($update==1){
            return response()->json(['status'=>'success','response' => "Time Slot updated successfully"], $this-> successStatus); 
        }elseif($update==0){
            return response()->json(['status'=>'success','response' => "Nothing changed."], $this-> successStatus); 
        }else{
            return response()->json(['status'=>'error','error'=>'Something went wrong.'], 401); 
        }
        
    }

    public function deleteTimeslot($id) 
    { 
        $timeslot = TimeSlot::find($id);
       $delete =  $timeslot->delete();
        if($delete){
            return response()->json(['status'=>'success','response' => "Time Slot deleted successfully"], $this-> successStatus); 
        }else{
            return response()->json(['status'=>'error','error'=>'Something went wrong.'], 401); 
        }
        
    }

}
