<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use GuzzleHttp\Client;

class FinancialApis extends Controller
{
    public $successStatus = 200;

    //$client = new Client([(['base_uri' => 'https://reqres.in/']);
    //$response = $client->request('GET', '/api/users?page=1');
    //$response = $client->request('GET', '/api/users', ['query' => ['page' => '1', "per_page" => 1]]); // second method by [passing parammeters

    // post method
    /* $response = $client->request('POST', '/api/users', ['form_params' => [
        'name' => 'Dan',
        'job' => 'Full Stack Dev'
    ]]); */
    //echo $response->getBody();

    public function get_card_transactions(Request $request){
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
