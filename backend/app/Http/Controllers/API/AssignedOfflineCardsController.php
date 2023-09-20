<?php

namespace App\Http\Controllers\API;

use App\AssignedCards;
use App\CardApplications;
use App\Cards;
use App\Http\Controllers\Controller;
use App\Mail\CherryMailer;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Mail;
use Validator;

class AssignedOfflineCardsController extends Controller
{
    public $successStatus = 200;

    /**
     * Cards application api
     *
     * @return \Illuminate\Http\Response
     */

    public function assign_card(Request $request, User $User)
    {

        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'card_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => 0, 'message' => $validator->errors(), 'error' => $validator->errors()], $this->successStatus);
        }
        $count = count($request->card_id);
        if ($request->user_id['user_type'] == 'individual' || $request->user_id['user_type'] == 'staff') {
            $input = array();
            $input['user_id'] = $request->user_id['id'];
            $input['application_id'] = 0;
            $input['card_id'] = $request->card_id['id'];
            $input['status'] = 'active';
            AssignedCards::create($input);
            $user = User::find($request->user_id['id']);
        } else {
            $input = array();
            $input['user_id'] = $request->staff_id['user_id'];
            $input['company_id'] = $request->user_id['id'];
            $input['application_id'] = 0;
            $input['card_id'] = $request->card_id['id'];
            $input['status'] = 'active';
            AssignedCards::create($input);
            $user = User::find($request->staff_id['user_id']);
        }
        // send email
        Mail::to($user->email)
            ->send(new CherryMailer($user, 5)); // second param is the template id

        return response()->json(['success' => 1, 'message' => "Card Assiged successfully!", 'response' => $input], $this->successStatus);
    }

    public function users_cards_list(Request $request)
    {
        if ($request->user_type == 'company') {
            $query = DB::table('users as u')
                ->leftJoin('assigned_cards as ac', 'ac.user_id', '=', 'u.id')
                ->leftJoin('cust_companies as cc', 'cc.user_id', '=', 'u.id')
                ->select('u.id', DB::raw("cc.company_name as user_name"), 'u.user_type', 'u.email', 'u.phone')
                ->where('u.status', 'active')
                ->where('u.user_type', 'company')
                ->where('u.ref_model_id', 1);

        } else {
            $query = DB::table('users as u')
                ->leftJoin('assigned_cards as ac', 'ac.user_id', '=', 'u.id')
                ->leftJoin('cust_individuals as cc', 'cc.user_id', '=', 'u.id')
                ->leftJoin('cards as c', 'ac.card_id', '!=', 'c.id')
                ->select('u.id', DB::raw("CONCAT(u.first_name,' ',u.last_name) as user_name"), 'u.user_type', 'u.email', 'u.phone')
                ->where('u.status', 'active')
                ->where('u.user_type', 'individual')
                ->where('u.ref_model_id', 1)
                ->whereNull('ac.card_id')
                ->groupby('u.id');
        }

        $user = $query->get();

        $last_card_id = Cards::latest()->first()->id;
        //$cards  = Cards::where('status','active')->get();
        $cards = DB::table('cards as c')
            ->leftJoin('assigned_cards as ac', 'c.id', '=', 'ac.card_id')
            ->select('c.id', 'c.card_no', DB::raw("0 as new"))
            ->whereNull('ac.card_id')
            ->where('c.status', 'active')
            ->get();
        // echo $cards;exit;
        return response()->json(
            [
                'success' => 1,
                'message' => "",
                'users' => $user,
                'cards' => $cards,
                'last_card_id' => $last_card_id,
            ],
            $this->successStatus
        );
    }
    public function get_staff(Request $request)
    {
        $staff = DB::table('users as u')
            ->join('company_staffs as s', 'u.id', '=', 's.user_id')
            ->leftJoin('assigned_cards as ac', 'ac.user_id', '=', 'u.id')
            ->leftJoin('cards as c', 'ac.card_id', '!=', 'c.id')
            ->select('s.*', 'u.first_name', 'u.last_name', 'u.email', 'u.phone', 'u.status', 'u.user_type', DB::raw("CONCAT(u.first_name,' ',u.last_name) as staff_name"))
            ->where('s.company_id', $request->company_id)
            ->where('u.status', 'active')
            ->where('u.user_type', 'staff')
            ->where('u.ref_model_id', 1)
            ->whereNull('ac.card_id')
            ->get();
        return response()->json(['success' => 1, 'message' => "Card assigned successfully!", 'response' => $staff], $this->successStatus);
    }

    public function get_assigned_cards()
    {
        $ref_model_id = Auth::User()->ref_model_id;
        $user_id = Auth::User()->id;
        $user_type = (Auth::User()->user_type == 'company') ? 'company' : 'individual';
        if ($user_type == 'company') {
            $cards = DB::table('assigned_cards as ac')
                ->leftjoin('cards as c', 'ac.card_id', '=', 'c.id')
            //->leftjoin('company_staffs as cs', 'ac.user_id', '=', 'cs.user_id')
            //->leftjoin('company_assigned_cards as cac', 'cac.card_id', '=', 'ac.card_id')
                ->leftJoin('top_ups as t', function ($join) {
                    $join->on('t.card_id', '=', 'ac.card_id')->where('t.status', 'success');
                })
                ->leftjoin('users as u', 'u.id', '=', 'ac.user_id')
                ->select('c.id', 'c.card_no', 'c.status', DB::raw('DATE_FORMAT(c.expiry_date, "%d %b,%Y") as expiry_date'), DB::raw("IF(t.amount,sum(t.amount),0) as balance"), DB::raw("IF(ac.user_id,CONCAT(u.first_name,' ',u.last_name),'Not Assigned') as assigned_to"), 'ac.user_id')
                ->where('ac.company_id', $user_id)
                ->groupby('ac.card_id')
                ->get();
        } else {
            $cards = DB::table('assigned_cards as ac')
                ->join('cards as c', 'ac.card_id', '=', 'c.id')
                ->leftJoin('top_ups as t', function ($join) {
                    $join->on('t.card_id', '=', 'ac.card_id')->where('t.status', 'success');
                })
                ->select('ac.*', 'c.card_no', 'c.status', DB::raw('DATE_FORMAT(c.expiry_date, "%d %b,%Y") as expiry_date'), DB::raw("IF(t.amount,sum(t.amount),0) as balance"))
                ->where('ac.user_id', $user_id)
                ->groupby('ac.card_id')
                ->get();
        }

        $aplications = CardApplications::where('user_id', $user_id)->where('application_type', $user_type)->where('status', '!=', 'reject')->count();
        $assigned_cards = AssignedCards::where('user_id', $user_id)->count();

        if ($cards) {
            return response()->json(['success' => 1, 'message' => "", 'response' => $cards, 'aplication_count' => $aplications, 'assigned_cards' => $assigned_cards], $this->successStatus);
        } else {
            return response()->json(['success' => 0, 'message' => "No card assigned.", 'error' => 'No card assigned.'], $this->successStatus);
        }

    }

    public function get_all_assigned_cards()
    {
        $cards = DB::table('assigned_cards as ac')
            ->leftjoin('cards as c', 'ac.card_id', '=', 'c.id')
            ->select('c.id', 'c.card_no', 'c.status', DB::raw('DATE_FORMAT(c.expiry_date, "%d %b,%Y") as expiry_date'), 'ac.user_id')
            ->groupby('ac.card_id')
            ->get();

        if ($cards) {
            return response()->json(['success' => 1, 'message' => "", 'response' => $cards], $this->successStatus);
        } else {
            return response()->json(['success' => 0, 'message' => "No card assigned.", 'error' => 'No card assigned.'], $this->successStatus);
        }

    }

}
