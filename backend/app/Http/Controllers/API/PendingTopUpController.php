<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\PendingTopUp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Validator;

class PendingTopUpController extends Controller
{
    public $successStatus = 200;

    public function get_pending_topups()
    {
        // $PendingTopUp = PendingTopUp::get();
        $PendingTopUp = DB::table('pending_top_ups as pd')
            ->leftJoin('cust_companies as cc', 'cc.user_id', '=', 'pd.company_id')
            ->select('pd.*', 'cc.company_name')
            ->orderby('pd.created_at')
            ->get();
        foreach ($PendingTopUp as $key => $val) {
            $PendingTopUp[$key] = $val;
            $PendingTopUp[$key]->createdAt = date("j M,Y", strtotime($val->created_at));
        }
        return response()->json(['success' => 1, 'message' => "", 'response' => $PendingTopUp], $this->successStatus);

    }

    public function add_pending_topup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required',
            'company_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => 0, 'message' => $validator->errors(), 'error' => $validator->errors()], $this->successStatus);
        }
        $input = $request->all();
        $input['amount'] = $request->amount;
        $input['company_id'] = $request['company_id']['id'];

        PendingTopUp::create($input);
        return response()->json(['success' => 1, 'message' => "Pending Top Up added successfully!", 'response' => ''], $this->successStatus);

    }

    public function update_pending_topup(Request $request)
    {
        $input = $request->all();

        $rules = PendingTopUp::where('id', $request->id)->update($input);
        return response()->json(['success' => 1, 'message' => "Record updated successfully!", 'response' => $input], $this->successStatus);

    }
}
