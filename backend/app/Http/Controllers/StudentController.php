<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;
use Illuminate\Support\Facades\Response;
use App\Models\SubscriptionPlan;
use App\Models\LicenseType;
use App\Models\SubLicenseLevelone;
use App\Models\SubLicenseLevelTwo;
use App\Models\SubLicenseLevelThree;
use App\Models\User;
use App\Models\WaitingList;
use App\Models\StudentMeta;
use App\Models\SubscriptionPayments;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Str;



class StudentController extends Controller
{
    //
  

   
    public function student_registration(Request $request){

        $validator = Validator::make($request->all(), [
            // 'name' => 'required',
            'mobile' => 'required',
            'gender' => 'required',
            'email' => 'required',
            'level_id' => 'required',
            'username' => 'required',
            'password' => 'required',
            'confirm_password' => 'required|same:password',
            'school_id' => 'required',
            'id_type' => 'required',
            'id_number' => 'required',
            'dob' => 'required',
            'subscription_id' => 'required',
            
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        
       // $otp_code = mt_rand(100000, 999999);
        $otp_code = 1234;
        
        // SMS api
        
        $user = new User;
        $user->name = $request->first_name_english."".$request->second_name_english;
        $user->arabic_name = $request->first_name_arabic."".$request->second_name_arabic;
        $user->phone = $request->mobile;
        $user->role = 3;
        $user->gender = $request->gender;
        $user->email = $request->email;
        $user->city = $request->city;
        $user->schools_id = $request->school_id;
        $user->dob = date('Y:m:d', strtotime($request->dob));
        $user->username = $request->username;
        $user->password = Hash::make($request->password);
        $user->otp_code = $otp_code;
        $user->save();
        
        $student = new StudentMeta;
        $student->user_id = $user->id;
        $student->level = $request->level_id;
        $student->first_name_english = $request->first_name_english;
        $student->first_name_arabic = $request->first_name_arabic;
        $student->second_name_english = $request->second_name_english;
        $student->second_name_arabic = $request->second_name_arabic;
        $student->family_name_english = $request->family_name_english;
        $student->family_name_arabic = $request->family_name_arabic;
        $student->province = $request->province;
        $student->id_type = $request->id_type;
        $student->country_code = $request->country_code;
        $student->id_number = $request->id_number;
        $student->school_id = $request->school_id;
        $student->group_belong = $request->group_belong;
        $student->save();
        
        // $subscription = new SubscriptionPayments;
        // $subscription->student_id = $student->id;
        // $subscription->subscription_id = $request->subscription_id;
        // $subscription->pay_status = 'unpaid';
        // $subscription->save();
        $subscription_plan_data=DB::table('subscription_plans')->where('id',$request->subscription_id)->first();
        switch($subscription_plan_data->level_id){
            case 1:
                $waiting_list_type=1;
                $evaluation_status=1;
                break;
             case 2:
                 $waiting_list_type=2;
                 $evaluation_status=2;
                 break; 
             case 3:
              $waiting_list_type=3;
              $evaluation_status=2;
              break;
            default:
            $waiting_list_type=0;
            $evaluation_status=0;
        }
     
       

        DB::table('model_has_roles')->insert([
            'role_id' => 3,
            'model_id' => $user->id,
            'model_type' => 'App\Models\User'
        ]);

     
       $value =  DB::table('subscription_payments')->select('invoice_id')->orderBy('invoice_id', 'desc')->first();
      $new_number = $value->invoice_id+1;

        if($subscription_plan_data->level_id==1){
            $waiting_list_id=DB::table('waiting_list')->insertGetId([
                'student_id' => $student->id,
                'subscription_plan' => $request->subscription_id,
                'waiting_list_type' => $waiting_list_type,
                'evaluation_status' => $evaluation_status,
                'school_id' =>$request->school_id,
                'is_plan_amount_paid' => 1,
                'status' =>1,  
            ]);
            DB::table('students')->where('user_id',$user->id)->update(['waiting_list_id'=>$waiting_list_id]);
            DB::table('subscription_payments')->insert([
                "student_id" => $student->id ,
                "invoice_id" => $new_number ,
                "subscription_id" =>  $request->subscription_id ,
                "waiting_list_id" => $waiting_list_id,
                "amount" => $subscription_plan_data->total_amount ,
                "pay_status" => 0 
            ]);
        }else{
          
            $evaluation_plan = DB::table('subscription_plans')->
            where('license_type_id',$subscription_plan_data->license_type_id)->
            // where('sub_license_id',$subscription_plan_data->sub_license_id)->
            // where('sub_license_lv1_id',$subscription_plan_data->sub_license_lv1_id)->
            // where('sub_license_lv2_id',$subscription_plan_data->sub_license_lv2_id)->
            where('plan_type_id',2)->
            where('status',1)->
            // where('sub_license_lv3_id',$subscription_plan_data->sub_license_lv3_id)->
            first();

         

            if(empty($evaluation_plan)){
                return response()->success([
                    'success' => 'failed',
                    'message'=>'No Evaluation Plan in Database',
                  ],200);  
            }
            $waiting_list_id=DB::table('waiting_list')->insertGetId([
                'student_id' => $student->id,
                'evaluation_plan_id' => $evaluation_plan->id,
                'waiting_list_type' => $waiting_list_type,
                'evaluation_status' => $evaluation_status,
                'school_id' =>$request->school_id,  
                'is_plan_amount_paid' => 1,
                'status' =>1,  
            ]);
            DB::table('students')->where('user_id',$user->id)->update(['waiting_list_id'=>$waiting_list_id]);
            DB::table('subscription_payments')->insert([
                "student_id" => $student->id ,
                "invoice_id" => $new_number ,
                "subscription_id" =>  $evaluation_plan->id ,
                "waiting_list_id" => $waiting_list_id,
                "amount" => $subscription_plan_data->total_amount ,
                "pay_status" => 0 
            ]);

        }
        
        
        return response()->success([
                      'success' => 'sucess',
                      'message'=>'OTP code has been sent to your registered mobile number',
                      'result' => $user, 
                      'country' => $request->country_code, 
                    ],200);  
    }
    
    public function verify_student(Request $request){
        // dd($request->request);
        $validator = Validator::make($request->all(), [
            'username' => 'required',
            'user_id' => 'required',
            'otp_code' => 'required',
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        
        $verify_otp = User::where('otp_code',$request->otp_code)->where('id',$request->user_id)->first();
        if(empty($verify_otp)){
            return response()->error([
                      'error' => 'error',
                      'message'=>'Verfication failed',
                      'result' => (Object) array(), 
                    ],404);
        }else{
            
            $get_user = User::where('id',$verify_otp->id)->first();
            $get_student_info = StudentMeta::select('*','id as student_id')->where('user_id',$verify_otp->id)->first();
            $waiting_list_details = DB::table('waiting_list')->where('student_id',$verify_otp->id)->where('status',1)->first();
            // $get_subscription_plan = SubscriptionPayments::where('student_id',$verify_otp->id)->where('pay_status','unpaid')->first();
            // $get_subscription = SubscriptionPlan::where('id',$get_subscription_plan->subscription_id)->first();
            
            $data = array(
                          'user_info' => $get_user,
                          'student_info' => $get_student_info,
                          'waiting_list_details' =>$waiting_list_details
                        //   'subscription_history' => $get_subscription_plan,
                        //   'subscription_details' => $get_subscription
                        );
                          
            return response()->success([
                      'success' => 'success',
                      'message'=>'Verfied successfully',
                      'result' => $data, 
                    ],200);
            
        }
        
        
    }

    public function student_registration_backend(Request $request){

     

        $validator = Validator::make($request->all(), [
            // 'name' => 'required',
            'mobile' => 'required',
            'gender' => 'required',
            'email' => 'required|unique:users',
            'level_id' => 'required',
            'username' => 'required',
            'password' => 'required|confirmed',
            'school_id' => 'required',
            'id_type' => 'required',
            'id_number' => 'required',
            'dob' => 'required',
            'subscription_id' => 'required',
            
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        
       // $otp_code = mt_rand(100000, 999999);
        $otp_code = 1234;
        
        // SMS api
        
        $subscription_plan_data=DB::table('subscription_plans')->where('id',$request->subscription_id)->first();
        
        // license_type_id  sub_license_id  sub_license_lv1_id  sub_license_lv2_id  sub_license_lv3_id
        
  
        // modifed by sojan
        
        $user = new User;
        $user->name = $request->first_name_english."".$request->second_name_english;
        $user->arabic_name = $request->first_name_arabic."".$request->second_name_arabic;
        $user->phone = $request->mobile;
        $user->role = 3;
        $user->gender = $request->gender;
        $user->email = $request->email;
        $user->city = $request->city;
        $user->schools_id = $request->school_id;
        $user->dob = date('Y:m:d', strtotime($request->dob));
        $user->username = $request->username;
        $user->password = Hash::make($request->password);
        $user->otp_code = $otp_code;
        $user->nationality = $request->nationality;
        $user->save();
        
        $student = new StudentMeta;
        $student->user_id = $user->id;
        $student->level = $request->level_id;
        $student->first_name_english = $request->first_name_english;
        $student->first_name_arabic = $request->first_name_arabic;
        $student->second_name_english = $request->second_name_english;
        $student->second_name_arabic = $request->second_name_arabic;
        $student->family_name_english = $request->family_name_english;
        $student->family_name_arabic = $request->family_name_arabic;
        $student->province = $request->province;
        $student->id_type = $request->id_type;
        $student->country_code = $request->country_code;
        $student->id_number = $request->id_number;
        $student->school_id = $request->school_id;
        $student->group_belong = $request->group_belong;
        $student->subscription_id = $request->subscription_id;
        
        
        $student->license_type = $request->license_type ;
        $student->sub_license = $request->sub_license ;
        $student->sub1 = $request->sub1 ;
        $student->sub2 = $request->sub2 ;
        $student->sub3 = $request->sub3 ;
        
        if($request->hasfile('photo')){
            $file3 = $request->photo;
            $filename3 = time() . '.' . $file3->getClientOriginalExtension($file3);
            $file3->move(public_path('uploads/students'),$filename3);
            $student->photo = $filename3;
        }
           /*   if($subscription_plan_data->license_type_id)
        {
            $student->license_type = $subscription_plan_data->license_type_id ;
        }
        
        if($subscription_plan_data->sub_license_id)
        {
            $student->sub_license = $subscription_plan_data->sub_license_id ;
        }
        
        if($subscription_plan_data->sub_license_lv1_id)
        {
            $student->sub1 = $subscription_plan_data->sub_license_lv1_id ;
        }
        
        if($subscription_plan_data->sub_license_lv2_id)
        {
            $student->sub2 = $subscription_plan_data->sub_license_lv2_id ;
        }
        
        
        if($subscription_plan_data->sub_license_lv3_id)
        {
            $student->sub3 = $subscription_plan_data->sub_license_lv3_id ;
        }
        
        */
        
        $student->save();
        
        // $subscription = new SubscriptionPayments;
        // $subscription->student_id = $student->id;
        // $subscription->subscription_id = $request->subscription_id;
        // $subscription->pay_status = 'unpaid';
        // $subscription->save();
    
        switch($request->level_id){
            case 1:
                $waiting_list_type=1;
                $evaluation_status=1;
                break;
             case 2:
                 $waiting_list_type=2;
                 $evaluation_status=2;
                 break; 
             case 3:
              $waiting_list_type=3;
              $evaluation_status=2;
              break;
            default:
            $waiting_list_type=0;
            $evaluation_status=0;
        }
     
       

        DB::table('model_has_roles')->insert([
            'role_id' => 3,
            'model_id' => $user->id,
            'model_type' => 'App\Models\User'
        ]);



       $value =  DB::table('subscription_payments')->select('invoice_id')->orderBy('invoice_id', 'desc')->first();
      $new_number = $value->invoice_id+1;

        if($subscription_plan_data->plan_type_id==1){
            $waiting_list_id=DB::table('waiting_list')->insertGetId([
                'student_id' => $student->id,
                'subscription_plan' => $request->subscription_id,
                'waiting_list_type' => $waiting_list_type,
                'evaluation_status' => $evaluation_status,
                'school_id' =>$request->school_id,  
                'status' =>1,  
            ]);
            DB::table('students')->where('user_id',$user->id)->update(['waiting_list_id'=>$waiting_list_id]);
            DB::table('subscription_payments')->insert([
                "student_id" => $student->id ,
                "invoice_id" => $new_number ,
                "subscription_id" =>  $request->subscription_id ,
                "waiting_list_id" => $waiting_list_id,
                "amount" => $subscription_plan_data->total_amount ,
                "pay_status" => 0
            ]);
        }else{
          
            $evaluation_plan = DB::table('subscription_plans')->
            where('license_type_id',$subscription_plan_data->license_type_id)->
            // where('sub_license_id',$subscription_plan_data->sub_license_id)->
            // where('sub_license_lv1_id',$subscription_plan_data->sub_license_lv1_id)->
            // where('sub_license_lv2_id',$subscription_plan_data->sub_license_lv2_id)->
            where('plan_type_id',2)->
            where('status',1)->
            // where('sub_license_lv3_id',$subscription_plan_data->sub_license_lv3_id)->
            first();

         

            if(empty($evaluation_plan)){
                return response()->success([
                    'success' => 'failed',
                    'message'=>'No Evaluation Plan in Database',
                  ],200);  
            }
            $waiting_list_id=DB::table('waiting_list')->insertGetId([
                'student_id' => $student->id,
                //'evaluation_plan_id' => $evaluation_plan->id,
                
                'evaluation_plan_id' => $request->subscription_id ,
                'waiting_list_type' => $waiting_list_type,
                'evaluation_status' => $evaluation_status,
                'school_id' =>$request->school_id,  
                'status' =>1,  
                
                  "is_plan_amount_paid" =>  1 , // Added by robin on 29-09-2022 
                  
                  "is_evaluation_amount_paid" =>  1 , // Added by robin on 2-10-2022 
            ]);
            DB::table('students')->where('user_id',$user->id)->update(['waiting_list_id'=>$waiting_list_id]);
            DB::table('subscription_payments')->insert([
                "student_id" => $student->id ,
                "invoice_id" => $new_number ,
               // "subscription_id" =>  $evaluation_plan->id ,
               
                "subscription_id" =>  $request->subscription_id  ,
                "waiting_list_id" => $waiting_list_id,
                "amount" => $subscription_plan_data->total_amount ,
                //"pay_status" => 0 
                
                "pay_status" => 1  // Added by robin on 29-09-2022
            ]);

        }
        
        
        return response()->success([
                      'success' => 'success',
                      'message'=>'OTP code has been sent to your registered mobile number',
                      'result' => $user, 
                      'country' => $request->country_code, 
                    ],200);  
    }
    
    public function documents_upload(Request $request){
        $validator = Validator::make($request->all(), [
            'medical_report' => 'required',
            'current_license' => 'required',
            'id_proof' => 'required',
            'photo' => 'required',
            'student_id' => 'required',
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        
        $get_student = StudentMeta::where('user_id',$request->student_id)->first();
        
        if(!empty($get_student)){
            if($request->hasfile('medical_report')){
                $file = $request->medical_report;
                $filename = time() . '.' . $file->getClientOriginalExtension($file);
                $file->move(public_path('uploads/students'),$filename);
                $get_student->medical_report = $filename;
            }else{
                $get_student->medical_report = '';
            }
            
            if($request->hasfile('current_license')){
                $file1 = $request->current_license;
                $filename1 = time() . '.' . $file->getClientOriginalExtension($file1);
                $file1->move(public_path('uploads/students'),$filename1);
                $get_student->current_license = $filename1;
            }else{
                $get_student->current_license = '';
            }
            
            if($request->hasfile('id_proof')){
                $file2 = $request->id_proof;
                $filename2 = time() . '.' . $file->getClientOriginalExtension($file2);
                $file2->move(public_path('uploads/students'),$filename2);
                $get_student->proof_id = $filename2;
            }else{
                $get_student->proof_id = '';
            }
            if($request->hasfile('photo')){
                $file3 = $request->photo;
                $filename3 = time() . '.' . $file->getClientOriginalExtension($file3);
                $file3->move(public_path('uploads/students'),$filename3);
                $get_student->photo = $filename2;
            }else{
                $get_student->photo = '';
            }
            $get_student->save();
            
            $student_info = StudentMeta::where('user_id',$request->student_id)->first();
            
            if(!empty($student_info->medical_report)){
                $student_info->medical_report = url('/public/uploads/students/'.$student_info->medical_report);
            }else{
                $student_info->medical_report = '';
            }
            
            if(!empty($student_info->current_license)){
                $student_info->current_license = url('/public/uploads/students/'.$student_info->current_license);
            }else{
                $student_info->current_license = '';
            }
            
            if(!empty($student_info->proof_id)){
                $student_info->proof_id = url('/public/uploads/students/'.$student_info->proof_id);
            }else{
                $student_info->proof_id = '';
            }
            if(!empty($student_info->photo)){
                $student_info->photo = url('/public/uploads/students/'.$student_info->photo);
            }else{
                $student_info->proof_id = '';
            }
            
            
            return response()->success([
                          'success' => 'sucess',
                          'message'=>'Documents uploaded',
                          'result' => $student_info
                    ],200);
            
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'Invalid data',
                      'result' => (Object) array(),
                    ],404);
        }

        
        
    }
    
    
    public function student_login(Request $request){


        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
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
                       'message' => 'You have entered an invalid email or passcode. Please try again.'
                    ], 200);
        }else {
					if(Auth::user()->status == 0){
					    
					    return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Your account is deactivated. Contact School Admin'
                    ], 200);
					    
					    
					}
					
					
					
					
					$user_id=Auth::user()->id;
					
					// $student_validation=StudentMeta::where('school_id',$request->school_id)->where('user_id',$user_id)->get();
					
					 if( Auth::user()->role != 3){
						 
						 return response()->error([
									'error' => 'true',
									'result' => (Object) array(), 
								    'message' => 'Unauthenticated user'
								], 400);
						 
						 
					 }
					
					
					
			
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
                
                
                   //$rolename=Auth::user()->getRoleNames();
				   
				  // print_R($rolename);die;

                     $permissions = DB::table('role_has_permissions')
                     ->select('permission_id','permissions.name as permission_name')
                     ->leftJoin('permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                     ->leftJoin('roles', 'roles.id', '=', 'role_has_permissions.role_id')
                    ->where('roles.name','student')
                    ->get(); 

                
                  $userdata = [
                    
                     'id' =>  Auth::user()->id,
                     'fullName' =>  Auth::user()->name,
                     'ArabicName' =>  Auth::user()->arabic_name,
                     'username' =>  Auth::user()->username,
                     'avatar' =>  Auth::user()->profile_image,
                     'email' =>  Auth::user()->email,
                     'role' =>  'Groups',
                     'permissions' =>  $permissions,

                    ];

                    $get_user = User::where('id',Auth::user()->id)->first();
                    $get_student_info = StudentMeta::selectRaw('*,id as student_id, COALESCE(students.second_name_english, "") as second_name_english, COALESCE(students.sub_license, "0") as sub_license')->where('user_id',Auth::user()->id)->first();
                    $get_student_info->photo =  $get_student_info->photo ? env('ASSET_URL').'/uploads/students/'.$get_student_info->photo : '';
                    $waiting_list_details = DB::table('waiting_list')->where('student_id',$get_student_info->student_id)->where('status',1)->first();

                    $school_info = DB::table('schools')->select("name", "image")->find(Auth::user()->schools_id);
                    if($school_info->image)
                    {
                        $school_info->image = "https://dsms.technoiq.in/backend/public/storage/".$school_info->image;
                    }

                $response_ary = [
                                    'access_token' => $tokenResult->accessToken,
                                    'token_type' => 'Bearer',
                                    'expires_at' => Carbon::parse($tokenResult->token->expires_at)->toDateTimeString(),
                                    'userdata' =>  $get_user,
                                    'student_info' => $get_student_info ,
                                    'school_info' => $school_info,
                                    'waiting_list_details' => $waiting_list_details

                                ];

             
              
                return response()->success([
                      'success' => 'sucess',
                      'message'=>'logged in successfully',
                      'result' => $response_ary,
                      
                    ],200);
        }


    }

    public function get_student_plan_update($student_id,$plan_id){
       $primary_waitinglist = DB::table('waiting_list')->where('student_id',$student_id)->where('subscription_plan',$plan_id)->get();

       return response()->success([
        'success' => 'sucess',
        'message'=>'data fetched',
        'result' => $primary_waitinglist,
        
      ],200);
    }

    public function list_gender(){
        $data = DB::table('gender')->get();
        return response()->success([
            'success' => 'sucess',
            'message'=>'data fetched',
            'result' => $data,
            
          ],200);
    }
    
    
        //student profile view
    public function student_profile(Request $request){
       
        $school_id=$request->schoolid;
        $student_id=$request->studentid;
        $student_details=DB::select(DB::raw("CALL student_profile($school_id,$student_id)"));
         return response()->success([
        'success' => 'sucess',
        'message'=>'data fetched',
        'result' => $student_details,
        
      ],200);
        
    }
    public function license_type_applied(Request $request){
        $school_id=$request->schoolid;
        $student_id=$request->studentid;
        $license_type_applied=DB::select(DB::raw("CALL license_type_applied($school_id,$student_id)"));
         return response()->success([
        'success' => 'sucess',
        'message'=>'data fetched',
        'result' => $license_type_applied,
        
      ],200);
        
    }
    public function payment_details(Request $request){
        $school_id=$request->schoolid;
        $student_id=$request->studentid;
        $payment_details=DB::select(DB::raw("CALL payments($school_id,$student_id)"));
         return response()->success([
        'success' => 'sucess',
        'message'=>'data fetched',
        'result' => $payment_details,
        
      ],200);
        
    }
    public function all_session_details(Request $request){
        $school_id=$request->schoolid;
        $student_id=$request->studentid;
        $all_session_details=DB::select(DB::raw("CALL all_session_details($school_id,$student_id)"));
         return response()->success([
        'success' => 'sucess',
        'message'=>'data fetched',
        'result' => $all_session_details,
        
      ],200);
        
    }
    public function sch_proposed_booked(Request $request){
        $school_id=$request->schoolid;
        $student_id=$request->studentid;
        $sch_proposed_booked=DB::select(DB::raw("CALL sch_proposed_booked($school_id,$student_id)"));
         return response()->success([
        'success' => 'sucess',
        'message'=>'data fetched',
        'result' => $sch_proposed_booked,
        
      ],200);
        
    }
    public function evalution_details(Request $request){
        $school_id=$request->schoolid;
        $student_id=$request->studentid;
        $evalution_details=DB::select(DB::raw("CALL evalution_details($school_id,$student_id)"));
         return response()->success([
        'success' => 'sucess',
        'message'=>'data fetched',
        'result' => $evalution_details,
        
      ],200);
        
    }

}
