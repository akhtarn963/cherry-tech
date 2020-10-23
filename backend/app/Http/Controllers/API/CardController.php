<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Cards; 
use Illuminate\Support\Facades\Auth; 
use Validator;

class CardController extends Controller
{
    public $successStatus = 200;

    /** 
     * details api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function getRecords( Request $request ) {

        $cards = Cards::paginate($request->perPage);
        if ($request->has('status')) {
            $query->where('status', '=', $request->status);
        }       
        // Total Records 
            $countRecords = $cards->total();    

        $data =   (object) array();        

        foreach($cards as $key=>$value){
            $data->$key = $value;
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
}
