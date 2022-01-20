<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Mail;
use App\Mail\CherryMailer;
use App\User; 
use App\TopUpCrypto; 

class TopupUpdate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'topup:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Update the crypto topup status from 'Wait to Process' to 'To process' on daily basis";

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $hour = 13;      
      $yesterday          = strtotime("yesterday $hour:00");
      $today              = strtotime("today $hour:00");
      
      $from =  date("Y-m-d H:i:s", $yesterday);
      $to =  date("Y-m-d H:i:s", $today);

       /*  $cards = DB::table('top_up_cryptos as tu')
            ->leftjoin('cards as c', 'tu.card_id', '=', 'c.id')
            ->select('tu.*','c.card_no')
            ->where("top_up_status","Wait for Process")
            ->whereBetween('tu.created_at', [$from, $to])
            ->get(); */
            $input = array(
                'top_up_status'=>'To Process'
            ); 
        
            TopUpCrypto::where("top_up_status","Wait for Process")->whereBetween('sgt_time', [$from, $to])->update($input);

            $this->info('Successfully updated all the status for today`s cut out time.');
    }
}
