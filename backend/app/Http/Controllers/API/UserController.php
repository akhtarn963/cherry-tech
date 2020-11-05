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
class UserController extends Controller 
{
public $successStatus = 200;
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

    public function login(){ 
        
        if(Auth::attempt(['email' => request('email'), 'password' => request('password')])){             
            $user = Auth::user();  
            if($user->user_type=='individual') {
              $user['is_phone_verified'] = CustIndividual::where('user_id',$user->id)->first()->is_phone_verified;      
            }  
                
            $success['token'] =  $user->createToken('Cherry-Tech')-> accessToken; 
            $success['data'] =  $user; 
            return response()->json(['status'=>'success','response' => $success], $this-> successStatus); 
        } 
        else{ 
            return response()->json(['status'=>'error','error'=>'Email or password is invalid.'], 401); 
        } 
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
                $user = User::create($input);    
                $input['user_id'] = $user->id;   
                $CustIndividual = CustIndividual::create($input);           
                $success['token'] =  $user->createToken('Cherry-Tech')-> accessToken; 
                $success['name'] =  $user->first_name;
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
       $delete =  $user->delete();
        if($delete){
            return response()->json(['status'=>'success','response' => "User deleted successfully"], $this-> successStatus); 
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
         $data = array(
            'phone'=>$request->phone,
        );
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
}