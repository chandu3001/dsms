<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Schools;
use App\Models\LicenseType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;



class StudentCRUDController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function index($id)

    public function studentCount($id)
    {
        $activeStudents = Student::where("license_type", $id)->where("status", 1)->count();
        $totalStudents = Student::where("license_type", $id)->count();
        return response()->json(["total_student" => $totalStudents, "active_students" => $activeStudents], 200);
    }


    public function index(Request $request, $id)
    {
        //$perPage = $request->query('per_page', 10);

      /*  if ($request->query('query')) {
            $query = ($request->query('query'));
            $data = Student::where('school_id',$id)->where('first_name_english','LIKE','%'.$query.'%')->latest()->paginate($perPage);
        }else {
            # code...
            $data = Student::where('school_id',$id)->latest()->paginate($perPage);
        }
        
        
*/
$data = DB::table('students')
            ->leftJoin('users', 'users.id', '=', 'students.user_id')
            ->where('users.schools_id', '=', $id)
            ->get();



        if(count($data) > 0){
            return response()->success([
                'success' => 'success',
                'message'=>'Student Data List',
                'result' => $data,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Student Data Not Available in Database',
                'result' => $data,
            ],422);
        }
        // if(!empty($data)){
        //     return response()->success([
        //         'success' => 'success',
        //         'message'=>'Student Data List',
        //         'result' => $data,  
        //     ],200);
        // }else{
        //     return response()->success([
        //         'success' => 'success',
        //         'message'=>'Student Data Not Available in Database',
        //     ],422);
        // }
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
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name_english' => 'required',
            'first_name_arabic' => 'required',
            'second_name_english' => 'required',
            'second_name_arabic' => 'required',
            'family_name_english' => 'required',
            'family_name_arabic' => 'required',
            'username' => 'required',
            'password' => 'required',
            'school_id' => 'required',
            'gender' => 'required',
            'nationality' => 'required',
            'id_number' => 'required|unique:students,id_number',
            'id_type' => 'required',
            'province' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'email' => 'required|unique:users,email',
            'level' => 'required',
            'dob' => 'required',
            'license_type' => 'required',
           // 'sub_license' => 'required',
           // 'sub1' => 'required',
            //'sub2' => 'required',
            //'sub3' => 'required',
            'previous_license_have' => 'required',
            'medical_report' => 'required',
            'current_license' => 'required',
            'proof_id' => 'required',
            'photo' => 'required'
            

            
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        
        
          $user = new User;
        $user->name = $request->first_name_english."".$request->second_name_english;
        $user->arabic_name = $request->first_name_arabic."".$request->second_name_arabic;
        $user->phone = $request->mobile;
        $user->role = 3;
        $user->gender = $request->gender;
        $user->email = $request->email;
        $user->city = $request->city;
        $user->address = $request->address ;
        $user->phone = $request->phone ;
        $user->schools_id = $request->school_id;
        $user->nationality = $request->nationality ;
        $user->dob = date('Y:m:d', strtotime($request->dob));
        $user->username = $request->username;
        $user->password = Hash::make($request->password);
        $user->otp_code = "1111";
        $user->status ="0";

        $user->save();

            
        

        $student = new Student();
        $student->first_name_english = $request->first_name_english ;
        $student->first_name_arabic = $request->first_name_arabic ;
        $student->second_name_english = $request->second_name_english ;
        $student->second_name_arabic = $request->second_name_arabic ;
        $student->family_name_english = $request->family_name_english ;
        $student->family_name_arabic = $request->family_name_arabic ;
        
        $student->user_id =$user->id;

      //  $student->gender = $request->gender ;
      //  $student->nationality = $request->nationality ;
        $student->id_type = $request->id_type ;
        $student->id_number = $request->id_number ;
        $student->school_id = $request->school_id ;
        $student->province = $request->province ;
       
        $student->level = $request->level ;
       // $student->dob = $request->dob ;
        $student->license_type = $request->license_type ;
        $student->sub_license = $request->sub_license ;
        $student->sub1 = $request->sub1 ;
        $student->sub2 = $request->sub2 ;
        $student->sub3 = $request->sub3 ;
        $student->previous_license_have = ($request->previous_license_have==0) ? true :false ;
     //   $student->previous_license_type = $request->previous_license_type ;
        $student->previous_license_issued_contry = $request->previous_license_issued_contry ;
        $student->previous_license_id = $request->previous_license_id ;

       /* $image=$request->file('document');
        if ($image){
        $image_name=Str::random(20);
        $ext=strtolower($image->getClientOriginalExtension());
        $image_full_name=$image_name.'.'.$ext;
        $upload_path='student/document/';
        $image_url=$upload_path.$image_full_name;
        $success=$image->move($upload_path,$image_full_name);
            if ($success) {
            $student['document']=$image_url;
                }
            }*/
            if($request->hasfile('medical_report')){
                $file = $request->medical_report;
                $filename = time() . '.' . $file->getClientOriginalExtension($file);
                $file->move(public_path('uploads/students'),$filename);
                $student->medical_report = $filename;
            }else{
                $student->medical_report = '';
            }
            
            
            if($request->hasfile('current_license')){
                $file1 = $request->current_license;
                $filename1 = time() . '.' . $file->getClientOriginalExtension($file1);
                $file1->move(public_path('uploads/students'),$filename1);
                $student->current_license = $filename1;
            }else{
                $student->current_license = '';
            }
            
            if($request->hasfile('proof_id')){
                $file2 = $request->proof_id;
                $filename2 = time() . '.' . $file->getClientOriginalExtension($file2);
                $file2->move(public_path('uploads/students'),$filename2);
                $student->proof_id = $filename2;
            }else{
                $student->proof_id = '';
            }
            if($request->hasfile('photo')){
                $file3 = $request->photo;
                $filename3 = time() . '.' . $file->getClientOriginalExtension($file3);
                $file3->move(public_path('uploads/students'),$filename3);
                $student->photo = $filename2;
            }else{
                $student->photo = '';
            }
          //  $get_student->save();
            
          //  $student_info = StudentMeta::where('user_id',$request->student_id)->first();
            
            
            
            



        $student->save();

        return response()->success([
            'success' => 'sucess',
            'message'=>'Student Added Successfully',
          ],200);
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    /*public function show(Request $request)
    {
        $student = Student::find($request->id);
        if(!empty($student)){
            return response()->success([
                'success' => 'success',
                'message'=>'Student Detail Information',
                'result' => $student,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'No Student Available',
              ],422);
        }
    }*/
    
    
     public function show($id)
    {
        //$perPage = $request->query('per_page', 10);

      /*  if ($request->query('query')) {
            $query = ($request->query('query'));
            $data = Student::where('school_id',$id)->where('first_name_english','LIKE','%'.$query.'%')->latest()->paginate($perPage);
        }else {
            # code...
            $data = Student::where('school_id',$id)->latest()->paginate($perPage);
        }
        
        
*/
$data = DB::table('students')
            ->leftJoin('users', 'users.id', '=', 'students.user_id')
            ->where('users.id', '=', $id)
            ->get();



        if(count($data) > 0){
            return response()->success([
                'success' => 'success',
                'message'=>'Student Data List',
                'result' => $data,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Student Data Not Available in Database',
                'result' => $data,
            ],422);
        }
        // if(!empty($data)){
        //     return response()->success([
        //         'success' => 'success',
        //         'message'=>'Student Data List',
        //         'result' => $data,  
        //     ],200);
        // }else{
        //     return response()->success([
        //         'success' => 'success',
        //         'message'=>'Student Data Not Available in Database',
        //     ],422);
        // }
    }
    
    /*added by robin on 21-09-2022 */
    
     public function details($id)
    {
     
        $data = DB::table('students')
            ->leftJoin('users', 'users.id', '=', 'students.user_id')
            ->selectRaw('*, students.id as student_id,COALESCE(second_name_english, "") as second_name_english, COALESCE(students.id_number, "--") as national_id, students.photo as student_photo, users.gender as gender')
            ->where('students.id', '=', $id)
            ->first();

        if($data->dob)
        {
            $data->dob = date_format(date_create($data->dob),"Y-m-d");
        }
        if($data->subscription_id)
        {
            $subscription_plans = DB::table("subscription_plans")->find($data->subscription_id);
            $data->plan_name = $subscription_plans ? $subscription_plans->name : '--';
        }
        else
        {
            $data->plan_name = '--';

        }
        if($data->license_type)
        {
            $license = DB::table("license_types")->find($data->license_type);
            $data->license_name = $license ? $license->name : '--';
        }
        else
        {
            $data->license_name = '--';
        }
        if($data->sub_license)
        {
            $sub_license = DB::table('license_types')->find($data->sub_license);
            $data->sub_license_name = $sub_license ? $sub_license->name : '--';
        }
        else
        {
            $data->sub_license_name = '--';

        }
        if($data->role)
        {
            $role = DB::table("roles")->find($data->role);
            $data->role_name = $role ? $role->name : '--';
        }
        else
        {
            $data->role_name = '--';
        }


        if(!$data->level)
            $data->level = '--';


        if($data){
            return response()->success([
                'success' => 'success',
                'message'=>'Student Data List',
                'result' => $data,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Student Data Not Available in Database',
                'result' => $data,
            ],422);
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
        $student = Student::find($request->id);
        if(!empty($student)){
            return response()->success([
                'success' => 'success',
                'message'=>'Student edit Information',
                'result' => $student,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'No Student Available',
              ],422);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update44(Request $request, $id)
    {
         $validator = Validator::make($request->all(), [
            'first_name_english' => 'required',
            'first_name_arabic' => 'required',
            'second_name_english' => 'required',
            'second_name_arabic' => 'required',
            'family_name_english' => 'required',
            'family_name_arabic' => 'required',
            'username' => 'required',
           // 'password' => 'required',
            'school_id' => 'required',
            'gender' => 'required',
            'nationality' => 'required',
            'id_number' => 'required',
            'id_type' => 'required',
            'province' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'level' => 'required',
            'dob' => 'required',
            'license_type' => 'required',
           // 'sub_license' => 'required',
           // 'sub1' => 'required',
            //'sub2' => 'required',
            //'sub3' => 'required',
           // 'previous_license_have' => 'required',
           // 'medical_report' => 'required',
           // 'current_license' => 'required',
            'proof_id' => 'required',
            'photo' => 'required'
            ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }


        $student = Student::find($request->id);
        $student->first_name_english = $request->first_name_english ;
        $student->first_name_arabic = $request->first_name_arabic ;
        $student->second_name_english = $request->second_name_english ;
        $student->second_name_arabic = $request->second_name_arabic ;
        $student->family_name_english = $request->family_name_english ;
        $student->family_name_arabic = $request->family_name_arabic ;

        $student->sex = $request->sex ;
        $student->nationality = $request->nationality ;
        $student->id_type = $request->id_type ;
        $student->id_number = $request->id_number ;
        $student->province = $request->province ;
        $student->address = $request->address ;
        $student->phone = $request->phone ;
        $student->email = $request->email ;
        $student->level = $request->level ;
        $student->date_of_birth = $request->date_of_birth ;
        $student->sub_license = $request->sub_license ;
        $student->license_type = $request->license_type ;
 
       

        if($request->document){

            $image=$request->file('document');
            if ($image){
            $image_name=Str::random(20);
            $ext=strtolower($image->getClientOriginalExtension());
            $image_full_name=$image_name.'.'.$ext;
            $upload_path='student/document/';
            $image_url=$upload_path.$image_full_name;
            $success=$image->move($upload_path,$image_full_name);
                if ($success) {
                $student['document']=$image_url;
                    }
                }
        }else{
            $student['document'] = $student->document;
        }
        
            



        $student->save();

        return response()->success([
            'success' => 'success',
            'message'=>'Student update Successfully',
            'result' => $student,
          ],200);
        
    }
    
    
    
    // public function update(Request $request, $id)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'first_name_english' => 'required',
    //         // 'first_name_arabic' => 'required',
    //         // 'second_name_english' => 'required',
    //         // 'second_name_arabic' => 'required',
    //         // 'family_name_english' => 'required',
    //         // 'family_name_arabic' => 'required',
    //         'username' => 'required',
    //        // 'password' => 'required',
    //         'school_id' => 'required',
    //         'gender' => 'required',
    //         // 'nationality' => 'required',
    //         'id_number' => 'required',
    //         'id_type' => 'required',
    //         // 'province' => 'required',
    //         // 'address' => 'required',
    //         'mobile' => 'required',
    //         'email' => 'required',
    //         'level_id' => 'required',
    //         'dob' => 'required',
    //         'license_type' => 'required',
    //        // 'sub_license' => 'required',
    //        // 'sub1' => 'required',
    //         //'sub2' => 'required',
    //         //'sub3' => 'required',
    //        // 'previous_license_have' => 'required',
    //         //'medical_report' => 'required',
    //         //'current_license' => 'required',
    //         //'proof_id' => 'required',
    //       //  'photo' => 'required'
            

            
    //     ]);
         
    //     if($validator->fails()) {
    //         $result = $validator->messages();
    //         return response()->validationError($result, 422);
    //     }



    //     $student = Student::find($id);

    //     $validator = Validator::make($request->only('email'), [
    //         "email"=> Rule::unique('users')->ignore($student->user_id)
    //     ]);

    //     if($validator->fails()) {
    //         $result = $validator->messages();
    //         return response()->validationError($result, 422);
    //     }

        
    //     $student->first_name_english = $request->first_name_english ;
    //     $student->first_name_arabic = $request->first_name_arabic ;
    //     $student->second_name_english = $request->second_name_english ;
    //     $student->second_name_arabic = $request->second_name_arabic ;
    //     $student->family_name_english = $request->family_name_english ;
    //     $student->family_name_arabic = $request->family_name_arabic ;
        
    //     $student->user_id =$student->id;

    //   //  $student->gender = $request->gender ;
    //   //  $student->nationality = $request->nationality ;
    //     $student->id_type = $request->id_type ;
    //     $student->id_number = $request->id_number ;
    //     $student->school_id = $request->school_id ;
    //     if($request->has('province')) {
    //         $student->province = $request->province ;
    //     }
        
    //     $student->level = $request->level_id ;
    //     $student->subscription_id = $request->subscription_id;
    //    // $student->dob = $request->dob ;
    //     $student->license_type = $request->license_type ;
    //     $student->sub_license = $request->sub_license ;
    //     $student->sub1 = $request->sub1 ;
    //     $student->sub2 = $request->sub2 ;
    //     $student->sub3 = $request->sub3 ;
    //     $student->previous_license_have = ($request->previous_license_have==0) ? true :false ;
    //  //   $student->previous_license_type = $request->previous_license_type ;
    //     $student->previous_license_issued_contry = $request->previous_license_issued_contry ;
    //     $student->previous_license_id = $request->previous_license_id ;

    //    /* $image=$request->file('document');
    //     if ($image){
    //     $image_name=Str::random(20);
    //     $ext=strtolower($image->getClientOriginalExtension());
    //     $image_full_name=$image_name.'.'.$ext;
    //     $upload_path='student/document/';
    //     $image_url=$upload_path.$image_full_name;
    //     $success=$image->move($upload_path,$image_full_name);
    //         if ($success) {
    //         $student['document']=$image_url;
    //             }
    //         }*/
    //         if($request->hasfile('medical_report')){
    //             $file = $request->medical_report;
    //             $filename = time() . '.' . $file->getClientOriginalExtension($file);
    //             $file->move(public_path('uploads/students'),$filename);
    //             $student->medical_report = $filename;
    //         }else{
    //             $student->medical_report = '';
    //         }
            
            
    //         if($request->hasfile('current_license')){
    //             $file1 = $request->current_license;
    //             $filename1 = time() . '.' . $file->getClientOriginalExtension($file1);
    //             $file1->move(public_path('uploads/students'),$filename1);
    //             $student->current_license = $filename1;
    //         }else{
    //             $student->current_license = '';
    //         }
            
    //         if($request->hasfile('proof_id')){
    //             $file2 = $request->proof_id;
    //             $filename2 = time() . '.' . $file->getClientOriginalExtension($file2);
    //             $file2->move(public_path('uploads/students'),$filename2);
    //             $student->proof_id = $filename2;
    //         }else{
    //             $student->proof_id = '';
    //         }
    //         if($request->hasfile('photo')){
    //             if(\File::exists(public_path('uploads/students/'.$student->photo))){
            
    //                 \File::delete(public_path('uploads/students/'.$student->photo));
    //             }
    //             $file3 = $request->photo;
    //             $filename3 = time() . '.' . $file3->getClientOriginalExtension($file3);
    //             $file3->move(public_path('uploads/students'),$filename3);
    //             $student->photo = $filename3;
    //         }elseif(isset($request->remove_photo)){
    //             if(\File::exists(public_path('uploads/students/'.$student->photo))){
            
    //                 \File::delete(public_path('uploads/students/'.$student->photo));
    //             }
    //             $student->photo = '';
    //         }
    //       //  $get_student->save();
            
    //       //  $student_info = StudentMeta::where('user_id',$request->student_id)->first();
        

    //     $student->save();


    //     $user = User::find($student->user_id);
    //   //  $user = new User;
    //     $user->name = $request->first_name_english." ".$request->second_name_english;
    //     $user->arabic_name = $request->first_name_arabic." ".$request->second_name_arabic;
    //     $user->phone = $request->mobile;
    //     $user->role = 3;
    //     $user->gender = $request->gender;
    //     $user->email = $request->email;
    //     $user->city = $request->city;
    //     if($request->has('address')) {
    //         $student->address = $request->address ;
    //     }
    //     $user->phone = $request->mobile ;

    //     $user->schools_id = $request->school_id;
    //     if($request->has('nationality')) {
    //         $student->nationality = $request->nationality ;
    //     }
    //     $user->dob = date('Y:m:d', strtotime($request->dob));
    //     $user->username = $request->username;
    //     if ($request->has('password')) {
    //         $user->password = Hash::make($request->password);
    //         $user->otp_code = "1111";
    //     }
        
    //     $user->save();





    //     return response()->success([
    //         'success' => 'sucess',
    //         'message'=>'Student Updated Successfully',
    //       ],200);
        
    // }
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'first_name_english' => 'required',
            // 'first_name_arabic' => 'required',
            // 'second_name_english' => 'required',
            // 'second_name_arabic' => 'required',
            // 'family_name_english' => 'required',
            // 'family_name_arabic' => 'required',
            'username' => 'required',
            'password' => 'confirmed',
            'school_id' => 'required',
            'gender' => 'required',
            // 'nationality' => 'required',
            'id_number' => 'required',
            'id_type' => 'required',
            // 'province' => 'required',
            // 'address' => 'required',
            'mobile' => 'required',
            'email' => 'required',
            'level_id' => 'required',
            'dob' => 'required',
            'license_type' => 'required',
           // 'sub_license' => 'required',
           // 'sub1' => 'required',
            //'sub2' => 'required',
            //'sub3' => 'required',
           // 'previous_license_have' => 'required',
            //'medical_report' => 'required',
            //'current_license' => 'required',
            //'proof_id' => 'required',
          //  'photo' => 'required'
            
  
            
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
  
  
  
        $student = Student::find($id);
  
        $validator = Validator::make($request->only('email'), [
            "email"=> Rule::unique('users')->ignore($student->user_id)
        ]);
  
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
  
        
        $student->first_name_english = isset($request->first_name_english) ? $request->first_name_english : $student->first_name_english ;
        $student->first_name_arabic = isset($request->first_name_arabic) ? $request->first_name_arabic : $student->first_name_arabic ;
        $student->second_name_english = $request->has('second_name_english') ? $request->second_name_english : $student->second_name_english ;
        $student->second_name_arabic = isset($request->second_name_arabic) ? $request->second_name_arabic : $student->second_name_arabic ;
        $student->family_name_english = isset($request->family_name_english) ? $request->family_name_english : $student->family_name_english ;
        $student->family_name_arabic = isset($request->family_name_arabic) ? $request->family_name_arabic : $student->family_name_arabic ;
        
      //  $student->gender = isset($request->gender) ? $request->gender : $student->gender ;
      //  $student->nationality = isset($request->nationality) ? $request->nationality : $student->nationality ;
        $student->id_type = isset($request->id_type) ? $request->id_type : $student->id_type;
        $student->id_number = isset($request->id_number) ? $request->id_number : $student->id_number ;
        $student->school_id = isset($request->school_id) ? $request->school_id : $student->school_id ;
        if($request->has('province')) {
            $student->province = isset($request->province) ? $request->province : $student->province ;
        }
        
        $student->level = isset($request->level_id) ? $request->level_id : $student->level ;
        $student->subscription_id = isset($request->subscription_id) ? $request->subscription_id : $student->subscription_id;
       // $student->dob = isset($request->dob) ? $request->dob : $student->dob ;
        $student->license_type = isset($request->license_type) ? $request->license_type : $student->license_type ;
        $student->sub_license = isset($request->sub_license) ? $request->sub_license : NULL ;
        $student->sub1 = isset($request->sub1) ? $request->sub1 : $student->sub1 ;
        $student->sub2 = isset($request->sub2) ? $request->sub2 : $student->sub2 ;
        $student->sub3 = isset($request->sub3) ? $request->sub3 : $student->sub3 ;
        $student->previous_license_have = ($request->previous_license_have==0) ? true : false ;
     //   $student->previous_license_type = isset($request->previous_license_type) ? $request->previous_license_type : $student->previous_license_type ;
        $student->previous_license_issued_contry = isset($request->previous_license_issued_contry) ? $request->previous_license_issued_contry : $student->previous_license_issued_contry ;
        $student->previous_license_id = isset($request->previous_license_id) ? $request->previous_license_id : $student->previous_license_id ;
  
       /* $image=$request->file('document');
        if ($image){
        $image_name=Str::random(20);
        $ext=strtolower($image->getClientOriginalExtension());
        $image_full_name=$image_name.'.'.$ext;
        $upload_path='student/document/';
        $image_url=$upload_path.$image_full_name;
        $success=$image->move($upload_path,$image_full_name);
            if ($success) {
            $student['document']=$image_url;
                }
            }*/
            if($request->hasfile('medical_report')){
                $file = $request->medical_report;
                $filename = time() . '.' . $file->getClientOriginalExtension($file);
                $file->move(public_path('uploads/students'),$filename);
                $student->medical_report = $filename;
            }else{
                $student->medical_report = '';
            }
            
            
            if($request->hasfile('current_license')){
                $file1 = $request->current_license;
                $filename1 = time() . '.' . $file->getClientOriginalExtension($file1);
                $file1->move(public_path('uploads/students'),$filename1);
                $student->current_license = $filename1;
            }else{
                $student->current_license = '';
            }
            
            if($request->hasfile('proof_id')){
                $file2 = $request->proof_id;
                $filename2 = time() . '.' . $file->getClientOriginalExtension($file2);
                $file2->move(public_path('uploads/students'),$filename2);
                $student->proof_id = $filename2;
            }else{
                $student->proof_id = '';
            }
            if($request->hasfile('photo')){
                if(\File::exists(public_path('uploads/students/'.$student->photo))){
            
                    \File::delete(public_path('uploads/students/'.$student->photo));
                }
                $file3 = $request->photo;
                $filename3 = time() . '.' . $file3->getClientOriginalExtension($file3);
                $file3->move(public_path('uploads/students'),$filename3);
                $student->photo = $filename3;
            }elseif(isset($request->remove_photo)){
                if(\File::exists(public_path('uploads/students/'.$student->photo))){
            
                    \File::delete(public_path('uploads/students/'.$student->photo));
                }
                $student->photo = '';
            }
          //  $get_student->save();
            
          //  $student_info = StudentMeta::where('user_id',$request->student_id)->first();
        
  
        $student->save();
  
  
        $user = User::find($student->user_id);
      //  $user = new User;
        $user->name = $student->first_name_english." ".$student->second_name_english;
        $user->arabic_name = $student->first_name_arabic." ".$student->second_name_arabic;
        $user->phone = isset($request->mobile) ? $request->mobile : $user->phone;
        $user->role = 3;
        $user->gender = isset($request->gender) ? $request->gender : $user->gender;
        $user->email = isset($request->email) ? $request->email : $user->email;
        $user->city = isset($request->city) ? $request->city : $user->city;
        if($request->has('address')) {
            $student->address = $request->address ;
        }
        $user->phone = isset($request->mobile) ? $request->mobile : $user->mobile ;
  
        $user->schools_id = isset($request->school_id) ? $request->school_id : $user->school_id;
        if($request->has('nationality')) {
            $student->nationality = $request->nationality ;
        }
        $user->dob = isset($request->dob) ? date('Y:m:d', strtotime($request->dob)) : $user->dob;
        $user->username = isset($request->username) ? $request->username : $user->username;
        if ($request->has('password') && $request->password) {
            $user->password = Hash::make($request->password);
            $user->otp_code = "1111";
        }
        
        $user->save();
  
  
  
  
  
        return response()->success([
            'success' => 'sucess',
            'message'=>'Student Updated Successfully',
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
        
        $student = Student::find($request->id)->delete();
        if(!empty($student)){
            return response()->success([
                'success' => 'success',
                'message'=>'Student Deleted Successfully',
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'No Student Available',
              ],422);
        }
    }


    public function search(Request $request)
    {
        $search=$request->searchKey;
   
        $serach_student=Student::where('first_name_english', 'like','%'.$search.'%')
                                ->orWhere('second_name_english', 'like','%'.$search.'%')
                                ->orWhere('license_type', 'like','%'.$search.'%')
                                ->orWhere('id', 'like','%'.$search.'%')
                                ->orWhere('phone', 'like','%'.$search.'%')
                                ->get();
        if($serach_student){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Student Search Successfully',
                'result' => $serach_student,
                ],200);
        }else{
            return response()->success([
                'success' => 'sucess',
                'message'=>'Student Search Value Not Found',
                ],404);
        }
        
     
    }

    public function updateStatus($id,Request $request){
        $student = User::find($request->id);
        
        if(!empty($student)){
            $student->status = $request->status;
            $student->save();
            
            return response()->success([
                      'success' => 'success',
                      'message'=>'Student status updated',
                      'result' => $student, 
                    ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'No Student Available',
            ],422);
        }
    }

    function getAllSchools()
    {
        $data = Schools::select("id", "name")->get()->pluck("name", "id");
        return response()->json(["status" => true, "data" => $data], 200);
    }

    function getStudentName($id, Request $request)
    {

        if($request->has('student_id'))
        {
            $student_info = Student::selectRaw('students.*, COALESCE(second_name_english,"") as second_name_english, students.id_number as national_id,license_types.id as license_id,license_types.name as license_name, users.email,users.phone')
            ->join("users","users.id", "students.user_id")
            ->join("license_types", "license_types.id",'=',"students.license_type")->where('students.id',$request->student_id)->get()->first();

        
            $temp = DB::table('license_types')->where("parent_id",$student_info->license_id)->get()->first();
            if($temp)
            {
                $student_info->sub_license_name = $temp->name;
                $student_info->sub_license_id = $temp->id;
            }
        }
        else
        {
            $student_info = '';
        }

        if($id)
        {
            $students = Student::select(DB::raw("CONCAT(first_name_english, ' ' ,COALESCE(second_name_english,'')) AS name"),"id")
            ->where("school_id", $id)->get()->pluck("name", "id");
            $licenses = DB::table('license_types')->where("schools_id", $id)->get()->pluck("name","id");
            $sub_licenses = LicenseType::whereNotNull('parent_id')->where("schools_id", $id)->get()->pluck("name","id");
            $school_name = Schools::select('name')->find($id)->name;
            $nationality = Student::select("id", "nationality")->get()->pluck("nationality", "id");


        }
        else
        {
            $students = Student::select(DB::raw("CONCAT(first_name_english, ' ' ,COALESCE(second_name_english,'')) AS name"),"id", "nationality")->get()->pluck("name", "id");
            $nationality = Student::select("id", "nationality")->get()->pluck("nationality", "id");
            $sub_licenses = LicenseType::select("id", "name")->whereNotNull('parent_id')->get()->pluck("name","id");
            $licenses = DB::table('license_types')->get()->pluck("name","id");
            $school_name =  Schools::select('name','id')->whereNotNull("name")->get()->pluck("name","id");
        }
        if($students)
        {
            return response()->json(["status" => true, "students_names" => $students, "license_types" => $licenses, "sub_licenses" => $sub_licenses, "school_name" => $school_name, "nationality" => $nationality, "student_info" => $student_info], 200);
        }
        else
        {
            return response()->json(["status" => false, "message" => "Invalid School ID"], 400);
        }
    }

    function statusValidation($id)
    {
        $student = Student::find($id);

        if($student)
        {
            if($student->status == 1)
            {
                $student->no_of_attempts = $student->no_of_attempts + 1;
                $student->save();
                return response()->json(["status" => true, "message" => "Student is Activated for attend Exam"], 200);
            }
            else
            {
                return response()->json(["status" => false, "message" => "Student is Not Activated for attend Exam"], 200);
            }
        }
        else
        {
            return response()->json(["status" => false, "message" => "Invalid Student Id"], 200);

        }


    }

    function examModuleDashBoard($school_id){
        if($school_id)
        {
            $studentCount = Student::where("school_id", $school_id)->where("status", 1)->count();
            $schoolCount = 0;
        }
        else
        {
            $studentCount = Student::where("status", 1)->count();
            $schoolCount = Schools::where("status", 1)->count();
        }
        return response()->json(["status"=>true, "student_count" => $studentCount, "school_count" => $schoolCount], 200);
    }

    function resetLink(Request $request)
    {
        $validate = Validator::make($request->all(),[
            "email" => "exists:users",
        ]);

        if($validate->fails())
        {
            return response()->json(['status'=>false, 'message'=> "Email Not Found In Record!"], 422);
        }

        $user = User::where("email", $request->email)->get()->first();

        $user->reset_password_token = $user->createToken('personal access token')->accessToken;
        $user->save();

        return response()->json(["status"=>true, "url" => $request->url.$user->reset_password_token], 200);
    }

    function resetPassword(Request $request)
    {
        $validate = Validator::make($request->all(),[
            "reset_password_token" => "exists:users",
            "password" => "required|confirmed"
        ]);

        if($validate->fails())
        {
            return response()->json(['status'=>false, 'message'=>$validate->messages()], 422);
        }

        $user = User::where("reset_password_token", $request->reset_password_token)->get()->first();

        if($user)
        {
            $user->password = Hash::make($request->password);
            $user->reset_password_token = '';
            $user->save();
            return response()->json(["status" => true, "message" => "your password has been successfully reset"], 200);

        }
        else
        {
            return response()->json(["status" => false, "message" => "Token expired please request again."], 200);
        }

        
    }
    
}
