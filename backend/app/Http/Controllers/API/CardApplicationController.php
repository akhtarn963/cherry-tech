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
use PDF;
use File;
use Chumper\Zipper\Zipper;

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
    
    public function get_application(Request $request, User $User) 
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
        }
        if(isset($application->id)){
            return response()->json(['success'=>1,'message'=>"Your Application is already created!",'response'=>$application], $this->successStatus);
        }
        else{
            try{
                // create user
                $password = '123456';
                $userdata = array(
                    'email'=>'dummy@email.com',
                    'password'=>Hash::make($password),
                    'user_type'=>'staff',
                    'status'=>'active',
                );
                $user = User::create($userdata);
                $user->email .= $user->id;
                $user->save();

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
                $application =  CardApplications::create($input);
                return response()->json(['success'=>1,'message'=>"Your Application is created successfully!",'response'=>$application], $this->successStatus);
            }
            catch(Exception $e) {
                echo 'Message: ' .$e->getMessage();
                return response()->json(['success'=>0,'message'=>$e->getMessage(),'error'=>$e->getMessage()], 401);            
            }
        }
    }

    public function card_application(Request $request, User $User) 
    { 

        $validator = Validator::make($request->all(), [  
            'meeting_time_from' => 'required',  
            'time_slot_id' =>'required' 
        ]);
        if ($validator->fails()) { 
            return response()->json(['success'=>0,'message'=>$validator->errors(),'error'=>$validator->errors()], 401);            
        }                 
        $input = $request->all(); 

        try{
            $id = Auth::User()->id;
            $data = array(
                'gender'=>$request->gender,
                'present_address'=>$request->present_address,
                'present_country'=>$request->present_country,
                'perm_country'=>$request->perm_country
            );
            CustIndividual::where('user_id',$id)->update($data);
            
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
            $input['meeting_time_from'] = date("Y-m-d H:i:s",strtotime($request->meeting_time_from));                
            $input['user_id'] = Auth::User()->id;
            $input['application_date'] = date("Y-m-d");
            $input['application_type'] = 'individual';
            if (
                $request->file() && 
                $request->file('address_verification') && $request->file('address_verification')->isValid() && 
                $request->file('passport_id_img') && $request->file('passport_id_img')->isValid() && 
                $request->file('passport_holding_img') && $request->file('passport_holding_img')->isValid() && 
                $request->file('selfie_video') && $request->file('selfie_video')->isValid()
            ) 
            {
                $input['is_completed'] = 1;
                $input['completion_date'] = date("Y-m-d");
            }
            $application =  CardApplications::create($input); 
            Activity('Card Application')->withProperties($input)->log('Individual Card Application');
        
            if ($request->file() && $request->file('address_verification') && $request->file('address_verification')->isValid()) {
                $application->addMediaFromRequest('address_verification')->usingName('address_verification')->toMediaCollection('documents'); 
                $input['address_verification'] = $request->file('address_verification')->getClientOriginalName();
            }
            if ($request->file()  &&  $request->file('passport_id_img') &&  $request->file('passport_id_img')->isValid()) {
                $application->addMediaFromRequest('passport_id_img')->usingName('passport_id_img')->toMediaCollection('documents'); 
                $input['passport_id_img'] = $request->file('passport_id_img')->getClientOriginalName();
            }
            if ($request->file()  && $request->file('passport_holding_img') && $request->file('passport_holding_img')->isValid()) {
                $application->addMediaFromRequest('passport_holding_img')->usingName('passport_holding_img')->toMediaCollection('documents'); 
                $input['passport_holding_img'] = $request->file('passport_holding_img')->getClientOriginalName();
            }
            if ($request->file()  && $request->file('selfie_video') && $request->file('selfie_video')->isValid()) {
                $application->addMediaFromRequest('selfie_video')->usingName('selfie_video')->toMediaCollection('documents'); 
                $input['selfie_video'] = $request->file('selfie_video')->getClientOriginalName();
            }
            $user = Auth::User();
            Mail::to($user->email)
                ->send(new CherryMailer($user, 9)); // second param is the template id, 3rd param is status

            return response()->json(['success'=>1,'message'=>"Your Application is sent successfully!",'response'=>$input], $this-> successStatus);
        }
        catch(Exception $e) {
            echo 'Message: ' .$e->getMessage();
            return response()->json(['success'=>0,'message'=>$e->getMessage(),'error'=>$e->getMessage()], 401);            
        }
    }
    public function company_card_application(Request $request, User $User) 
    { 
        $requested_data = $request->all();
        // create user
        $password = Str::lower($request->first_name).'_123';
        $userdata = array(
            'first_name'=>$request->first_name,
            'last_name'=>$request->last_name,
            'email'=>$request->email,
            'password'=>Hash::make($password),
            'phone'=>str_replace(' ','',$request->phone),
            'country_code'=>$request->country_code,
            'user_type'=>'staff',
            'status'=>'active',
        );
        if(isset($request->user_id)){
            User::find($request->user_id)->update($userdata);
            $user = User::find($request->user_id);
        }
        else{
            $user = User::create($userdata);
        }
        $lastInsertedId = $user->id;   
        // create staff
        $data = array(
            'company_id'=>Auth::User()->id,
            'user_id'=>$lastInsertedId,
            'designation'=>$request->designation,
            'birth_date'=>$request->birth_date,
            'gender'=>$request->gender,
            'present_address'=>$request->present_address,
            'present_country'=>$request->present_country,
            'perm_country'=>$request->perm_country,
        );
        
        if(isset($request->user_id)){
            $staff =   CompanyStaff::where(["user_id" => $request->user_id, "company_id" => Auth::User()->id])->update($data);  
        }
        else{
            $staff = CompanyStaff::create($data);
        }
        
        $application =   CardApplications::find($request->application_id)->update(['user_id'=>$lastInsertedId]);   
        if ($application){
            return response()->json(['success'=>1,'message'=>"Your Application sent successfully!",'response'=>$requested_data], $this->successStatus); 
        }
        else{
            return response()->json(['success'=>0,'message'=>$e->getMessage(),'error'=>$e->getMessage()], 401);            
        }
    }

    public function company_app_media_upload(Request $request, User $User) 
    { 
        $requested_data = $request->all();
        
        if(isset($request->application_id) && $request->application_id != ""){
            $application =   CardApplications::find($request->application_id);
        }
        else{
            $ref_no_q =   CardApplications::latest()->take(1)->first();   
            if($ref_no_q){
                $ref_no = $ref_no_q->ref_no;
                $ref_no_str = explode('-',$ref_no);
                ++$ref_no_str[1] ;
                $new_ref_no = $ref_no_str[0].'-'.str_pad($ref_no_str[1],7,"0",STR_PAD_LEFT); 
            }else{
                $new_ref_no = 'APL-0000001';
            }
            $input = array(
                'application_type'=>'company',
                'ref_no'=>$new_ref_no,
                'application_date'=>date("Y-m-d"),
            );
            
            $application = CardApplications::create($input);     
        }

        if($request->last_step){
            $input = array(
                'application_type'=>'company',
                'user_id' => $application->user_id,
                'ref_no' => $application->ref_no,
                'application_date' => $application->application_date,
            );
            Activity('Card Application')->withProperties($input)->log('Company Card Application');
            
            $media = $application->getMedia('documents');
            $media_arr = [];
            if(count($media) > 0){
                foreach($media as $m){
                    $media_arr[] = $m->name;
                }
            }

            if (
                in_array('company_verification', $media_arr) && 
                in_array('address_verification', $media_arr) && 
                in_array('employment_letter', $media_arr)
            ){
                $application->is_completed = 1;
                $application->completion_date = date("Y-m-d");
                $application->save();
            }
            
            $userAdmin = User::where('user_type','super-admin')->get()->first();
            if(Auth::User()->user_type=='company'){
                $userAdmin->first_name = CustCompany::select("company_name")->where('user_id',Auth::User()->id)->get()->first()->company_name;
            }
            $userAdmin->refference_no = $application->ref_no;
            Mail::to($userAdmin->email)
                ->send(new CherryMailer($userAdmin, 15)); // second param is the template id, 3rd param is status


            $user = Auth::User();
            $company_name = CustCompany::where("user_id",$user->id)->get()->first()->company_name;
            $user->first_name = $company_name;
            // Mail::to($user->email)
            //     ->send(new CherryMailer($user, 10));
        }

        try{
            if ($request->file()  &&  $request->file('company_verification') &&  $request->file('company_verification')->isValid()) {
                $media = Media::whereName('company_verification')->where('model_id',$application->id)->first();
                if($media)
                    $media->delete();
                $application->addMediaFromRequest('company_verification')->usingName('company_verification')->toMediaCollection('documents'); 
                $requested_data['company_verification'] = $request->file('company_verification')->getClientOriginalName();
            }
            if ($request->file() && $request->file('address_verification') && $request->file('address_verification')->isValid()) {
                $media = Media::whereName('address_verification')->where('model_id',$application->id)->first();
                if($media)
                    $media->delete();
                $application->addMediaFromRequest('address_verification')->usingName('address_verification')->toMediaCollection('documents'); 
                $requested_data['address_verification'] = $request->file('address_verification')->getClientOriginalName();
            }        
            if ($request->file()  && $request->file('employment_letter') && $request->file('employment_letter')->isValid()) {
                $media = Media::whereName('employment_letter')->where('model_id',$application->id)->first();
                if($media)
                    $media->delete();
                $application->addMediaFromRequest('employment_letter')->usingName('employment_letter')->toMediaCollection('documents'); 
                $requested_data['employment_letter'] = $request->file('employment_letter')->getClientOriginalName();
            }
            return response()->json(['success'=>1,'message'=>"Your Application sent successfully!",'response'=>$requested_data, "app_id" => $application->id], $this->successStatus); 
        }
        catch(Exception $e) {
            echo 'Message: ' .$e->getMessage();
            return response()->json(['success'=>0,'message'=>$e->getMessage(),'error'=>$e->getMessage()], 401);            
        }
    }

    public function company_card_request(Request $request){
        $validator = Validator::make($request->all(), [  
            'no_of_cards' => 'required',  
        ]);
        if ($validator->fails()) { 
                    return response()->json(['success'=>1,'message'=>$validator->errors(),'error'=>$validator->errors()], 401);            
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
        return response()->json(['success'=>1,'message'=>"Your Card request is sent successfully!",'response'=>$request->all()], $this-> successStatus); 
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
            return response()->json(['success'=>0,'message'=>"User not found.",'error'=>'User not found.'], 401); 
        }
        
    } 

    public function card_applications_list( Request $request ) {
        if($request->application_type=='company'){
            $query = DB::table('card_applications as ca')                    
                    ->leftJoin('company_staffs as cs', 'cs.user_id', '=', 'ca.user_id')
                    ->leftJoin('cust_companies as cc', 'cc.user_id', '=', 'cs.company_id')
                    ->Join('users as u', 'u.id', '=', 'cs.company_id')   
                    ->leftJoin('time_slots as ts', 'ca.time_slot_id', '=', 'ts.id')                     
                    ->select('ca.*','cc.company_name', 'u.email','u.phone','ts.time_from','ts.time_to');
        }else{
        $query = DB::table('card_applications as ca')
                    ->Join('users as u', 'u.id', '=', 'ca.user_id')   
                    ->leftJoin('time_slots as ts', 'ca.time_slot_id', '=', 'ts.id')                     
                    ->select('ca.*','u.first_name', 'u.last_name', 'u.email','u.phone','ts.time_from','ts.time_to');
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

     public function view_application( $id ) {
         $user_id = CardApplications::where("id",$id)->first()->user_id;
        $user_type = User::where("id",$user_id)->first()->user_type;
        if($user_type=='individual'){
            $application = DB::table('card_applications as ca')
                         ->leftJoin('time_slots as ts', 'ca.time_slot_id', '=', 'ts.id')
                        ->leftJoin('users as u', 'u.id', '=', 'ca.user_id') 
                        ->leftJoin('cust_individuals as cust', 'cust.user_id', '=', 'ca.user_id') 
                        ->select('ca.*','u.first_name', 'u.last_name', 'u.email','u.phone','cust.birth_date','cust.gender','cust.present_address','cust.present_country','cust.perm_country','ts.time_from','ts.time_to')
                        ->where('ca.id',$id)
                        ->groupBy('ca.id')
                        ->get()->first();
        }else{
            $application = DB::table('card_applications as ca')
                         ->leftJoin('time_slots as ts', 'ca.time_slot_id', '=', 'ts.id')
                        ->leftJoin('users as u', 'u.id', '=', 'ca.user_id') 
                        ->leftJoin('company_staffs as cust', 'cust.user_id', '=', 'ca.user_id') 
                        ->select('ca.*','u.first_name', 'u.last_name', 'u.email','u.phone','cust.birth_date','cust.gender','cust.present_address','cust.present_country','cust.perm_country','ts.time_from','ts.time_to')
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
                    $application->gender = ucfirst($application->gender);

                    $CardApplications = CardApplications::find($id);
                    $media = $CardApplications->getMedia('documents');
                    if($media){
                        $media_link=[];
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
                     
                    $application->time_from = Date("H:i",strtotime($application->time_from));
                    $application->time_to = Date("H:i",strtotime($application->time_to));
                    $application->birth_date = Date("d M, Y",strtotime($application->birth_date));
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
        if($request->status=='success'){
            $data['is_completed'] = 1;
            $data['completion_date'] = date("Y-m-d");
        }else{
            $data['is_completed'] = 0;
        }
        $application = CardApplications::find($id);  
        $user_id = $application->user_id;  
        $update =  CardApplications::where('id',$id)->update($data);  
        if($update==1){
            $user = User::find($user_id);
            $user->remarks = $request->remarks;
            $user->video_meeting_link = $request->video_meeting_link;
            $user->meeting_date = Date("d F Y ",strtotime($application->meeting_time_from)); 
            $timeSlot = TimeSlot::where('id',$application->time_slot_id)->get()->first();
            $user->meeting_time = Date("h:i A",strtotime($timeSlot->time_from)).' - '.Date("h:i A",strtotime($timeSlot->time_to));
            // send email
            if($request->status=='inprogress'){
               Mail::to($user->email)
            ->send(new CherryMailer($user, 3));
            }
            if($request->status=='success'){
                Mail::to($user->email)
             ->send(new CherryMailer($user, 12));
             }
             if($request->status=='reject'){
                Mail::to($user->email)
             ->send(new CherryMailer($user, 13));
             }
            
            if($request->meeting_status=='confirm'){
                Mail::to($user->email)
                ->send(new CherryMailer($user, 11));
            }

            return response()->json(['success'=>1,'message'=>"Application status updated successfully",'response' => $user], $this-> successStatus); 
        }elseif($update==0){
            return response()->json(['success'=>1,'message'=>"Nothing changed.",'response' => "Nothing changed."], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Something went wrong.",'error'=>'Something went wrong.'], 401); 
        }
        
    }

    public function update_application($id, Request $request){
        $CardApplications = CardApplications::find($id);
        $CardApplications->meeting_time_from = date("Y-m-d H:i:s",strtotime($request->meeting_time_from));
        $CardApplications->time_slot_id = $request->time_slot_id;
        
        $media = $CardApplications->getMedia('documents');
        $media_arr = [];
        if(count($media) > 0){
            foreach($media as $m){
                $media_arr[] = $media[0]->name;
            }
        }

        if (
            in_array('address_verification', $media_arr) && 
            in_array('passport_id_img', $media_arr) && 
            in_array('passport_holding_img', $media_arr) && 
            in_array('selfie_video', $media_arr)
        ){
            $CardApplications->is_completed = 1;
            $CardApplications->completion_date = date("Y-m-d");
        }
        
        $check_schedule = $this->check_schedule($id,$request->meeting_time_from,$request->time_slot_id);
        if($check_schedule < 3) {
            $CardApplications->save();
            $input = $request->all();
            return response()->json(['success'=>1,'message'=>"Application updated successfully",'response' => $input], $this->successStatus); 
        }
        else{
            return response()->json(['success'=>0,'message'=>"This meeting slot is full. Please choose another.",'error'=>'This meeting slot is full. Please choose another.'], 401); 
        }
    }

    public function update_media($id, Request $request){
        $CardApplications = CardApplications::find($id);
        try{
            if ($request->file()  &&  $request->file('passport_id_img') &&  $request->file('passport_id_img')->isValid()) {
                $media = Media::whereName('passport_id_img')->where('model_id',$id)->first();
                if($media)
                    $media->delete();
                $CardApplications->addMediaFromRequest('passport_id_img')->usingName('passport_id_img')->toMediaCollection('documents'); 
                $input['passport_id_img'] = $request->file('passport_id_img')->getClientOriginalName();
            }
            if ($request->file()  && $request->file('passport_holding_img') && $request->file('passport_holding_img')->isValid()) {
                $media = Media::whereName('passport_holding_img')->where('model_id',$id)->first();
                if($media)
                    $media->delete();
                $CardApplications->addMediaFromRequest('passport_holding_img')->usingName('passport_holding_img')->toMediaCollection('documents'); 
                $input['passport_holding_img'] = $request->file('passport_holding_img')->getClientOriginalName();
            }
            if ($request->file() && $request->file('address_verification') && $request->file('address_verification')->isValid()) {
                $media = Media::whereName('address_verification')->where('model_id',$id)->first();
                if($media)
                    $media->delete();
                $CardApplications->addMediaFromRequest('address_verification')->usingName('address_verification')->toMediaCollection('documents'); 
                $input['address_verification'] = $request->file('address_verification')->getClientOriginalName();
            }
            if ($request->file()  && $request->file('selfie_video') && $request->file('selfie_video')->isValid()) {
                $media = Media::whereName('selfie_video')->where('model_id',$id)->first();
                if($media)
                    $media->delete();
                $CardApplications->addMediaFromRequest('selfie_video')->usingName('selfie_video')->toMediaCollection('documents'); 
                $input['selfie_video'] = $request->file('selfie_video')->getClientOriginalName();
            }
            $input = $request->all();
            return response()->json(['success'=>1,'message'=>"Media updated successfully",'response' => $input], $this->successStatus);
        }
        catch(Exception $e) {
            echo 'Message: ' .$e->getMessage();
            return response()->json(['success'=>0,'message'=>$e->getMessage(),'error'=>$e->getMessage()], 401);            
        }
    }

    public function update_company_application($id, Request $request){

        $CardApplications = CardApplications::find($id);
        $input = $request->all();
        try{
            if ($request->file()  &&  $request->file('company_verification') && $request->file('company_verification')->isValid()) {
                $media = Media::whereName('company_verification')->where('model_id',$id)->first();
                if($media)
                $media->delete();
                $CardApplications->addMediaFromRequest('company_verification')->usingName('company_verification')->toMediaCollection('documents'); 
                $input['company_verification'] = $request->file('company_verification')->getClientOriginalName();
            }
            if ($request->file()  &&  $request->file('address_verification') && $request->file('address_verification')->isValid()) {
                $media = Media::whereName('address_verification')->where('model_id',$id)->first();
                if($media)
                $media->delete();
                $CardApplications->addMediaFromRequest('address_verification')->usingName('address_verification')->toMediaCollection('documents'); 
                $input['address_verification'] = $request->file('address_verification')->getClientOriginalName();
            }        
            if ($request->file()  &&  $request->file('employment_letter')  && $request->file('employment_letter')->isValid()) {
                $media = Media::whereName('employment_letter')->where('model_id',$id)->first();
                if($media)
                $media->delete();
                $CardApplications->addMediaFromRequest('employment_letter')->usingName('employment_letter')->toMediaCollection('documents'); 
                $input['employment_letter'] = $request->file('employment_letter')->getClientOriginalName();
            }
            $CardApplications->save();
            return response()->json(['success'=>1,'message'=>"Application updated successfull",'response' => $input], $this-> successStatus); 
        }
        catch(Exception $e) {
            echo 'Message: ' .$e->getMessage();
            return response()->json(['success'=>0,'message'=>$e->getMessage(),'error'=>$e->getMessage()], 401);            
        }
    }

    public function company_verification($id, Request $request){
        $CardApplications = CardApplications::find($id);
        $input = $request->all();
        if($request->step_id == 1){
            if ($request->file()  &&  $request->file('company_verification') && $request->file('company_verification')->isValid()) {
                $media = Media::whereName('company_verification')->where('model_id',$id)->first();
                if($media)
                $media->delete();
                $CardApplications->addMediaFromRequest('company_verification')->usingName('company_verification')->toMediaCollection('documents'); 
                $input['company_verification'] = $request->file('company_verification')->getClientOriginalName();
            }            
        }
        if($request->step_id == 2){
            if ($request->file()  &&  $request->file('address_verification') && $request->file('address_verification')->isValid()) {
                $media = Media::whereName('address_verification')->where('model_id',$id)->first();
                if($media)
                $media->delete();
                $CardApplications->addMediaFromRequest('address_verification')->usingName('address_verification')->toMediaCollection('documents'); 
                $input['address_verification'] = $request->file('address_verification')->getClientOriginalName();
            }              
        }
        if($request->step_id == 3){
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
 
        }
        if($request->step_id == 4){
            if ($request->file()  &&  $request->file('employment_letter')  && $request->file('employment_letter')->isValid()) {
                $media = Media::whereName('employment_letter')->where('model_id',$id)->first();
                if($media)
                $media->delete();
                $CardApplications->addMediaFromRequest('employment_letter')->usingName('employment_letter')->toMediaCollection('documents'); 
                $input['employment_letter'] = $request->file('employment_letter')->getClientOriginalName();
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

    public function generatefiles($id){ 
        try{
            $application = CardApplications::find($id); 
            $media = $application->getMedia("documents");
            if($media){
                $video_path = "";
                $media_link = [];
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
            if(!empty($video_path)){
                array_push($files, $video_path);
            }
            $this->zipping($files, $application->ref_no);
        }
        catch(Exception $e) {
            echo 'Message: ' .$e->getMessage();
            return response()->json(['success'=>0,'message'=>$e->getMessage(),'error'=>$e->getMessage()], 401);            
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

}
