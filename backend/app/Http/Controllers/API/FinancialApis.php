<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use GuzzleHttp\Client;

class FinancialApis extends Controller
{
    public $successStatus = 200;
    public $encode = '' ;
    public $key='' ;
    public $iv='';

    public function __construct()
    {
        $this->encode = config('app.enc_data.encode');
        $this->key = config('app.enc_data.key');
        $this->iv = config('app.enc_data.iv');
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

    function getApiResponse($url,$payload){
        $ch = curl_init( $url );
        # Setup request to send json via POST.        
        curl_setopt( $ch, CURLOPT_POSTFIELDS, $payload );
        curl_setopt( $ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
        # Return response instead of printing.
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
        # Send request.
        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
    }

    public function cardBalance(Request $request){
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

        $encrypt = openssl_encrypt($request->card_number, $this->encode, $this->key,OPENSSL_RAW_DATA);
        //echo base64_encode($encrypt);
        $enc_card_number =  bin2hex($encrypt);
        $url = 'http://45.125.9.56/cherrytech/queryBalance';
        $payload = json_encode( array( "cardNumber"=> $enc_card_number) );

        $result = json_decode($this->getApiResponse($url,$payload));
        if($result && $result->returnCode=='VSC000'){
            return response()->json(['success'=>1,'message'=>"",'response' => $result], $this-> successStatus ); 
        }else{
            $message = '';
            if($result && $result->returnCode=='VSC200'){ // failed
                $message = 'Something went wrong.';
            }
            if($result && $result->returnCode=='VSC201'){ // unkown exception
                $message = 'Something went wrong.';
            }
            if($result && $result->returnCode=='VSC202'){ // server timeout
                $message = 'Server Time out.';
            }
            if($result && $result->returnCode=='VSC203'){ // Card or pin verification failed
                $message = 'Card or Pin verification failed.';
            }
            if($result && $result->returnCode=='VSC204'){ // No transaction found
                $message = 'No transaction found';
            }
            return response()->json(['success'=>0,'message'=>$message,'response' => $result], $this-> successStatus ); 
        }
    }

    public function get_card_transactions(Request $request){
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

        $encrypt = openssl_encrypt($request->card_number, $this->encode, $this->key,OPENSSL_RAW_DATA);
        //echo base64_encode($encrypt);
        $enc_card_number =  bin2hex($encrypt);
        $url = 'http://45.125.9.56/cherrytech/queryTransaction';
        $payload = json_encode( array( "cardNumber"=> $enc_card_number,'startDate'=>$request->start_date,'endDate'=>$request->end_date) );

        $result = json_decode($this->getApiResponse($url,$payload));
        if($result && $result->returnCode=='VSC000'){
            return response()->json(['success'=>1,'message'=>"",'response' => $result], $this-> successStatus ); 
        }else{
            $message = '';
            if($result && $result->returnCode=='VSC200'){ // failed
                $message = 'Something went wrong.';
            }
            if($result && $result->returnCode=='VSC201'){ // unkown exception
                $message = 'Something went wrong.';
            }
            if($result && $result->returnCode=='VSC202'){ // server timeout
                $message = 'Server Time out.';
            }
            if($result && $result->returnCode=='VSC203'){ // Card or pin verification failed
                $message = 'Card or Pin verification failed.';
            }
            if($result && $result->returnCode=='VSC204'){ // No transaction found
                $message = 'No transaction found';
            }
            return response()->json(['success'=>0,'message'=>$message,'response' => $result], $this-> successStatus ); 
        }
    }

    public function get_card_single_transactions(Request $request){
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

        $encrypt = openssl_encrypt($request->card_number, $this->encode, $this->key,OPENSSL_RAW_DATA);
        //echo base64_encode($encrypt);
        $enc_card_number =  bin2hex($encrypt);
        $url = 'http://45.125.9.56/cherrytech/queryUNTransaction';
        $payload = json_encode( array( "cardNumber"=> $enc_card_number,'startDate'=>$request->start_date,'endDate'=>$request->end_date) );

        $result = json_decode($this->getApiResponse($url,$payload));
        if($result && $result->returnCode=='VSC000'){
            return response()->json(['success'=>1,'message'=>"",'response' => $result], $this-> successStatus ); 
        }else{
            $message = '';
            if($result && $result->returnCode=='VSC200'){ // failed
                $message = 'Something went wrong.';
            }
            if($result && $result->returnCode=='VSC201'){ // unkown exception
                $message = 'Something went wrong.';
            }
            if($result && $result->returnCode=='VSC202'){ // server timeout
                $message = 'Server Time out.';
            }
            if($result && $result->returnCode=='VSC203'){ // Card or pin verification failed
                $message = 'Card or Pin verification failed.';
            }
            if($result && $result->returnCode=='VSC204'){ // No transaction found
                $message = 'No transaction found';
            }
            return response()->json(['success'=>0,'message'=>$message,'response' => $result], $this-> successStatus ); 
        }
    }

    public function modifyPinCode(Request $request){
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

        $encrypt = openssl_encrypt($request->card_number, $this->encode, $this->key,OPENSSL_RAW_DATA);
        //echo base64_encode($encrypt);
        $enc_card_number =  bin2hex($encrypt);
        $pin_enc = openssl_encrypt($request->pin_code, $this->encode, $this->key,OPENSSL_RAW_DATA);
        $pin =  bin2hex($pin_enc);
        $newPin_enc = openssl_encrypt($request->newPin_code, $this->encode, $this->key,OPENSSL_RAW_DATA);
        $newPin =  bin2hex($newPin_enc);
        $url = 'http://45.125.9.56/cherrytech/modifyPIN';
        $payload = json_encode( array( "cardNumber"=> $enc_card_number,'pin'=>$pin,'newPIN'=>$newPin) );

        $result = json_decode($this->getApiResponse($url,$payload));
        if($result && $result->returnCode=='VSC000'){
            return response()->json(['success'=>1,'message'=>"",'response' => $result], $this-> successStatus ); 
        }else{
            $message = '';
            if($result && $result->returnCode=='VSC200'){ // failed
                $message = 'Something went wrong.';
            }
            if($result && $result->returnCode=='VSC201'){ // unkown exception
                $message = 'Something went wrong.';
            }
            if($result && $result->returnCode=='VSC202'){ // server timeout
                $message = 'Server Time out.';
            }
            if($result && $result->returnCode=='VSC203'){ // Card or pin verification failed
                $message = 'Card or Pin verification failed.';
            }
            if($result && $result->returnCode=='VSC204'){ // No transaction found
                $message = 'No transaction found';
            }
            return response()->json(['success'=>0,'message'=>$message,'response' => $result], $this-> successStatus ); 
        }
    }

    public function cardLogin(Request $request){
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

        $encrypt = openssl_encrypt($request->card_number, $this->encode, $this->key,OPENSSL_RAW_DATA);
        //echo base64_encode($encrypt);
        $enc_card_number =  bin2hex($encrypt);
        $pin_enc = openssl_encrypt($request->pin_code, $this->encode, $this->key,OPENSSL_RAW_DATA);
        $pin =  bin2hex($pin_enc);

        $url = 'http://45.125.9.56/cherrytech/login';
        $payload = json_encode( array( "cardNumber"=> $enc_card_number,'pin'=>$pin) );

        $result = json_decode($this->getApiResponse($url,$payload));
        if($result && $result->returnCode=='VSC000'){
            return response()->json(['success'=>1,'message'=>"",'response' => $result], $this-> successStatus ); 
        }else{
            $message = '';
            if($result && $result->returnCode=='VSC200'){ // failed
                $message = 'Something went wrong.';
            }
            if($result && $result->returnCode=='VSC201'){ // unkown exception
                $message = 'Something went wrong.';
            }
            if($result && $result->returnCode=='VSC202'){ // server timeout
                $message = 'Server Time out.';
            }
            if($result && $result->returnCode=='VSC203'){ // Card or pin verification failed
                $message = 'Card or Pin verification failed.';
            }
            if($result && $result->returnCode=='VSC204'){ // No transaction found
                $message = 'No transaction found';
            }
            return response()->json(['success'=>0,'message'=>$message,'response' => $result], $this-> successStatus ); 
        }
    }

    public function get_card_transactions_old(Request $request){
        $card_number = $request->card_number;
        $data =   (object) array(); 
        $transactionDetail =  array(); 
        $transaction =  (object) array(); 

        if($card_number=='1111 2222 3333 4444'){
            $transaction->acctNumber = "495b9dc29410c134126088089cdac182";
            $transaction->transDate = "2017-01-01";
            $transaction->merchCode = "CESC LIMITED";
            $transaction->transCurrency = "344";
            $transaction->transAmount = "-442.89";
            $transaction->billCurrency = "344";
            $transaction->billAmount = "-442.89";
            $transaction->transCode = "105";
            $transaction->merchantName = "CESC LIMITED Kolkata IN";
            $transaction->transDescription = "105";
            $transaction->refNumber = "2";

            $transactionDetail[] = $transaction;
            
        }elseif($card_number=='1111 2222 3333 3212'){
            $transaction->acctNumber = "495b9dc29410c134126088089cdac654";
            $transaction->transDate = "2021-02-25";
            $transaction->merchCode = "AE232";
            $transaction->transCurrency = "344";
            $transaction->transAmount = "-250";
            $transaction->billCurrency = "344";
            $transaction->billAmount = "-250";
            $transaction->transCode = "105";
            $transaction->merchantName = "McDonalds";
            $transaction->transDescription = "110";
            $transaction->refNumber = "AET34343C";

            $transactionDetail[] = $transaction;
            
        }else{
            $transaction->acctNumber = "495b9dc29410c134126088089cd543";
            $transaction->transDate = "2017-01-02";
            $transaction->merchCode = "A00081";
            $transaction->transCurrency = "344";
            $transaction->transAmount = "-311.24";
            $transaction->billCurrency = "344";
            $transaction->billAmount = "-311.24";
            $transaction->transCode = "106";
            $transaction->merchantName = "AUTO REST NEW DELHI IN";
            $transaction->transDescription = "105";
            $transaction->refNumber = "VT150120051000300000123";

            $transactionDetail[] = $transaction;
        }

        $data = $transactionDetail;

        return response()->json(
            [
                'success'=>1,
                'message'=>"",                
                'response' => $data,
            ],             
            $this-> successStatus
        ); 
    }

}
