<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\Police;
use App\Models\User;
use App\Models\WaitingList;
use App\Models\PoliceNotification;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
/*added by robin on 23-09-2022 */
use App\Models\EvaluationResults;

use App\Models\SubscriptionPlan;


class PoliceController extends Controller
{
      /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $police = Police::leftjoin('users','users.id','=','police.user_id')->where('users.deleted_at',NULL)->get();
        if(!empty($police)){
            return response()->success([
                'success' => 'success',
                'message'=>'Police Data List',
                'result' => $police,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Police Data Not Available in Database',
            ],503);
        }
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function store(Request $request)
    // {
        // $validator = Validator::make($request->all(), [
        //     'name_english' => 'required',
        //     'name_arabic' => 'required',
        //     'email' => 'required',
        //     'phone' => 'required',
        //     'family_name_english' => 'required',
        //     'gender' => 'required',
        //     'user_name' => 'required',
        //     'school_id' => 'required',
        //     'nationality' => 'required',
        //     'password' => 'required',
        //     'certifications' => 'required',
        //     'date_of_birth' => 'required',
        //     'employee_type' => 'required',
        //     'age' => 'required',
        //     'trainer_type' => 'required',
        //     'working_timing' => 'required',
        //     'speciality' => 'required',
        //     'outdoor_training' => 'required',
        //     'extra_hours' => 'required',
            
        // ]);

           
    //     if($validator->fails()) {
    //         //$result = $validator->messages();
    //         //return response()->validationError($result, 422);
    //         $messages = $validator->errors()->all();
    //         $msg = $messages[0];
    //         $data['msg'] = $msg;
    //         return response()->validationError($data, 422);
    //     }

    //     $data = $request->all();
    //     $tainer = Trainer::create($data);
    //     return response()->success([
    //         'success' => 'sucess',
    //         'message'=>'Trainer Added Successfully',
    //       ],200);
    // }

        public function police_add(Request $request){
            
        
            $validator = Validator::make($request->all(), [
                'first_name' => 'required',
                'first_name_ar' => 'required',
                'last_name' => 'required',
                'last_name_ar' => 'required',
                'school_id' =>'required',
                'phone' => 'required',
                'office' =>'required',
               // 'gender' => 'required',
                //'username' => 'required',
               // 'nationality' => 'required',
               'email' => 'required|unique:users,email',
                'password' => 'required',
               // 'date_of_birth' => 'required',
               // 'age' => 'required',
                'status'=>'required'

            ]);
         if ($validator->fails()) {
                $messages = $validator->errors()->all();
                $msg = $messages[0];
                $data['msg'] = $msg;
        return response()->validationError($data, 422);   
                               }else{
        $user =DB::table('users')->insertGetId([
            'name'=>$request->input('first_name'),
            'arabic_name'=>$request->input('first_name_ar'),
            'email'=>$request->input('email'),
            'password'=>Hash::make($request->input('password')),
            'schools_id'=>$request->input('school_id'),
            'phone'=> $request->input('phone'),
            'username'=> $request->input('email'),
            //'address'=> $request->input('address'),
           // 'gender'=> $request->input('gender'),
           // 'nationality'=> $request->input('nationality'),
          //  'dob'=> $request->input('date_of_birth'),
            'role'=> 60,
            'status' => $request->input('status'),
        ]);

        $police = new Police;
        $police->user_id = $user;
        
        $police->first_name=$request->input('first_name');
        $police->first_name_ar=$request->input('first_name_ar');
        
        $police->last_name=$request->input('last_name');
        $police->last_name_ar=$request->input('last_name_ar');
        
        $police->office=$request->input('office');

        $police->save();
        
       

         DB::table('model_has_roles')->insert([
          //  'role_id' => $request->role_id,
            'role_id' => 60,
            'model_id' => $user,
            'model_type' => 'App\Models\User'
        ]);
           
        $get_police = DB::table('police')->where('user_id',$user)->get();
        // $get_school->image = base64_encode($get_school->image);
        return response()->success([
                      'success' => 'success',
                      'message'=>'Local Police added successfully',
                      'result' => $get_police, 
                    ],200);
                }
        }
        
        
 

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    { 
       $police = Police::leftjoin('users','users.id','=','police.user_id')->where('users.id',$id)->where('users.deleted_at',NULL)->get();
        if(!empty($police)){
            return response()->success([
                'success' => 'success',
                'message'=>'Police Data List',
                'result' => $police,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Police Data Not Available in Database',
            ],503);
        }
        

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
 public function edit(Request $request)
    {
        $police = Police::find($request->all());
        if(!empty($police)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Police Detail Information',
                'result' => $police,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Not Available this Police Information',
              ],200);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
              'first_name' => 'required',
              'first_name_ar' => 'required',
              'last_name' => 'required',
              'last_name_ar' => 'required',
               'phone' => 'required',
                'office' =>'required',
               // 'gender' => 'required',
                //'username' => 'required',
               // 'nationality' => 'required',
               'email' => 'required',
               // 'date_of_birth' => 'required',
               // 'age' => 'required',
                'status'=>'required'
            
        ]);

           
        if($validator->fails()) {
            //$result = $validator->messages();
            //return response()->validationError($result, 422);
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
        DB::table('users')->where('id',$id)->update([
            'name'=>$request->input('first_name'),
            'arabic_name'=>$request->input('first_name_ar'),
            'email'=>$request->input('email'),
            'password'=>Hash::make($request->input('password')),
            'phone'=> $request->input('phone'),
            'username'=> $request->input('email'),
            //'address'=> $request->input('address'),
           // 'gender'=> $request->input('gender'),
           // 'nationality'=> $request->input('nationality'),
          //  'dob'=> $request->input('date_of_birth'),
            'status' => $request->input('status'),
        ]);
        if(!empty($request->password)){
            DB::table('users')->where('id',$id)->update([  
                'password'=>Hash::make($request->input('password'))
            ]);
        }
        
        // $trainer = Trainer::find($request->id);
        // $data = $request->all();
        // $trainerUpdate = $trainer->update($data);
        $police = Police::where('user_id',$id)->first();
           
        $police->first_name=$request->input('first_name');
        $police->first_name_ar=$request->input('first_name_ar');
        
        $police->last_name=$request->input('last_name');
        $police->last_name_ar=$request->input('last_name_ar');
       
        $police->office=$request->input('office');
        
        $police->update();
        return response()->success([
            'success' => 'sucess',
            'message'=>'Police Updated Successfully',
            'result' => $police,  
          ],200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
     public function destroy($id)
    {
        $find = User::find($id);

        if($find){
            $data = User::find($id)->delete();
            return response()->success([
                'success' => 'success',
                'message'=>'Police Deleted Successfully',
            ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Police Data not Available here',
            ],200);
        }
    }

    /*public function search(Request $request)
    {
        $search=$request->searchKey;
   
        $serach_trainer=Trainer::where('name_english', 'like','%'.$search.'%')
                                ->orWhere('user_name', 'like','%'.$search.'%')
                                ->orWhere('trainer_type', 'like','%'.$search.'%')
                                ->orWhere('id', 'like','%'.$search.'%')
                                ->orWhere('phone', 'like','%'.$search.'%')
                                ->get();
        if($serach_trainer){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Trainer Search Successfully',
                'result' => $serach_trainer,
                ],200);
        }else{
            return response()->success([
                'success' => 'sucess',
                'message'=>'Trainer Search Value Not Found',
                ],404);
        }
        
    }*/


    public function get_police_profile($id){

        if(empty($id)){

            return response()->success([
                'success' => 'false',
                'message'=>'Police Id is Not in the Request',
                ],404);

        }else{

            $police_information = DB::table('police')
            ->leftjoin('users','users.id','=','police.user_id')
            ->select('*','police.id as id')
            ->where('police.user_id',$id)->first();
    
            if(!isset($police_information->id)){

                return response()->success([
                    'success' => 'true',
                    'message'=>'Police not Found Or not available',
                  ],200);

            }else{

                return response()->success([
                    'success' => 'true',
                    'message'=>'Fetched the User Profile',
                    'result' => $police_information,
                  ],200);

            }
           

        }



    }

    public function police_login(Request $request){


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
                    ], 401);
        }else{
                $user = $request->user(); 

                /* return response()->error([
                      'error' => 'true',
                      'result' => $user, 
                      'message' => 'Unauthenticated user'
                    ], 400);*/

         $rolename=Auth::user()->getRoleNames();         
                if(!$rolename[0]== "local_police" || !$rolename[0]=="national_police"  || !$rolename[0]=="regional_police"){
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
                    'school_id' =>  Auth::user()->schools_id,
                    'role' =>  $rolename[0],
                    'permissions' =>  $permissions,
                    'police_data'=> DB::table('police')->where('user_id',Auth::user()->id)->first()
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

     public function updateStatus($id,$status,Request $request){
         $police = User::find($id);
        // $student = DB::table('users')->find($id);
        
        if(!empty($police)){
            $police->status = $status;
            $police->save();
            
            return response()->success([
                      'success' => 'success',
                      'message'=>'Police status updated',
                      'result' => $student, 
                    ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'No Police Available',
            ],422);
        }
    }

    /*public function get_trainer_certification($id){

     //   $certifications = DB::table('trainer_certifications')->where('school_id',$id)->get();
       
        if(!empty($id)){
            $certifications = DB::table('trainer_certifications')->get();
            return response()->success([
                      'success' => 'success',
                      'message'=>'data fetched successfully',
                      'result' => $certifications, 
                    ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'No School id had passed',
            ],422);
        }

    }

   /* public function get_employee_type($id){

        if(!empty($id)){
     //   $certifications = DB::table('employee_type')->where('school_id',$id)->get();
            $trainer_type = DB::table('employee_type')->get();
            return response()->success([
                      'success' => 'success',
                      'message'=>'data fetched successfully',
                      'result' => $trainer_type, 
                    ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'No School id had passed',
            ],422);
        }

    }

    public function get_trainer_position($id){

        if(!empty($id)){
            //   $trainer_position = DB::table('trainer_position')->where('school_id',$id)->get();
                   $trainer_position = DB::table('trainer_position')->get();
                   return response()->success([
                             'success' => 'success',
                             'message'=>'data fetched successfully',
                             'result' => $trainer_position, 
                           ],200);
               }else{
                   return response()->success([
                       'success' => 'false',
                       'message'=>'No School id had passed',
                   ],422);
               }
    }

    public function get_trainer_speciality($id){

        if(!empty($id)){
            //   $trainer_position = DB::table('trainer_speciality')->where('school_id',$id)->get();
                   $trainer_speciality = DB::table('trainer_speciality')->get();
                   return response()->success([
                             'success' => 'success',
                             'message'=>'data fetched successfully',
                             'result' => $trainer_speciality, 
                           ],200);
               }else{
                   return response()->success([
                       'success' => 'false',
                       'message'=>'No School id had passed',
                   ],422);
               }
    }

    public function get_training_languages($id){

        if(!empty($id)){
            //   $trainer_position = DB::table('trainer_speciality')->where('school_id',$id)->get();
                   $training_language = DB::table('training_language')->get();
                   return response()->success([
                             'success' => 'success',
                             'message'=>'data fetched successfully',
                             'result' => $training_language, 
                           ],200);
               }else{
                   return response()->success([
                       'success' => 'false',
                       'message'=>'No School id had passed',
                   ],422);
               }

    }*/
    
    function get_evaluation_listss(Request $request){
       
         $evaluation_list=DB::select('SELECT w.id as waitinglist_id,w.evaluation_status, s.user_id as student_id,
                                                s.first_name_english as first_name,
                                                s.second_name_english as second_name,
                                                s.family_name_english as family_name,
                                                sub.name as subscription_plan,
                                                wlt.name as waitinglist_type,
                                                sc.name as school_name
                                           
                                              from  waiting_list as w
                                      
                                      LEFT JOIN students s ON w.student_id=s.id
                                      LEFT JOIN subscription_plans sub ON w.subscription_plan=sub.id
                                      LEFT JOIN waiting_list_type wlt ON w.waiting_list_type=wlt.id
                                      LEFT JOIN schools  sc  ON w.school_id=sc.id
                                      
                                      where s.school_id ='.$request->id

                                     );
        
        return response()->success([
                             'success' => 'success',
                             'message'=>'data fetched successfully',
                             'result' => $evaluation_list, 
                           ],200);
        
    }

    
    
   /* public function update_evaluation_statusss(Request $request)
    {
        $validator = Validator::make($request->all(), [
  
            'evaluation_status'=> 'required',

        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
       
        $evaluation  = WaitingList::whereId($request->id)->first();
      
        if(isset($evaluation->id)){
            
            $evaluation->evaluation_status =$request->evaluation_status;
            
           // $error->status = $request->status;

        }

        
        
        $evaluation->save();
       
        if($evaluation->exists){
            return response()->success([
                'success' => 'success',
                'message'=>'Evaluation Status update successfully',
               
              ],200);
         }
         else{
            return response()->success([
                'success' => 'fail',
                'message'=>'somthing went wrong',
                
              ],200);
         }
    }*/
    
    public function police_by_school($id)
    {
        $police = Police::leftjoin('users','users.id','=','police.user_id')->where('users.deleted_at',NULL)->where('users.schools_id',$id)->get();
        if(!empty($police)){
            return response()->success([
                'success' => 'success',
                'message'=>'Police Data List',
                'result' => $police,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Police Data Not Available in Database',
            ],503);
        }
        
    }
    
    
     public function regional_police(Request $request){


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
                    ], 401);
        }else{
                $user = $request->user(); 

                /* return response()->error([
                      'error' => 'true',
                      'result' => $user, 
                      'message' => 'Unauthenticated user'
                    ], 400);*/

         $rolename=Auth::user()->getRoleNames();         
                if( !$rolename[0]=="regional_police"){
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
                    'school_id' =>  Auth::user()->schools_id,
                    'role' =>  $rolename[0],
                    'permissions' =>  $permissions,
                    'police_data'=> DB::table('police')->where('user_id',Auth::user()->id)->first()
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
    
    
    
    public function national_police(Request $request){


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
                    ], 401);
        }else{
                $user = $request->user(); 

                /* return response()->error([
                      'error' => 'true',
                      'result' => $user, 
                      'message' => 'Unauthenticated user'
                    ], 400);*/

         $rolename=Auth::user()->getRoleNames();         
                if( !$rolename[0]=="national_police"){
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
                    'school_id' =>  Auth::user()->schools_id,
                    'role' =>  $rolename[0],
                    'permissions' =>  $permissions,
                    'police_data'=> DB::table('police')->where('user_id',Auth::user()->id)->first()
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
    
    /* modified by robin on 23-09-2022  - start*/
    
  public function get_evaluation_list($id) {
     

      
       $datas=EvaluationResults::leftJoin("students", "students.id", "=", "evaluation_results.student_id")
                        ->leftJoin("users", "users.id", "=", "students.user_id")
                         ->leftJoin("police", "police.id", "=", "evaluation_results.police_id")
                        
                         ->leftJoin("users as u1", "u1.id", "=", "police.user_id")
                         
                         
                          ->leftJoin("trainers", "trainers.id", "=", "evaluation_results.trainer_id")
                        
                          ->leftJoin("users as u2", "u2.id", "=", "trainers.user_id")


                        ->leftjoin('countries',"countries.id","=","users.nationality")
                        ->leftJoin("levels", "levels.id", "=", "students.level")
                        ->leftJoin("levels as l1", "l1.id", "=", "evaluation_results.evaluation_result")
                        ->where('evaluation_results.school_id','=',$id)
                       // ->where('evaluation_results.police_approval','=',0)
                        ->select(
                         'evaluation_results.id',   
                        'students.id as student_id',
                        'students.id_number as id_number', 
                        'students.first_name_english as first_name',
                 
                       
                        
                         'students.first_name_english as first_name',
                         'students.second_name_english as last_name',
                         'students.family_name_english as family_name',
                         'countries.nationality as nationality',
                         'users.city as city',
                         
                         'users.dob as dob',
                         'users.phone as phone',
                         'users.email as email',
                         'users.created_at as registered_date',
                         
                          'users.gender as gender',
                         
                          
                         
                         
 
                         'l1.level_name as evaluation_result',
                         'levels.level_name as applied_level',
                         'evaluation_results.minor_error',
                         'evaluation_results.major_error',
                         'evaluation_results.no_eval_minor_error',
                         'evaluation_results.no_eval_major_error',
                         'evaluation_results.police_approval as status',
                         
                         'u2.name as evaluation_by',
                         'u1.name as approved_by'
                         
                         )
                        ->get();
      
      
     // $datas=DB::table('evaluation_results')->where('school_id',$id)->get();
      
     
      
      $array =[];
      foreach($datas as $value){
        $value->minor_error = array($value->minor_error);
        $value->major_error = array($value->major_error);
        //$value->minor_error_group = array($value->minor_error_group);
        array_push($array,$value);
      }
      
        return response()->success([
                      'success' => 'sucess',
                      'message'=>'data fetched successfully',
                      'result' => $array, 
                    ],200);
      
 
  }
  
  
  

     public function update_evaluation_status(Request $request,$id)
    {


        /*modified by robin on 25-09-2022 */
        
          $user_id = Auth::user()->id;
          
        //  $user_id=500;
         
         $police_ids =Police::where('user_id','=',$user_id)->first('id');
         $police_id=$police_ids->id;
         
         
      
      
      
        $validator = Validator::make($request->all(), [

            'police_approval'=> 'required',


        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
        
        $evaluation_students_data   = EvaluationResults::leftjoin('students','students.id','=','evaluation_results.student_id')
        ->select('students.license_type',
                 'students.sub_license',
                 
                 'students.sub1',
                 
                 'students.sub2',
                 
                 'students.sub3',
                 
                 'students.school_id',
                 'students.id as student_id',
                 'evaluation_results.evaluation_result as plan_level'
        )
        ->where('evaluation_results.id',$id)->first();
        
        
       
        $student_plans=SubscriptionPlan::where('license_type_id',$evaluation_students_data->license_type);
        
        $student_plans->where('sub_license_id',$evaluation_students_data->sub_license);
        
        if($evaluation_students_data->sub1)
        {
            $student_plans->where('sub_license_lv1_id',$evaluation_students_data->sub1);
        }
        
         if($evaluation_students_data->sub2)
        {
            $student_plans->where('sub_license_lv2_id',$evaluation_students_data->sub2);
        }
        
         if($evaluation_students_data->sub3)
        {
            $student_plans->where('sub_license_lv3_id',$evaluation_students_data->sub3);
        }
        
        $student_plans->where('plan_type_id',1);
        $student_plans->where('level_id',$evaluation_students_data->plan_level);
        $student_plans->where('school_id',$evaluation_students_data->school_id);
        $student_plans->select('id as student_plan_id' , 'name as student_plan_name' , 'total_amount as plan_amount');
        
        $student_plan=$student_plans->first();
        
        $student_plan_id=$student_plan->student_plan_id;
        
        $student_plan_name=$student_plan->student_plan_name;
        
         $student_plan_amount=$student_plan->plan_amount;
        
       // WaitingList
        
       
        

        $evaluation  = DB::table('evaluation_results')->where('id',$id)->update(

                                                                                [

                                            'police_approval' => $request->police_approval,
                                            'police_id' => $police_id,
                                'reason' => $request->reason,
                                                                                    ]
                                                                             );
                                                                             
       
         $student_plan_name=""; 
       //  $student_plan_id="";
         
         $plan_available='no';
         
         $evalution_status='Rejected';
                                                                             
          if($request->police_approval==1)
          {
              
          $evalution_status='Accepted';      
              
          if($student_plan_id)   
          {
          $move_plan_student  = DB::table('waiting_list')->where('student_id',$evaluation_students_data->student_id)->update(

                                                                                [

                                            'subscription_plan' => $student_plan_id,
                                            'waiting_list_type' => 1,
                                             'evaluation_plan_id' => NULL,
                                             'is_plan_amount_paid'=>0
                                                                                    ]
                                                                             );
                                                                             
         $waiting_list_ids  = DB::table('waiting_list')->where('student_id',$evaluation_students_data->student_id)->first();      
         
         
         $waiting_list_id=$waiting_list_ids->id;
         
         //subscription_id
         
          $subscription_payments_update  = DB::table('subscription_payments')
          ->where('student_id',$evaluation_students_data->student_id)
          ->where('waiting_list_id',$waiting_list_id)
          ->update(

                                                                                [

                                            'amount' => $student_plan_amount,
                                            
                                            'subscription_id' => $student_plan_id,
                                          
                                             'pay_status'=>0
                                                                                    ]
                                                                             );
                                                                             
                                                                             
            $plan_available='yes';     
            
            
                                                                             
          }
          
          }   
          else
          {
              $student_plan_id="";
          }



      return response()->success([
                'success' => 'success',
                'message'=>'Evaluation Status update successfully',
                'plan_name' =>$student_plan_name,
                'plan_id' =>$student_plan_id,
                'plan_available' =>$plan_available,
                 'evalution_status' =>$evalution_status

              ],200);
    }



    
     /* modified by robin on 23-09-2022  - end*/
    
    
    
      public function get_practical_list($id) {
      
      
      $datas=DB::table('practical_results')->where('school_id',$id)->get();
      
        return response()->success([
                      'success' => 'sucess',
                      'message'=>'data fetched successfully',
                      'result' => $datas, 
                    ],200);
      
 
  }
  
  
     public function update_practical_status(Request $request,$id)
    {
        $validator = Validator::make($request->all(), [
  
            'police_approval'=> 'required',
           
        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
       
        $evaluation  = DB::table('practical_results')->where('id',$id)->update(
                        
                                                                                [
                                'police_approval' => $request->police_approval,
                                'reason' => $request->reason,
                                
                                
                                
                                ]
                                                                             );
      
        

      return response()->success([
                'success' => 'success',
                'message'=>'Practical Status update successfully',
               
              ],200);
    }
  
    
    
}
