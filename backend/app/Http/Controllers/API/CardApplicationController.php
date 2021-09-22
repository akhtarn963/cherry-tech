<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\CardApplications; 
use App\User; 
use App\CompanyStaff; 
use App\CompanyCard; 
use App\CustCompany; 
use App\CustIndividual; 
use App\TimeSlot; 
use Illuminate\Support\Facades\Auth; 
use Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\Models\Media;
use Spatie\Activitylog\Models\Activity;
use Mail;
use App\Mail\CherryMailer;
use App\Jobs\ProcessMedia;
use PDF;
use File;
use Chumper\Zipper\Zipper;
use FFMpeg\FFMpeg;
use FFMpeg\Format\Video\X264;
use Carbon\Carbon;
use App\sourceFund; 
use App\occupationIndustry; 
use App\occupationPosition;  

class CardApplicationController extends Controller
{
    public $successStatus = 200;

    /** 
     * Cards application api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function check_schedule($id =0, $start, $end){
            if($id>0){
                $check =   CardApplications::whereDate('meeting_time_from','>=',Date($start))->where('time_slot_id',$end)->where('id',$id)->get()->count();   
            }else{
                $check =   CardApplications::whereDate('meeting_time_from','>=',Date($start))->where('time_slot_id',$end)->get()->count();   
            }
            
            //$check =  DB::table('card_applications')->where('meeting_time_from','>=',$start)->where('meeting_time_to','>=',$end)->toSQL();  
            return $check;
    }
    
    public function get_application(User $User) 
    {
        $id = Auth::User()->id;
        $user_type = Auth::User()->user_type;
        // return $id."=>".$user_type;
        if($user_type=='company'){
            $application = DB::table('card_applications as ca')
            ->leftjoin('company_staffs as cs', 'cs.user_id', '=', 'ca.user_id')
            ->select('ca.meeting_status','ca.status','ca.is_completed',DB::raw('DATE_FORMAT(ca.completion_date, "%d %b,%Y") as completion_date'),'ca.ref_no','ca.id')
            ->where('cs.company_id',$id)
            ->get()->first();
        
            if(isset($application->id)){                
                $data = ($application) ? $application : 0;
                if($application && $application->is_completed ==1 && $application->status=='success'){
                    $message = "The company verfication process is completed. You can apply for cards."; 
                }elseif($application && $application->is_completed ==1 && $application->status!='success'){
                    $message = "The company verfication process is completed. Waiting for approval."; 
                }elseif($application && $application->is_completed ==0){
                    $message = "The company verfication process is not completed. Please complete the process."; 
                }else{
                    $message = "This is not verified company. Please fill the verification form.";
                }
                return response()->json(['success'=>1,'message'=>$message,'response'=>$data], $this->successStatus);
            }
            else{
                try{
                    // create user
                    $password = '123456';
                    $userdata = array(
                        'email'=>'dummy'.Auth::User()->id.'@gmail.com',
                        'password'=>Hash::make($password),
                        'user_type'=>'staff',
                        'status'=>'active',
                    );
                    $user = User::create($userdata);
                    /* $user->email .= $user->id;
                    $user->save(); */

                    $lastInsertedId = $user->id;
                    // create staff
                    $data = array(
                        'company_id'=>Auth::User()->id,
                        'user_id'=>$lastInsertedId,
                    );
                    
                    $staff = CompanyStaff::create($data);
                    
                    $ref_no_q =   CardApplications::latest()->take(1)->first();   
                    if($ref_no_q){
                        $ref_no = $ref_no_q->ref_no;
                        $ref_no_str = explode('-',$ref_no);
                        ++$ref_no_str[1] ;
                        $new_ref_no = $ref_no_str[0].'-'.str_pad($ref_no_str[1],7,"0",STR_PAD_LEFT);
                        $input['ref_no'] = $new_ref_no;  
                    }else{
                        $input['ref_no'] = 'APL-0000001';
                    }
                    $input['user_id'] = $lastInsertedId;
                    $input['application_type'] = 'company';
                    $input['application_date'] = date("Y-m-d");
                    $application =  CardApplications::create($input);
                    $data = ($application) ? $application : 0;
                    $data->is_completed = 0;
                    return response()->json(['success'=>1,'message'=>"",'response'=>$data], $this->successStatus);
                }
                catch(Exception $e) {
                    echo 'Message: ' .$e->getMessage();
                    return response()->json(['success'=>0,'message'=>$e->getMessage(),'error'=>$e->getMessage()], $this-> successStatus);            
                }
            }
        }else{
            $aplication_count =   CardApplications::where('user_id',Auth::User()->id)->where('application_type','individual')->where('status','!=','reject')->count(); 
            if($aplication_count <2){
            $ref_no_q =   CardApplications::latest()->take(1)->first();   
                    if($ref_no_q){
                        $ref_no = $ref_no_q->ref_no;
                        $ref_no_str = explode('-',$ref_no);
                        ++$ref_no_str[1] ;
                        $new_ref_no = $ref_no_str[0].'-'.str_pad($ref_no_str[1],7,"0",STR_PAD_LEFT);
                        $input['ref_no'] = $new_ref_no;  
                    }else{
                        $input['ref_no'] = 'APL-0000001';
                    }
                    $input['user_id'] = Auth::User()->id;
                    $input['application_type'] = 'individual';
                    $input['application_date'] = date("Y-m-d");
                    $application =  CardApplications::create($input);
                    return response()->json(['success'=>1,'message'=>"",'response'=>$application], $this->successStatus);
                }else{
                    return response()->json(['success'=>0,'message'=>"You can not apply for more than 2 cards.",'response'=>''], $this->successStatus);
                }
        }
    }
    public function company_card_request(Request $request){
        $validator = Validator::make($request->all(), [  
            'no_of_cards' => 'required',  
        ]);
        if ($validator->fails()) { 
                    return response()->json(['success'=>1,'message'=>$validator->errors(),'error'=>$validator->errors()], $this-> successStatus);            
                }   
        $data = array(
            'user_id' => Auth::User()->id,
            'no_of_cards' =>$request->no_of_cards
        );

        $application =  CompanyCard::create($data); 
        $user = User::where('user_type','super-admin')->get()->first();
        if(Auth::User()->user_type=='company'){
            $user->first_name = CustCompany::select("company_name")->where('user_id',Auth::User()->id)->get()->first()->company_name;
        }
        $user->number_of_cards = $request->no_of_cards;
        Mail::to($user->email)
            ->send(new CherryMailer($user, 14)); // second param is the template id, 3rd param is status
        Activity('Card Request')->withProperties($data)->log('Number of cards required');
        return response()->json(['success'=>1,'message'=>"Your Card request has been submitted. Please knidly wait for our Admin to contact you shortly!",'response'=>$request->all()], $this-> successStatus); 
    }
    public function get_user_applications() 
    { 
        $ref_model_id = Auth::User()->ref_model_id;
        $user_id = Auth::User()->id;
        $user_type = Auth::User()->user_type;
        //$applications = CardApplications::where('ref_model_id',$ref_model_id)->where('application_type',$user_type)->get(); 
        /* if($user_type=='individual'){
        $applications = DB::table('card_applications as ca')
                        ->where('ca.user_id',$user_id)
                        ->where('ca.application_type',$user_type)
                        // ->where('ca.status','!=','reject')
                        ->select('ca.*',DB::raw('DATE_FORMAT(ca.application_date, "%d %b,%Y") as application_date'),DB::raw('DATE_FORMAT(ca.completion_date, "%d %b,%Y") as completion_date'))->get(); 
        }else */if($user_type=='company'){
            $applications = DB::table('card_applications as ca')
                            ->leftJoin('company_staffs as cs', function($join)
                                        {                           
                                            $join->on('cs.user_id', '=', 'ca.user_id');
                                        })
                            ->where('cs.company_id',$user_id)
                            ->where('ca.application_type','company')
                            // ->where('ca.status','!=','reject')
                            ->select('ca.*',DB::raw('DATE_FORMAT(ca.application_date, "%d %b,%Y") as application_date'),DB::raw('DATE_FORMAT(ca.completion_date, "%d %b,%Y") as completion_date'))->get(); 
        }else{
            $applications = DB::table('card_applications as ca')
                            ->where('ca.user_id',$user_id)
                            ->where('ca.application_type','!=','company')
                            // ->where('ca.status','!=','reject')
                            ->select('ca.*',DB::raw('DATE_FORMAT(ca.application_date, "%d %b,%Y") as application_date'),DB::raw('DATE_FORMAT(ca.completion_date, "%d %b,%Y") as completion_date'))->get(); 
            }
        if($applications){
            return response()->json(['success'=>1,'message'=>"",'response' => $applications], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"User not found.",'error'=>'User not found.'], $this-> successStatus); 
        }
        
    } 

    public function card_applications_list( Request $request ) {
        if($request->application_type=='company'){
            $query = DB::table('card_applications as ca')                    
                    ->leftJoin('company_staffs as cs', 'cs.user_id', '=', 'ca.user_id')
                    ->leftJoin('cust_companies as cc', 'cc.user_id', '=', 'cs.company_id')
                    ->Join('users as u', 'u.id', '=', 'cs.company_id')   
                    ->leftJoin('time_slots as ts', 'ca.time_slot_id', '=', 'ts.id')                     
                    ->select('ca.*','cc.company_name', 'u.email','u.phone','ts.time_from','ts.time_to')
                    ;
        }else{
        $query = DB::table('card_applications as ca')
                    ->Join('users as u', 'u.id', '=', 'ca.user_id')   
                    ->leftJoin('time_slots as ts', 'ca.time_slot_id', '=', 'ts.id')                     
                    ->select('ca.*','u.first_name', 'u.last_name', 'u.email','u.phone','ts.time_from','ts.time_to')
                    ;
        }
            if ($request->has('status') && $request->status!='reject') {
                $query->where('ca.is_completed',1);
            }
            if ($request->has('application_type') && $request->application_type) {
                $query->where('ca.application_type', '=', $request->application_type);
            }
            if ($request->has('status') && $request->status) {
                $query->where('ca.status', '=', $request->status);
            }
            if ($request->has('meeting_status') && $request->meeting_status) {
                $query->where('ca.meeting_status', '=', $request->meeting_status);
            }
            if ($request->has('sort') && $request->sort) {
                $sorting = json_decode($request->sort);
                $query->orderBy('application_date', $sorting[0]->type);
                $query->orderBy('ca.id', 'desc');
            }else{
                $query->orderBy('application_date', 'desc');
                $query->orderBy('ca.id', 'desc');
            }
        
        $applications = $query->paginate($request->perPage);       
        // Total Records 
        $countRecords = $applications->total();    

        $data =   (object) array();        

        foreach($applications as $key=>$value){
            $data->$key = $value;
            $from_time = Date("H:i",strtotime($value->time_from));
            $from_to = Date("H:i",strtotime($value->time_to));
            $data->$key->meeting_date = Date("Y-m-d",strtotime($value->meeting_time_from));
            $data->$key->meeting_time = $from_time.' - '.$from_to;
            $data->$key->action = ''; 
        }

        return response()->json(
            [
                'success'=>1,
                'message'=>"",                
                'response' => $data,
                'countRecords'=>$countRecords,
            ],             
            $this-> successStatus
        ); 
     }

     public function view_application( $id , Request $request) {
       // return $header = $request->header('Authorization');exit;
         $user_id = CardApplications::where("id",$id)->first()->user_id;
        $user_type = User::where("id",$user_id)->first()->user_type;
        if($user_type=='individual'){
            $application = DB::table('card_applications as ca')
                         ->leftJoin('time_slots as ts', 'ca.time_slot_id', '=', 'ts.id')
                        ->leftJoin('users as u', 'u.id', '=', 'ca.user_id') 
                        ->leftJoin('cust_individuals as cust', 'cust.user_id', '=', 'ca.user_id') 
                        ->select('ca.*','u.first_name', 'u.last_name', 'u.email','u.phone','cust.birth_date','cust.gender','cust.present_address','cust.present_post_code','cust.present_city','cust.perm_address','cust.perm_post_code','cust.perm_city','cust.present_country','cust.perm_country','ts.time_from','ts.time_to','cust.chinese_name','cust.id_passport','cust.expiry_date','cust.fund_source','cust.occupation_industry','cust.occupation_position')
                        ->where('ca.id',$id)
                        ->groupBy('ca.id')
                        ->get()->first();
        }else{
            $application = DB::table('card_applications as ca')
                         ->leftJoin('time_slots as ts', 'ca.time_slot_id', '=', 'ts.id')
                        ->leftJoin('users as u', 'u.id', '=', 'ca.user_id') 
                        ->leftJoin('company_staffs as cust', 'cust.user_id', '=', 'ca.user_id') 
                        ->select('ca.*','u.first_name', 'u.last_name', 'u.email','u.phone','cust.birth_date','cust.gender','cust.present_address','cust.present_post_code','cust.present_city','cust.perm_address','cust.perm_post_code','cust.perm_city','cust.present_country','cust.perm_country','ts.time_from','ts.time_to')
                        ->where('ca.id',$id)
                        ->groupBy('ca.id')
                        ->get()->first();
        }
        
                     
                    $application->time_from = Date("H:i",strtotime($application->time_from));
                    $application->time_to = Date("H:i",strtotime($application->time_to));
                    $application->birth_date = Date("d M, Y",strtotime($application->birth_date));
                    $application->application_date = Date("d M, Y",strtotime($application->application_date));
                    $application->meeting_date = Date("d M, Y",strtotime($application->meeting_time_from));
                    $application->meeting_time = $application->time_from.' - '.$application->time_to;
                    if(Auth::User()->user_type=='super-admin'){
                        $application->gender = ucfirst($application->gender);
                    }
                    $application->address = $application->present_address.', '.$application->present_post_code.', '.$application->present_city;                   

                    $CardApplications = CardApplications::find($id);
                    $media = $CardApplications->getMedia('documents');
                    if($media){
                        $media_link=[];
                        foreach($media as $key=>$value){
                            $name = $value->name;
                            $url = $value->getFullUrl();
                            $filename = $value->file_name;
                            $title = ucfirst(str_replace('_',' ',$value->name));
                            $file_type = $value->mime_type;
                            $media_link[] = ['name'=>$name,'url'=>$url,'filename'=>$filename,'title'=>$title,'file_type'=>$file_type];
                        }
                    }
        return response()->json(
            [
                'success'=>1,
                'message'=>"",                
                'response' => $application,
                'media' => $media_link,
            ],             
            $this-> successStatus
        ); 
     }
     public function view_company_application( $id ) {

        $application = DB::table('card_applications as ca')
                        ->leftJoin('time_slots as ts', 'ca.time_slot_id', '=', 'ts.id')
                        ->leftJoin('users as u', 'u.id', '=', 'ca.user_id')                        
                        ->leftJoin('company_staffs as staff', 'staff.user_id', '=', 'u.id') 
                        ->leftJoin('cust_companies as com', 'com.user_id', '=', 'staff.company_id') 
                        ->leftJoin('users as comu', 'comu.id', '=', 'staff.company_id')
                        ->select('ca.*','u.first_name', 'u.last_name', 'u.email','u.phone','staff.designation','staff.birth_date','staff.gender','staff.present_address','staff.present_city','staff.present_post_code','staff.present_country','staff.perm_address','staff.perm_city','staff.perm_post_code','staff.perm_country','com.company_name','com.reg_no','com.company_phone','com.address','com.post_code' ,'com.country','ts.time_from','ts.time_to',DB::raw("comu.email as company_email"))
                        ->where('ca.id',$id)
                        ->groupBy('ca.id')
                        ->get()->first();
                    $application->email = ($application->email !='dummy'.Auth::User()->id.'@gmail.com') ? $application->email  : '';  
                    $application->time_from = Date("H:i",strtotime($application->time_from));
                    $application->time_to = Date("H:i",strtotime($application->time_to));
                    $application->birth_date = ($application->birth_date) ? Date("d M, Y",strtotime($application->birth_date)) : Date("d M, Y",strtotime('-18 years'));
                    $application->application_date = Date("d M, Y",strtotime($application->application_date));
                    $application->meeting_date = Date("d M, Y",strtotime($application->meeting_time_from));
                    $application->meeting_time = $application->time_from.' - '.$application->time_to;

                    $CardApplications = CardApplications::find($id);
                    $media = $CardApplications->getMedia('documents');
                    $media_link=[];
                    if($media){                        
                        foreach($media as $key=>$value){
                            $name = $value->name;
                            $url = $value->getFullUrl();
                            $filename = $value->file_name;
                            $title = ucfirst(str_replace('_',' ',$value->name));
                            $media_link[] = ['name'=>$name,'url'=>$url,'filename'=>$filename,'title'=>$title];
                        }
                    }
        return response()->json(
            [
                'success'=>1,
                'message'=>"",                
                'response' => $application,
                'media' => $media_link,
            ],             
            $this-> successStatus
        ); 
     }

     public function update_application_status($id, Request $request) 
    { 
        $data = array(
            'status'=>$request->status,
            'meeting_status'=>$request->meeting_status,
            'remarks'=>$request->remarks,
            'notes'=>$request->notes,
            'video_meeting_link'=>$request->video_meeting_link,
        );
        /* if($request->status=='success'){
            $data['is_completed'] = 1;
            $data['completion_date'] = date("Y-m-d");
        }else{
            $data['is_completed'] = 0;
        } */
        $application = CardApplications::find($id);  
        $user_id = $application->user_id;  
        $update =  CardApplications::where('id',$id)->update($data);  
        if($update==1){
            $user = User::find($user_id);
            $user->remarks = $request->remarks;
            if($application->application_type=='individual'){
            $user->video_meeting_link = $request->video_meeting_link;
            $user->meeting_date = Date("d F Y ",strtotime($application->meeting_time_from)); 
            $timeSlot = TimeSlot::where('id',$application->time_slot_id)->get()->first();
            $user->meeting_time = Date("h:i A",strtotime($timeSlot->time_from)).' - '.Date("h:i A",strtotime($timeSlot->time_to));
            }
            // send email
            if($request->status=='inprogress' && $application->status != 'inprogress'){
               Mail::to($user->email)
            ->send(new CherryMailer($user, 3));
            }
            if($request->status=='success' && $application->status  != 'success'){
                Mail::to($user->email)
             ->send(new CherryMailer($user, 12));
             }
             if($request->status=='reject' && $application->status  != 'reject'){
                Mail::to($user->email)
             ->send(new CherryMailer($user, 13));
             }
            
            if($request->meeting_status=='confirm' && $application->meeting_status != 'confirm'){
                Mail::to($user->email)
                ->send(new CherryMailer($user, 11));
            }

            return response()->json(['success'=>1,'message'=>"Application status updated successfully",'response' => $user], $this-> successStatus); 
        }elseif($update==0){
            return response()->json(['success'=>1,'message'=>"Nothing changed.",'response' => "Nothing changed."], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Something went wrong.",'error'=>'Something went wrong.'], $this-> successStatus); 
        }
        
    }

    public function update_application($id, Request $request){
        $CardApplications = CardApplications::find($id);
        if(!$CardApplications){
            return response()->json(['success'=>0,'message'=>'Application does not exist.','error'=>''], $this-> successStatus); 
        }
        if($CardApplications->is_completed == 1){
            return response()->json(['success'=>0,'message'=>'Application already submitted.','error'=>''], $this-> successStatus); 
        }
        $validImageTypes = ['image/gif', 'image/jpeg', 'image/png','application/pdf'];
        $input = $request->all(); 
        $input['fund_source'] = json_decode($request->fund_source);
        $input['occupation_industry'] = json_decode($request->occupation_industry);
        $input['occupation_position'] = json_decode($request->occupation_position);
        $time = time();
        if($request->step_id == '1'){
            $id = Auth::User()->id;
            $fund_source = json_decode($request->fund_source,true);
            // check if other selected for source of funds
            $key1 = array_search('-1', array_column($fund_source, 'id'));
            if($key1){
                $title_1 = $fund_source[$key1]['title'];
                $post = array(
                    'title' =>$title_1
                );
                $result = sourceFund::where('title', $title_1)->first();
                if(!$result){
                    $sourceFund =  sourceFund::create($post); 
                    $fund_source[$key1]['id'] = $sourceFund['id'];
                }else{
                    return response()->json(['success'=>0,'message'=>"Source Fund already exist.",'response'=>''], $this-> successStatus);
                } 
            }
            // check if other selected for industry
            $occupation_industry = json_decode($request->occupation_industry,true);
            $key2 = array_search('-1', $occupation_industry);
            //echo $key2;exit;
            if($key2){
                $title_2 = $occupation_industry['title'];
                $data = array(
                    'title' =>$title_2
                );
                $result = occupationIndustry::where('title', $title_2)->first();
                if(!$result){
                    $occupationIndustry =  occupationIndustry::create($data); 
                    $occupation_industry['id'] = $occupationIndustry['id'];
                    }else{
                    return response()->json(['success'=>0,'message'=>"Occupation Industry already exist.",'response'=>''], $this-> successStatus);
                }
            }
            $occupation_position = json_decode($request->occupation_position,true);
            $key3 = array_search('-1', $occupation_position);
            if($key3){
                $title_3 = $occupation_position['title'];
                $data = array(
                    'title' =>$title_3
                );
                $result = occupationPosition::where('title', $title_3)->first();
                if(!$result){
                    $occupationPosition =  occupationPosition::create($data);
                    $occupation_position['id'] = $occupationPosition['id'];
                }else{
                    return response()->json(['success'=>0,'message'=>"Occupation Position already exist.",'response'=>''], $this-> successStatus);
                } 
            }
            $getData =  CustIndividual::where('user_id',$id)->get()->first();
            $data = array(
                'gender'=>($getData->gender) ? $getData->gender : $request->gender,
                'present_address'=>($getData->present_address) ? $getData->present_address : $request->present_address,
                'present_country'=>($getData->present_country) ? $getData->present_country : $request->present_country,
                'perm_country'=>($getData->perm_country) ? $getData->perm_country : $request->perm_country,
                'chinese_name'=>$request->chinese_name,
                'birth_date'=>($getData->birth_date) ? $getData->birth_date : date("Y-m-d",strtotime($request->birth_date)),
                'id_passport'=>($getData->id_passport) ? $getData->id_passport : $request->id_passport,
                'expiry_date'=>($getData->expiry_date) ? $getData->expiry_date : date("Y-m-d",strtotime($request->expiry_date)),
                'fund_source'=>json_encode($fund_source),
                'occupation_industry'=>json_encode($occupation_industry),
                'occupation_position'=>json_encode($occupation_position)
            );   
            CustIndividual::where('user_id',$id)->update($data);  
            $CardApplications->step_id = 1; 
            $CardApplications->save();              
        }
        if($request->step_id == 2){
            if ($request->file()  &&  $request->file('passport_id_img') && $request->file('passport_id_img')->isValid()) {
                /* if (!in_array($request->file('passport_id_img')->getClientMimeType(), $validImageTypes)) {
                    $message = "Please upload file types 'image/jpeg', 'image/png','application/pdf' for passport / personal ID";
                    return response()->json(['success'=>0,'message'=>$message, 'error'=> ''], $this->successStatus); 
                }
                else{ */
                    $media = Media::whereName('passport_id_img')->where('model_id',$id)->first();
                    if($media)
                    $media->delete();
                    $CardApplications->addMediaFromRequest('passport_id_img')->usingName('passport_id_img')->toMediaCollection('documents');
                    $input['passport_id_img'] = $request->file('passport_id_img')->getClientOriginalName();
                //}
            }
            else{
                $message = "Passport / personal ID image is required";
                return response()->json(['success'=>0,'message'=>$message, 'error'=> ''], $this->successStatus); 
            }  
            if ($request->file()  &&  $request->file('passport_holding_img') && $request->file('passport_holding_img')->isValid()) {
                /* if (!in_array($request->file('passport_holding_img')->getClientMimeType(), $validImageTypes)) {
                    $message = "Please upload file types 'image/jpeg', 'image/png','application/pdf' for passport holding image";
                    return response()->json(['success'=>0,'message'=>$message, 'error'=> ''], $this->successStatus); 
                }
                else{ */
                    $media = Media::whereName('passport_holding_img')->where('model_id',$id)->first();
                    if($media)
                    $media->delete();
                    $CardApplications->addMediaFromRequest('passport_holding_img')->usingName('passport_holding_img')->toMediaCollection('documents'); 
                    $input['passport_holding_img'] = $request->file('passport_holding_img')->getClientOriginalName();
                //}
            }
            else{
                $message = "Passport holding image is required";
                return response()->json(['success'=>0,'message'=>$message, 'error'=> ''], $this->successStatus); 
            }
            /* if ($request->file()  && $request->file('selfie_video') && $request->file('selfie_video')->isValid()) {
                $media = Media::whereName('selfie_video')->where('model_id',$id)->first();
                if($media)
                    $media->delete();
                
                $CardApplications->addMediaFromRequest('selfie_video')->usingName('selfie_video')->toMediaCollection('documents'); 
                $input['selfie_video'] = $request->file('selfie_video')->getClientOriginalName();
                $CardApplications->step_id = 2; 
                $CardApplications->save();

                $media = $CardApplications->getMedia("documents");
                
                $job = (new ProcessMedia($media, "passport_id_img"))->delay(Carbon::now()->addSeconds(1));
                dispatch($job);
                $job = (new ProcessMedia($media, "passport_holding_img"))->delay(Carbon::now()->addSeconds(1));
                dispatch($job);
                $job = (new ProcessMedia($media, "selfie_video"))->delay(Carbon::now()->addSeconds(1));
                dispatch($job);
            }
            else{
                $message = "Selfie video is required";
                return response()->json(['success'=>0,'message'=>$message, 'error'=> ''], $this->successStatus); 
            } */
        }
        if($request->step_id == 3){
            if ($request->file()  &&  $request->file('address_verification') && $request->file('address_verification')->isValid()) {
                /* if (!in_array($request->file('address_verification')->getClientMimeType(), $validImageTypes)) {
                    $message = "Please upload file types 'image/jpeg', 'image/png','application/pdf' for Address verification";
                    return response()->json(['success'=>0,'message'=>$message, 'error'=> ''], $this->successStatus); 
                }
                else{ */
                    $media = Media::whereName('address_verification')->where('model_id',$id)->first();
                    if($media)
                    $media->delete();
                    $CardApplications->addMediaFromRequest('address_verification')->usingName('address_verification')->toMediaCollection('documents'); 
                    $input['address_verification'] = $request->file('address_verification')->getClientOriginalName();
                    $CardApplications->step_id = 3; 
                    $CardApplications->save();
                    $job = (new ProcessMedia($CardApplications->getMedia("documents"), "address_verification"))->delay(Carbon::now()->addSeconds(1));
                    dispatch($job);
                //}
            }
            else{
                $message = "Address verification file is required";
                return response()->json(['success'=>0,'message'=>$message, 'error'=> ''], $this->successStatus); 
            }
        }
        if($request->step_id == 4){
            $CardApplications->meeting_time_from = date("Y-m-d H:i:s",strtotime($request->meeting_time_from));
            $CardApplications->time_slot_id = $request->time_slot_id; 
            if($request->meeting_time_from && $request->time_slot_id){
                $check_schedule = $this->check_schedule($id,$request->meeting_time_from,$request->time_slot_id);
                if($check_schedule < 3) {
                    $CardApplications->is_completed = 1;
                    $CardApplications->completion_date = date("Y-m-d"); 
                    $CardApplications->status = 'submitted'; 
                    $CardApplications->step_id = 4; 
                    $CardApplications->save();
                    $input = $request->all();                
                
                    $user = Auth::User();
                    Mail::to($user->email)
                    ->send(new CherryMailer($user, 9)); // second param is the template id, 3rd param is status
                // notify admin
                $userAdmin = User::where('user_type','super-admin')->get()->first();
                $userAdmin->first_name = $user->first_name;            
                $userAdmin->refference_no = $CardApplications->ref_no;
                Mail::to($userAdmin->email)
                    ->send(new CherryMailer($userAdmin, 15)); // second param is the template id, 3rd param is status
                }
                else{
                    return response()->json(['success'=>0,'message'=>"This meeting slot is full. Please choose another.",'error'=>'This meeting slot is full. Please choose another.'], $this-> successStatus); 
                }  
            }else{
                return response()->json(['success'=>0,'message'=>"Meeting date and time is required.",'response'=>''], $this-> successStatus); 
            }       
        } 
        return response()->json(['success'=>1,'message'=>"Application submitted successfully",'response' => $input, "time" => (time() - $time)], $this-> successStatus);      
    }

    public function compress_image($media, $info_type){
        if($media){
            foreach($media as $key=>$value){
                $filename = $value->file_name;
                if(strstr($value->mime_type, "image") && $value->name == $info_type && $value->size > 102400){
                    $image_path = storage_path('app/public/').$value->id."/".$filename;

                    if ($value->mime_type == 'image/jpeg') $image = imagecreatefromjpeg($image_path);
                    elseif ($value->mime_type == 'image/jpg') $image = imagecreatefromjpeg($image_path);
                    elseif ($value->mime_type == 'image/gif') $image = imagecreatefromgif($image_path);
                    elseif ($value->mime_type == 'image/png') $image = imagecreatefrompng($image_path);
                    $percent = (102400 / $value->size) * 100;
                    imagejpeg($image, $image_path, $percent); //compress image here
                    $image_size = File::size($image_path); //after compressing image
                    Media::find($value->id)->update(["size" => $image_size, "mime_type"=>$value->mime_type]);
                }
            }
        }
    }

    public function company_verification($id, Request $request){
        $CardApplications = CardApplications::find($id);
        $validImageTypes = ['image/gif', 'image/jpeg', 'image/png','application/pdf'];
        if($CardApplications->is_completed == 1){
            return response()->json(['success'=>0,'message'=>'Company is already under verfication process.','error'=>''], $this-> successStatus); 
        }
        $input = $request->all();
        if($request->step_id == 1){
            if ($request->file()  &&  $request->file('company_verification') && $request->file('company_verification')->isValid()) {
                /* if ($request->file('company_verification')->getClientMimeType() != "application/pdf") {
                    $message = "Please upload file type PDF for Company verification";
                    return response()->json(['success'=>0,'message'=>$message, 'error'=> ''], $this->successStatus); 
                }
                else if ($request->file('company_verification')->getSize() > 52428800) {
                    $message = "Please upload pdf file with maximum size 80mb for Company verification";
                    return response()->json(['success'=>0,'message'=>$message, 'error'=> ''], $this->successStatus); 
                }
                else{ */
                    $media = Media::whereName('company_verification')->where('model_id',$id)->first();
                    if($media)
                    $media->delete();
                    $CardApplications->addMediaFromRequest('company_verification')->usingName('company_verification')->toMediaCollection('documents'); 
                    $input['company_verification'] = $request->file('company_verification')->getClientOriginalName();
                    $CardApplications->step_id = 1; 
                    $CardApplications->save();   
                //}
            }
            else{
                $message = "Company verification file is required";
                return response()->json(['success'=>0,'message'=>$message, 'error'=> ''], $this->successStatus); 
            }
        }
        if($request->step_id == 2){
            if ($request->file()  &&  $request->file('address_verification') && $request->file('address_verification')->isValid()) {
                /* if (!in_array($request->file('address_verification')->getClientMimeType(), $validImageTypes)) {
                    $message = "Please upload file types 'image/jpeg', 'image/png','application/pdf' for Address verification";
                    return response()->json(['success'=>0,'message'=>$message, 'error'=> ''], $this->successStatus); 
                }
                else{ */
                    $media = Media::whereName('address_verification')->where('model_id',$id)->first();
                    if($media)
                    $media->delete();
                    $CardApplications->addMediaFromRequest('address_verification')->usingName('address_verification')->toMediaCollection('documents'); 
                    $input['address_verification'] = $request->file('address_verification')->getClientOriginalName();
                    $CardApplications->step_id = 2; 
                    $CardApplications->save();
                    $job = (new ProcessMedia($CardApplications->getMedia("documents"), "address_verification"))->delay(Carbon::now()->addSeconds(1));
                    dispatch($job);
                //}
            }
            else{
                $message = "Address verification file is required";
                return response()->json(['success'=>0,'message'=>$message, 'error'=> ''], $this->successStatus); 
            }
        }
        if($request->step_id == 3){
            //echo $request->email;exit;
           $duplicate =  $this->email_duplication_check($request->email,$request->user_id);
           //echo $duplicate;exit;
           if($duplicate){
            return response()->json(['success'=>0,'message'=>'Email is already exists, use another!','error'=>'Email is already exists, use another!'], $this->successStatus);  exit;
           }

           $checkUser = $this->valid_user_check($request->user_id,Auth::User()->id);
           //echo $checkUser;exit;
           if($checkUser){
            return response()->json(['success'=>0,'message'=>'Invalid User id!','error'=>'The User_id is not valid!'], $this->successStatus);  exit;
           } 

            $password = Str::lower($request->first_name).'_123';
            $userdata = array(
                'first_name'=>$request->first_name,
                'last_name'=>$request->last_name,
                'email'=>$request->email,
                'password'=>Hash::make($password),
                'phone'=>str_replace(' ','',$request->phone),
                'country_code'=>$request->country_code,
            );
            User::find($request->user_id)->update($userdata);   
            $data = array(
                'company_id'=>Auth::User()->id,
                'user_id'=>$request->user_id,
                'designation'=>$request->designation,
                'birth_date'=>$request->birth_date,
                'gender'=>$request->gender,
                'present_address'=>$request->present_address,
                'present_country'=>$request->present_country,
                'perm_country'=>$request->perm_country,
            );
            $staff =   CompanyStaff::where(["user_id" => $request->user_id, "company_id" => Auth::User()->id])->update($data);  
            $CardApplications->step_id = 3; 
            $CardApplications->save();   
 
        }
        if($request->step_id == 4){
            if ($request->file()  &&  $request->file('employment_letter')  && $request->file('employment_letter')->isValid()) {
                /* if (!in_array($request->file('employment_letter')->getClientMimeType(), $validImageTypes)) {
                    $message = "Please upload file types 'image/jpeg', 'image/png','application/pdf' for Employment proof";
                    return response()->json(['success'=>0,'message'=>$message, 'error'=> ''], $this->successStatus); 
                }
                else{ */
                    $media = Media::whereName('employment_letter')->where('model_id',$id)->first();
                    if($media)
                        $media->delete();
                    $CardApplications->addMediaFromRequest('employment_letter')->usingName('employment_letter')->toMediaCollection('documents'); 
                    $input['employment_letter'] = $request->file('employment_letter')->getClientOriginalName();
                    $CardApplications->step_id = 4; 
                    $CardApplications->save();   
                    $job = (new ProcessMedia($CardApplications->getMedia("documents"), "employment_letter"))->delay(Carbon::now()->addSeconds(1));
                    dispatch($job);
                //}
            }
            else{
                $message = "Employment letter file is required";
                return response()->json(['success'=>0,'message'=>$message, 'error'=> ''], $this->successStatus); 
            }
            $CardApplications->is_completed = 1;
            $CardApplications->completion_date = date("Y-m-d"); 
            // notify admin
            $userAdmin = User::where('user_type','super-admin')->get()->first();
            if(Auth::User()->user_type=='company'){
                $userAdmin->first_name = CustCompany::select("company_name")->where('user_id',Auth::User()->id)->get()->first()->company_name;
            }            
            $userAdmin->refference_no = $CardApplications->ref_no;
            Mail::to($userAdmin->email)
                ->send(new CherryMailer($userAdmin, 15)); // second param is the template id, 3rd param is status
            // confirm user
            $user = Auth::User();
            $company_name = CustCompany::where("user_id",$user->id)->get()->first()->company_name;
            $user->first_name = $company_name;
            Mail::to($user->email)
                ->send(new CherryMailer($user, 10));
        }
        $CardApplications->save();
        return response()->json(['success'=>1,'message'=>"Application submitted successfully",'response' => $input], $this-> successStatus);
    }

    public function email_duplication_check($user_email, $user_id) 
    { 
        //echo $user_id.$user_email;exit;
        if(isset($user_id)){
            //echo '1';
            $user = User::where('email',$user_email)->where('id', '<>', $user_id)->get()->first();
        }
        else{
            $user = User::where('email',$user_email)->get()->first(); 
        }
        //echo $user;exit;
        if($user) {
            return true;
        }else{
            return false;
        } 
    }

    public function valid_user_check($user_id,$company_id) 
    { 
        //echo $user_id.'_'.$company_id;
        $user = DB::table('users  as u')
        ->leftJoin('company_staffs as cs', 'cs.user_id', '=', 'u.id') 
            ->select("u.email")
            ->where('cs.company_id',$company_id)
            ->where('u.id',$user_id)
            ->get()->first();
    //print_r($user->email);exit;
        if(!$user) {
            return true;
        }else{
            return false;
        } 
    }


    public function get_time_slots($date="") 
    { 
        //$id = Auth::User()->id;
        $slots = DB::table('time_slots as ts')
            ->leftJoin('card_applications as ca', function($join) use ($date){
                $join->on('ca.time_slot_id', '=', 'ts.id');
                if(!empty($date)){
                    $join->on(DB::raw('DATE(meeting_time_from)'), '=', DB::raw("'".$date."'"));
                }
            })
            ->select("ts.id",DB::raw("TIME_FORMAT(ts.time_from, '%h:%i %p') as time_from"),DB::raw("TIME_FORMAT(ts.time_to, '%h:%i %p') as time_to"),DB::raw("count(ca.time_slot_id) as count"),DB::raw("ts.time_from as org_time_from"),DB::raw("ts.time_to as org_time_to"))
            ->groupBy('ts.id')
            ->get();
            return response()->json(['success'=>1,'message'=>"",'response' => $slots], $this-> successStatus); 
        
    }

    public function get_available_time_slots(Request $request) 
    { 
        $date = $request->date;
        $timezone = $request->time_zone;
        date_default_timezone_set($timezone);//Asia/Karachi     
        $current_time = date("H:i:s");

        $slots = DB::table('time_slots as ts')
            ->leftJoin('card_applications as ca', function($join) use ($date){
                $join->on('ca.time_slot_id', '=', 'ts.id');
                if(!empty($date)){
                    $join->on(DB::raw('DATE(meeting_time_from)'), '=', DB::raw("'".$date."'"));
                }
            })
            ->select("ts.id",DB::raw("TIME_FORMAT(ts.time_from, '%h:%i %p') as time_from"),DB::raw("TIME_FORMAT(ts.time_to, '%h:%i %p') as time_to"),DB::raw("count(ca.time_slot_id) as count"),DB::raw("ts.time_from as org_time_from"),DB::raw("ts.time_to as org_time_to"))
            ->groupBy('ts.id')
            ->havingRaw('count < ?',[3])
            ->get();
            $data =   (object) array();   
            $current_date = date("Y-m-d");
            $i=0;
            foreach($slots as $key=>$value){                
                if($date == $current_date){
                    if($value->org_time_from > $current_time){
                        $data->$i = $value;
                        unset($data->$i->count);
                        unset($data->$i->org_time_from);
                        unset($data->$i->org_time_to);
                        $i++;
                    }                    
                }else{
                    $data->$i = $value;
                        unset($data->$i->count);
                        unset($data->$i->org_time_from);
                        unset($data->$i->org_time_to);
                        $i++;
                }       
                
            }
            return response()->json(['success'=>1,'message'=>"",'response' => $data], $this-> successStatus); 
        
    }

    public function generatefiles($id){ 
        try{
            $application = CardApplications::find($id); 
            $media = $application->getMedia("documents");
            if($media){
                $video_path = "";
                $verification_pdf = "";
                $media_link = [];
                $pdf_docs = [];
                foreach($media as $key=>$value){
                    // print_r($value);
                    // exit;
                    $name = $value->name;
                    $url = $value->getFullUrl();
                    $filename = $value->file_name;
                    $title = ucfirst(str_replace('_',' ',$value->name));
                    if(strstr($value->mime_type, "video")){
                        $video_path = storage_path('app/public/').$value->id."/".$filename;
                    }
                    else if(strstr($value->mime_type, "pdf")){
                        $verification_pdf = storage_path('app/public/').$value->id."/".$filename;
                        $pdf_docs[] = storage_path('app/public/').$value->id."/".$filename;
                    }
                    else{
                        $media_link[] = ['name'=>$name,'url'=>$url,'filename'=>$filename,'title'=>$title];
                    }
                }
            }
            
            $view_file = "pdf_individual";
            if($application->application_type == "company"){
                $application = DB::table('card_applications as ca')
                    ->leftJoin('time_slots as ts', 'ca.time_slot_id', '=', 'ts.id')
                    ->leftJoin('users as u', 'u.id', '=', 'ca.user_id')                        
                    ->leftJoin('company_staffs as staff', 'staff.user_id', '=', 'u.id') 
                    ->leftJoin('cust_companies as com', 'com.user_id', '=', 'staff.company_id') 
                    ->leftJoin('users as comu', 'comu.id', '=', 'staff.company_id')
                    ->select('ca.*','u.first_name', 'u.last_name', 'u.email','u.phone','staff.designation','staff.birth_date','staff.gender','staff.present_address','staff.present_city','staff.present_post_code','staff.present_country','staff.perm_address','staff.perm_city','staff.perm_post_code','staff.perm_country','com.company_name','com.reg_no','com.company_phone','com.address','com.country','ts.time_from','ts.time_to',DB::raw("comu.email as company_email"))
                    ->where('ca.id',$id)
                    ->groupBy('ca.id')
                    ->get()->first();
                $view_file = "pdf_company";
            }

            else if($application->application_type == "individual"){
                $application = DB::table('card_applications as ca')
                    ->leftJoin('time_slots as ts', 'ca.time_slot_id', '=', 'ts.id')
                    ->leftJoin('users as u', 'u.id', '=', 'ca.user_id') 
                    ->leftJoin('cust_individuals as cust', 'cust.user_id', '=', 'ca.user_id') 
                    ->select('ca.*','u.first_name', 'u.last_name', 'u.email','u.phone','cust.birth_date','cust.gender','cust.present_address','cust.present_country','cust.perm_country','ts.time_from','ts.time_to')
                    ->where('ca.id',$id)
                    ->groupBy('ca.id')
                    ->get()->first();
            }
            // return view($view_file, compact('application','media_link'));

            $pdf = PDF::loadView($view_file, compact('application','media_link'));
            
            $path = storage_path('app/public/applications/');
            if(!File::exists($path)) {
                File::makeDirectory($path, 0777, true, true);
            }
            $pdf_file_path = $path."/".$application->ref_no.'.pdf';        
            $pdf->save($pdf_file_path);

            $files = [];
            array_push($files, $pdf_file_path);
            if(count($pdf_docs)>0){
            foreach($pdf_docs as $k=>$v){
                array_push($files, $v);
            }
        }
            /* if(!empty($verification_pdf)){
                array_push($files, $verification_pdf);
            } */
            if(!empty($video_path)){
                array_push($files, $video_path);
            }
            //return json_encode($files);exit;
            $this->zipping($files, $application->ref_no);
        }
        catch(Exception $e) {
            echo 'Message: ' .$e->getMessage();
            return response()->json(['success'=>0,'message'=>$e->getMessage(),'error'=>$e->getMessage()], $this-> successStatus);            
        }
        return response()->json(['success'=>1,'message'=>"Application zip is generated successfully!",'response'=>"Application zip is generated successfully!", "zip_url" => url('/storage/zips/'.$application->ref_no.'.zip')], $this->successStatus); 
    }

    public function zipping($files, $ref_no){
        $zipper = new Zipper;
        
        if(!file_exists(storage_path('app/public/zips'))){
            File::makeDirectory(storage_path('app/public/zips'), 0777, true, true);
        }
        $zipper->make(storage_path('app/public/zips/'.$ref_no.'.zip'))->add($files);
        $zipper->close();
    }

    public function resume_application( $id ) {
        $user_id = CardApplications::where("id",$id)->first()->user_id;
       //$user_type = User::where("id",$user_id)->first()->user_type;
       $user_type = Auth::User()->user_type;
       if($user_type=='individual'){
           $application = DB::table('card_applications as ca')
            ->leftJoin('time_slots as ts', 'ca.time_slot_id', '=', 'ts.id')
            ->leftJoin('users as u', 'u.id', '=', 'ca.user_id') 
            ->leftJoin('cust_individuals as cust', 'cust.user_id', '=', 'ca.user_id') 
            ->select('ca.*','u.first_name', 'u.last_name', 'u.email','u.phone','cust.birth_date','cust.gender','cust.present_address','cust.present_country','cust.perm_country','ts.time_from','ts.time_to','cust.chinese_name','cust.id_passport','cust.expiry_date','cust.fund_source','cust.occupation_industry','cust.occupation_position')
            ->where('ca.id',$id)
            ->groupBy('ca.id')
            ->get()->first();
       }elseif($user_type=='staff'){
           $application = DB::table('card_applications as ca')
            ->leftJoin('time_slots as ts', 'ca.time_slot_id', '=', 'ts.id')
            ->leftJoin('users as u', 'u.id', '=', 'ca.user_id') 
            ->leftJoin('company_staffs as cust', 'cust.user_id', '=', 'ca.user_id') 
            ->select('ca.*','u.first_name', 'u.last_name', 'u.email','u.phone','cust.birth_date','cust.gender','cust.present_address','cust.present_country','cust.perm_country','ts.time_from','ts.time_to')
            ->where('ca.id',$id)
            ->groupBy('ca.id') 
            ->get()->first();
       }else{
        $application = DB::table('card_applications as ca')
        ->leftJoin('time_slots as ts', 'ca.time_slot_id', '=', 'ts.id')
        ->leftJoin('users as u', 'u.id', '=', 'ca.user_id')                        
        ->leftJoin('company_staffs as staff', 'staff.user_id', '=', 'u.id') 
        ->leftJoin('cust_companies as com', 'com.user_id', '=', 'staff.company_id') 
        ->leftJoin('users as comu', 'comu.id', '=', 'staff.company_id')
        ->select('ca.*','u.first_name', 'u.last_name', 'u.email','u.phone','staff.designation','staff.birth_date','staff.gender','staff.present_address','staff.present_city','staff.present_post_code','staff.present_country','staff.perm_address','staff.perm_city','staff.perm_post_code','staff.perm_country','com.company_name','com.reg_no','com.company_phone','com.address','com.post_code' ,'com.country','ts.time_from','ts.time_to',DB::raw("comu.email as company_email"))
        ->where('ca.id',$id)
        ->groupBy('ca.id')
        ->get()->first();
       }
       
        if($user_type!='company'){  
            $data =   (object) array();     
            $step_1 = (object) array();  
            $step_2 = (object) array();  
            $step_3 = (object) array();  
            $step_4 = (object) array();  
            $CardApplications = CardApplications::find($id);
            $media = $CardApplications->getMedia('documents');
            ## Step 1
           /*  if(!$application->birth_date || $application->birth_date=='0000-00-00' || $application->birth_date==''){
                return response()->json(['success'=>0,'message'=>'Please enter the dob from profile settings first.','error'=>'Please enter the dob from profile settings first.'], $this-> successStatus); 
            } */
            //if($application->step_id >=1 || ($application->gender && $application->perm_country && $application->present_country && $application->present_address)){
                
                $step_1->chinese_name = $application->chinese_name;
                $step_1->id_passport = $application->id_passport;
                $step_1->expiry_date = $application->expiry_date;
                $step_1->fund_source = json_decode($application->fund_source);
                $step_1->occupation_industry = ($application->occupation_industry);
                $step_1->occupation_position = ($application->occupation_position);
                $step_1->gender = $application->gender;
                $step_1->perm_country = $application->perm_country;
                $step_1->present_country = $application->present_country;
                $step_1->present_address = $application->present_address;                    
                $step_1->step_id = 1;     
                //$step_1->saved_step = ($application->step_id ==1) ? 1 : 0;    
            //}   
            $step_1->first_name = $application->first_name;
            $step_1->last_name = $application->last_name;
            if(!$application->birth_date || $application->birth_date=='0000-00-00' || $application->birth_date==''){
                $step_1->birth_date = '';
            }else{
                $step_1->birth_date = $application->birth_date;
            }
            $step_1->phone = $application->phone;
            $step_1->email = $application->email;
            ## Push step 1  
            $data->step1 = $step_1;   
            ## Step 2
            if($media){
                foreach($media as $key=>$value){
                    if($value->name=='passport_id_img'){
                        $step_2->passport_id_img = $value->getFullUrl();                        
                    }
                    if($value->name=='passport_holding_img'){
                        $step_2->passport_holding_img = $value->getFullUrl();                        
                    }
                    if($value->name=='selfie_video'){
                        $step_2->selfie_video = $value->getFullUrl();                        
                    }
                }
            }
            if($application->step_id >=2 || (isset($step_2->passport_id_img) && isset($step_2->passport_holding_img) && isset($step_2->selfie_video))){                 
                $step_2->step_id = 2; 
                $data->step2 = $step_2;
                //$step_2->saved_step = ($application->step_id ==2) ? 1 : 0; 
            }else{
                ## Push step 2 
                $data->step2 = (object) array();  
            }     
            $data->step2->passport_id_img_desc = 'Upload your passport image (jpg, png,pdf) or your personal ID image for the verification as shown in the sample image. Max file size should be 1MB. Note: Required to submit scanned passport with all borders (Camera taken passport will not be accepted.)';       
            $data->step2->passport_holding_img_desc = 'Upload your selfie holding your passport (jpg, png,pdf) for the verification as shown in the sample image. Max file size should be 1MB. Note: Passport selfie is required to show till neck border at minimal.';
            $data->step2->selfie_video_desc = 'Upload your selfie video (mp4) for the verification as shown in the sample image. Max file size should be 4mb';
            ## Step 3
            if($media){
                foreach($media as $key=>$value){
                    if($value->name=='address_verification'){
                        $step_3->address_verification = $value->getFullUrl();                        
                    }                    
                }
                if($application->step_id >=3 || isset($step_3->address_verification)){                
                    $step_3->step_id = 3;   
                // $step_3->saved_step = ($application->step_id ==3) ? 1 : 0;  
                ## Push step 3
                $data->step3 = $step_3; 
                }else{
                    ## Push step 3
                    $data->step3 = (object) array();  
                } 
                $data->step3->address_verification_desc = 'Upload your utility bill or bank statement or phone bills (jpg, png,pdf) so that we can verify your address. Max file size should be 1MB.';   
            } 
                    

            ## Step 4
            if($application->step_id >=4 || ($application->meeting_time_from!='' && $application->time_slot_id!='')){
                $step_4->meeting_time_from = $application->meeting_time_from;
                $step_4->time_slot_id = $application->time_slot_id; 
                $step_4->step_id = 4;    
                //$step_4->saved_step = ($application->step_id ==4) ? 1 : 0;     
            }                    
            ## Push step 4
            $data->step4 = $step_4;         
        }elseif($user_type=='company'){  
            $data =   (object) array();      
            $step_1 = (object) array();  
            $step_2 = (object) array();  
            $step_3 = (object) array();  
            $step_4 = (object) array();  
            $CardApplications = CardApplications::find($id);
            $media = $CardApplications->getMedia('documents');
            ## Step 1
            if($media){
                foreach($media as $key=>$value){
                    if($value->name=='company_verification'){
                        $step_1->company_verification = $value->getFullUrl();
                    }                
                }
            }     
            if($application->step_id >=1 || isset($step_1->company_verification)){                
                $step_1->step_id = 1;     
                //$step_1->saved_step = ($application->step_id ==1) ? 1 : 0;   
                $data->step1 = $step_1;   
            }else{
                $data->step1 = (object) array();  
            }     
            $data->step1->company_verification_desc = 'PDF file to be uploaded only, maximum size of 100mb';        

            ## Step 2
            if($media){
                foreach($media as $key=>$value){
                    if($value->name=='address_verification'){
                        $step_2->address_verification = $value->getFullUrl();
                    }                
                }
            }  
            if($application->step_id >=2 || isset($step_2->address_verification)){                 
                $step_2->step_id = 2; 
                //$step_2->saved_step = ($application->step_id ==2) ? 1 : 0; 
                $data->step2 = $step_2;  
            }else{
                $data->step2 = (object) array();    
            }           
            $data->step2->address_verification_desc = 'Upload your utility bill or bank statement or phone bills (Image type jpg, png,pdf) so that we can verify your address. Max file size should be 1MB';    

            ## Step 3
            if($application->step_id >=3 || ($application->designation!='' && $application->email !='')){
                $step_3->first_name = $application->first_name;
                $step_3->last_name = $application->last_name; 
                $step_3->designation = $application->designation;
                $step_3->birth_date = $application->birth_date;
                $step_3->gender = $application->gender;
                $step_3->perm_country = $application->perm_country;
                $step_3->present_country = $application->present_country;
                $step_3->present_address = $application->present_address;
                $step_3->phone = $application->phone;
                $step_3->email = $application->email;
                $step_3->step_id = 3;   
                //$step_3->saved_step = ($application->step_id ==3) ? 1 : 0;  
            }
            ## Push step 3
            $data->step3 = $step_3; 

            ## Step 4
            if($media){
                foreach($media as $key=>$value){
                    if($value->name=='employment_letter'){
                        $step_4->employment_letter = $value->getFullUrl();
                    }                
                }
            }
            if($application->step_id >=4 || isset($step_4->employment_letter)){                    
                $step_4->step_id = 4;    
                //$step_4->saved_step = ($application->step_id ==4) ? 1 : 0;  
                $data->step4 = $step_4; 
            }else{
                $data->step4 = (object) array(); 
            }
            $data->step4->employment_letter_desc = 'Upload your employment letter (Image type jpg, png,pdf) as a proof that you are a employee of this company. Max file size should be 1MB';    
                    
        }
       return response()->json(
           [
               'success'=>1,
               'message'=>'',                
               'response' => $data,
               //'media' => $media_link,
           ],             
           $this-> successStatus
       ); 
    }

}
