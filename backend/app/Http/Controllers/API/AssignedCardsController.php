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

class AssignedCardsController extends Controller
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
        //$user_type = User::where('id', $request->user_id)->get()->first()->user_type;
        //$application_id = $request->user_id['application_id'];
        /* if($user_type=='individual' && $count >1){
        return response()->json(['success'=>0,'message'=>"You cannot assign more than 1 card to individual user!",'error'=>'You cannot assign more than 1 card to individual user!'], $this-> successStatus);
        } */
        if ($request->user_id['user_type'] == 'individual' || $request->user_id['user_type'] == 'staff') {
            $input = array();
            $input['user_id'] = $request->user_id['id'];
            $input['application_id'] = $request->user_id['application_id'];
            $input['card_id'] = $request->card_id['id'];
            $input['status'] = 'active';
            AssignedCards::create($input);
            $user = User::find($request->user_id['id']);
        } else {
            /* foreach($request->card_id as $card){
            $input = array();
            $input['user_id'] =$request->user_id['id'];
            $input['application_id'] = $request->user_id['application_id'];
            $input['card_id'] = $card['id'];
            $input['status'] = 'active';
            AssignedCards::create($input);
            } */
            $input = array();
            $input['user_id'] = $request->staff_id['user_id'];
            $input['company_id'] = $request->user_id['id'];
            $input['application_id'] = $request->user_id['application_id'];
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
            $query = DB::table('card_applications as ca')
                ->leftJoin('users as u', function ($join) {
                    $join->on('u.id', '=', 'ca.user_id');
                })
                ->leftJoin('assigned_cards as uc', function ($join) {
                    //$join->on('uc.user_id', '=', 'u.id');
                    $join->on('uc.application_id', '=', 'ca.id');
                })
                ->leftJoin('company_staffs as cs', 'cs.user_id', '=', 'ca.user_id')
                ->leftJoin('cust_companies as cc', 'cc.user_id', '=', 'cs.company_id')
                ->leftjoin('users as comu', 'comu.id', '=', 'cc.user_id')
                ->select(DB::raw('cs.company_id as id'), DB::raw("cc.company_name as user_name"), DB::raw("ca.id as application_id"), 'comu.user_type', 'comu.email', 'comu.phone', DB::raw('(select count(*) from assigned_cards where company_id=cs.company_id) as count'), DB::raw('(select  SUM(no_of_cards) from company_cards where user_id=cs.company_id) as requested_cards'))
            // ->whereNull('uc.application_id')
                ->where('ca.is_completed', 1)
                ->where('u.status', 'active')
                ->where('ca.status', 'success')
                ->where('ca.meeting_status', 'done')
                ->where('ca.application_type', 'company')
                ->groupby('uc.application_id')
                ->havingRaw('count < requested_cards')
            ;

        } else {
            $query = DB::table('card_applications as ca')
                ->leftJoin('users as u', function ($join) {
                    $join->on('u.id', '=', 'ca.user_id');
                })
                ->leftJoin('assigned_cards as uc', function ($join) {
                    //$join->on('uc.user_id', '=', 'u.id');
                    $join->on('uc.application_id', '=', 'ca.id');
                })
                ->select('u.id', DB::raw("CONCAT(u.first_name,' ',u.last_name) as user_name"), DB::raw("ca.id as application_id"), 'u.user_type', 'u.email', 'u.phone')
                ->whereNull('uc.application_id')
                ->where('ca.is_completed', 1)
                ->where('u.status', 'active')
                ->where('ca.status', 'success')
                ->where('ca.meeting_status', 'done');
            //if ($request->has('user_type') && $request->user_type) {
            $query->where('ca.application_type', '=', 'individual');
        }

        $user = $query->get();

        /* if ($request->user_type == 'company') {
        $admin_user = User::select('id', DB::raw("CONCAT(first_name,' ',last_name) as user_name"), 'user_type', 'email', 'phone')->where('status', 'active')->where('ref_model_id', 1)->where('user_type', 'company')->get();
        } else {
        $admin_user = User::select('id', DB::raw("CONCAT(first_name,' ',last_name) as user_name"), 'user_type', 'email', 'phone')->where('status', 'active')->where('ref_model_id', 1)->where('user_type', "!=", 'company')->get();
        }
        $users_data = array();
        $j = 0;
        foreach ($user as $k => $v) {
        $users_data[$k] = $v;
        $j = $k;
        }
        ($j == 0) ? 0 : $j++;
        foreach ($admin_user as $k => $v) {
        $users_data[$j] = $v;
        $j++;
        } */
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
                ->select('c.id', 'c.card_no', 'c.status', 'ac.user_id', DB::raw('DATE_FORMAT(c.expiry_date, "%d %b,%Y") as expiry_date'), DB::raw("IF(t.amount,sum(t.amount),0) as balance"))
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

    public function report_lost_card_app($id)
    {
        $input = array('is_reported' => 1);
        $user_id = Auth::User()->id;
        AssignedCards::where('card_id', $id)->where('user_id', $user_id)->update($input);

        //$user_id = AssignedCards::where('card_id', $id)->get()->first()->user_id;
        $card_no = Cards::where('id', $id)->get()->first()->card_no;
        $user = User::where('id', $user_id)->get()->first();
        $user->card_number = $card_no;
        Mail::to('ops@cherrytech.sg')
            ->send(new CherryMailer($user, 29));

        return response()->json(['success' => 1, 'message' => "Lost card report submitted successfully!", 'response' => ''], $this->successStatus);
    }

}
