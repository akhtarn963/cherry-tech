<?php

namespace App\Http\Controllers\API;

use App\CompanyAssignedCards;
use App\Http\Controllers\Controller;
use App\Mail\CherryMailer;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Mail;
use Validator;

class CompanyAssignedCardsController extends Controller
{
    public $successStatus = 200;

    public function get_company_cards()
    {

        $company_id = Auth::User()->id;
        $company_cards = DB::table('assigned_cards as ac')
            ->leftjoin('cards as c', 'ac.card_id', '=', 'c.id')
        //->leftjoin('company_staffs as cs', 'ac.user_id', '=', 'cs.user_id')
        //->leftjoin('company_assigned_cards as cac', 'cac.card_id', '=', 'ac.card_id')
            ->leftjoin('users as u', 'u.id', '=', 'ac.user_id')
            ->select('c.card_no', 'u.first_name', 'u.last_name', 'u.ref_model_id', DB::raw("IF(ac.user_id,CONCAT(u.first_name,' ',u.last_name),'Not Assigned') as assigned_to"), 'ac.user_id')
            ->where('ac.company_id', $company_id)
            ->get();

        return response()->json(
            [
                'success' => 1,
                'message' => "",
                'response' => $company_cards,
            ],
            $this->successStatus
        );
    }

    public function assign_company_card(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'card_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => 0, 'message' => $validator->errors(), 'error' => $validator->errors()], $this->successStatus);
        }
        $input = array();
        $input['user_id'] = $request->user_id;
        $input['company_id'] = Auth::User()->id;
        $input['card_id'] = $request->card_id;
        $input['status'] = 'active';
        CompanyAssignedCards::create($input);

        $user = User::find($request->user_id);
        // send email
        Mail::to($user->email)
            ->send(new CherryMailer($user, 5)); // second param is the template id

        return response()->json(['success' => 1, 'message' => "Card Assiged successfully!", 'response' => ''], $this->successStatus);
    }
}
