<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Validator;
use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class SuperAdminController extends Controller
{
    //

    
    function getAllStudents(Request $request)
    {
        $data = Student::selectRaw("students.id,students.first_name_english,COALESCE(students.second_name_english, '') as second_name_english,students.status,users.phone, schools.name as school_name")
        ->join("schools", "schools.id", "students.school_id")
        ->join("users", "users.id", "students.user_id")
        ->where('first_name_english','!=','');

        if($request->has('sortby') && $request->sortby)
        {
            if($request->sortby == 1)
            {
                $data = $data->orderby('first_name_english','asc');
            }
            else if($request->sortby == 2)
            {
                $data = $data->orderby('first_name_english','desc');
            }
            else
            {
                $data = $data->latest('students.id');
            }
        }

        if($request->has('q') && $request->q)
        {
            $data = $data->where('first_name_english','LIKE',"%$request->q%");
        }

        if($request->has('gender') && $request->gender)
        {
            if($request->gender == 1)
            {
                $data = $data->where('users.gender',1);
            }
            else
            {
                $data = $data->where('users.gender',2);
            }
        }

        if($request->has('status'))
        {
            if($request->status == 1)
            {
                $data = $data->where('students.status',"$request->status");
            }
            else
            {
                $data = $data->where('students.status',0);
            }
        }
        
        if($request->has('license_type') && $request->license_type)
        {
            $data = $data->where('students.license_type',"$request->license_type");
        }

        $pagesize = ($request->has('pageSize') && $request->pageSize) ? $request->pageSize : 10;

        $data = $data->paginate($pagesize);

        return response()->json(["status" => true, "message" => "Students List", "data" => $data], 200);
    }

    public function adminlogin(Request $request){
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
            'remember_me' => 'boolean'
        ]);

        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

     $request['role'] = 1;
        $credentials = request(['email', 'password','role']);

        if(!Auth::attempt($credentials)){
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => "You have entered an invalid email or password."
                    ], 400);
        }else{
                $user = $request->user();
             
              /*  if(!is_super_admin()){
                    return response()->error([
                      'error' => 'true',
                      'result' => (Object) array(), 
                      'message' => 'Unauthenticated user'
                    ], 400);

                }*/
                $tokenResult = $user->createToken('Personal Access Token');

                $token = $tokenResult->token;
                if ($request->remember_me){
                    $token->expires_at = Carbon::now()->addWeeks(1);
                }
                
                $token->save();
                
                
                   $rolename=Auth::user()->getRoleNames();

                     $permissions = DB::table('role_has_permissions')
                     ->select('permission_id','permissions.name as permission_name')
                     ->leftJoin('permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                     ->leftJoin('roles', 'roles.id', '=', 'role_has_permissions.role_id')
                    ->where('roles.name',$rolename[0])
                    ->get(); 

                
                  $userdata = [
                    
                    'id' =>  Auth::user()->id,
                     'fullName' =>  Auth::user()->name,
                     'ArabicName' =>  Auth::user()->arabic_name,
                     'username' =>  Auth::user()->username,
                      'avatar' =>  Auth::user()->profile_image,
                       'email' =>  Auth::user()->email,
                        'role' =>  $rolename[0],
                        'permissions' =>  $permissions,

                    ];
                

                $response_ary = [
                                    'access_token' => $tokenResult->accessToken,
                                    'token_type' => 'Bearer',
                                    'expires_at' => Carbon::parse($tokenResult->token->expires_at)->toDateTimeString(),
                                    'userdata' => $userdata,
                                ];
             
              
                return response()->success([
                      'success' => 'sucess',
                      'message'=>'logged in successfully',
                      'result' => $response_ary,
                      
                    ],200);
        }




    }
    
    public function schooladminlogin(Request $request)
    {    
          // dd($request->all());
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
            'remember_me' => 'boolean'
        ]);

        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $credentials = request(['email', 'password']);

        if(!Auth::attempt($credentials)){
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Unauthorized login'
                    ], 400);
        }else{
                $user = $request->user();
                
             
                if(!is_school_admin()){
                    return response()->error([
                      'error' => 'true',
                      'result' => (Object) array(), 
                      'message' => 'Unauthenticated user'
                    ], 400);

                }
                $tokenResult = $user->createToken('Personal Access Token');

                $token = $tokenResult->token;
                if ($request->remember_me){
                    $token->expires_at = Carbon::now()->addWeeks(1);
                }
                
                $token->save();
                
               $rolename=Auth::user()->getRoleNames();
                
                   $permissions = DB::table('role_has_permissions')
                     ->select('permission_id','permissions.name as permission_name')
                     ->leftJoin('permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                     ->leftJoin('roles', 'roles.id', '=', 'role_has_permissions.role_id')
                    ->where('roles.name',$rolename[0])
                    ->get(); 


                
                  $userdata = [
                    
                    'id' =>  Auth::user()->id,
                     'fullName' =>  Auth::user()->name,
                     'ArabicName' =>  Auth::user()->arabic_name,
                     'username' =>  Auth::user()->username,
                      'avatar' =>  Auth::user()->profile_image,
                       'email' =>  Auth::user()->email,
                        'role' =>  $rolename[0],
                        'permissions' =>  $permissions,
                    ];


                $response_ary = [
                                    'access_token' => $tokenResult->accessToken,
                                    'token_type' => 'Bearer',
                                    'expires_at' => Carbon::parse($tokenResult->token->expires_at)->toDateTimeString(),
                                    'userdata' => $userdata,
                                ];
                                
            
                                
                return response()->success([
                      'success' => 'sucess',
                      'message'=>'logged in successfully',
                      'result' => $response_ary, 
                    ],200);
        }



        
        
    }

    public function user(Request $request)
    {
       
        return response()->json($request->user());
    }

    public function forgot_password(Request $request){ 
       
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users',
        ]);
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        $status = Password::sendResetLink(
            $request->only('email')
        );
        // $status = "passwords.sent";
     if($status === Password::RESET_LINK_SENT){
        return response()->success([
            'success' => 'sucess',
            'message'=>'Reset link send to give email address',
            'result' => (Object) array(), 
          ],200);
     }
     else{
        return response()->success([
            'success' => 'fail',
            'message'=>$status,
            'result' => (Object) array(), 
          ],200);
     }
      
                  
    }
    
    
    
    public function forgot_password_trainer(Request $request){ 
       
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users',
        ]);
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        $status = Password::sendResetLink(
            $request->only('email')
        );
        // $status = "passwords.sent";
     if($status === Password::RESET_LINK_SENT){
        return response()->success([
            'success' => 'sucess',
            'message'=>'Reset link send to give email address',
            'result' => (Object) array(), 
          ],200);
     }
     else{
        return response()->success([
            'success' => 'fail',
            'message'=>$status,
            'result' => (Object) array(), 
          ],200);
     }
      
                  
    }
   
        public function reset_password1($token,Request $request)
        { 
            return view('auth.passwords.reset', ['token'=>$token,'request' => $request]);
        }

    public function reset_password(Request $request){ 
      
        $validator = Validator::make($request->all(), [
           
            'email' => 'required|email||exists:users',
            'password' => 'required|string|confirmed|min:8',
        ]);
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        $user = User::where('email',$request->email)->first();
        $user->password = Hash::make($request->password);
        $user->remember_token = Str::random(60);
      

                event(new PasswordReset($user));
                $user->save();
      
      
     if($user){
        return response()->success([
            'success' => 'sucess',
            'message'=>'Password Reset Successfully',
            'result' => (Object) array(), 
          ],200);
     }
     else{
        return response()->success([
            'success' => 'fail',
            'message'=>'something went wrong',
            'result' => (Object) array(), 
          ],200);
     }
      
                  
    }
    
    
     public function reset_password_trainer(Request $request){ 
      
        $validator = Validator::make($request->all(), [
           
            'email' => 'required|email||exists:users',
           // 'password' => 'required|string|confirmed|min:8',
            'password' => 'required|string|min:8',
        ]);
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        $user = User::where('email',$request->email)->first();
        $user->password = Hash::make($request->password);
        $user->remember_token = Str::random(60);
      

                event(new PasswordReset($user));
                $user->save();
      
      
     if($user){
        return response()->success([
            'success' => 'sucess',
            'message'=>'Password Reset Successfully',
            'result' => (Object) array(), 
          ],200);
     }
     else{
        return response()->success([
            'success' => 'fail',
            'message'=>'something went wrong',
            'result' => (Object) array(), 
          ],200);
     }
      
                  
    }

}
