<?php
namespace App\Http\Controllers\API;

use App\CompanyStaff;
use App\CustCompany;
use App\CustIndividual;
use App\Exchangerate;
use App\Http\Controllers\Controller;
use App\Mail\CherryMailer;
use App\User;
use App\Verify\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\MessageBag;
use Mail;
use Spatie\Activitylog\Models\Activity;
use Validator;

class UserController extends Controller
{
    public $successStatus = 200;
    protected $verify;
    public $encode = '';
    public $key = '';
    public $iv = '';

    public function __construct(Service $verify)
    {
        $this->verify = $verify;
        // $this->middleware('guest');
        $this->encode = config('app.enc_data.encode');
        $this->key = config('app.enc_data.key');
        $this->iv = config('app.enc_data.iv');
    }
/**
 * login api
 *
 * @return \Illuminate\Http\Response
 */
    public function admin_login()
    {
        $username = request('username');
        $password = request('password');
        if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
            //user sent their email
            Auth::attempt(['email' => $username, 'password' => $password, 'user_type' => 'super-admin']);
        } else {
            //they sent their username instead
            Auth::attempt(['user_name' => $username, 'password' => $password, 'user_type' => 'super-admin']);
        }
        if (Auth::check()) {
            $user = Auth::user();
            $success['token'] = $user->createToken('Cherry-Tech')->accessToken;
            $success['data'] = $user;
            return response()->json(['success' => 1, 'message' => '', 'response' => $success], $this->successStatus);
        } else {
            return response()->json(['success' => 0, 'message' => 'Username or password is invalid.', 'error' => 'Username or password is invalid.'], $this->successStatus);
        }
    }

    protected function sendCode(Request $request, User $user)
    {
        $verification = $this->verify->startVerification($user->phone, 'sms');
        if (!$verification->isValid()) {
            $errors = new MessageBag();
            foreach ($verification->getErrors() as $error) {
                $errors->add('verification', $error);
            }
            //return view('auth.register')->withErrors($errors);
            return response()->json(['success' => 0, 'message' => '', 'error' => $error], $this->successStatus);
        }
        $messageBag = new MessageBag();
        //$messages->add('verification', "Code sent to {$user->phone}");
        $messageBag->add('verification', "We just sent you a verification code by text message to your registered mobile number. Enter the OTP you received below:");
        $messages = $messageBag->getMessages();
        return $messages;
        //return redirect('/verify')->with('messages', $messages);
    }

    public function login(Request $request)
    {
        $email = request('email');
        $password = request('password');
        $device_type = (request('device_type')) ? request('device_type') : '';
        //Log::info('login request.', json_decode(json_encode($request->input()), true));

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            //user sent their email
            Auth::attempt(['email' => $email, 'password' => $password]);
        } else {
            //they sent their username instead
            Auth::attempt(['phone' => $email, 'password' => $password]);
        }
        if (Auth::check()) {
            $user = Auth::user();
            $messages = '';
            $log_name = ($device_type) ? $device_type . ' Login' : 'Login';
            if ($user->user_type == 'company') {
                $CustCompany = CustCompany::select('company_phone', 'country_code')->where('user_id', $user->id)->first();
                // $user['is_phone_verified'] = $CustCompany->is_phone_verified;
                //$user['is_otp'] = $CustCompany->is_otp;
                $user['company_phone'] = $CustCompany->company_phone;
                $user['country_code'] = $CustCompany->country_code;
                if ($user['is_otp'] == 1 && $user->status == 'active') {
                    //$messages =   $this->sendCode(request(),$user);
                    $sendCode = $this->sendCode(request(), $user);
                    $messages = $sendCode['verification'][0];
                }
                $logCount = Activity::select(DB::raw("COUNT(*) as total_log"))->where('log_name', $log_name)->where('causer_id', $user->id)->get()->first()->total_log;
                if ($user->status == 'active') {
                    Activity($log_name)->log('Company Login');
                }
            } else {
                if ($user['is_otp'] == 1 && $user->status == 'active') {
                    $sendCode = $this->sendCode(request(), $user);
                    $messages = $sendCode['verification'][0];
                }
                $logCount = Activity::select(DB::raw("COUNT(*) as total_log"))->where('log_name', $log_name)->where('causer_id', $user->id)->get()->first()->total_log;
                if ($user->status == 'active') {
                    Activity($log_name)->log($user->user_type . ' Login');
                }
            }
            if ($user->is_otp == 0) {
                User::where('id', $user->id)->update(['login_check' => 1]);
            }
            if ($logCount > 0) {
                $user['login_check'] = 1;
            }
            $success['token'] = $user->createToken('Cherry-Tech')->accessToken;
            $success['data'] = $user;
            $success['data']['hint_text'] = 'Please go to “My Applications”, click on the “+” icon on the top right for new application. Click on “Resume”.';
            if ($user->status == 'inactive' && $user->is_verified == 0) {
                $success['data'] = '';
                if ($logCount == 0) {
                    $template_id = ($user->user_type == 'company') ? 6 : 1;
                    Mail::to($user->email)
                        ->send(new CherryMailer($user, $template_id));
                    return response()->json(['success' => 0, 'message' => 'This is not a verified account. We have resent email verification link to this email, Please confirm.', 'response' => $success], $this->successStatus);
                }
                return response()->json(['success' => 0, 'message' => 'This is not a verified account.', 'response' => $success], $this->successStatus);
            } elseif ($user->status == 'inactive' && $user->is_verified == 1) {
                $success['data'] = '';
                return response()->json(['success' => 0, 'message' => "This account is deactivated.", 'response' => $success], $this->successStatus);
            } elseif ($user->status == 'blocked' && $user->is_verified == 1) {
                $success['data'] = '';
                return response()->json(['success' => 0, 'message' => "This account is blocked.", 'response' => $success], $this->successStatus);
            } else {
                return response()->json(['success' => 1, 'status' => 1, 'message' => $messages, 'response' => $success], $this->successStatus);
            }
        } else {
            return response()->json(['success' => 0, 'message' => 'Email or password is invalid', 'error' => 'Email or password is invalid'], $this->successStatus);
        }
    }

    public function logout()
    {
        //User::where('id',$user->id)->update(['login_check'=>0]);
        //Auth::user()->AauthAcessToken()->revoke();
        Auth::user()->token()->revoke();
        return response()->json(['success' => 1, 'message' => "User logout successfully", 'response' => ''], $this->successStatus);
    }

    public function resend_code(Request $request)
    {
        $user = User::where('id', $request->user_id)->get()->first();
        $messages = $this->sendCode($request, $user);
        return response()->json(['success' => 0, 'message' => 'Your code had been resend to your registered mobile number.', 'response' => $user], $this->successStatus);
    }

    public function code_verification(Request $request)
    {
        $code = $request->code;
        $phone = $request->phone;
        $verification = $this->verify->checkVerification($phone, $code);
        if (!$verification->isValid()) {
            $errors = new MessageBag();
            foreach ($verification->getErrors() as $error) {
                $errors->add('verification', $error);
            }
            //return view('auth.register')->withErrors($errors);
            return response()->json(['success' => 0, 'message' => $error, 'error' => $error], $this->successStatus);
        }
        $user = User::where('id', $request->user_id)->first();
        User::where('id', $user->id)->update(['login_check' => 1]);
        if ($user->user_type == 'individual') {
            $data = array('is_phone_verified' => 1);
            CustIndividual::where('user_id', $request->user_id)->update($data);
            User::where('id', $request->user_id)->update($data);
        } else {
            $data = array('is_phone_verified' => 1);
            CustCompany::where('user_id', $request->user_id)->update($data);
            User::where('id', $request->user_id)->update($data);
        }
        return response()->json(['success' => 1, 'message' => 'Code verified', 'response' => $user], $this->successStatus);
    }

    public function verify_user()
    {
        //$user_email = Crypt::decryptString(request('link'));
        $link = explode("|", base64_decode(request('link')));
        $user_email = $link[0];
        $user = User::where('email', $user_email)->get()->first();
        if ($user) {
            $data = array(
                'status' => 'active',
                'is_verified' => 1,
                'verified_date' => date('Y-m-d'),
            );
            $update = User::where('email', $user_email)->update($data);
            $data_2 = array(
                'is_verified' => 1,
                'verified_date' => date('Y-m-d'),
            );
            if ($user->user_type == 'company') {
                CustCompany::where('user_id', $user->id)->update($data_2);
            } else {
                CustIndividual::where('user_id', $user->id)->update($data_2);
            }
            return response()->json(['success' => 1, 'message' => 'Email is verified suucessfully!', 'response' => 'Email verification is susscesfull.'], $this->successStatus);
        } else {
            return response()->json(['success' => 0, 'message' => 'verfication link is invalid', 'error' => 'Verification link is invalid.'], $this->successStatus);
        }
    }

    public function forgot_password(Request $request)
    {
        $data = ($request->reset_link == 1) ? $request->data : str_replace(' ', '', $request->data);
        $input = ($request->reset_link == 1) ? "Email address" : "Phone number";
        $user = User::where('email', $data)->orwhere('phone', 'like', '%' . $data . '%')->get()->first();
        if ($user) {
            if ($request->reset_link == 1) {
                try {
                    Mail::to($user->email)
                        ->send(new CherryMailer($user, 2)); // second param is the template id
                    return response()->json(['success' => 0, 'message' => 'Reset password link is sent to email.', 'response' => $user], $this->successStatus);
                } catch (Exception $e) {
                    return response()->json(['success' => 0, 'message' => 'Error while sending link', 'error' => 'Error while sending link'], $this->successStatus);
                }
            } elseif ($request->reset_link == 2) {
                $messages = $this->sendCode($request, $user);
                return response()->json(['success' => 0, 'message' => 'Reset password code is sent to phone.', 'response' => $user], $this->successStatus);
            }
        } else {
            return response()->json(['success' => 0, 'message' => 'This ' . $input . ' is not registered', 'error' => 'This ' . $input . ' is not registered'], $this->successStatus);
        }
    }

    public function resetpassword_code_verification(Request $request)
    {
        $code = $request->code;
        $phone = $request->phone;
        $verification = $this->verify->checkVerification($phone, $code);
        if (!$verification->isValid()) {
            $errors = new MessageBag();
            foreach ($verification->getErrors() as $error) {
                $errors->add('verification', $error);
            }
            //return view('auth.register')->withErrors($errors);
            return response()->json(['success' => 0, 'message' => 'Code is invalid', 'error' => $error], $this->successStatus);
        }
        $verify_link = Crypt::encryptString($request->email);
        return response()->json(['success' => 1, 'message' => '', 'response' => $verify_link], $this->successStatus);
    }

    public function reset_password(Request $request)
    {
        //$user_email = Crypt::decryptString($request->link);
        $link = explode("|", base64_decode($request->link));
        $user_email = $link[0];
        $user = User::where('email', $user_email)->get()->first();
        if ($user) {
            $data = array('password' => bcrypt($request->password));
            $update = User::where('email', $user_email)->update($data);
            return response()->json(['success' => 1, 'message' => 'Password has been updated', 'response' => 'Password has been updated.'], $this->successStatus);
        } else {
            return response()->json(['success' => 0, 'message' => 'User not found.', 'error' => 'User not found.'], $this->successStatus);
        }
    }
    public function change_password(Request $request)
    {
        $email = $request->email;
        if ($email) {
            $data = array('password' => bcrypt($request->password), 'otp_password' => '0');
            $update = User::where('email', $email)->update($data);
            return response()->json(['success' => 1, 'message' => 'Password has been updated', 'response' => $email], $this->successStatus);
        } else {
            return response()->json(['success' => 0, 'message' => 'User not found.', 'error' => 'User not found.'], $this->successStatus);
        }
    }
    public function test_mail()
    {
        $user = User::find(30);
        Mail::to('akhtar@tswtech.sg')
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
            // 'birth_date' => 'required',
            'phone' => 'required',
            'email' => 'required|email|unique:users|email',
            'password' => 'required',
            'c_password' => 'required|same:password',
        ]);
        if ($validator->fails()) {
            $errors = json_decode($validator->errors());
            //echo $errors['birth_date'] ;exit;
            $mssg = '';
            if (isset($errors->first_name)) {
                $mssg = $errors->first_name[0];
            } elseif (isset($errors->last_name)) {
                $mssg = $errors->last_name[0];
            } /* elseif(isset($errors->birth_date)){
            $mssg = $errors->birth_date[0];
            } */elseif (isset($errors->phone)) {
                $mssg = $errors->phone[0];
            } elseif (isset($errors->email)) {
                $mssg = $errors->email[0];
            } elseif (isset($errors->password)) {
                $mssg = $errors->password[0];
            } elseif (isset($errors->c_password)) {
                $mssg = $errors->c_password[0];
            }
            return response()->json(['success' => 0, 'message' => $mssg, 'error' => $validator->errors()], $this->successStatus);
        }
        try {
            // Transaction
            $input = $request->all();
            $input['password'] = bcrypt($input['password']);
            $input['user_type'] = 'individual';
            $input['status'] = 'inactive';
            $input['phone'] = str_replace(' ', '', $input['phone']);
            $user = User::create($input);
            $input['user_id'] = $user->id;
            $CustIndividual = CustIndividual::create($input);
            $success['token'] = $user->createToken('Cherry-Tech')->accessToken;
            //$success['name'] =  $user->first_name;
            // send email
            Mail::to($user->email)
                ->send(new CherryMailer($user, 1)); // second param is the template id
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['success' => 0, 'status' => 0, 'message' => $e->getMessage(), 'error' => $e->getMessage()], $this->successStatus);
        }
        return response()->json(['success' => 0, 'status' => 1, 'message' => "You're almost there! We sent an verification email to your registered email address. Just click on the button in that email to complete your signup. If you don't see that email, you may need to check your spam/junk folder, if not please kindly wait for 15 minutes before you check again. Thank you!", 'response' => $success], $this->successStatus);
    }

    public function register_company(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'company_name' => 'required',
            //'reg_no' => 'required',
            'phone' => 'required',
            'email' => 'required|email|unique:users|email',
            'password' => 'required',
            'confirm_password' => 'required|same:password',
        ]);
        if ($validator->fails()) {
            $errors = json_decode($validator->errors());
            //echo $errors['birth_date'] ;exit;
            $mssg = '';
            if (isset($errors->first_name)) {
                $mssg = $errors->first_name[0];
            } elseif (isset($errors->last_name)) {
                $mssg = $errors->last_name[0];
            } elseif (isset($errors->company_name)) {
                $mssg = $errors->company_name[0];
            } elseif (isset($errors->phone)) {
                $mssg = $errors->phone[0];
            } elseif (isset($errors->email)) {
                $mssg = $errors->email[0];
            } elseif (isset($errors->password)) {
                $mssg = $errors->password[0];
            } elseif (isset($errors->confirm_password)) {
                $mssg = $errors->confirm_password[0];
            }
            return response()->json(['success' => 0, 'message' => $mssg, 'error' => $validator->errors()], $this->successStatus);
        }

        try {
            $input = $request->all();
            $input['password'] = bcrypt($input['password']);
            $input['user_type'] = 'company';
            $input['status'] = 'inactive';
            $input['phone'] = str_replace(' ', '', $input['phone']);
            $user = User::create($input);
            $input['user_id'] = $user->id;
            $input['company_phone'] = str_replace(' ', '', $input['phone']);
            $CustCompany = CustCompany::create($input);
            // print_r($user);exit;
            $success['token'] = $user->createToken('Cherry-Tech')->accessToken;
            //$success['name'] =  $user->first_name;
            // send email
            Mail::to($user->email)
                ->send(new CherryMailer($user, 6)); // second param is the template id
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['success' => 0, 'status' => 0, 'message' => $e->getMessage(), 'error' => $e->getMessage()], $this->successStatus);
        }
        return response()->json(['success' => 0, 'status' => 1, 'message' => "You're almost there! We sent an verification email to your registered email address. Just click on the button in that email to complete your signup. If you don't see that email, you may need to check your spam/junk folder, if not please kindly wait for 15 minutes before you check again. Thank you!", 'response' => $success], $this->successStatus);
    }

    public function admin_register_company(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'company_name' => 'required',
            //'reg_no' => 'required',
            'phone' => 'required',
            'email' => 'required|email|unique:users|email',
            'password' => 'required',
        ]);
        if ($validator->fails()) {
            $errors = json_decode($validator->errors());
            //echo $errors['birth_date'] ;exit;
            $mssg = '';
            if (isset($errors->first_name)) {
                $mssg = $errors->first_name[0];
            } elseif (isset($errors->last_name)) {
                $mssg = $errors->last_name[0];
            } elseif (isset($errors->company_name)) {
                $mssg = $errors->company_name[0];
            } elseif (isset($errors->phone)) {
                $mssg = $errors->phone[0];
            } elseif (isset($errors->email)) {
                $mssg = $errors->email[0];
            } elseif (isset($errors->password)) {
                $mssg = $errors->password[0];
            }
            return response()->json(['success' => 0, 'message' => $mssg, 'error' => $validator->errors()], $this->successStatus);
        }

        try {
            $input = $request->all();
            $input['password'] = bcrypt($input['password']);
            $input['user_type'] = 'company';
            $input['status'] = 'inactive';
            $input['ref_model_id'] = 1;
            $input['otp_password'] = 1;
            $input['phone'] = str_replace(' ', '', $input['phone']);
            $user = User::create($input);
            $input['user_id'] = $user->id;
            $input['reg_no'] = $input['reg_no'];
            $input['company_phone'] = str_replace(' ', '', $input['phone']);
            $CustCompany = CustCompany::create($input);

            // send email
            $user['one_time_password'] = $request->password;
            Mail::to($user->email)
                ->send(new CherryMailer($user, 28)); // second param is the template id
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['success' => 0, 'status' => 0, 'message' => $e->getMessage(), 'error' => $e->getMessage()], $this->successStatus);
        }
        return response()->json(['success' => 0, 'status' => 1, 'message' => "A verification email is sent to registered email address!", 'response' => $user], $this->successStatus);
    }

    public function admin_register_individual(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'birth_date' => 'required',
            'phone' => 'required',
            'email' => 'required|email|unique:users|email',
            'password' => 'required',
        ]);
        if ($validator->fails()) {
            $errors = json_decode($validator->errors());
            //echo $errors['birth_date'] ;exit;
            $mssg = '';
            if (isset($errors->first_name)) {
                $mssg = $errors->first_name[0];
            } elseif (isset($errors->last_name)) {
                $mssg = $errors->last_name[0];
            } elseif (isset($errors->birth_date)) {
                $mssg = $errors->birth_date[0];
            } elseif (isset($errors->phone)) {
                $mssg = $errors->phone[0];
            } elseif (isset($errors->email)) {
                $mssg = $errors->email[0];
            } elseif (isset($errors->password)) {
                $mssg = $errors->password[0];
            }
            return response()->json(['success' => 0, 'message' => $mssg, 'error' => $validator->errors()], $this->successStatus);
        }

        try {
            $input = $request->all();
            $input['password'] = bcrypt($input['password']);
            $input['user_type'] = ($request['company_id']) ? 'staff' : 'individual';
            $input['status'] = 'inactive';
            $input['ref_model_id'] = 1;
            $input['otp_password'] = 1;
            $input['phone'] = str_replace(' ', '', $input['phone']);
            $user = User::create($input);
            $input['user_id'] = $user->id;
            if ($request['company_id'] && isset($request['company_id']) && $request['company_id'] != '') {
                //$company_data = $request->company_id;
                $input['company_id'] = $request['company_id']['id'];
                $CompanyStaff = CompanyStaff::create($input);
            } else {
                $CustIndividual = CustIndividual::create($input);
            }
            // send email
            $user['one_time_password'] = $request->password;
            Mail::to($user->email)
                ->send(new CherryMailer($user, 28)); // second param is the template id
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['success' => 0, 'status' => 0, 'message' => $e->getMessage(), 'error' => $e->getMessage()], $this->successStatus);
        }
        return response()->json(['success' => 0, 'status' => 1, 'message' => "A verification email is sent to registered email address!", 'response' => ''], $this->successStatus);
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
            return response()->json(['error' => $validator->errors()], $this->successStatus);
        }
        try {
            $input = $request->all();
            $input['ref_model_id'] = 0;
            $input['password'] = bcrypt($input['password']);
            $input['user_type'] = 'super-admin';
            $input['status'] = 'active';
            //print_r($input);exit;
            $user = User::create($input);
            $success['token'] = $user->createToken('Cherry-Tech')->accessToken;
            $success['name'] = $user->user_name;
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['success' => 0, 'message' => $e->getMessage(), 'error' => $e->getMessage()], $this->successStatus);
        }
        return response()->json(['success' => 1, 'message' => '', 'response' => $success], $this->successStatus);
    }
/**
 * details api
 *
 * @return \Illuminate\Http\Response
 */
    public function details()
    {
        $user = Auth::user();
        return response()->json(['response' => $user], $this->successStatus);
    }
    public function getRecords(Request $request)
    {
        if ($request->user_type != 'staff') {
            //$query = User::whereIn('user_type', ['individual','company']);
            $query = DB::table('users as u')
                ->select('u.*', DB::raw("(select count(*) from assigned_cards where user_id=u.id) as card_count"))
                ->whereIn('u.user_type', ['individual', 'company']);
        } else {
            //$query = User::whereIn('user_type', ['staff']);
            $query = DB::table('users as u')
                ->leftJoin('company_staffs as cs', 'cs.user_id', '=', 'u.id')
                ->select('u.*', DB::raw("(select count(*) from assigned_cards where user_id=u.id) as card_count"), "cs.company_id")
                ->where('u.user_type', 'staff')
                ->where('u.email', 'not like', "%dummy%");

            if (Auth::user()->user_type == 'company') {
                $query->where('cs.company_id', Auth::user()->id);
            }
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', '=', $request->status);
        }
        if ($request->has('user_type') && $request->user_type) {
            $query->where('user_type', '=', $request->user_type);
        }
        $sorting = json_decode($request->sort);
        if ($request->has('sort') && $request->sort && $sorting[0]->field) {

            $query->orderBy($sorting[0]->field, $sorting[0]->type);
        } else {
            $query->orderBy('first_name', 'asc');
        }
        $query->where('status', '!=', 'blocked');
        if ($request->has('perPage') && $request->perPage) {
            //$users = $query->orderBy('id', 'ASC')->paginate($request->perPage);
            $users = $query->paginate($request->perPage);
        } else {
            $users = $query->orderBy('id', 'ASC')->get();

        }
        $countRecords = $users->total();
        $data = (object) array();

        foreach ($users as $key => $value) {
            $data->$key = $value;
            $data->$key->action = '';
        }

        return response()->json(
            [
                'success' => 1,
                'message' => '',
                'response' => $data,
                'countRecords' => $countRecords,
            ],
            $this->successStatus
        );
    }

    public function getUsersDropDownMenu(Request $request)
    {

        if ($request->user_type != 'staff') {
            //$query = User::whereIn('user_type', ['individual','company']);
            $query = DB::table('users as u')
                ->leftJoin('cust_companies as cc', 'cc.user_id', '=', 'u.id')
                ->select('cc.company_name', 'u.*', DB::raw("(select count(*) from assigned_cards where user_id=u.id) as card_count"))
                ->whereIn('u.user_type', ['individual', 'company']);
        } else {
            //$query = User::whereIn('user_type', ['staff']);
            $query = DB::table('users as u')
                ->leftJoin('company_staffs as cs', 'cs.user_id', '=', 'u.id')
                ->select('u.*', DB::raw("(select count(*) from assigned_cards where user_id=u.id) as card_count"), "cs.company_id")
                ->where('u.user_type', 'staff')
                ->where('cs.company_id', Auth::user()->id)
            ;
        }
        /* if ($request->user_type == 'company') {
        $query->leftJoin('cust_companies as cc', 'cc.user_id', '=', 'u.id');
        $query->select('cc.company_name', 'u.*', DB::raw("(select count(*) from assigned_cards where user_id=u.id) as card_count"));
        } */

        if ($request->has('status') && $request->status) {
            $query->where('status', '=', $request->status);
        }
        if ($request->has('user_type') && $request->user_type) {
            $query->where('user_type', '=', $request->user_type);
        }
        $query->where('status', '!=', 'blocked');
        if ($request->has('perPage') && $request->perPage) {
            $users = $query->orderBy('id', 'ASC')->paginate($request->perPage);
            $countRecords = $users->total();
        } else {
            $users = $query->orderBy('u.id', 'ASC')->get();
            $countRecords = $users->count();
        }
        $data = (object) array();

        return response()->json(
            [
                'success' => 1,
                'message' => '',

                'response' => $users,
                'countRecords' => $countRecords,
            ],
            $this->successStatus
        );
    }

    public function getAccountRecords(Request $request)
    {

        $query = DB::table('users as u')
            ->leftJoin('assigned_cards as ac', 'ac.user_id', '=', 'u.id')
            ->leftJoin('cust_companies as cc', 'cc.user_id', '=', 'ac.company_id')
            ->select('u.id', 'u.first_name', 'u.last_name', 'u.email', 'u.phone', 'u.user_type', DB::raw("(select count(*) from assigned_cards where user_id=u.id) as card_count"), DB::raw("IF(u.user_type='staff',cc.company_name,'NA') as company_name"))
            ->whereIn('u.user_type', ['individual', 'staff'])
            ->whereNotNull('ac.user_id')
        //->orwhereNotNull('cac.user_id')
            ->groupby('u.id')
        ;

        if ($request->has('first_name') && $request->first_name) {
            $query->where('u.first_name', 'LIKE', "%{$request->first_name}%");
        }
        if ($request->has('last_name') && $request->last_name) {
            $query->where('u.last_name', 'LIKE', "%{$request->last_name}%");
        }
        if ($request->has('email') && $request->email) {
            $query->where('u.email', 'LIKE', "%{$request->email}%");
        }
        if ($request->has('phone') && $request->phone) {
            $query->where('u.phone', 'LIKE', "%{$request->phone}%");
        }
        if ($request->has('company_name') && $request->company_name) {
            $query->where('cc.company_name', 'LIKE', "%{$request->company_name}%");
        }
        if ($request->has('company_name') && $request->company_name) {
            $query->where('cc.company_name', 'LIKE', "%{$request->company_name}%");
        }
        /* if ($request->has('card_count') && $request->card_count) {
        $query->having('card_count',$request->card_count);
        } */

        if ($request->has('perPage') && $request->perPage) {
            $users = $query->paginate($request->perPage);
        } else {
            $users = $query->orderBy('id', 'ASC')->get();
        }
        $countRecords = $users->total();
        $data = (object) array();

        foreach ($users as $key => $value) {
            $data->$key = $value;
            $data->$key->action = '';
        }

        return response()->json(
            [
                'success' => 1,
                'message' => '',
                'response' => $data,
                'countRecords' => $countRecords,
            ],
            $this->successStatus
        );
    }

    public function getCardBalance($cardNumber)
    {
        $card_number = str_replace(' ', '', $cardNumber);
        //echo $card_number;
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

        $encrypt = openssl_encrypt($card_number, $this->encode, $this->key, OPENSSL_RAW_DATA);
        //echo base64_encode($encrypt);
        $enc_card_number = bin2hex($encrypt);
        //echo '---'. $enc_card_number;exit;
        $url = 'http://45.125.9.56/cherrytech/queryBalance';
        $payload = json_encode(array("cardNumber" => $enc_card_number));

        $ch = curl_init($url);
        # Setup request to send json via POST.
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
        # Return response instead of printing.
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        # Send request.
        $response = curl_exec($ch);
        curl_close($ch);
        $result = json_decode($response);
        return $result->actualAmount;
    }
    public function getPendingTransaction($cardNumber)
    {
        $card_number = str_replace(' ', '', $cardNumber);
        $from_date = date("Y-m-d", strtotime("-30 days"));
        $to_date = date("Y-m-d");
        //echo $card_number;
        //return $from_date .' TO '.$to_date;exit;
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

        $encrypt = openssl_encrypt($card_number, $this->encode, $this->key, OPENSSL_RAW_DATA);
        //echo base64_encode($encrypt);
        $enc_card_number = bin2hex($encrypt);
        //echo '---'. $enc_card_number;exit;
        $url = 'http://45.125.9.56/cherrytech/queryUNTransaction';
        $payload = json_encode(array("cardNumber" => $enc_card_number, 'startDate' => $from_date, 'endDate' => $to_date));

        $ch = curl_init($url);
        # Setup request to send json via POST.
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
        # Return response instead of printing.
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        # Send request.
        $response = curl_exec($ch);
        curl_close($ch);
        $result = json_decode($response);
        $trans_detail = $result->transactionDetails->transactionDetail;
        $pendingAmount = 0;
        if ($result && $result->returnCode == 'VSC000') {
            foreach ($trans_detail as $key => $val) {
                $pendingAmount += $val->billAmount;
                $trans_detail[$key]->billAmountusd = strval(round($val->billAmount * $this->exchangeRate, 2));
                $trans_detail[$key]->transDate = date('d M Y', strtotime($val->transDate));
                $trans_detail[$key]->acctNumber = openssl_decrypt(hex2bin($val->acctNumber), $this->encode, $this->key, OPENSSL_RAW_DATA);
            }
        }
        return $pendingAmount;
    }

    public function getUser($id)
    {
        $user = User::find($id);
        if ($user->user_type == 'staff') {
            $cards = DB::table('company_assigned_cards as ac')
                ->join('cards as c', 'ac.card_id', '=', 'c.id')
                ->select('ac.*', 'c.card_no', 'c.status', 'c.expiry_date')
                ->where('ac.user_id', $id)
                ->get();
        } else {
            $cards = DB::table('assigned_cards as ac')
                ->join('cards as c', 'ac.card_id', '=', 'c.id')
                ->leftJoin('top_ups as t', function ($join) {
                    $join->on('t.card_id', '=', 'ac.card_id')->where('t.status', 'success');
                })
                ->select('ac.card_id', 'c.card_no', DB::raw("COALESCE(sum(t.amount_received),0) as top_up"), DB::raw("(select COALESCE(sum(amount_received),0) from top_ups where card_id=ac.card_id and status='success' and MONTH(updated_at) = MONTH(CURRENT_DATE()) ) as top_up_month"), DB::raw("0 as transfer_month"), DB::raw("0 as spending_month"))
                ->where('ac.user_id', $id)
                ->groupby('c.id')
                ->get();
        }

        $exchangeRate = Exchangerate::get()->first()->hkdvalue;
        $cards_data = array();
        foreach ($cards as $k => $val) {
            $cards_data[$k] = $val;
            $pendingAmount = $this->getPendingTransaction($val->card_no);
            $balance = $this->getCardBalance($val->card_no); // - $pendingAmount;
            $cards_data[$k]->balance_hkd = $balance;
            $cards_data[$k]->balance_usd = strval(round($balance * $exchangeRate, 2));
            $cards_data[$k]->balance_pending_hkd = $pendingAmount;
            $cards_data[$k]->balance_pending_usd = round($pendingAmount * $this->exchangeRate, 2);
        }
        $other_info = '';
        if ($user->user_type == 'individual') {
            $other_info = CustIndividual::where('user_id', $id)->get()->first();
            $other_info->birth_date = Date("d M, Y", strtotime($other_info->birth_date));
        } elseif ($user->user_type == 'staff') {
            $other_info = CompanyStaff::where('user_id', $id)->get()->first();
            $other_info->birth_date = Date("d M, Y", strtotime($other_info->birth_date));
        } else {
            $other_info = CustCompany::where('user_id', $id)->get()->first();
        }

        $other_info->gender = ucfirst($other_info->gender);

        if ($user) {
            return response()->json(['success' => 1, 'message' => '', 'response' => $user, 'cards' => $cards_data, 'other_info' => $other_info], $this->successStatus);
        } else {
            return response()->json(['success' => 0, 'message' => 'User not found', 'error' => 'User not found.'], $this->successStatus);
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
        $update = User::where('id', $id)->update($data);
        if ($update == 1) {
            $user = User::find($id);
            // send email
            Mail::to($user->email)
                ->send(new CherryMailer($user, 4)); // second param is the template id, 3rd param is status
            return response()->json(['success' => 1, 'message' => 'User updated successfully', 'response' => $data], $this->successStatus);
        } elseif ($update == 0) {
            return response()->json(['success' => 1, 'message' => 'Nothing changed', 'response' => $data], $this->successStatus);
        } else {
            return response()->json(['success' => 0, 'message' => 'Something went wrong', 'error' => 'Something went wrong.'], $this->successStatus);
        }

    }

    public function deleteUser($id)
    {
        $user = User::find($id);
        //$delete =  $user->delete();
        $delete = User::where('id', $id)->update(['status' => 'blocked']);
        if ($delete) {
            $user = User::find($id);
            // send email
            Mail::to($user->email)
                ->send(new CherryMailer($user, 4)); // second param is the template id, 3rd param is status
            return response()->json(['success' => 1, 'message' => 'User blocked successfully', 'response' => "User blocked successfully"], $this->successStatus);
        } else {
            return response()->json(['success' => 0, 'message' => 'Something went wrong', 'error' => 'Something went wrong.'], $this->successStatus);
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
            return response()->json(['error' => $validator->errors()], $this->successStatus);
        }
        try {
            $input = $request->all();
            $input['ref_model_id'] = 0;
            $input['password'] = bcrypt($input['password']);
            $input['user_type'] = 'admin';
            $input['status'] = 'inactive';
            //Send Email

            //print_r($input);exit;
            User::create($input);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['success' => 0, 'message' => $e->getMessage(), 'error' => $e->getMessage()], $this->successStatus);
        }
        return response()->json(['success' => 1, 'message' => "User created successfully!", 'response' => $input], $this->successStatus);
    }
    public function getSubAdminUsers(Request $request)
    {

        $query = User::where('user_type', 'admin');

        if ($request->has('status') && $request->status) {
            $query->where('status', '=', $request->status);
        }

        if ($request->has('perPage') && $request->perPage) {
            $users = $query->orderBy('id', 'ASC')->paginate($request->perPage);
        } else {
            $users = $query->orderBy('id', 'ASC')->get();
            $countRecords = $users->count();
        }
        $countRecords = $users->total();

        $data = (object) array();
        foreach ($users as $key => $value) {
            $data->$key = $value;
            $data->$key->action = '';
        }

        return response()->json(
            [
                'success' => 1,
                'message' => "",
                'response' => $data,
                'countRecords' => $countRecords,
            ],
            $this->successStatus
        );
    }

    public function resetEmail(Request $request, User $user)
    {
        // echo print_r($user);
        //echo $user->id;exit;
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255|unique:users,email,' . Auth::user()->id . ',id',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], $this->successStatus);
        }
        $data = array(
            'email' => $request->email,
        );
        $update = User::where('id', Auth::user()->id)->update($data);
        if ($update == 1) {
            return response()->json(['success' => 0, 'message' => "Email updated successfully. Please check your email for verification!", 'response' => $request->all()], $this->successStatus);
        } elseif ($update == 0) {
            return response()->json(['success' => 1, 'message' => "Nothing changed", 'response' => $request->all()], $this->successStatus);
        } else {
            return response()->json(['success' => 0, 'message' => "Something went wrong", 'error' => 'Something went wrong.'], $this->successStatus);
        }

    }

    public function email_already_exists(Request $request)
    {
        $user_email = $request->email;
        if (isset($request->user_id)) {
            $user = User::where('email', $user_email)->where('id', '<>', $request->user_id)->get()->first();
        } else {
            $user = User::where('email', $user_email)->get()->first();
        }
        if ($user) {
            return response()->json(['success' => 0, 'message' => 'Email is already exists, use another!', 'error' => 'Email is already exists, use another!'], $this->successStatus);
        } else {
            return response()->json(['success' => 1, 'message' => 'Email does no exist', 'response' => ''], $this->successStatus);
        }
    }

    public function phone_already_exists(Request $request)
    {
        $phone = $request->phone;
        $phone = str_replace(' ', '', $phone);

        if (isset($request->user_id)) {
            $user = User::where('phone', $phone)->where('id', '<>', $request->user_id)->get()->first();
        } else {
            $user = User::where('phone', $phone)->get()->first();
        }
        if ($user) {
            return response()->json(['success' => 0, 'message' => 'Phone number already exists, use another!', 'error' => 'Phone number already exists, use another!'], $this->successStatus);
        } else {
            return response()->json(['success' => 1, 'message' => 'Phone number does no exist', 'response' => 'Phone number does no exist.'], $this->successStatus);
        }
    }

    public function resetPhone(Request $request, User $user)
    {
        // echo print_r($user);
        //echo $user->id;exit;
        $validator = Validator::make($request->all(), [
            'phone' => 'required',
        ]);
        if ($validator->fails()) {
            $errors = json_decode($validator->errors());
            //echo $errors['birth_date'] ;exit;
            $mssg = '';
            if (isset($errors->phone)) {
                $mssg = $errors->phone[0];
            }
            return response()->json(['success' => 0, 'message' => $mssg, 'error' => $validator->errors()], $this->successStatus);
        }
        $phone = str_replace(' ', '', $request->phone);
        $data = array(
            'phone' => $phone,
            'country_code' => $request->country_code,
        );
        $verification = $this->verify->startVerification($phone, 'sms');
        if (!$verification->isValid()) {

            $errors = new MessageBag();
            foreach ($verification->getErrors() as $error) {
                $errors->add('verification', $error);
            }
            //return view('auth.register')->withErrors($errors);
            return response()->json(['success' => 0, 'message' => $error, 'error' => $error], $this->successStatus);
        }

        try {
            $update = User::where('id', Auth::user()->id)->update($data);
            if (Auth::user()->user_type = "company") {
                $cdata = array(
                    'company_phone' => $phone,
                    'country_code' => $request->country_code,
                );
                $update = CustCompany::where('user_id', Auth::user()->id)->update($cdata);
            }
            if ($update == 1) {
                return response()->json(['success' => 1, 'message' => "Phone updated successfully!", 'response' => $request->all()], $this->successStatus);
            } elseif ($update == 0) {
                return response()->json(['success' => 1, 'message' => "Nothing Changed", 'response' => "Nothing changed."], $this->successStatus);
            } else {
                return response()->json(['success' => 0, 'message' => "Something went wrong", 'error' => 'Something went wrong.'], $this->successStatus);
            }
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['success' => 0, 'message' => $e->getMessage(), 'error' => $e->getMessage()], $this->successStatus);
        }
    }

    public function resetPassword(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'password' => 'required|different:old_password',
            'confirm_password' => 'required|same:password',
        ]);
        if ($validator->fails()) {
            $errors = json_decode($validator->errors());
            //echo $errors['birth_date'] ;exit;
            $mssg = '';
            if (isset($errors->old_password)) {
                $mssg = $errors->old_password[0];
            } elseif (isset($errors->password)) {
                $mssg = $errors->password[0];
            } elseif (isset($errors->confirm_password)) {
                $mssg = $errors->confirm_password[0];
            }
            return response()->json(['success' => 0, 'message' => $mssg, 'error' => $validator->errors()], $this->successStatus);
        }
        if (Hash::check($request->old_password, Auth::user()->password)) {
            $password = Hash::make($request->password);
            $data = array(
                'password' => Hash::make($request->password),
            );
            $update = User::where('id', Auth::user()->id)->update($data);
            if ($update == 1) {
                return response()->json(['success' => 1, 'message' => "Password updated successfully!", 'response' => "Password updated successfully."], $this->successStatus);
            } elseif ($update == 0) {
                return response()->json(['success' => 1, 'message' => "Nothing changed", 'response' => "Nothing changed."], $this->successStatus);
            } else {
                return response()->json(['success' => 0, 'message' => "Something went wrong", 'error' => 'Something went wrong.'], $this->successStatus);
            }
        } else {
            return response()->json(['success' => 0, 'message' => "Old password does not match.", 'error' => 'Old password does not match.'], $this->successStatus);
        }

    }

    public function resetAdminPassword(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'password' => 'required|different:old_password',
            'confirm_password' => 'required|same:password',
        ]);
        if ($validator->fails()) {
            $errors = json_decode($validator->errors());
            //echo $errors['birth_date'] ;exit;
            $mssg = '';
            if (isset($errors->old_password)) {
                $mssg = $errors->old_password[0];
            } elseif (isset($errors->password)) {
                $mssg = $errors->password[0];
            } elseif (isset($errors->confirm_password)) {
                $mssg = $errors->confirm_password[0];
            }
            return response()->json(['success' => 0, 'message' => $mssg, 'error' => $validator->errors()], $this->successStatus);
        }
        if (Hash::check($request->old_password, Auth::user()->password)) {
            $password = Hash::make($request->password);
            $data = array(
                'password' => Hash::make($request->password),
            );
            $update = User::where('id', Auth::user()->id)->update($data);
            if ($update == 1) {
                return response()->json(['success' => 1, 'message' => "Password updated successfully!", 'response' => ""], $this->successStatus);
            } elseif ($update == 0) {
                return response()->json(['success' => 1, 'message' => "Nothing changed", 'response' => "Nothing changed."], $this->successStatus);
            } else {
                return response()->json(['success' => 0, 'message' => "Something went wrong", 'error' => 'Something went wrong.'], $this->successStatus);
            }
        } else {
            return response()->json(['success' => 0, 'message' => "Old password does not match.", 'error' => ''], $this->successStatus);
        }

    }

    public function update_otp(Request $request)
    {

        $data = array(
            'is_otp' => $request->is_otp,
        );
        $user_id = Auth::user()->id;
        $user_type = Auth::user()->user_type;
        if ($user_type == 'individual') {
            $update = CustIndividual::where('user_id', $user_id)->update($data);
        }

        if ($user_type == 'company') {
            $update = CustCompany::where('user_id', $user_id)->update($data);
        }

        $update = User::where('id', $user_id)->update($data);
        if ($update == 1) {
            return response()->json(['success' => 1, 'message' => "OTP updated successfully!", 'response' => "Otp updated successfully"], $this->successStatus);
        } elseif ($update == 0) {
            return response()->json(['success' => 1, 'message' => "Nothing changed", 'response' => "Nothing changed."], $this->successStatus);
        } else {
            return response()->json(['success' => 1, 'message' => "Something went wrong", 'error' => 'Something went wrong.'], $this->successStatus);
        }

    }
}
