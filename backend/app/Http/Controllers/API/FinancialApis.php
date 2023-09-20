<?php

namespace App\Http\Controllers\API;

use App\AssignedCards;
use App\Cards;
use App\Exchangerate;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FinancialApis extends Controller
{
    public $successStatus = 200;
    public $encode = '';
    public $key = '';
    public $iv = '';
    public $exchangeRate = 1;

    public function __construct()
    {
        $this->encode = config('app.enc_data.encode');
        $this->key = config('app.enc_data.key');
        $this->iv = config('app.enc_data.iv');
        $this->exchangeRate = Exchangerate::get()->first()->hkdvalue;
    }

    //$client = new Client([(['base_uri' => 'https://reqres.in/']);
    //$response = $client->request('GET', '/api/users?page=1');
    //$response = $client->request('GET', '/api/users', ['query' => ['page' => '1', "per_page" => 1]]); // second method by [passing parammeters

    // post method
    /* $response = $client->request('POST', '/api/users', ['form_params' => [
    'name' => 'Dan',
    'job' => 'Full Stack Dev'
    ]]); */
    //echo $response->getBody();

    public function getApiResponse($url, $payload)
    {
        $ch = curl_init($url);
        # Setup request to send json via POST.
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
        # Return response instead of printing.
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        # Send request.
        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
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

    public function getPendingTransaction($cardNumber)
    {
        $card_number = str_replace(' ', '', $cardNumber);
        $from_date = date("Y-m-d", strtotime("-30 days"));
        $to_date = date("Y-m-d");
        //echo $card_number;
        //return $from_date .' TO '.$to_date;exit;
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

        $encrypt = openssl_encrypt($card_number, $this->encode, $this->key, OPENSSL_RAW_DATA);
        //echo base64_encode($encrypt);
        $enc_card_number = bin2hex($encrypt);
        //echo '---'. $enc_card_number;exit;
        $url = 'http://45.125.9.56/cherrytech/queryUNTransaction';
        $payload = json_encode(array("cardNumber" => $enc_card_number, 'startDate' => $from_date, 'endDate' => $to_date));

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
        $trans_detail = $result->transactionDetails->transactionDetail;
        $pendingAmount = 0;
        $result_data = [];
        if ($result && $result->returnCode == 'VSC000') {
            foreach ($trans_detail as $key => $val) {
                $pendingAmount += $val->billAmount;
                $trans_detail[$key]->billAmountusd = strval(round($val->billAmount * $this->exchangeRate, 2));
                $trans_detail[$key]->transDate = date('d M Y', strtotime($val->transDate));
                $trans_detail[$key]->acctNumber = openssl_decrypt(hex2bin($val->acctNumber), $this->encode, $this->key, OPENSSL_RAW_DATA);
            }
            $result_data['detail'] = $trans_detail;
            $result_data['pendingAmount'] = $pendingAmount;
        }
        return $result_data;
    }

    public function get_card_transactions(Request $request)
    {
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

        $encrypt = openssl_encrypt($request->card_number, $this->encode, $this->key, OPENSSL_RAW_DATA);
        //echo base64_encode($encrypt);
        $enc_card_number = bin2hex($encrypt);
        $url = 'http://45.125.9.56/cherrytech/queryTransaction';
        $payload = json_encode(array("cardNumber" => $enc_card_number, 'startDate' => $request->start_date, 'endDate' => $request->end_date));

        $result = json_decode($this->getApiResponse($url, $payload));
        if ($result && $result->returnCode == 'VSC000') {
            return response()->json(['success' => 1, 'message' => "", 'response' => $result], $this->successStatus);
        } else {
            $message = '';
            if ($result && $result->returnCode == 'VSC200') { // failed
                $message = 'Something went wrong.';
            }
            if ($result && $result->returnCode == 'VSC201') { // unkown exception
                $message = 'Something went wrong.';
            }
            if ($result && $result->returnCode == 'VSC202') { // server timeout
                $message = 'Server Time out.';
            }
            if ($result && $result->returnCode == 'VSC203') { // Card or pin verification failed
                $message = 'Card or Pin verification failed.';
            }
            if ($result && $result->returnCode == 'VSC204') { // No transaction found
                $message = 'No transaction found';
            }
            return response()->json(['success' => 0, 'message' => $message, 'response' => $result], $this->successStatus);
        }
    }

    public function get_card_single_transactions(Request $request)
    {
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

        $encrypt = openssl_encrypt($request->card_number, $this->encode, $this->key, OPENSSL_RAW_DATA);
        //echo base64_encode($encrypt);
        $enc_card_number = bin2hex($encrypt);
        $url = 'http://45.125.9.56/cherrytech/queryUNTransaction';
        $payload = json_encode(array("cardNumber" => $enc_card_number, 'startDate' => $request->start_date, 'endDate' => $request->end_date));

        $result = json_decode($this->getApiResponse($url, $payload));
        if ($result && $result->returnCode == 'VSC000') {
            return response()->json(['success' => 1, 'message' => "", 'response' => $result], $this->successStatus);
        } else {
            $message = '';
            if ($result && $result->returnCode == 'VSC200') { // failed
                $message = 'Something went wrong.';
            }
            if ($result && $result->returnCode == 'VSC201') { // unkown exception
                $message = 'Something went wrong.';
            }
            if ($result && $result->returnCode == 'VSC202') { // server timeout
                $message = 'Server Time out.';
            }
            if ($result && $result->returnCode == 'VSC203') { // Card or pin verification failed
                $message = 'Card or Pin verification failed.';
            }
            if ($result && $result->returnCode == 'VSC204') { // No transaction found
                $message = 'No transaction found';
            }
            return response()->json(['success' => 0, 'message' => $message, 'response' => $result], $this->successStatus);
        }
    }

    public function modifyPinCode(Request $request)
    {
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

        $encrypt = openssl_encrypt($request->card_number, $this->encode, $this->key, OPENSSL_RAW_DATA);
        //echo base64_encode($encrypt);
        $enc_card_number = bin2hex($encrypt);
        $pin_enc = openssl_encrypt($request->pin_code, $this->encode, $this->key, OPENSSL_RAW_DATA);
        $pin = bin2hex($pin_enc);
        $newPin_enc = openssl_encrypt($request->newPin_code, $this->encode, $this->key, OPENSSL_RAW_DATA);
        $newPin = bin2hex($newPin_enc);
        $url = 'http://45.125.9.56/cherrytech/modifyPIN';
        $payload = json_encode(array("cardNumber" => $enc_card_number, 'pin' => $pin, 'newPIN' => $newPin));

        $result = json_decode($this->getApiResponse($url, $payload));
        if ($result && $result->returnCode == 'VSC000') {
            return response()->json(['success' => 1, 'message' => "", 'response' => $result], $this->successStatus);
        } else {
            $message = '';
            if ($result && $result->returnCode == 'VSC200') { // failed
                $message = 'Something went wrong.';
            }
            if ($result && $result->returnCode == 'VSC201') { // unkown exception
                $message = 'Something went wrong.';
            }
            if ($result && $result->returnCode == 'VSC202') { // server timeout
                $message = 'Server Time out.';
            }
            if ($result && $result->returnCode == 'VSC203') { // Card or pin verification failed
                $message = 'Card or Pin verification failed.';
            }
            if ($result && $result->returnCode == 'VSC204') { // No transaction found
                $message = 'No transaction found';
            }
            return response()->json(['success' => 0, 'message' => $message, 'response' => $result], $this->successStatus);
        }
    }

    public function addVerifyCard(Request $request)
    {
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

        $card_number = str_replace(' ', '', $request->card_number);
        $encrypt = openssl_encrypt($card_number, $this->encode, $this->key, OPENSSL_RAW_DATA);
        //echo base64_encode($encrypt);
        $enc_card_number = bin2hex($encrypt);
        $pin_enc = openssl_encrypt($request->pin_code, $this->encode, $this->key, OPENSSL_RAW_DATA);
        $pin = bin2hex($pin_enc);
        $card = Cards::where('card_no', $request->card_number)->get()->first();
        $cardAexist = AssignedCards::where('card_id', $card->id)->where('user_id', Auth::User()->id)->where('is_added_in_app', 1)->exists();
        if ($cardAexist) {
            return response()->json(['success' => 0, 'message' => "Card already added.", 'response' => ''], $this->successStatus);
        }
        $url = 'http://45.125.9.56/cherrytech/login';
        $payload = json_encode(array("cardNumber" => $enc_card_number, 'pin' => $pin));
//echo $payload;exit;
        $result = json_decode($this->getApiResponse($url, $payload));
        if ($result && $result->returnCode == 'VSC000') {
            $cardexist = AssignedCards::where('card_id', $card->id)->where('user_id', Auth::User()->id)->exists();
            if ($cardexist) {
                AssignedCards::where('card_id', $card->id)->update(array('is_added_in_app' => 1));
            } else {
                return response()->json(['success' => 0, 'message' => "Card does not exist", 'response' => ''], $this->successStatus);
            }
            return response()->json(['success' => 1, 'message' => "", 'response' => $card], $this->successStatus);
        } else {
            $message = '';
            if ($result && $result->returnCode == 'VSC200') { // failed
                $message = 'Something went wrong.';
            }
            if ($result && $result->returnCode == 'VSC201') { // unkown exception
                $message = 'Something went wrong.';
            }
            if ($result && $result->returnCode == 'VSC202') { // server timeout
                $message = 'Server Time out.';
            }
            if ($result && $result->returnCode == 'VSC203') { // Card or pin verification failed
                $message = 'Card or Pin verification failed.';
            }
            if ($result && $result->returnCode == 'VSC204') { // No transaction found
                $message = 'No transaction found';
            }
            return response()->json(['success' => 0, 'message' => $message, 'response' => $result], $this->successStatus);
        }
    }

    public function get_assigned_cards_app()
    {
        $user_id = Auth::User()->id;
        $user_type = (Auth::User()->user_type == 'company') ? 'company' : 'individual';
        if ($user_type == 'company') {
            $cards = DB::table('assigned_cards as ac')
                ->leftjoin('cards as c', 'ac.card_id', '=', 'c.id')
                ->leftjoin('users as u', 'u.id', '=', 'ac.user_id')
                ->select('c.id', 'c.card_no', DB::raw("IF(ac.user_id,CONCAT(u.first_name,' ',u.last_name),'Not Assigned') as assigned_to"), 'ac.user_id', 'ac.is_reported')
                ->where('ac.company_id', $user_id)
                ->where('ac.is_added_in_app', 1)
                ->groupby('ac.card_id')
                ->get();
        } else {
            $cards = DB::table('assigned_cards as ac')
                ->join('cards as c', 'ac.card_id', '=', 'c.id')
                ->select('c.id', 'c.card_no', 'ac.is_reported')
                ->where('ac.user_id', $user_id)
                ->where('ac.is_added_in_app', 1)
                ->groupby('ac.card_id')
                ->get();
        }

        if (count($cards) > 0) {
            $cards_data = array();
            $pending_trans = [];
            foreach ($cards as $k => $val) {
                $cards_data[$k] = $val;
                $pendingTrans = $this->getPendingTransaction($val->card_no);
                $balance = $this->getCardBalance($val->card_no); // - $pendingTrans['pendingAmount'];
                $cards_data[$k]->balance_hkd = strval(round($balance, 2));
                $cards_data[$k]->balance_usd = strval(round($balance * $this->exchangeRate, 2));
                $cards_data[$k]->balance_pending_hkd = strval($pendingTrans['pendingAmount']);
                $cards_data[$k]->balance_pending_usd = strval(round($pendingTrans['pendingAmount'] * $this->exchangeRate, 2));
                $cards_data[$k]->pending_transaction = $pendingTrans['detail'];
            }

            foreach ($cards_data as $key => $value) {
                foreach ($value->pending_transaction as $k => $val) {
                    $pending_trans[] = $val;
                }
                unset($cards_data[$key]->pending_transaction);
            }
            $data->cards = $cards_data;
            $data->pending_transaction = $pending_trans;

            return response()->json(['success' => 1, 'message' => "", 'response' => $data], $this->successStatus);
        } else {
            return response()->json(['success' => 0, 'message' => "No card assigned.", 'response' => ''], $this->successStatus);
        }

    }

}
