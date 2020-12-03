<?php
namespace App\Http\Controllers\API;
use Illuminate\Http\Request; 
use App\Http\Controllers\Controller; 
use App\User; 
use App\CustIndividual; 
use App\CustCompany; 
use Illuminate\Support\Facades\Auth; 
use Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Mail;
use App\Mail\CherryMailer;
use App\Verify\Service;
use Illuminate\Support\MessageBag;

class UserController extends Controller 
{
public $successStatus = 200;
protected $verify;
public function __construct(Service $verify)
    {
        $this->verify = $verify;
       // $this->middleware('guest');
    }
/** 
     * login api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function admin_login(){ 
        $username = request('username'); 
        $password = request('password');
        if(filter_var($username, FILTER_VALIDATE_EMAIL)) {
            //user sent their email 
            Auth::attempt(['email' => $username, 'password' => $password,'user_type'=>'super-admin']);
        } else {
            //they sent their username instead 
            Auth::attempt(['user_name' => $username, 'password' => $password,'user_type'=>'super-admin']);
        }

        if(Auth::check()){             
            $user = Auth::user();             
            $success['token'] =  $user->createToken('Cherry-Tech')-> accessToken; 
            $success['data'] =  $user; 
            return response()->json(['status'=>'success','response' => $success], $this-> successStatus); 
        } 
        else{ 
            return response()->json(['status'=>'error','error'=>'Username or password is invalid.'], 401); 
        } 
    }

    protected function sendCode(Request $request, User $user)
    {
        $verification = $this->verify->startVerification($user->phone, 'sms');
        if (!$verification->isValid()) {

            $errors = new MessageBag();
            foreach($verification->getErrors() as $error) {
                $errors->add('verification', $error);
            }

            //return view('auth.register')->withErrors($errors);
            return response()->json(['status'=>'error','error'=>$error], 401); 
        }

        $messages = new MessageBag();
        $messages->add('verification', "Code sent to {$user->phone}");
        return $messages;

        //return redirect('/verify')->with('messages', $messages);
    }

    public function login(){ 
        
        $email = request('email'); 
        $password = request('password');
        if(filter_var($email, FILTER_VALIDATE_EMAIL)) {
            //user sent their email 
            Auth::attempt(['email' => $email, 'password' => $password,'status' => 'active']);
        } else {
            //they sent their username instead 
            Auth::attempt(['phone' => $email, 'password' => $password,'status' => 'active']);
        }

        if(Auth::check()){                 
            $user = Auth::user();  
            $messages='';
            if($user->user_type=='individual') {
              $user['is_phone_verified'] = CustIndividual::where('user_id',$user->id)->first()->is_phone_verified;    
              $user['is_otp'] = CustIndividual::where('user_id',$user->id)->first()->is_otp;  
              if($user['is_otp'] == 1){
                $messages =   $this->sendCode(request(),$user);
              }
            }  
             
            $success['token'] =  $user->createToken('Cherry-Tech')-> accessToken; 
            $success['data'] =  $user; 
            $success['msg'] =  $messages; 
            return response()->json(['status'=>'success','response' => $success], $this-> successStatus); 
        } 
        else{ 
            return response()->json(['status'=>'error','error'=>'Email or password is invalid or you have no permission to login'], 401); 
        } 
    }

    public function code_verification(Request $request){ 
        
        $code = $request->code; 
        $phone = $request->phone;
        $verification = $this->verify->checkVerification($phone, $code);
        if (!$verification->isValid()) {

            $errors = new MessageBag();
            foreach($verification->getErrors() as $error) {
                $errors->add('verification', $error);
            }

            //return view('auth.register')->withErrors($errors);
            return response()->json(['status'=>'error','error'=>$error], 401); 
        }
        if(CustIndividual::where('user_id',$request->user_id)->first()->is_phone_verified==0){
            $data  =  array('is_phone_verified'=>1);
            CustIndividual::where('user_id',$request->user_id)->update($data);    
        }
        return response()->json(['status'=>'success','response' => 'Code verified'], $this-> successStatus); 
    }

    public function verify_user(){ 
        $user_email = Crypt::decryptString(request('link'));
           
            $user = User::where('email',$user_email)->get()->first();  
            if($user) {
                $data = array('status'=>'active');
                $update =  User::where('email',$user_email)->update($data);  
                $data_2 = array(
                    'is_verified'=>1,
                    'verified_date'=>date('Y-m-d')
                );
                if($user->user_type=='company'){
                    CustCompany::where('user_id',$user->id)->update($data_2);  
                }else{
                   CustIndividual::where('user_id',$user->id)->update($data_2);   
                }
                
                return response()->json(['status'=>'success','response' => 'Email verification is susscesfull.'], $this-> successStatus);  
            } else{
                return response()->json(['status'=>'error','error'=>'Verification link is invalid.'], 401); 
            }            
    }

    public function search_user(Request $request){ 
        $user = User::where('email',$request->email)->orwhere('phone',$request->email)->get()->first();  
       //echo $user->id;exit;
        if($user) {      
            return response()->json(['status'=>'success','response' => $user], $this-> successStatus);  
        } else{
            return response()->json(['status'=>'error','error'=>'Email is not registered.'], 401); 
        }            
}

     public function forgot_password(Request $request){ 
            $user = User::where('email',$request->email)->get()->first();  
           //echo $user->id;exit;
            if($request->reset_link == 1) {      
                // send email
                Mail::to($request->email)
                ->send(new CherryMailer($user, 2)); // second param is the template id

                return response()->json(['status'=>'success','response' => 'Reset password link is sent to this email.'], $this-> successStatus);  
            } elseif($request->reset_link == 2) {      
                $messages =   $this->sendCode($request,$user);

                return response()->json(['status'=>'success','response' => 'Reset password code is sent to phone.'], $this-> successStatus);  
            } else{
                return response()->json(['status'=>'error','error'=>'Email is not registered.'], 401); 
            }            
    }

    public function resetpassword_code_verification(Request $request){ 
        
        $code = $request->code; 
        $phone = $request->phone;
        $verification = $this->verify->checkVerification($phone, $code);
        if (!$verification->isValid()) {

            $errors = new MessageBag();
            foreach($verification->getErrors() as $error) {
                $errors->add('verification', $error);
            }

            //return view('auth.register')->withErrors($errors);
            return response()->json(['status'=>'error','error'=>$error], 401); 
        }
        $verify_link = Crypt::encryptString($request->email);
        return response()->json(['status'=>'success','response' => $verify_link], $this-> successStatus); 
    }

    public function reset_password(Request $request){ 
        $user_email = Crypt::decryptString($request->link);
           
            $user = User::where('email',$user_email)->get()->first();  
            if($user) {
                $data = array('password'=>bcrypt($request->password));
                $update =  User::where('email',$user_email)->update($data);  
                return response()->json(['status'=>'success','response' => 'Password has been updated.'], $this-> successStatus);  
            } else{
                return response()->json(['status'=>'error','error'=>'User not found.'], 401); 
            }            
    }
    public function test_mail(){ 
            $user = User::find(5);
            Mail::to('muhammad.akhtar@knkit.pk')
                        ->send(new CherryMailer($user, 1));
           
    }
/** 
     * Register api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function register(Request $request) 
    { 
        $validator = Validator::make($request->all(), [  
            'first_name' => 'required', 
            'last_name' => 'required', 
            'phone' => 'required', 
            'email' => 'required|email', 
            'password' => 'required', 
            'c_password' => 'required|same:password', 
        ]);
        if ($validator->fails()) { 
                    return response()->json(['status'=>'error','error'=>$validator->errors()], 401);            
                }
                $input = $request->all();                
                
                $input['password'] = bcrypt($input['password']);
                $input['user_type'] = 'individual';
                $input['status'] = 'inactive';
                $input['phone'] = str_replace(' ','',$input['phone']);
                $user = User::create($input);    
                $input['user_id'] = $user->id;   
                $CustIndividual = CustIndividual::create($input);           
                $success['token'] =  $user->createToken('Cherry-Tech')-> accessToken; 
                $success['name'] =  $user->first_name;

                // send email
                Mail::to($user->email)
                ->send(new CherryMailer($user, 1)); // second param is the template id
        
        return response()->json(['status'=>'success','response'=>$success], $this-> successStatus); 
    }

    public function register_company(Request $request) 
    { 
        $validator = Validator::make($request->all(), [  
            'first_name' => 'required', 
            'last_name' => 'required', 
            'company_name' => 'required', 
            'reg_no' => 'required', 
            'email' => 'required|email', 
            'password' => 'required', 
            'confirm_password' => 'required|same:password', 
        ]);
        if ($validator->fails()) { 
                    return response()->json(['status'=>'error','error'=>$validator->errors()], 401);            
                }                
                $input = $request->all();                
                $input['password'] = bcrypt($input['password']); 
                $input['user_type'] = 'company';
                $input['status'] = 'inactive';
                $user = User::create($input);                
                $input['user_id'] = $user->id;
                $CustCompany = CustCompany::create($input); 
            // print_r($user);exit;
                $success['token'] =  $user->createToken('Cherry-Tech')-> accessToken; 
                $success['name'] =  $user->first_name;

                // send email
                Mail::to($user->email)
                ->send(new CherryMailer($user, 6)); // second param is the template id

        return response()->json(['status'=>'success','response'=>$success], $this-> successStatus); 
    }

    public function super_admin(Request $request) 
    { 
        $validator = Validator::make($request->all(), [  
            'first_name' => 'required', 
            'last_name' => 'required',             
            'email' => 'required|email', 
            'password' => 'required', 
            'c_password' => 'required|same:password', 
        ]);
        if ($validator->fails()) { 
                    return response()->json(['status'=>'error','error'=>$validator->errors()], 401);            
                }                
                $input = $request->all(); 
                $input['ref_model_id'] = 0;
                $input['password'] = bcrypt($input['password']); 
                $input['user_type'] = 'super-admin';
                $input['status'] = 'active';
                //print_r($input);exit;
                $user = User::create($input); 
                $success['token'] =  $user->createToken('Cherry-Tech')-> accessToken; 
                $success['name'] =  $user->user_name;
        return response()->json(['status'=>'success','response'=>$success,], $this-> successStatus); 
    }
/** 
     * details api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function details() 
    { 
        $user = Auth::user(); 
        return response()->json(['status'=>'success','response' => $user], $this-> successStatus); 
    } 

    public function getRecords( Request $request ) {

        $query = User::whereIn('user_type', ['individual','company']);
        if ($request->has('status') && $request->status) {
            $query->where('status', '=', $request->status);
        }
        if ($request->has('user_type') && $request->user_type) {
            $query->where('user_type', '=', $request->user_type);
        }
        if ($request->has('perPage') && $request->perPage) {
            $users = $query->orderBy('id', 'ASC')->paginate($request->perPage);
        }else{
            $users = $query->orderBy('id', 'ASC')->get();
           
        }
        $countRecords = $users->total();
        $data =   (object) array();        

        foreach($users as $key=>$value){
            $data->$key = $value;
            $data->$key->action = ''; 
        }

        return response()->json(
            [
                'status'=>'success',
                'response' => $data,
                'countRecords'=>$countRecords,
            ],             
            $this-> successStatus
        ); 
     }

     public function getUser($id) 
    { 
        $user = User::find($id); 
        if($user){
            return response()->json(['status'=>'success','response' => $user], $this-> successStatus); 
        }else{
            return response()->json(['status'=>'error','error'=>'User not found.'], 401); 
        }
        
    } 

    public function updateUser($id, Request $request) 
    { 
        $data = $request->all(); 
        /*  $data = array(
            'first_name'=>$request->first_name,
            'last_name'=>$request->last_name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'status'=>$request->status
        ); */
        $update =  User::where('id',$id)->update($data);  
        if($update==1){
            $user = User::find($id);
            // send email
            Mail::to($user->email)
            ->send(new CherryMailer($user, 4,$request->status)); // second param is the template id, 3rd param is status
            return response()->json(['status'=>'success','response' => "User updated successfully"], $this-> successStatus); 
        }elseif($update==0){
            return response()->json(['status'=>'success','response' => "Nothing changed."], $this-> successStatus); 
        }else{
            return response()->json(['status'=>'error','error'=>'Something went wrong.'], 401); 
        }
        
    }

    public function deleteUser($id) 
    { 
        $user = User::find($id);
       //$delete =  $user->delete();
       $delete =  User::where('id',$id)->update(['status'=>'blocked']);  
        if($delete){
            $user = User::find($id);
            // send email
            Mail::to($user->email)
            ->send(new CherryMailer($user, 4,'blocked')); // second param is the template id, 3rd param is status
            return response()->json(['status'=>'success','response' => "User blocked successfully"], $this-> successStatus); 
        }else{
            return response()->json(['status'=>'error','error'=>'Something went wrong.'], 401); 
        }
        
    }

    /** 
     * Sub admin API functions
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function addSubAdminUser(Request $request, User $user) 
    { 
        $validator = Validator::make($request->all(), [  
            'first_name' => 'required', 
            'last_name' => 'required',             
            'email' => 'required|email|unique:users,email,{$user->id}', 
            'user_name' => 'required|unique:users,user_name,{$user->id}',
            'password' => 'required', 
            'c_password' => 'required|same:password', 
        ]);
        if ($validator->fails()) { 
                    return response()->json(['status'=>'error','error'=>$validator->errors()], 401);            
                }                
                $input = $request->all(); 
                $input['ref_model_id'] = 0;
                $input['password'] = bcrypt($input['password']); 
                $input['user_type'] = 'admin';
                $input['status'] = 'inactive';
                //Send Email

                //print_r($input);exit;
                User::create($input); 
        return response()->json(['status'=>'success','response'=>"User created successfully!",], $this-> successStatus); 
    }
    public function getSubAdminUsers( Request $request ) {

        $query = User::where('user_type', 'admin');

        if ($request->has('status') && $request->status) {
            $query->where('status', '=', $request->status);
        }

        if ($request->has('perPage') && $request->perPage) {
            $users = $query->orderBy('id', 'ASC')->paginate($request->perPage);
        }else{
            $users = $query->orderBy('id', 'ASC')->get();
            $countRecords = $users->count();
        }
        $countRecords = $users->total();
        
        $data =   (object) array();      
        foreach($users as $key=>$value){
            $data->$key = $value;
            $data->$key->action = ''; 
        }

        return response()->json(
            [
                'status'=>'success',
                'response' => $data,
                'countRecords'=>$countRecords,
            ],             
            $this-> successStatus
        ); 
     }

    public function resetEmail(Request $request, User $user) 
    { 
       // echo print_r($user);
        //echo $user->id;exit;
        $validator = Validator::make($request->all(), [            
            'email' => 'required|email|max:255|unique:users,email,'.Auth::user()->id.',id' 
        ]);
        if ($validator->fails()) { 
                    return response()->json(['status'=>'error','error'=>$validator->errors()], 401);            
                }   
         $data = array(
            'email'=>$request->email,
        );
        $update =  User::where('id',Auth::user()->id)->update($data);  
        if($update==1){
            return response()->json(['status'=>'success','response' => "Email updated successfully. Please check your email for verification"], $this-> successStatus); 
        }elseif($update==0){
            return response()->json(['status'=>'success','response' => "Nothing changed."], $this-> successStatus); 
        }else{
            return response()->json(['status'=>'error','error'=>'Something went wrong.'], 401); 
        }
        
    }

    public function resetPhone(Request $request, User $user) 
    { 
       // echo print_r($user);
        //echo $user->id;exit;
        $validator = Validator::make($request->all(), [            
            'phone' => 'required' 
        ]);
        if ($validator->fails()) { 
                    return response()->json(['status'=>'error','error'=>$validator->errors()], 401);            
                }   
        $phone = str_replace(' ','',$request->phone);
         $data = array(
            'phone'=>$phone,
            'country_code'=>$request->country_code,
        );
       /*  $verification = $this->verify->startVerification($phone, 'sms');
        if (!$verification->isValid()) {

            $errors = new MessageBag();
            foreach($verification->getErrors() as $error) {
                $errors->add('verification', $error);
            }
            //return view('auth.register')->withErrors($errors);
            return response()->json(['status'=>'error','error'=>$error], 401); 
        } */
        $update =  User::where('id',Auth::user()->id)->update($data);  
        if($update==1){
            return response()->json(['status'=>'success','response' => "Phone updated successfully."], $this-> successStatus); 
        }elseif($update==0){
            return response()->json(['status'=>'success','response' => "Nothing changed."], $this-> successStatus); 
        }else{
            return response()->json(['status'=>'error','error'=>'Something went wrong.'], 401); 
        }        
    }
    public function resetPassword(Request $request, User $user) 
    { 
        $validator = Validator::make($request->all(), [  
            'old_password' => 'required', 
            'password' => 'required', 
            'confirm_password' => 'required|same:password', 
        ]);
        if ($validator->fails()) { 
                    return response()->json(['status'=>'error','error'=>$validator->errors()], 401);            
                }

        if (Hash::check($request->old_password, Auth::user()->password)) { 
            $password = Hash::make($request->password);
            $data = array(
                'password'=>Hash::make($request->password),
            );
            $update =  User::where('id',Auth::user()->id)->update($data);  
            if($update==1){
                return response()->json(['status'=>'success','response' => "Password updated successfully."], $this-> successStatus); 
            }elseif($update==0){
                return response()->json(['status'=>'success','response' => "Nothing changed."], $this-> successStatus); 
            }else{
                return response()->json(['status'=>'error','error'=>'Something went wrong.'], 401); 
            }        
        } else {
            return response()->json(['status'=>'error','error'=>'Old password does not match.'], 401); 
        }
       
    }

    public function update_otp(Request $request) 
    { 
  
         $data = array(
            'is_otp'=>$request->is_otp,
        );
        $user_id = Auth::user()->id;
        $update =  CustIndividual::where('user_id',$user_id)->update($data);  
        if($update==1){
            return response()->json(['status'=>'success','response' => "Otp updated successfully"], $this-> successStatus); 
        }elseif($update==0){
            return response()->json(['status'=>'success','response' => "Nothing changed."], $this-> successStatus); 
        }else{
            return response()->json(['status'=>'error','error'=>'Something went wrong.'], 401); 
        }
        
    }
}