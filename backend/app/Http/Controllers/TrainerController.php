<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TrainerController extends Controller
{
      /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $tainers = Trainer::leftjoin('users','users.id','=','trainers.user_id')
        ->where('users.schools_id',$id)
        ->select('*','trainers.id as id')
        ->get();
        if(!empty($tainers)){
            return response()->success([
                'success' => 'success',
                'message'=>'Trainer Data List',
                'result' => $tainers,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Trainer Data Not Available in Database',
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

        public function store(Request $request){
            
        
            $validator = Validator::make($request->all(), [
                'name_english' => 'required',
                'name_arabic' => 'required',
                'email' => 'required|unique:users,email',
                'phone' => 'required',
                'family_name_english' => 'required',
                'gender' => 'required',
                'username' => 'required',
                'school_id' => 'required',
                'nationality' => 'required',
                'password' => 'required',
                'certifications' => 'required',
                'date_of_birth' => 'required',
                'employee_type' => 'required',
                // 'age' => 'required',
                'trainer_position' => 'required',
                // 'working_timing' => 'required',
                'speciality' => 'required',
                'outdoor_training' => 'required',
                'extra_hours' => 'required',
                
            ]);
         if ($validator->fails()) {
                $messages = $validator->errors()->all();
                $msg = $messages[0];
                $data['msg'] = $msg;
        return response()->validationError($data, 422);   
                               }else{
        $user =DB::table('users')->insertGetId([
            'name'=>$request->input('name_english'),
            'arabic_name'=>$request->input('name_arabic'),
            'email'=>$request->input('email'),
            'password'=>Hash::make($request->input('password')),
            'schools_id'=> $request->input('school_id'),
            'phone'=> $request->input('phone'),
            'username'=> $request->input('username'),
            'address'=> $request->input('address'),
            'gender'=> $request->input('gender'),
            'nationality'=> $request->input('nationality'),
            'dob'=> $request->input('date_of_birth'),
            'role'=> 4,
            'status'=> $request->input('status'),
        ]);

        $trainer = new Trainer;
        $trainer->user_id = $user;
        $trainer->family_name_english = $request->input('family_name_english');
        $trainer->family_name_arabic = $request->input('family_name_arabic');  
      
        $trainer->employee_type = $request->input('employee_type');
        // $trainer->age = $request->input('age');
        $trainer->trainer_position = $request->input('trainer_position');
        // $trainer->working_timing = $request->input('working_timing');
        $trainer->certifications = json_encode($request->input('certifications'));
        $trainer->speciality = json_encode($request->input('speciality'));
        $trainer->license_types = json_encode($request->input('license_types'));
        $trainer->training_languages = json_encode($request->input('training_languages'));
        $trainer->outdoor_training = $request->input('outdoor_training');
        $trainer->extra_hours = $request->input('extra_hours');
        $trainer->id_or_iquama_no = $request->input('id_or_iquama_no');
        $trainer->working_from_time = $request->input('working_from_time');
        $trainer->eligible_to_teach_gender = $request->input('eligible_to_teach_gender');
        $trainer->working_to_time = $request->input('working_to_time');
        $trainer->extra_hour_from = $request->input('extra_hour_from');
        $trainer->extra_hour_to = $request->input('extra_hour_to');
        $trainer->date_of_enrolment = $request->input('date_of_enrolment');
       
        $trainer->save();
        
       

         DB::table('model_has_roles')->insert([
            'role_id' => 4,
            'model_id' => $user,
            'model_type' => 'App\Models\User'
        ]);
           
        $get_trainer = DB::table('trainers')->where('user_id',$user)->get();
        // $get_school->image = base64_encode($get_school->image);
        return response()->success([
                      'success' => 'sucess',
                      'message'=>'Trainer added successfully',
                      'result' => $get_trainer, 
                    ],200);
                }
        }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {
        $trainer = Trainer::find($request->id);
        if(!empty($trainer)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Trainer Detail Information',
                'result' => $trainer,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Not Available this Trainer Information',
              ],200);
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
        $trainer = Trainer::find($request->all());
        if(!empty($trainer)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Trainer Detail Information',
                'result' => $trainer,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Not Available this Trainer Information',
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
                 'name_english' => 'required',
                'name_arabic' => 'required',
                'email' => 'required',
                'phone' => 'required',
                'family_name_english' => 'required',
                'gender' => 'required',
                'user_name' => 'required',
                'school_id' => 'required',
                'nationality' => 'required',
                'password' => 'required',
                'certifications' => 'required',
                'dob' => 'required',
                'employee_type' => 'required',
                // 'age' => 'required',
                'trainer_position' => 'required',
                // 'working_timing' => 'required',
                'speciality' => 'required',
                'outdoor_training' => 'required',
                'extra_hours' => 'required',
            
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
            'name'=>$request->input('name_english'),
            'arabic_name'=>$request->input('name_arabic'),
            'email'=>$request->input('email'),
            'password'=>Hash::make($request->input('password')),
            'phone'=> $request->input('phone'),
            'username'=> $request->input('user_name'),
            'address'=> $request->input('address'),
            'gender'=> $request->input('gender'),
            'nationality'=> $request->input('nationality'),
            'dob'=> $request->input('dob'),
            'status'=> $request->input('status'),
        ]);

        if(!empty($request->password)){
            DB::table('users')->where('id',$id)->update([  
                'password'=>Hash::make($request->input('password'))
            ]);
        }
        
        // $trainer = Trainer::find($request->id);
        // $data = $request->all();
        // $trainerUpdate = $trainer->update($data);
        $trainer = Trainer::where('user_id',$id)->first();
        $trainer->family_name_english = $request->input('family_name_english');
        $trainer->family_name_arabic = $request->input('family_name_arabic');
       
        $trainer->employee_type = $request->input('employee_type');
        $trainer->age = $request->input('age');
        $trainer->trainer_position = $request->input('trainer_position');
        // $trainer->working_timing = $request->input('working_timing');
   
        $trainer->outdoor_training = $request->input('outdoor_training');
        $trainer->extra_hours = $request->input('extra_hours');
        $trainer->working_from_time = $request->input('working_from_time');
        $trainer->eligible_to_teach_gender = $request->input('eligible_to_teach_gender');
        $trainer->working_to_time = $request->input('working_to_time');
        $trainer->extra_hour_from = $request->input('extra_hour_from');
        $trainer->extra_hour_to = $request->input('extra_hour_to');
        $trainer->date_of_enrolment = $request->input('date_of_enrolment');
      
        $trainer->certifications = json_encode($request->input('certifications'));
        $trainer->speciality = json_encode($request->input('speciality'));
        $trainer->license_types = json_encode($request->input('license_types'));
        $trainer->training_languages = json_encode($request->input('training_languages'));
        $trainer->update();
        return response()->success([
            'success' => 'sucess',
            'message'=>'Trainer Updated Successfully',
            'result' => $trainer,  
          ],200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $trainer = Trainer::where('user_id',$request->id)->delete();
        if(!empty($trainer)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Trainer Deleted Successfully',
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Trainer Data Available not here',
              ],200);
        }
        
    }

    public function search(Request $request)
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
        
    }


    public function get_trainer_profile($id){

        if(empty($id)){

            return response()->success([
                'success' => 'false',
                'message'=>'Trainer Id is Not in the Request',
                ],404);

        }else{

            $trainer_information = DB::table('trainers')
            ->leftjoin('users','users.id','=','trainers.user_id')
            ->select('*','trainers.id as id')
            ->where('trainers.user_id',$id)->first();
    
            if(!isset($trainer_information->id)){

                return response()->success([
                    'success' => 'true',
                    'message'=>'Trainer not Found Or not available',
                  ],200);

            }else{

                return response()->success([
                    'success' => 'true',
                    'message'=>'Fetched the User Profile',
                    'result' => $trainer_information,
                  ],200);

            }
           

        }



    }

    public function trainer_login(Request $request){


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
            
            echo Auth::user()->id;die;
                $user = $request->user(); 

                 return response()->error([
                      'error' => 'true',
                      'result' => $user, 
                      'message' => 'Unauthenticated user'
                    ], 400);

         $rolename=Auth::user()->getRoleNames();         
                if(!$rolename[0]=="trainer"){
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
                    'role' =>  $rolename[0],
                    'permissions' =>  $permissions,
                    'trainer_data'=> DB::table('trainers')->where('user_id',Auth::user()->id)->first()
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
         $student = User::find($id);
        // $student = DB::table('users')->find($id);
        
        if(!empty($student)){
            $student->status = $status;
            $student->save();
            
            return response()->success([
                      'success' => 'success',
                      'message'=>'Trainer status updated',
                      'result' => $student, 
                    ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'No Trainer Available',
            ],422);
        }
    }

    public function get_trainer_certification($id){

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

    public function get_employee_type(){

        
       $certifications = DB::table('employee_type')->get();
           // $trainer_type = DB::table('employee_type')->get();
            return response()->success([
                      'success' => 'success',
                      'message'=>'data fetched successfully',
                      'result' => $certifications, 
                    ],200);
       

    }
    
    public function trainer_employment_type(){

     //   $certifications = DB::table('employee_type')->where('school_id',$id)->get();
            $trainer_type = DB::table('employee_type')->get();
            
    
        if(count( $trainer_type)){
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

    }

    public function get_all_certifications($id){

        $result = DB::table('trainer_certifications')
        ->where('trainer_certifications.is_deleted', '=',0)
        ->where('trainer_certifications.school_id', '=',$id)
        ->get();
        
        
        return response()->success([
            'success' => 'sucess',
            'message'=>'Data Successfully fetched',
            'result' => $result,
              ],200);
        
        
    }

    public function add_certifications(Request $request){

        $validator = Validator::make($request->all(), [
            'certification_name' => 'required',
        ]);
        
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
        
        return response()->validationError($data, 422);   
                   
        }else{
        
         $id= DB::table('trainer_certifications')->insertGetId([
            'certification_name' => $request->certification_name,
            'certification_name_arabic' => $request->certification_name_arabic,         
            'school_id' => $request->school_id,         
            'is_deleted' => 0,         
        ]);
        
        
        $result = DB::table('trainer_certifications')
          ->select('*')
          ->where('id', '=', $id)
          ->get();
        
        
        return response()->success([
            'success' => 'sucess',
            'message'=>'Added Certification',
            'result' => $result,
              ],200);
        
        
            
        }

    }

    public function edit_certifications($id){

        if(empty($id)){
        
            return response()->success([
                'fail' => 'fail',
                'message'=>' ID is empty ',
                'result' => (Object) array(),
                  ],200);
        
        }else{
        
            $result = DB::table('trainer_certifications')->find($id);
        
        
        
            return response()->success([
                'success' => 'sucess',
                'message'=>'Data Successfully fetched',
                'result' => $result,
                  ],200);
        
        
        }

    }
    
    public function update_certifications(Request $request){

        $validator = Validator::make($request->all(), [
            'certification_name' => 'required',
        ]);
        
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
        
            return response()->validationError($data, 422);   
                   
        }else{
        
        $id=$request->id;
        
        
        DB::table('trainer_certifications')->where('id', $id)->update([
            'certification_name' => $request->certification_name,
            'certification_name_arabic' =>$request->certification_name_arabic
        ]);
        
        
        $result = DB::table('trainer_certifications')
          ->select('*')
          ->where('id', '=', $id)
          ->get();
        
        
        return response()->success([
            'success' => 'sucess',
            'message'=>'Updated ',
            'result' => $result,
              ],200);
        
        
            
        }

    }

    public function delete_certifications($id){

        $data = DB::table('trainer_certifications')->find($id);
           
        if(!empty($data)){
          
           DB::table('trainer_certifications')->where('id',$id)->update( [ 'is_deleted' => 1 ]);
            return response()->success([
                      'success' => 'sucess',
                      'message'=>'Deleted successfully',
                      //'result' => $license, 
                    ],200);
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'Invalid  Data',
                    ],422);
        }    
    }
    
    
    public function get_standby_trainer($id){

        if(!empty($id)){
     // $standby = DB::table('trainers')->where('employee_type','2')'->where('')->get();
      
               $standby = Trainer::leftjoin('users','users.id','=','trainers.user_id')->where('users.schools_id',$id)->where('trainers.employee_type',2)->get();

           // $trainer_type = DB::table('employee_type')->get();
            return response()->success([
                      'success' => 'success',
                      'message'=>'data fetched successfully',
                      'result' => $standby, 
                    ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'No School id had passed',
            ],422);
        }

    }
    
    public function get_reguler_trainer($id){

        if(!empty($id)){
     // $standby = DB::table('trainers')->where('employee_type','2')'->where('')->get();
      
               $standby = Trainer::leftjoin('users','users.id','=','trainers.user_id')->where('users.schools_id',$id)->where('trainers.employee_type',1)->get();

           // $trainer_type = DB::table('employee_type')->get();
            return response()->success([
                      'success' => 'success',
                      'message'=>'data fetched successfully',
                      'result' => $standby, 
                    ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'No School id had passed',
            ],422);
        }

    }
    
    public function get_trainer_schedule($id)
    {
        
        
        
                                $trainer_schedule = DB::select('
                        SELECT m.id as schedule_id,m.start_time,m.end_time,ms.schedule_type,m.trainer_confirmation,ms.name_en as schedule_name,ms.batch,sub.name as subscription_plan ,pc.name as component_name,cs.session_name,lt.name as license_type FROM  `main_schedules` m 
                        
                        LEFT JOIN vehicles v ON m.vehicle_id=v.id
                        
                        LEFT JOIN main_schedule_groups ms  ON m.group_id=ms.id 
                        
                        INNER JOIN subscription_plans sub ON ms.subscription_id=sub.id
                        
                        INNER JOIN license_types lt ON sub.license_type_id=lt.id
                        
                        INNER JOIN plan_components pc ON ms.component_id=pc.id
                        
                        LEFT JOIN component_sessions cs  ON  m.session_id=cs.id
                         
                        
                        where trainer_id='.$id.' and  ms.is_waiting_list_created = 1'   );
                        
                         return response()->success([
                                              'success' => 'success',
                                              'message'=>'data fetched  successfully',
                                              'result' => $trainer_schedule, 
                                            ],200);
                               
        
    }
    
   /* public function trainer_confirmation(Request $request,$id){
        
        $validator = Validator::make($request->all(), [
                'trainer_confirmation' => 'required',
 
            
        ]);
        
          if($validator->fails()) {
            //$result = $validator->messages();
            //return response()->validationError($result, 422);
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
        
          DB::table('main_schedules')->where('id',$id)->update([
            'trainer_confirmation'=>$request->input('trainer_confirmation'),
           
        ]);
        
         return response()->success([
            'success' => 'sucess',
            'message'=>'Schedule Confirmation Updated Successfully',
           
          ],200);
        
        
        
    }*/
    
    
    
    public function trainer_confirmation(Request $request,$id){
        
        $validator = Validator::make($request->all(), [
                'trainer_confirmation' => 'required',
 
            
        ]);
        
          if($validator->fails()) {
            //$result = $validator->messages();
            //return response()->validationError($result, 422);
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
        
          DB::table('main_schedules')->where('group_id',$id)->update([
            'trainer_confirmation'=>$request->input('trainer_confirmation'),
           
        ]);
        
         return response()->success([
            'success' => 'sucess',
            'message'=>'Schedule Confirmation Updated Successfully',
           
          ],200);

    }
    
    
        public function get_trainer_notification($id){

        if(!empty($id)){
            //   $trainer_position = DB::table('trainer_position')->where('school_id',$id)->get();
                   $trainer_position = DB::table('trainer_notification')->get();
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
    

    
    
}
