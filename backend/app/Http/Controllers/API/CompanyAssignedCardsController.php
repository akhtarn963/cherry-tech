<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth; 
use Validator;
use Illuminate\Support\Facades\DB;
use App\User; 
use App\Cards; 
use App\AssignedCards; 
use App\CompanyAssignedCards; 

class CompanyAssignedCardsController extends Controller
{
    public $successStatus = 200;
    
    public function get_company_cards() {

        $company_id = Auth::User()->id;
        $company_cards = DB::table('assigned_cards as ac')
        ->leftjoin('cards as c', 'ac.card_id', '=', 'c.id')        
        ->leftjoin('company_staffs as cs', 'ac.user_id', '=', 'cs.user_id')
        ->leftjoin('company_assigned_cards as cac', 'ac.user_id', '=', 'cac.user_id')
        ->leftjoin('users as u', 'u.id', '=', 'cac.user_id')
        ->select('c.card_no',DB::raw("IF(cac.user_id,CONCAT(u.first_name,' ',u.last_name),'Not Assigned') as assigned_to"),'cac.user_id')
        ->where('cs.company_id',$company_id)
        ->get();
        
        return response()->json(
            [
                'success'=>1,
                'message'=>"",                
                'response' => $company_cards,
            ],             
            $this-> successStatus
        ); 
     }
}
