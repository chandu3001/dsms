<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StudentMeta;
use App\Models\Student;

use Spatie\Permission\Models\Role;
use App\Models\SubscriptionPayments;
use App\Models\Schools;
use Illuminate\Support\Facades\Hash;
use Validator;
use Illuminate\Support\Facades\DB;

class StudentsController extends Controller
{
    //

    public function student_add(Request $request){
        
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'phone' => 'required',
            'gender' => 'required',
            'email' => 'required',
            'school_id' => 'required',
            'id_type' => 'required',
            'id_number' => 'required',
            'dob' => 'required',
            'nationality' => 'required',
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $get_school = Schools::find($request->school_id);
        $username = '';
        if(!empty($get_school)){
            $school_str = substr($get_school->name,0,3);
            $stud_nme = substr($request->name,0,4);
            $username = $stud_nme.$school_str.rand(0, 9999);
           
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'Invalid School',
                      'result' => (Object) array(), 
                    ],404);
        }
        
        $addstudent = User::user_info_update($request,$username,'',3);
        $student_meta = StudentMeta::student_info_update($request,$addstudent->id,1);

        $subscription = new SubscriptionPayments;
        $subscription->student_id = $addstudent->id;
        $subscription->subscription_id = $request->subscription_id;
        $subscription->pay_status = 'unpaid';
        $subscription->save();

        return response()->success([
                      'success' => 'success',
                      'message'=>'Student Registered successfully',
                      'result' => $addstudent, 
                    ],200);

    }

    public function all_students(Request $request){

        $username = $request->query('s');
        $listUser = User::query();

        $listUser->whereHas("roles", function($q) {
                    $q->where("name", "student");
                })->orderBy('id','desc');

        if (!empty($username)) {
                $listUser->where(function($query) use($username){
                $query->where('name', 'LIKE', '%' . $username . '%');
                $query->orWhere('phone',  $username);
                $query->orWhere('email', 'LIKE', '%' . $username . '%');
            });
        }
    
        $studentslist = $listUser->paginate(20);
        $data = [
            'students' => $studentslist,
        ];

        if($studentslist->total() > 0){
            return response()->success([
                      'success' => 'success',
                      'message'=>'Students list',
                      'result' => $data, 
                    ],200);
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'Invalid data',
                      'result' => (Object) array(),
                    ],404);
        }


    }
    
    public function get_student_info(Request $request, $id){

        // $get_student = User::query();

        // $get_student->whereHas("roles", function($q) {
        //             $q->where("name", "student");
        //         })->where('id',$id);
        // $student = $get_student->first();
        $student = DB::table('students')->where('id',$id)->first();


        if(empty($student)){
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 404);
        }

        if(!empty($student)){
            $get_student_meta = DB::table('students')->where('id',$student->id)->first();
            $waiting_list_details = DB::table('waiting_list')->where('student_id',$get_student_meta->id)->where('status',1)->first();
            //  dd($waiting_list_details);
            $plan_data = DB::table('subscription_plans')->where('id',$waiting_list_details->subscription_plan)->get();
            // dd($plan_data);
            if(!empty($get_student_meta)){
                if(!empty($get_student_meta->medical_report)){
                    $get_student_meta->medical_report = url('/public/uploads/students/'.$get_student_meta->medical_report);
                }

                if(!empty($get_student_meta->current_license)){
                    $get_student_meta->current_license = url('/public/uploads/students/'.$get_student_meta->current_license);
                }

                if(!empty($get_student_meta->proof_id)){
                    $get_student_meta->proof_id = url('/public/uploads/students/'.$get_student_meta->proof_id);
                }

                $data = [
                            'student_info' => $student,
                            // 'student_meta' => $get_student_meta,
                            'waiting_list_data' =>$waiting_list_details,
                            'plan_data'=>$plan_data,
                        ];
                return response()->success([
                          'success' => 'sucess',
                          'message'=>'Student found',
                          'result' => $data
                    ],200);

            }else{
                return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 404);
            }
        }


    }

    public function student_update(Request $request,$id){

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'phone' => 'required',
            'gender' => 'required',
            'email' => 'required',
            'school_id' => 'required',
            'id_type' => 'required',
            'id_number' => 'required',
            'dob' => 'required',
            'nationality' => 'required',
            
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $update_user = User::user_info_update($request,$id,3);
        
        $student = StudentMeta::where('user_id',$id)->first();
        if(empty($student)){
            return response()->error([
                      'error' => 'error',
                      'message'=>'Not found',
                      'result' => (Object) array(), 
                    ],404);
        }

        $update_student = StudentMeta::student_info_update($request,$id,0);

        $get_plan = SubscriptionPayments::where('student_id',$id)->where('pay_status','paid')->where('subscription_id','!=',$request->subscription_id)->first();
        
        if(!empty($get_plan)){
            $get_subscription = SubscriptionPlan::where('id',$get_plan->subscription_id)->first();

            $warning_msg = 'Already '.$get_subscription->name.' plan as been activated and paid for this particular student. Do you want to deactivate this current plan and Activate new plan?';

            return response()->warning([
                      'error' => 'error',
                      'message'=> $warning_msg,
                      'result' => (Object) array(), 
                    ],111);
        }else{
            $plan_update = SubscriptionPayments::where('student_id',$id)->first();
            $plan_update->subscription_id = $request->subscription_id;
            $plan_update->pay_status = 'unpaid';
            $plan_update->save();

        }

        return response()->success([
                      'success' => 'success',
                      'message'=>'Student Information updated successfully',
                      'result' => $update_user, 
                    ],200);

    }

    public function activate_new_plan(Request $request){

        $student_meta = StudentMeta::where('user_id',$request->student_id)->first();
        $get_plan = SubscriptionPayments::where('student_id',$request->student_id)
                    ->where('subscription_id',$student_meta->subscription_id)
                    ->where('pay_status','paid')->first();
        if(!empty($get_plan)){
            $get_plan->pay_status = 'deactivated';
            $get_plan->save();
        }

        $student_meta->subscription_id = $request->subscription_id;
        $student_meta->save();

        $subscription = new SubscriptionPayments;
        $subscription->student_id = $request->student_id;
        $subscription->subscription_id = $request->subscription_id;
        $subscription->pay_status = 'unpaid';
        $subscription->save();

        return response()->success([
                      'success' => 'success',
                      'message'=>'New plan is updated successfully',
                      'result' => $subscription, 
                    ],200);


    }
    public function student_status_update(Request $request)
    {
        $check = Student::whereNotNull('user_id')->where('id',$request->id)->get()->first();
        if($check)
        {
            if($check->status == 1)
            {
                $check->status = 0;
                
            }
            else
            {
                $check->status = 1;
            }
            $check->save();
            
           
            $user = User::find($check->user_id);
            $user->status = $check->status;
            $user->save();

            $data = $check->status == 1 ? 'Student is activated successfully' : 'Student is Inactivated successfully';
            
            return response()->json([
                'status' => true,
                'message'=>$data,
            ],200);
        }

        return response()->json([
            'status' => false,
            'message'=>'Invalid Id',
          ],400);
    }
    
    public function student_activation($id,Request $request){
        $get_student = User::find($id);
        
        if(!empty($get_student)){
            $get_student->status = $request->status;
            $get_student->save();
            
            return response()->success([
                      'success' => 'sucess',
                      'message'=>'Student status updated',
                      'result' => $get_student, 
                    ],200);
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'Not found',
                      'result' =>(Object) array(), 
                    ],404);
        }
        
    }
    
    public function student_destroy(Request $request,$id){
        $get_student = User::find($id);
        $student_meta = StudentMeta::where('user_id',$id)->first();
        $subscription_data = SubscriptionPayments::where('student_id',$id)->first();
        if(!empty($get_student)){
            $get_student->delete();
            if(!empty($student_meta)){
                $student_meta->delete();
            }
            if(!empty($subscription_data)){
                $subscription_data->delete();
            }
            return response()->success([
                      'success' => 'sucess',
                      'message'=>'Student deleted successfully',
                      'result' => $get_student, 
                    ],200);
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'Invalid Licence Data',
                      'result' => $id, 
                    ],422);
        } 
        
    }


    public function update_student_profile(Request $request){

        
        $validator = Validator::make($request->all(), [
            'student_id' => 'required',
            
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }else{


            $student = StudentMeta::where('id',$request->student_id)->first();
            if(!empty($request->first_name_english)){
            $student->first_name_english = $request->first_name_english;}
            if(!empty($request->first_name_arabic)){
                $student->first_name_arabic = $request->first_name_arabic;}
                if(!empty($request->second_name_english)){
                    $student->second_name_english = $request->second_name_english;}
                    if(!empty($request->second_name_arabic)){
                        $student->second_name_arabic = $request->second_name_arabic;}
                        if(!empty($request->family_name_english)){
                            $student->family_name_english = $request->family_name_english;}
         if(!empty($request->family_name_arabic)){
       $student->family_name_arabic = $request->family_name_arabic;}
                  
            if(!empty($request->province)){
            $student->province = $request->province;}
            if(!empty($request->id_type)){
            $student->id_type = $request->id_type;}
            if(!empty($request->id_number)){
            $student->id_number = $request->id_number;}
            if(!empty($request->city)){
                $student->city = $request->city;}
            
            $student->save();

            $user=User::where('id',$request->student_id)->first();
            if(!empty($request->nationality)){
            $user->nationality = $request->nationality;}
            if(!empty( $request->first_name_english)){
            $user->name = $request->first_name_english." ".$request->second_name_english;}
            if(!empty($request->first_name_arabic)){
            $user->arabic_name = $request->first_name_arabic." ".$request->second_name_arabic;}
            if(!empty( $request->gender)){
            $user->gender = $request->gender;}
            if(!empty($request->address)){
            $user->address = $request->address;}
            if(!empty($request->city)){
                $user->city = $request->city;}
           

            if($request->hasfile('profile_image')){
                $file = $request->profile_image;
                $new_img = file_get_contents($_FILES['profile_image']['tmp_name']);
                $user->profile_image = $new_img;
            }

            $student->save();

            $student1 = StudentMeta::where('user_id',$request->student_id)->first();

            $user_details = User::find($request->student_id);
            if(!empty($user_details->profile_image)){
                $img = $user_details->image;
              
                $user_details->profile_image = $img;
            }else{
                $user_details->profile_image = '';
            }

            return response()->success([
                'success' => 'sucess',
                'message'=>'profile added successfully',
                'result' =>["student_details"=> $student1,"User_details"=>$user_details], 
                
              ],200);



        }


    }


    public function update_license_details(Request $request){

        $validator = Validator::make($request->all(), [
            'student_id' => 'required',
            
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }else{


            $user=User::where('id',$request->student_id)->first();
            if(!empty($request->phone)){
            $user->phone = $request->phone;}
            if(!empty( $request->email)){
            $user->email = $request->email;}
            if(!empty($request->dob)){
            $user->dob = $request->dob;}
            $user->save();

            $student = StudentMeta::where('user_id',$request->student_id)->first();   
            
            if(!empty($request->level)){
                $student->level = $request->level;}
                if(!empty($request->license_type)){
                $student->license_type = $request->license_type;}
                if(!empty($request->sub_license)){
                $student->sub_license = $request->sub_license;}
                
             $student->save();


             $student1 = StudentMeta::where('user_id',$request->student_id)->first();

             $user_details = User::find($request->student_id);
             if(!empty($user_details->profile_image)){
                 $img = base64_encode($user_details->image);
                 $con = "data:image/png;base64,";
                 $user_details->profile_image = $con.$img;
             }else{
                 $user_details->profile_image = '';
             }


             return response()->success([
                'success' => 'sucess',
                'message'=>'profile added successfully',
                'result' =>["student_details"=> $student1,"User_details"=>$user_details], 
                
              ],200);

        }



    }

    public function student_offline_registration(Request $request){

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'phone' => 'required',
            'gender' => 'required',
            'email' => 'required',
            'school_id' => 'required',
            'id_type' => 'required',
            'id_number' => 'required',
            'dob' => 'required',
            'nationality' => 'required',
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $get_school = Schools::find($request->school_id);
        $username = '';
        if(!empty($get_school)){
            $school_str = substr($get_school->name,0,3);
            $stud_nme = substr($request->name,0,4);
            $username = $stud_nme.$school_str.rand(0, 9999);
            dd($username);
           
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'Invalid School',
                      'result' => (Object) array(), 
                    ],404);
        }
        
        $addstudent = User::user_info_update($request,$username,'',3);
        $student_meta = StudentMeta::student_info_update($request,$addstudent->id,1);

        $subscription = new SubscriptionPayments;
        $subscription->student_id = $addstudent->id;
        $subscription->subscription_id = $request->subscription_id;
        $subscription->pay_status = 'unpaid';
        $subscription->save();

        return response()->success([
                      'success' => 'success',
                      'message'=>'Student Registered successfully',
                      'result' => $addstudent, 
                    ],200);

    }
    
    
    public function student_lists(Request $request, $id)
    {
        $list = StudentMeta::selectRaw('students.*,COALESCE(students.second_name_english, "") as second_name_english,COALESCE(sub_licesnse.name, "--") as sub_license_name,students.id_number as national_id,license_types.id as license_id,license_types.name as license_name, users.email,users.phone')
            ->join("users","users.id", "students.user_id")
            ->join("license_types", "license_types.id",'=',"students.license_type")
            ->leftJoin('license_types as sub_licesnse', 'sub_licesnse.id', 'students.sub_license')
            ->where('school_id',$id)
            ->where('first_name_english', '!=','');
    		
        if($request->has('sortby') && $request->sortby)
        {
            if($request->sortby == 1)
            {
                $list = $list->orderby('first_name_english','asc');
            }
            else
            {
                $list = $list->orderby('first_name_english','desc');
            }
        }
        else
        {
            $list = $list->latest("students.id");
        }
        if($request->has('gender') && $request->gender)
        {
            $list = $list->where("users.gender", $request->gender);
        }
        if($request->has("status"))
        {
            $list = $list->where("students.status", $request->status);
        }
        if($request->has("license_id") && $request->license_id)
        {
            $list = $list->where("students.license_type", $request->license_id);
        }
        if($request->has('q') && $request->q)
        {
            $var = explode(' ', $request->q);

            foreach($var as $key=>$items)
            {
                if($key == 0)
                {
                    $list = $list->where('students.first_name_english','LIKE',"%$items%")
                                 ->orwhere('students.second_name_english','LIKE',"%$items%");
                }
                else
                {
                    $list = $list->orwhere('students.first_name_english','LIKE',"%$items%")
                                 ->orwhere('students.second_name_english','LIKE',"%$items%");
                }
                
            }

            $list = $list->orwhere("users.email", "LIKE", "%$request->q%")
                        ->orwhere("users.phone", "LIKE", "%$request->q%");
        }

        $list = $list->paginate($request->pageSize);


        if($list){
    			return response()->success([
    			'success' => 'sucess',
    			'message'=>'Data Found',
    			'result' => $list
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
    
    public function missed_session_list(){
        
         $datas=DB::table('missed_sessions')->get();
        
    
        
         return response()->error([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $datas,
            'message' => 'Missed session lists fetched successfully'
        ], 200);
 
        
        
    }
    
    public function extraservice_purchase(Request $request){
        
        
        $data=DB::table('extra_service_purchase')
        ->insert(
                    [
                        
                        'student_id' => $request->student_id,
                        'product_id' => json_encode($request->product_id),
                        
                    ]
                                                            
                );
                                                            
            return response()->error([
            'error' => 'false',
            'success' => 'true',
            'message' => 'extra service purchased successfully'
        ], 200);
        
    }
    
    
    public function new_student_lists($id)
    {
    
		$list = StudentMeta::where('school_id',$id)->orderBy('created_at', 'DESC')->limit(10)->get('first_name_english as name');
		if($list){
    			return response()->success([
    			'success' => 'sucess',
    			'message'=>'Data Found',
    			'result' => $list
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
    
    
}
