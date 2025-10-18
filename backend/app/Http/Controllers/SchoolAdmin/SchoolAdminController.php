<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Validator;
use App\Models\User;
use App\Models\Student;
use App\Models\Schools;
use App\Models\SchoolSetting;
use App\Models\LicenseType;
use App\Models\MediaFiles;
use App\Models\WaitingList;
use App\Models\Trainer;
use App\Models\EvaluationResults;
use Storage;



use Illuminate\Support\Facades\DB;

class SchoolAdminController extends Controller
{
  
    
	public function updateProfileImage(Request $request)
	{
		$validator = Validator::make($request->all(), [
            'id' => 'required|exists:schools',
            'image' => 'required|mimes:jpg,png,webp,jpeg,svg',
        ]);

        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
		$school = Schools::find($request->id);

		Storage::delete('/public/'.$school->image);
		$imageName = time().'.'.$request->image->extension(); 
		$request->image->move(public_path('storage/school'), $imageName);
		$school->image = 'school/'.$imageName;
		$school->save();
		return response()->json(["status"=>true, "message" => "Updated Successfully"], 200);
	}


    public function schooladminlogin(Request $request){
        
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
                       'message' => 'You have entered an invalid email or password.'
                    ], 400);
        }else{
                $user = $request->user(); 

				if($user->role != 2)
				{
					return response()->error([
						'error' => 'true',
						'result' => (Object) array(), 
						'message' => 'Unauthorized user'
					  ], 400);
				}

               /*  return response()->error([
                      'error' => 'true',
                      'result' => $user, 
                      'message' => 'Unauthenticated user'
                    ], 400);*/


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

				$schoolData = DB::table('schools')->select("name","image")->find(Auth::user()->schools_id);
                
                  $userdata = [
                    
                    'id' =>  Auth::user()->id,
                     'fullName' =>  Auth::user()->name,
                     'ArabicName' =>  Auth::user()->arabic_name,
                     'username' =>  Auth::user()->username,
                      'avatar' =>  Auth::user()->profile_image,
                       'email' =>  Auth::user()->email,
					   'school_id' => Auth::user()->schools_id,
					   'school_name' => $schoolData ? $schoolData->name : '',
					   'school_logo' => $schoolData ? "https://dsms.technoiq.in/backend/public/storage/".$schoolData->image : '',
					   'status' => Auth::user()->status,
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


    public function trainer_login(Request $request){


        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
            'remember_me' => 'boolean'
        ]);

        if($validator->fails()) {
            $errorString = implode(",",$validator->messages()->all());
            // return response()->validationError($result, 200);
            return response()->error([
                'error' => 'true',
                'error_message' =>$errorString 
             ], 200); 
        }

        $credentials = request(['email', 'password']);

        if(!Auth::attempt($credentials)){
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'error_message' => 'Unauthorized login'
                    ], 200);
        }else{
                $user = $request->user(); 

                //  return response()->error([
                //       'error' => 'true',
                //       'result' => $user, 
                //       'message' => 'Unauthenticated user'
                //     ], 400);

         $rolename=Auth::user()->getRoleNames();         
                if(!$rolename[0]=="trainer"){
                    return response()->error([
                      'error' => 'true',
                      'result' => (Object) array(), 
                      'error_message' => 'Unauthenticated user'
                    ], 200);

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

				$trainer_id= DB::table('trainers')->where('user_id',Auth::user()->id)->first();
                
                  $userdata = [
                    
                        'trainer_id' =>  $trainer_id->id,
                        'user_id' =>  Auth::user()->id,
                        'fullName' =>  Auth::user()->name,
                        'ArabicName' =>  Auth::user()->arabic_name,
                        'username' =>  Auth::user()->username,
                        'avatar' =>  Auth::user()->profile_image,
                       'email' =>  Auth::user()->email,
                       'school_id' =>  Auth::user()->schools_id,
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

    public function schooladminlogin_id(Request $request){


          $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'school_id' => 'required',
            'password' => 'required|string',
            'remember_me' => 'boolean'
        ]);


        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        //$credentials = request(['email', 'password']);
        //$credentials = request(['email', 'password']);
        $request['role'] = 2;
        $credentials = request(['email', 'password','role']);

        if(!Auth::attempt($credentials)){
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Unauthorized login'
                    ], 401);
        }else{
                $user = $request->user(); 
             
             /*   if(!is_school_admin()){
                    return response()->error([
                      'error' => 'true',
                      'result' => (Object) array(), 
                      'message' => 'Unauthenticated user'
                    ], 400);

                }*/
                           $id=Auth::user()->schools_id;

               
                $tokenResult = $user->createToken('Personal Access Token');

                $token = $tokenResult->token;
                if ($request->remember_me){
                    $token->expires_at = Carbon::now()->addWeeks(1);
                }
                
                $token->save();
                
              // $rolename=Auth::user()->getRoleNames();
               $rolename="schooladmin";
               

                   $permissions = DB::table('role_has_permissions')
                     ->select('permission_id','permissions.name as permission_name')
                     ->leftJoin('permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                     ->leftJoin('roles', 'roles.id', '=', 'role_has_permissions.role_id')
                    ->where('roles.name',$rolename)
                    ->get(); 



                     $all_schools = Schools::find($id);

                     $school_name = Schools::where('id',$id)->first();
                            
                            // foreach($all_schools  as $s => $school){
                            //     $all_schools[$s]->image = base64_encode($school->image);
                            // }





                    $school_info = SchoolSetting::where('school_id',$id)->first();
                    
                    $con = "data:image/png;base64,";
                    if(!empty($school_info->gallery_images)){
                        $imgs = [];
                        $galimgs = explode(",",$school_info->gallery_images);
                        foreach($galimgs as $img){
                           $mediaimgs =  MediaFiles::find($img);
                           $imgs[] = $con.base64_encode($mediaimgs->file_upload);
                        }
                        $school_info->gal_imgs = $imgs;
                    }
                    if(!empty($school_info->about_us_image)){
                        $abt_imgs =  MediaFiles::find($school_info->about_us_image);
                        $abtimg = $con.base64_encode($abt_imgs->file_upload);
                        $school_info->about_img = $abtimg;
                    }



        $all_license = LicenseType::whereNotNull('schools_id')->whereNull('parent_id')->where('schools_id',$id)->get();
         if(!empty($all_license)){
            foreach($all_license  as $l => $license){
                if(!empty($license->image)){
                    $img = base64_encode($license->image);
                    $con = "data:image/png;base64,";
                    $all_license[$l]->image = $con.$img;
                }else{
                    $all_license[$l]->image = '';
                }
                
            } }


                
                  $userdata = [
                    
                    'id' =>  Auth::user()->id,
                     'fullName' =>  Auth::user()->name,
                     'ArabicName' =>  Auth::user()->arabic_name,
                     'username' =>  Auth::user()->username,
                      'avatar' =>  Auth::user()->profile_image,
                       'email' =>  Auth::user()->email,
                        'role' =>  $rolename,
                        'permissions' =>  $permissions,
                        'school-settings' => $school_info,                       
                        'license_details' => $all_license, 
                        'school_name' => $school_name->name,                      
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
    
    public function registration_count($id)
    {
    
	//	$list = Student::leftjoin("school_id",$id)->get();
		
		$list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->get();
		
		$registration_count= $list->count();
		if($list){
			return response()->success([
			'success' => 'success',
			'message'=>'Data Found',
			'result' => $registration_count
			],200);
			}
		else{
			return response()->success([
				'success' => 'fail',
				'message'=>'No Data Found',
				'result' => $list
			],200);
			}
    }
    
    public function men_count($id)
    {
    
	//	$list = Student::leftjoin("school_id",$id)->get();
		
		$list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',1)->get();
		
		$registration_count= $list->count();
		if($list){
			return response()->success([
			'success' => 'success',
			'message'=>'Data Found',
			'result' => $registration_count
			],200);
			}
		else{
			return response()->success([
				'success' => 'fail',
				'message'=>'No Data Found',
				'result' => $list
			],200);
			}
    }
    
    public function women_count($id)
    {
    
	//	$list = Student::leftjoin("school_id",$id)->get();
		
		$list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',2)->get();
		
		$registration_count= $list->count();
		if($list){
			return response()->success([
			'success' => 'success',
			'message'=>'Data Found',
			'result' => $registration_count
			],200);
			}
		else{
			return response()->success([
				'success' => 'fail',
				'message'=>'No Data Found',
				'result' => $list
			],200);
			}
    }
    
    
    public function registration_count_today($id)
    {
    
	//	$list = Student::leftjoin("school_id",$id)->get();
	
	    $today = Carbon::now()->format('Y-m-d');
		
		$list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.created_at',$today)->get();
		
		$registration_count= $list->count();
		if($list){
			return response()->success([
			'success' => 'success',
			'message'=>'Data Found',
			'result' => $registration_count
			],200);
			}
		else{
			return response()->success([
				'success' => 'fail',
				'message'=>'No Data Found',
				'result' => $list
			],200);
			}
    }
    
    
    public function men_count_today($id)
    {
    
	//	$list = Student::leftjoin("school_id",$id)->get();
		
			$today = Carbon::now()->format('Y-m-d');

		$list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',1)->where('users.created_at',$today)->get();
		
		$registration_count= $list->count();
		if($list){
			return response()->success([
			'success' => 'success',
			'message'=>'Data Found',
			'result' => $registration_count
			],200);
			}
		else{
			return response()->success([
				'success' => 'fail',
				'message'=>'No Data Found',
				'result' => $list
			],200);
			}
    }
    
    
    
    public function women_count_today($id)
    {
    
	//	$list = Student::leftjoin("school_id",$id)->get();
		
		$today = Carbon::now()->format('Y-m-d');

		$list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',2)->where('users.created_at',$today)->get();
		
		$registration_count= $list->count();
		if($list){
			return response()->success([
			'success' => 'success',
			'message'=>'Data Found',
			'result' => $registration_count
			],200);
			}
		else{
			return response()->success([
				'success' => 'fail',
				'message'=>'No Data Found',
				'result' => $list
			],200);
			}
    }
    
    
    
    public function monthwise_count(Request $request,$id)
    {
    
	//	$list = Student::leftjoin("school_id",$id)->get();
		
		//$today = Carbon::now()->format('Y-m-d');
		
		
			$list_registration = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->whereMonth('users.created_at',$request->month)->whereYear('users.created_at',$request->year)->get();
		
		    $registration_count= $list_registration->count();
		    
		    
		    	$list_men = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',1)->whereMonth('users.created_at',$request->month)->whereYear('users.created_at',$request->year)->get();
		
		$men_count= $list_men->count();
		
		
		$list_women = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',2)->whereMonth('users.created_at',$request->month)->whereYear('users.created_at',$request->year)->get();
		
		$women_count= $list_women->count();

	/*	$list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',2)->where('users.created_at',$today)->get();
		
		$registration_count= $list->count();*/
		if($list_registration){
			return response()->success([
			'success' => 'success',
			'message'=>'Data Found',
			'registration_count' => $registration_count,
			'men_count' => $men_count,
			'women_count' => $women_count

			],200);
			}
		else{
			return response()->success([
				'success' => 'fail',
				'message'=>'No Data Found',
				'result' => $list
			],200);
			}
    }
    
    
    
    public function yearwise_count(Request $request,$id)
    {
    
	//	$list = Student::leftjoin("school_id",$id)->get();
		
		//$today = Carbon::now()->format('Y-m-d');
		
		
			$list_registration = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->whereYear('users.created_at',$request->year)->get();
		
		    $registration_count= $list_registration->count();
		    
		    
		    	$list_men = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',1)->whereYear('users.created_at',$request->year)->get();
		
		$men_count= $list_men->count();
		
		
		$list_women = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',2)->whereYear('users.created_at',$request->year)->get();
		
		$women_count= $list_women->count();

	/*	$list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',2)->where('users.created_at',$today)->get();
		
		$registration_count= $list->count();*/
		if($list_registration){
			return response()->success([
			'success' => 'success',
			'message'=>'Data Found',
			'registration_count' => $registration_count,
			'men_count' => $men_count,
			'women_count' => $women_count

			],200);
			}
		else{
			return response()->success([
				'success' => 'fail',
				'message'=>'No Data Found',
				'result' => $list
			],200);
			}
    }
    
        
    public function regional_yearwise_count(Request $request,$id)
    {
    
	//	$list = Student::leftjoin("school_id",$id)->get();
		
		//$today = Carbon::now()->format('Y-m-d');
		
		
			$list_registration = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->whereYear('users.created_at',$request->year)->where('schools_id',$request->school_id)->get();
		
		    $registration_count= $list_registration->count();
		    
		    
		    	$list_men = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',1)->whereYear('users.created_at',$request->year)->where('schools_id',$request->school_id)->get();
		
		$men_count= $list_men->count();
		
		
		$list_women = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',2)->whereYear('users.created_at',$request->year)->where('schools_id',$request->school_id)->get();
		
		$women_count= $list_women->count();

	/*	$list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',2)->where('users.created_at',$today)->get();
		
		$registration_count= $list->count();*/
		if($list_registration){
			return response()->success([
    			'success' => 'success',
    			'message'=>'Data Found',
    			'registration_count' => $registration_count,
    			'men_count' => $men_count,
    			'women_count' => $women_count
    
    			],200);
			}
		else{
    			return response()->success([
    				'success' => 'fail',
    				'message'=>'No Data Found',
    				'result' => $list
    			],200);
			}
    }
    
    
    
    public function regional_monthwise_count(Request $request,$id)
    {
    
	//	$list = Student::leftjoin("school_id",$id)->get();
		
		//$today = Carbon::now()->format('Y-m-d');
		
		
			$list_registration = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->whereMonth('users.created_at',$request->month)->whereYear('users.created_at',$request->year)->where('city',$request->region)->where('schools_id',$request->school_id)->get();
		
		    $registration_count= $list_registration->count();
		    
		    
		    	$list_men = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',1)->whereMonth('users.created_at',$request->month)->whereYear('users.created_at',$request->year)->where('city',$request->region)->where('schools_id',$request->school_id)->get();
		
		$men_count= $list_men->count();
		
		
		$list_women = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',2)->whereMonth('users.created_at',$request->month)->whereYear('users.created_at',$request->year)->where('schools_id',$request->school_id)->get();
		
		$women_count= $list_women->count();

	/*	$list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',2)->where('users.created_at',$today)->get();
		
		$registration_count= $list->count();*/
		if($list_registration){
			return response()->success([
			'success' => 'success',
			'message'=>'Data Found',
			'registration_count' => $registration_count,
			'men_count' => $men_count,
			'women_count' => $women_count

			],200);
			}
		else{
			return response()->success([
				'success' => 'fail',
				'message'=>'No Data Found',
				'result' => $list
			],200);
			}
    }
    
    public function regional_today_count($id){
        
        
        $today = Carbon::now()->format('Y-m-d');
		
		$registration_list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.created_at',$today)->get();
		
		$registration_count= $registration_list->count();
		
		
		
		$men_list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',1)->where('users.created_at',$today)->get();
		
		$men_count= $men_list->count();
		
		
		
		$women_list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',2)->where('users.created_at',$today)->get();
		
		$women_count= $women_list->count();
		
			if($registration_list){
			return response()->success([
			'success' => 'success',
			'message'=>'Data Found',
			'registration_count' => $registration_count,
			'men_count' => $men_count,
			'women_count' => $women_count

			],200);
			}
		else{
			return response()->success([
				'success' => 'fail',
				'message'=>'No Data Found',
				'result' => $list
			],200);
			}
        
        
    }
    
    
    
    
    
    public function national_yearwise_count(Request $request,$id)
    {
    
	//	$list = Student::leftjoin("school_id",$id)->get();
		
		//$today = Carbon::now()->format('Y-m-d');
		
		
			$list_registration = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->whereYear('users.created_at',$request->year)->where('schools_id',$id)->get();
		
		    $registration_count= $list_registration->count();
		    
		    
		    	$list_men = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',1)->whereYear('users.created_at',$request->year)->where('schools_id',$id)->get();
		
		$men_count= $list_men->count();
		
		
		$list_women = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',2)->whereYear('users.created_at',$request->year)->where('schools_id',$id)->get();
		
		$women_count= $list_women->count();

	/*	$list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',2)->where('users.created_at',$today)->get();
		
		$registration_count= $list->count();*/
		if($list_registration){
			return response()->success([
    			'success' => 'success',
    			'message'=>'Data Found',
    			'registration_count' => $registration_count,
    			'men_count' => $men_count,
    			'women_count' => $women_count
    
    			],200);
			}
		else{
    			return response()->success([
    				'success' => 'fail',
    				'message'=>'No Data Found',
    				'result' => $list
    			],200);
			}
    }
    
    
    
    public function national_monthwise_count(Request $request,$id)
    {
    
	//	$list = Student::leftjoin("school_id",$id)->get();
		
		//$today = Carbon::now()->format('Y-m-d');
		
		
			$list_registration = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->whereMonth('users.created_at',$request->month)->whereYear('users.created_at',$request->year)->where('city',$request->region)->where('schools_id',$request->school_id)->get();
		
		    $registration_count= $list_registration->count();
		    
		    
		    	$list_men = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',1)->whereMonth('users.created_at',$request->month)->whereYear('users.created_at',$request->year)->where('city',$request->region)->where('schools_id',$request->school_id)->get();
		
		$men_count= $list_men->count();
		
		
		$list_women = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',2)->whereMonth('users.created_at',$request->month)->whereYear('users.created_at',$request->year)->where('city',$request->region)->where('schools_id',$request->school_id)->get();
		
		$women_count= $list_women->count();

	/*	$list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',2)->where('users.created_at',$today)->get();
		
		$registration_count= $list->count();*/
		if($list_registration){
			return response()->success([
			'success' => 'success',
			'message'=>'Data Found',
			'registration_count' => $registration_count,
			'men_count' => $men_count,
			'women_count' => $women_count

			],200);
			}
		else{
			return response()->success([
				'success' => 'fail',
				'message'=>'No Data Found',
				'result' => $list
			],200);
			}
    }
    
    public function national_today_count($id){
        
        
        $today = Carbon::now()->format('Y-m-d');
		
		$registration_list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.created_at',$today)->get();
		
		$registration_count= $registration_list->count();
		
		
		
		$men_list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',1)->where('users.created_at',$today)->get();
		
		$men_count= $men_list->count();
		
		
		
		$women_list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',2)->where('users.created_at',$today)->get();
		
		$women_count= $women_list->count();
		
			if($registration_list){
			return response()->success([
			'success' => 'success',
			'message'=>'Data Found',
			'registration_count' => $registration_count,
			'men_count' => $men_count,
			'women_count' => $women_count

			],200);
			}
		else{
			return response()->success([
				'success' => 'fail',
				'message'=>'No Data Found',
				'result' => $list
			],200);
			}
        
        
    }
    
    public function local_today_count($id) {
        
        $today = Carbon::now()->format('Y-m-d');
		
		$registration_list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.created_at',$today)->get();
		
		$registration_count= $registration_list->count();
	
	
	    $men_list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',1)->where('users.created_at',$today)->get();
		
		$men_count= $men_list->count();
		
		
		$women_list = Student::leftjoin('users','users.id','=','students.user_id')->where('users.schools_id',$id)->where('users.gender',2)->where('users.created_at',$today)->get();
		
		$women_count = $women_list->count();
		
		
			if($registration_list){
			return response()->success([
			'success' => 'success',
			'message'=>'Data Found',
			'registration_count' => $registration_count,
			'men_count' => $men_count,
			'women_count' => $women_count

			],200);
			}

    }
    
    
 public function schooladmin_dashboard($id){
     
     
     $data_training=Student::where('school_id',$id)->get();
     
     $training_count=$data_training->count();
     
     
     $data_waitinglist=WaitingList::where('school_id',$id)->get();
     
     $waitinglist_count=$data_waitinglist->count();
     

     $data_trainers = Trainer::leftjoin('users','users.id','=','trainers.user_id')->where('users.schools_id',$id)->get();
     	
     $trainers_count=$data_trainers->count();
     
     $data_license=EvaluationResults::where('school_id',$id)->where('police_approval',1)->get();
     
     $license_count=$data_license->count();
     
     
     	return response()->success([
			'success' => 'success',
			'message'=>'Data Found',
			'training_count' => $training_count,
			'waitinglist_count'=>$waitinglist_count,
			'trainers_count' => $trainers_count,
			'license_count' => $license_count
			
			],200);
     
     
 }
    

   



}
