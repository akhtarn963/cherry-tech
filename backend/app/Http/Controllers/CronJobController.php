<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\TopUpCrypto; 
use App\Cards; 
use App\User; 
use App\AssignedCards; 
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;
use Spatie\MediaLibrary\Models\Media;
use Mail;
use App\Mail\CherryMailer;

class CronJobController extends Controller
{
  public $successStatus = 200;
  
  public function run_cron_job() 
    { 
      $hour = 13;      
      $yesterday          = strtotime("yesterday $hour:00");
      $today              = strtotime("today $hour:00");
      
      $from =  date("Y-m-d H:i:s", $yesterday);
      $to =  date("Y-m-d H:i:s", $today);

        $cards = DB::table('top_up_cryptos as tu')
            ->leftjoin('cards as c', 'tu.card_id', '=', 'c.id')
            ->select('tu.*','c.card_no')
            ->where("top_up_status","Wait for Process")
            ->whereBetween('tu.created_at', [$from, $to])
            ->get();
        
        if($cards){
            return response()->json(['success'=>1,'message'=>"",'response' => $cards], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"No Crypto Top Up found.",'error'=>'No Crypto top up found.'], $this-> successStatus); 
        }        
    }

}
