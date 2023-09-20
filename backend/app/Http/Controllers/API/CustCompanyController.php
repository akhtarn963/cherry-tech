<?php

namespace App\Http\Controllers\API;

use App\CustCompany;
use App\Exchangerate;
use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;

class CustCompanyController extends Controller
{
    public $successStatus = 200;
    public $exchangeRate = 1;
    public $encode = '';
    public $key = '';
    public $iv = '';

    public function __construct()
    {
        $this->encode = config('app.enc_data.encode');
        $this->key = config('app.enc_data.key');
        $this->iv = config('app.enc_data.iv');
    }

    public function checkVerifiedCompanyDocs()
    {
        $id = Auth::User()->id;
        $user_type = Auth::User()->user_type;
        $verified_application = '';
        $message = '';
        if ($user_type == 'company') {
            $verified_application = DB::table('card_applications as ca')
                ->leftjoin('company_staffs as cs', 'cs.user_id', '=', 'ca.user_id')
                ->select('ca.meeting_status', 'ca.status', 'ca.is_completed', DB::raw('DATE_FORMAT(ca.completion_date, "%d %b,%Y") as completion_date'), 'ca.ref_no', 'ca.id')
                ->where('cs.company_id', $id)
            //->where('ca.status','success')
            //->where('ca.meeting_status','done')
                ->get()->first();
        }
        $data = ($verified_application) ? $verified_application : 0;
        if ($verified_application && $verified_application->is_completed == 1 && $verified_application->status == 'success') {
            $message = "The company verfication process is completed. You can apply for cards.";
        } elseif ($verified_application && $verified_application->is_completed == 1 && $verified_application->status != 'success') {
            $message = "The company verfication process is completed. Waiting for approval.";
        } elseif ($verified_application && $verified_application->is_completed == 0) {
            $message = "The company verfication process is not completed. Please complete the process.";
        } else {
            $message = "This is not verified company. Please fill the verification form.";
        }
        if ($message) {
            return response()->json(['success' => 0, 'message' => $message, 'response' => $data], $this->successStatus);
        } else {
            return response()->json(['success' => 1, 'message' => $message, 'response' => $data], $this->successStatus);
        }
    }

    public function getCardBalance($cardNumber)
    {
        $card_number = str_replace(' ', '', $cardNumber);
        //echo $card_number;
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

        $encrypt = openssl_encrypt($card_number, $this->encode, $this->key, OPENSSL_RAW_DATA);
        //echo base64_encode($encrypt);
        $enc_card_number = bin2hex($encrypt);
        //echo '---'. $enc_card_number;exit;
        $url = 'http://45.125.9.56/cherrytech/queryBalance';
        $payload = json_encode(array("cardNumber" => $enc_card_number));

        $ch = curl_init($url);
        # Setup request to send json via POST.
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
        # Return response instead of printing.
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        # Send request.
        $response = curl_exec($ch);
        curl_close($ch);
        $result = json_decode($response);
        return $result->actualAmount;
    }

    public function get_company_user_data()
    {

        $query = DB::table('users as u')
            ->leftJoin('company_staffs as cs', 'cs.user_id', '=', 'u.id')
            ->select('u.id', DB::raw("CONCAT(u.first_name,' ',u.last_name) as user_name"), "cs.company_id", 'u.ref_model_id')
            ->where('u.user_type', 'staff')
            ->where('cs.company_id', Auth::user()->id);

        $users = $query->orderBy('u.id', 'ASC')->get();
        $countRecords = count($users);

        $topUps = DB::table('users as u')
            ->leftJoin('assigned_cards as ac', function ($join) {
                $join->on('u.id', '=', 'ac.user_id');
            })
            ->leftjoin('cards as c', 'ac.card_id', '=', 'c.id')
            ->select('u.id', DB::raw("CONCAT(u.first_name,' ',u.last_name) as user_name"), 'c.card_no')
            ->where('ac.company_id', Auth::user()->id)
            ->orderby('u.id')
            ->get();
        $topUpData = array();
        $exchangeRate = Exchangerate::get()->first()->hkdvalue;
        foreach ($topUps as $key => $value) {
            $topUpData[$key] = $value;
            $balance = $this->getCardBalance($value->card_no);
            $topUpData[$key]->balance_hkd = $balance;
            $topUpData[$key]->balance_usd = round($balance * $exchangeRate, 2);
        }
        /* $topUpData = (object) array();
        $exchangeRate = Exchangerate::get()->first()->hkdvalue;
        foreach ($topUps as $key => $value) {
        $topUpData->$key = $value;
        $topUpData->$key->hkd_amount = $value->amount * 6.76;
        $topUpData->$key->topup_date = date("d M Y", strtotime($value->created_at));
        $balance = $this->getCardBalance($val->card_no);
        $cards_data[$k]->balance_hkd = $balance;
        $cards_data[$k]->balance_usd = round($balance * $exchangeRate, 2);
        } */

        $PendingTopUp = DB::table('pending_top_ups as pt')
            ->leftjoin('cust_companies as cc', 'cc.user_id', '=', 'pt.company_id')
            ->select(DB::raw("SUM(pt.amount) as total_amount"))
            ->where('pt.company_id', Auth::user()->id)
            ->where('pt.is_visible', 0)
            ->get()->first()->total_amount;

        /* $offlineUser = DB::table('users as u')
        ->leftJoin('assigned_cards as ac', function ($join) {
        $join->on('u.id', '=', 'ac.user_id');
        })
        ->leftjoin('cards as c', 'ac.card_id', '=', 'c.id')
        ->select('u.id', DB::raw("CONCAT(u.first_name,' ',u.last_name) as user_name"), 'c.card_no')
        //->where('ac.user_id',$id)
        ->where('ac.company_id', Auth::user()->id)
        ->orderby('u.id')
        ->get(); */

        //$exchangeRate = Exchangerate::get()->first()->hkdvalue;
        /* $offlineData = array();
        foreach ($offlineUser as $key => $value) {
        $offlineData[$key] = $value;
        $balance = $this->getCardBalance($value->card_no);
        $offlineData[$key]->balance_hkd = $balance;
        $offlineData[$key]->balance_usd = round($balance * $exchangeRate, 2);
        } */

        return response()->json(
            [
                'success' => 1,
                'message' => '',
                'response' => $users,
                'topUps' => $topUpData,
                'PendingTopUp' => $PendingTopUp,
                'countRecords' => $countRecords,
                //'offlineData' => $offlineData,

            ],
            $this->successStatus
        );
    }
    public function editProfile()
    {
        $id = Auth::User()->id;
        $user_type = Auth::User()->user_type;
        $user = DB::table('cust_companies as cust')
            ->join('users as u', 'u.id', '=', 'cust.user_id')
            ->select('cust.*', 'u.first_name', 'u.last_name', 'u.email', 'u.phone', 'u.status', 'u.user_type', 'u.ref_model_id', 'u.is_otp')
            ->where('u.id', $id)
            ->where('u.user_type', 'company')
            ->get()->first();

        $logs = Activity::select(DB::raw("COUNT(*) as total_log"), DB::raw("(select COUNT(*) from activity_log where log_name='Login' and DATE(created_at) = CURRENT_DATE() AND causer_id='$id') as today_logs"))->where('log_name', 'Login')->where('causer_id', $id)->get()->first();
        $last_log = Activity::select('created_at')->where('log_name', 'Login')->where('causer_id', $id)->get()->last(); //returns 'other-log';
        if ($last_log) {
            $logs['last_login'] = Date("d F,Y h:i A", strtotime($last_log->created_at));
        } else {
            $logs['last_login'] = '';
        }

        if ($user) {
            return response()->json(['success' => 1, 'message' => "", 'response' => $user, 'cards' => '', 'logs' => $logs], $this->successStatus);
        } else {
            return response()->json(['success' => 0, 'message' => "User not found.", 'error' => ''], $this->successStatus);
        }
    }

    public function updateProfile(Request $request)
    {
        $requested_data = $request->all();
        $id = Auth::User()->id;
        $user_type = Auth::User()->user_type;
        /* $user_data = array(
        'first_name'=>$request->first_name,
        'last_name'=>$request->last_name,

        );
        User::where('id',$id)->where('user_type',$user_type)->update($user_data);   */

        $data = array(
            'company_name' => $request->company_name,
            'reg_no' => $request->reg_no,
            'company_phone' => $request->company_phone,
            'country_code' => $request->country_code,
            'address' => $request->address,
            'city' => $request->city,
            'post_code' => $request->post_code,
            'country' => $request->country,
        );

        $update = CustCompany::where('user_id', $id)->update($data);
        if ($update == 1) {
            Activity('Profile')->withProperties($data)->log('Updated');
            return response()->json(['success' => 1, 'message' => "Profile updated successfully", 'response' => $requested_data], $this->successStatus);
        } elseif ($update == 0) {
            return response()->json(['success' => 1, 'message' => "Nothing changed.", 'response' => $requested_data], $this->successStatus);
        } else {
            return response()->json(['success' => 0, 'message' => "Something went wrong.", 'error' => 'Something went wrong.'], $this->successStatus);
        }

    }
}
