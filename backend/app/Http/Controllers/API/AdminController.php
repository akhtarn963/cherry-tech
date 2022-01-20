<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User; 
use App\CompanyStaff; 
use App\CompanyCard; 
use App\CustCompany; 
use App\CustIndividual; 
use Illuminate\Support\Facades\Auth; 
use Validator;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;
use App\PublicHoliday; 

class AdminController extends Controller
{
    public $successStatus = 200;

    
    public function get_admin_data(){

        
        $query1 = DB::table('users as u')
            ->select(DB::raw("count(*) as total"),'u.user_type')
            ->whereIn('u.user_type', ['individual','company'])
            ->groupby('u.user_type')
            ->get();
        $users =   array();      
        foreach($query1 as $key=>$value){
            $users[ucfirst($value->user_type).' User'] = $value->total;
        }

        $query2 = DB::table('card_applications as ca')
            ->Join('users as u', 'u.id', '=', 'ca.user_id')
            ->select(DB::raw("count(*) as total"),'ca.status')
            ->where('ca.status','!=', 'reject')
            ->where('ca.application_type','individual')
            ->where('ca.is_completed',1)
            ->groupby('ca.status')
            ->get();
        $cardApplication =   array(); 
        $total = 0;     
        foreach($query2 as $key=>$value){            
            if($value->status=='success'){
                $cardApplication['Completed [Approved]'] = $value->total;
            }else{
                $total =  $total + $value->total;
            }
            $cardApplication['Pending [Submitted + In progress]'] = $total;            
        }

        $query3 = DB::table('card_applications as ca')
            ->Join('users as u', 'u.id', '=', 'ca.user_id')
            ->select(DB::raw("count(*) as total"),'ca.status')
            ->where('ca.status','!=', 'reject')
            ->where('ca.application_type','company')
            ->where('ca.is_completed',1)
            ->groupby('ca.status')
            ->get();
        $companyVerification =   array(); 
        $total = 0;     
        foreach($query3 as $key=>$value){            
            if($value->status=='success'){
                $companyVerification['Completed [Approved]'] = $value->total;
            }else{
                $total =  $total + $value->total;
            }

            $companyVerification['Pending [Submitted + In progress]'] = $total;
            
        }

        $query4 = DB::table('top_ups')
            ->select(DB::raw("count(*) as total"),'status')
            ->where('status','!=', 'failed')
            ->groupby('status')
            ->get();
        $topUps =   array(); 
        $total = 0;     
        foreach($query4 as $key=>$value){            
            if($value->status=='success'){
                $topUps['Completed [Approved]'] = $value->total;
            }else{
                $total =  $total + $value->total;
            }
            $topUps['Pending [Submitted + In progress]'] = $total;            
        }

        $query5 = DB::select("select count(*) as total,t.title FROM (select IF(ac.card_id,1,0) as card_id,IF(ac.card_id,'Assigned','Not Assigned') as title from cards as c
        left join assigned_cards as ac ON c.id=ac.card_id) as t group by t.card_id order by t.title");
        
        $cards =   array(); 
        $total = 0;     
        foreach($query5 as $key=>$value){            
            $cards[$value->title] = $value->total;           
        }

        $query4 = DB::table('top_up_cryptos')
            ->select(DB::raw("count(*) as total"),'top_up_status')
            ->where('verification_status','!=', 'rejected')
            ->groupby('top_up_status')
            ->get();
        $cryptoTopUps =   array(); 
        $total = 0;     
        foreach($query4 as $key=>$value){            
            $cryptoTopUps[$value->top_up_status] = $value->total;    
        }

        $from = date('Y-m-01');
        $to  = date('Y-m-t');
        $holidays = PublicHoliday::select('holiday_title',DB::raw('DATE_FORMAT(holiday_date, "%d %b,%Y") as holiday_date'))
        ->whereBetween('holiday_date', [$from, $to])
        ->get();

        return response()->json(
            [
                'success'=>1,
                'message'=>'',                
                'response' => '',
                'cardApplication' => $cardApplication,
                'companyVerification' => $companyVerification,
                'topUps' => $topUps,
                'cryptoTopUps' => $cryptoTopUps,
                'users' => $users,
                'cards'=>$cards,
                'holidays'=>$holidays,
            ],             
            $this-> successStatus
        ); 
    }
    
}
