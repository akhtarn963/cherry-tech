<?php
namespace App\Http\Controllers\API;
use Illuminate\Http\Request; 
use App\Http\Controllers\Controller; 
use App\User; 
use App\CustIndividual; 
use App\CustCompany; 
use Illuminate\Support\Facades\Auth; 
use Validator;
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
            Auth::attempt(['email' => $username, 'password' => $password]);
        } else {
            //they sent their username instead 
            Auth::attempt(['user_name' => $username, 'password' => $password]);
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
              $user['is_phone_verified'] = CustIndividual::where('id',$user->ref_model_id)->first()->is_phone_verified;      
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
            'confirm_password' => 'required|same:password', 
        ]);
        if ($validator->fails()) { 
                    return response()->json(['status'=>'error','error'=>$validator->errors()], 401);            
                }
                $input = $request->all();                  
                $CustIndividual = CustIndividual::create($input); 
                $input['ref_model_id'] = $CustIndividual->id;
                $input['password'] = bcrypt($input['password']);
                $input['user_type'] = 'individual';
                $input['status'] = 'inactive';
                $user = User::create($input);                 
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
                $CustCompany = CustCompany::create($input); 
                $input['ref_model_id'] = $CustCompany->id;
                $input['password'] = bcrypt($input['password']); 
                $input['user_type'] = 'company';
                $input['status'] = 'inactive';
                $user = User::create($input); 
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
        if ($request->has('filterstatus')) {
            $query->where('status', '=', $request->filterstatus);
        }
        if ($request->has('filteruser_type')) {
            $query->where('user_type', '=', $request->filteruser_type);
        }
        $users = $query->orderBy('id', 'ASC')->paginate($request->perPage);

        $countRecords = $users->count();

        $data =   (object) array();        

        foreach($users as $key=>$value){
            $data->$key = $value;
            $data->$key->action = ''; 
        }
        /* if ( $search_query ) {
            $data->searchTerm = $search_query ?: '';
         } else {
            $data->searchTerm = $search_query ? null : '';
         } */

        return response()->json(
            [
                'status'=>'success',
                'response' => $data,
                'countRecords'=>$countRecords,
            ],             
            $this-> successStatus
        ); 
     }
}