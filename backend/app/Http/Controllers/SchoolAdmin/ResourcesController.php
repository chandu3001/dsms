<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Schools;
use App\Models\Vehicle_type;
use App\Models\LicenseType;
use Illuminate\Support\Facades\Response;
use App\Models\MediaFiles;
use Validator;
use Image;
use Illuminate\Support\Facades\DB;

use App\Models\Resources;
use Spatie\Permission\Models\Role;
use App\Models\RegistrationSettings;


use Illuminate\Support\Facades\Hash;

class ResourcesController extends Controller
{
    public function school_add(Request $request){
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'address' => 'required|string',
            'school_type' => 'string|int',
            'phone' => 'required',
            'country_id' => 'required',
            'city_id' => 'required|integer',
            'image' => 'required|max:700' ,
            'user_email'=>'required|unique:users,email',
            'user_password'=>'required',
            'latitude' =>   'required',
            'longitude' => 'required',
            'register_status' => 'required'
        ]);
         if ($validator->fails()) {
                $messages = $validator->errors()->all();
                $msg = $messages[0];
                $data['msg'] = $msg;
        return response()->validationError($data, 422);   
                               }
        // if($validator->fails()) {
        //     $result = $validator->messages();
        //     return response()->validationError($result, 422);
        // }

        $school = new Schools;
        $school->name = $request->input('name');
        $school->address = $request->input('address');
        $school->school_type = $request->input('school_type');
        $school->phone = $request->input('phone');
        $school->country_id = $request->input('country_id');
        $school->school_url = $request->input('school_url');
        $school->city_id = $request->input('city_id');
        $school->latitude = $request->input('latitude');
        $school->longitude = $request->input('longitude');
        $school->register_status = $request->input('register_status');
         if(!empty($request->input('status'))){
         $school->status = $request->input('status');   
        }else{
            $school->status = 2; 
        }


            if($request->hasfile('image')){
                $file = $request->image;
                $school_img = file_get_contents($_FILES['image']['tmp_name']);
                $school->image = $school_img;
            }
        $school->save();
        
        $get_school = Schools::find($school->id);
        $user =User::create([
            'name'=>$request->input('name'),
            'email'=>$request->input('user_email'),
            'password'=>Hash::make($request->input('user_password')),
            'schools_id'=> $get_school->id,
            'role'=> 2
        ]);
       // dd( $user);
         DB::table('model_has_roles')->insert([
            'role_id' => 2,
            'model_id' => $user->id,
            'model_type' => 'App\Models\User'
        ]);
           
        
        $get_school->image = base64_encode($get_school->image);
        return response()->success([
                      'success' => 'sucess',
                      'message'=>'School added successfully',
                      'result' => $get_school, 
                    ],200);

    }
    
    public function school_update($id, Request $request){
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'address' => 'required|string',
            'school_type' => 'string|int',
            'phone' => 'required',
            'country_id' => 'required',
            'city_id' => 'required|integer',
            'user_email'=>'required',
            'user_password'=>'nullable',
            'image' => 'nullable|image|max:700',
            'latitude' =>   'required',
            'longitude' => 'required',
            'register_status'=>'required'
        ]);
         if ($validator->fails()) {
                $messages = $validator->errors()->all();
                $msg = $messages[0];
                $data['msg'] = $msg;
        return response()->validationError($data, 422);   
                               }
        $school = Schools::find($id);
        if(!empty($school)) {
            // dd($request->all());
            if($request->hasfile('image')){
                $file = $request->image;
                $school_img = file_get_contents($_FILES['image']['tmp_name']);
                $school->image = $school_img;
            }
            $school->name = $request->input('name');
            $school->address = $request->input('address');
            $school->school_type = $request->input('school_type');
            $school->phone = $request->input('phone');
            $school->country_id = $request->input('country_id');
            $school->latitude = $request->input('latitude');
            $school->longitude = $request->input('longitude');
            $school->school_url = $request->input('school_url');
            $school->city_id = $request->input('city_id');
            $school->register_status = $request->input('register_status');
            $school->status = $request->input('status');
            $school->save();

            $user = User::where('email',$request->user_email)->first();
            $user->email = $request->user_email;
            if(isset($request->user_password)){
                $user->password = Hash::make($request->input('user_password'));
            }
            $user->save();
            
           
            $school['email'] =  $user->email;
            $school->image = base64_encode($school->image);
            return response()->success([
                          'success' => 'sucess',
                          'message'=>'School updated successfully',
                          'result' => $school, 
                        ],200);
        }else{
            return response()->success([
                          'success' => 'error',
                          'message'=>'Invalid School Data',
                          'result' => $school, 
                        ],422);

        }
    }

    public function school_destroy($id, Request $request){
        $school = Schools::find($id);
        if(!empty($school)) {
            $school->delete();
            return response()->success([
                          'success' => 'sucess',
                          'message'=>'School deleted successfully',
                        ],200);
        }else{
            return response()->success([
                          'success' => 'error',
                          'message'=>'Invalid School Data',
                        ],422);
        }

    }
    
    public function schools_list(Request $request){
        
        $all_schools = Schools::paginate(10);
        
        foreach($all_schools  as $s => $school){
            //$all_schools[$s]->image = base64_encode($school->image);
           $all_schools[$s]->image = "";

        }
        
        if($all_schools->total() > 0){
            return response()->success([
                          'success' => 'sucess',
                          'message'=>'Schools list',
                          'result' => $all_schools
                        ],200);
        }else{
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 404);
        }
        
    }
    
    public function get_school_info($id){


         
        $registration_link=RegistrationSettings::where('page','reg_link')->get();
        
      /*echo   $registration_link[0]->link_url;
        
      print_r($registration_link);die;*/
        
        
        $get_school_reg = Schools::find($id);
        
         if($get_school_reg->register_status == 1){ 
                
                $registration_url="https:///example.com";
            }else
            {
                
                 $registration_url=$registration_link[0]->link_url;
            }



        $get_school = Schools::find($id);

        $reg_status=$get_school->register_status;
        //$get_school = DB::table('schools')->select('*')->where('schools.id',$id);
        if(!empty($get_school)){
            if(!empty($get_school->image)){
                
                $img =  base64_encode($get_school->image);
                $con = "data:image/png;base64,";
                $get_school->image = $con.$img;
            } else{
                $get_school->image = '';
            }



                
           /* if($get_school->register_status=1){
                
                $registration_url="https:///example.com";
            }else
            {
                
                 $registration_url=$registration_link->link_url;
            }*/


             $get_school_license = LicenseType::where('schools_id',$id)->whereNull('parent_id')->get();

                if(!$get_school_license->isEmpty()){
                    foreach($get_school_license as $m => $license){ 
                        foreach($get_school_license  as $s => $license){
                            $get_school_license[$s]->image = base64_encode($license->image);
                        } 
                    }
                    $get_school_license;
                } 

                $admin_user = User::select('email', 'password')->where('schools_id',$id)->where('role', 2)->get();
                                       
                foreach($admin_user as $userdetails){
                        $admin_user_email = $userdetails->email;
                    } 

                    $get_school->admin_user_email=!empty($admin_user_email)?$admin_user_email:'';
 

                return response()->success([
                          'success' => 'sucess',
                          'message'=>'School info',
                          // 'result' => [
                          //               'school_info'=> $get_school, 
                          //               'license'=>$get_school_license
                          //           ],
                          'result' => $get_school,
                          'register_status' =>$reg_status,
                          'registration_link'=>$registration_url,
                          'License' => $get_school_license,
                            ],200);
        }else{
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                       
                   ], 404);
        }
    }
    
    public function schools_list_select(Request $request){
        
        $all_schools = Schools::select('id','name')->get();

        
        if(!$all_schools->isEmpty()){
            return response()->success([
                          'success' => 'success',
                          'message'=>'Schools list',
                          'result' => $all_schools
                        ],200);
        }else{
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 404);
        }
        
    }

    public function add_class_room(Request $request){

        $validator = Validator::make($request->all(), [
            'room_name' => 'required',
            'room_max_capacity' => 'required',
            'room_legal_capacity' => 'required',
            'school_id' => 'required',
        ]);

     if ($validator->fails()) {
                    $messages = $validator->errors()->all();
                    $msg = $messages[0];
                    $data['msg'] = $msg;
            return response()->validationError($data, 422);   
                           
        }else{


         $id= DB::table('class_rooms')->insertGetId([
                'room_name' => $request->room_name,
                'room_name_arabic' => $request->room_name_arabic,
                'room_type' => $request->room_type,
                'room_function' => $request->room_function,
                'room_max_capacity' => $request->room_max_capacity,
                'room_legal_capacity' => $request->room_legal_capacity,
                'school_id' => $request->school_id,
               
            ]);


            $result = DB::table('class_rooms')

              ->leftjoin('room_functions', 'room_functions.id', '=', 'class_rooms.room_function')
              ->leftjoin('room_types', 'room_types.id', '=', 'class_rooms.room_type')
              ->select('*','class_rooms.id as id')
              ->where('class_rooms.id', '=', $id)
              ->get();


            return response()->success([
                'success' => 'sucess',
                'message'=>'Added Classroom',
                'result' => $result,
                  ],200);

             }

    }

    

    public function add_room_types(Request $request){


        $validator = Validator::make($request->all(), [
            'room_type_name' => 'required',
            'room_type_name_arabic' => 'required',
            'school_id' => 'required',
        ]);

        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;

    return response()->validationError($data, 422);   
                   
        }else{

            
         $id= DB::table('room_types')->insertGetId([
            'room_type_name' => $request->room_type_name,
            'room_type_name_arabic' => $request->room_type_name_arabic,
            'school_id' => $request->school_id,           
        ]);


        $result = DB::table('room_types')
          ->select('*')
          ->where('room_types.id', '=', $id)
          ->get();


        return response()->success([
            'success' => 'sucess',
            'message'=>'Added Classroom type',
            'result' => $result,
              ],200);


            
        }



    }

    public function add_vehicle_type(Request $request){


        $validator = Validator::make($request->all(), [
            'type_name' => 'required',
        ]);

        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;

    return response()->validationError($data, 422);   
                   
        }else{

         $id= DB::table('vehicle_type')->insertGetId([
            'type_name' => $request->type_name,
            'type_name_arabic' => $request->type_name_arabic,         
        ]);


        $result = DB::table('vehicle_type')
          ->select('*')
          ->where('id', '=', $id)
          ->get();


        return response()->success([
            'success' => 'sucess',
            'message'=>'Added Vehicle type type',
            'result' => $result,
              ],200);


            
        }



    }

    

    public function add_room_functions(Request $request){


        $validator = Validator::make($request->all(), [
            'function_name' => 'required',
            'function_name_arabic' => 'required',
            'school_id' => 'required',
        ]);

        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;

    return response()->validationError($data, 422);   
                   
        }else{

            
         $id= DB::table('room_functions')->insertGetId([
            'function_name' => $request->function_name,
            'function_name_arabic' => $request->function_name_arabic,
            'school_id' => $request->school_id,           
        ]);


        $result = DB::table('room_functions')
          ->select('*')
          ->where('room_functions.id', '=', $id)
          ->get();


        return response()->success([
            'success' => 'sucess',
            'message'=>'Added Classroom Functions',
            'result' => $result,
              ],200);


            
        }



    }

    public function get_classroom_with_school_id($id){

        if(empty($id)){

            return response()->success([
                'fail' => 'fail',
                'message'=>'School ID is empty ',
                'result' => (Object) array(),
                  ],200);

        }else{

            $result = DB::table('class_rooms')

            ->leftjoin('room_functions', 'room_functions.id', '=', 'class_rooms.room_function')
            ->leftjoin('room_types', 'room_types.id', '=', 'class_rooms.room_type')
            ->select('*','class_rooms.id as id')
            ->where('class_rooms.school_id', '=', $id)
            ->where('class_rooms.is_deleted', '=', 0)
            ->get();


            return response()->success([
                'success' => 'sucess',
                'message'=>'Classroom Datas Successfully fetched',
                'result' => $result,
                  ],200);


        }

    }

    public function get_classroom_with_id($id){

        if(empty($id)){

            return response()->success([
                'fail' => 'fail',
                'message'=>'Classroom ID is empty ',
                'result' => (Object) array(),
                  ],200);

        }else{

            $result = DB::table('class_rooms')

            ->leftjoin('room_functions', 'room_functions.id', '=', 'class_rooms.room_function')
            ->leftjoin('room_types', 'room_types.id', '=', 'class_rooms.room_type')
            ->select('*','class_rooms.id as id')
            ->where('class_rooms.id', '=', $id)
            ->where('class_rooms.is_deleted', '=', 0)
            ->get();


            return response()->success([
                'success' => 'sucess',
                'message'=>'Classroom Data Successfully fetched',
                'result' => $result,
                  ],200);


        }

    }

    

    public function get_room_types_with_id($id){

        if(empty($id)){

            return response()->success([
                'fail' => 'fail',
                'message'=>'room type ID is empty ',
                'result' => (Object) array(),
                  ],200);

        }else{

            $result = DB::table('room_types')
            ->where('room_types.id', '=', $id)
            ->where('room_types.is_deleted', '=',0)
            ->get();


            return response()->success([
                'success' => 'sucess',
                'message'=>'Room type Data Successfully fetched',
                'result' => $result,
                  ],200);


        }

    }

    public function get_vehicle_type_with_id($id){

        if(empty($id)){

            return response()->success([
                'fail' => 'fail',
                'message'=>' ID is empty ',
                'result' => (Object) array(),
                  ],200);

        }else{

            $result = DB::table('vehicle_type')
            ->where('id', '=', $id)
            ->where('vehicle_type.is_deleted', '=',0)
            ->get();


            return response()->success([
                'success' => 'sucess',
                'message'=>'Data Successfully fetched',
                'result' => $result,
                  ],200);


        }

    }

    public function get_vehicle_type_all(){


            $result = DB::table('vehicle_type')
            ->where('vehicle_type.is_deleted', '=',0)
            ->get();


            return response()->success([
                'success' => 'sucess',
                'message'=>'Data Successfully fetched',
                'result' => $result,
                  ],200);



    }

    

    public function get_room_types_with_school_id($id){

        if(empty($id)){

            return response()->success([
                'fail' => 'fail',
                'message'=>'room type ID is empty ',
                'result' => (Object) array(),
                  ],200);

        }else{

            $result = DB::table('room_types')
            ->where('room_types.school_id', '=', $id)
            ->where('room_types.is_deleted', '=', 0)
            ->get();


            return response()->success([
                'success' => 'sucess',
                'message'=>'Room type Data Successfully fetched',
                'result' => $result,
                  ],200);


        }

    }

    public function get_room_functions_with_id($id){

        if(empty($id)){

            return response()->success([
                'fail' => 'fail',
                'message'=>'Room function ID is empty ',
                'result' => (Object) array(),
                  ],200);

        }else{

            $result = DB::table('room_functions')
            ->where('room_functions.id', '=', $id)
            ->where('room_functions.is_deleted', '=', 0)
            ->get();


            return response()->success([
                'success' => 'sucess',
                'message'=>'Room function Data Successfully fetched',
                'result' => $result,
                  ],200);


        }

    }

    
    public function get_room_functions_with_school_id($id){

        if(empty($id)){

            return response()->success([
                'fail' => 'fail',
                'message'=>'Room function ID is empty ',
                'result' => (Object) array(),
                  ],200);

        }else{

            $result = DB::table('room_functions')
            ->where('room_functions.school_id', '=', $id)
            ->where('room_functions.is_deleted', '=', 0)
            ->get();


            return response()->success([
                'success' => 'sucess',
                'message'=>'Room function Data Successfully fetched',
                'result' => $result,
                  ],200);


        }

    }

public function update_classroom(Request $request){

    $validator = Validator::make($request->all(), [
        'room_name' => 'required',
        'room_max_capacity' => 'required',
        'room_legal_capacity' => 'required',
        'school_id' => 'required',
        'id' => 'required',
    ]);

 if ($validator->fails()) {
                $messages = $validator->errors()->all();
                $msg = $messages[0];
                $data['msg'] = $msg;
        return response()->validationError($data, 422);   
                       
    }else{


    
        $id = $request->id;

        DB::table('class_rooms')->where('id', $id)
        ->update([
            'room_name' => $request->room_name,
            'room_name_arabic' =>$request->room_name_arabic,
            'room_type' =>$request->room_type,
            'room_function' =>$request->room_function,
            'room_max_capacity' =>$request->room_max_capacity,
            'room_legal_capacity' =>$request->room_legal_capacity,
        ]);


        $result = DB::table('class_rooms')

          ->leftjoin('room_functions', 'room_functions.id', '=', 'class_rooms.room_function')
          ->leftjoin('room_types', 'room_types.id', '=', 'class_rooms.room_type')
          ->select('*','class_rooms.id as id')
          ->where('class_rooms.id', '=', $id)
          ->get();


        return response()->success([
            'success' => 'sucess',
            'message'=>'Updated Classroom',
            'result' => $result,
              ],200);

         }





}


public function update_room_types(Request $request){


    
    $validator = Validator::make($request->all(), [
        'room_type_name' => 'required',
        'room_type_name_arabic' => 'required',
        'school_id' => 'required',
    ]);

    if ($validator->fails()) {
        $messages = $validator->errors()->all();
        $msg = $messages[0];
        $data['msg'] = $msg;

return response()->validationError($data, 422);   
               
    }else{


        $id=$request->id;

    DB::table('room_types')->where('id', $id)
    ->update(['room_type_name' => $request->room_type_name,'room_type_name_arabic' =>$request->room_type_name_arabic]);
        

    $result = DB::table('room_types')
      ->select('*')
      ->where('room_types.id', '=', $id)
      ->get();


    return response()->success([
        'success' => 'sucess',
        'message'=>'Updated Classroom type',
        'result' => $result,
          ],200);


        
    }


}


public function update_room_functions(Request $request){


    $validator = Validator::make($request->all(), [
        'function_name' => 'required',
        'function_name_arabic' => 'required',
        'school_id' => 'required',
    ]);

    if ($validator->fails()) {
        $messages = $validator->errors()->all();
        $msg = $messages[0];
        $data['msg'] = $msg;

return response()->validationError($data, 422);   
               
    }else{

        
    

    $id=$request->id;


    DB::table('room_functions')->where('id', $id)->update(['function_name' => $request->function_name,'function_name_arabic' =>$request->function_name_arabic]);



    $result = DB::table('room_functions')
      ->select('*')
      ->where('room_functions.id', '=', $id)
      ->get();


    return response()->success([
        'success' => 'sucess',
        'message'=>'Updated Classroom Functions',
        'result' => $result,
          ],200);


        
    }

}


public function update_vehicle_type(Request $request){


    $validator = Validator::make($request->all(), [
        'type_name' => 'required',
        'type_name_arabic' => 'required',
    ]);

    if ($validator->fails()) {
        $messages = $validator->errors()->all();
        $msg = $messages[0];
        $data['msg'] = $msg;

        return response()->validationError($data, 422);   
               
    }else{

    $id=$request->id;


    DB::table('vehicle_type')->where('id', $id)->update(['type_name' => $request->type_name,'type_name_arabic' =>$request->type_name_arabic]);


    $result = DB::table('vehicle_type')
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


public function delete_classroom(Request $request,$id){
    $classroom = DB::table('class_rooms')->find($id);
   
     if(!empty($classroom)){
       
        DB::table('class_rooms')->where('id',$id)->update( [ 'is_deleted' => 1 ]);
         return response()->success([
                   'success' => 'sucess',
                   'message'=>'Room deleted successfully',
                   //'result' => $license, 
                 ],200);
     }else{
         return response()->error([
                   'error' => 'error',
                   'message'=>'Invalid Room Data',
                   'result' => $id, 
                 ],422);
     }    
 }
 

 

 public function delete_room_type(Request $request,$id){
    $roomtype = DB::table('room_types')->find($id);
   
     if(!empty($roomtype)){
       
        DB::table('room_types')->where('id',$id)->update( [ 'is_deleted' => 1 ]);
         return response()->success([
                   'success' => 'sucess',
                   'message'=>'Room type deleted successfully',
                   //'result' => $license, 
                 ],200);
     }else{
         return response()->error([
                   'error' => 'error',
                   'message'=>'Invalid Room type Data',
                   'result' => $id, 
                 ],422);
     }    
 }
 
 
    

 public function delete_room_functions(Request $request,$id){
    $room_functions = DB::table('room_functions')->find($id);
   
     if(!empty($room_functions)){
       
        DB::table('room_functions')->where('id',$id)->update( [ 'is_deleted' => 1 ]);
         return response()->success([
                   'success' => 'sucess',
                   'message'=>'Room functions deleted successfully',
                   //'result' => $license, 
                 ],200);
     }else{
         return response()->error([
                   'error' => 'error',
                   'message'=>'Invalid Room functions Data',
                   'result' => $id, 
                 ],422);
     }    
 }
 
 public function delete_vehicle_type(Request $request,$id){
    $room_functions = DB::table('vehicle_type')->find($id);
   
     if(!empty($room_functions)){
       
        DB::table('vehicle_type')->where('id',$id)->update( [ 'is_deleted' => 1 ]);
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
 
 
 public function school_status_update($id, Request $request){
        
        
        $school = Schools::find($id);
        if(!empty($school)) {
            $school->status = $request->input('status');
         
            $school->save();

                   return response()->success([
                          'success' => 'sucess',
                          'message'=>'School Status updated successfully',
                          'result' => $school, 
                        ],200);
        }else{
            return response()->success([
                          'success' => 'error',
                          'message'=>'Invalid School Data',
                          'result' => $school, 
                        ],422);

        }
    }

    public function registration_settings_update(Request $request){
        
        $registration_settings= RegistrationSettings::where('page','reg_link')->update(['link_url'=>$request->input('link_url')]);
  
          
          
          if($registration_settings) {
            
  
                     return response()->success([
                            'success' => 'sucess',
                            'message'=>'Regisration Url updated successfully',
                            'result' => $registration_settings, 
                          ],200);
          }else{
              return response()->success([
                            'success' => 'error',
                            'message'=>'Invalid Regisration Url',
                            'result' => $registration_settings, 
                          ],422);
  
          }
      }
      
      public function registration_url(){
          
          
           $registration = RegistrationSettings::where('page','reg_link')->first();
           
           if($registration) {
            
  
                     return response()->success([
                            'success' => 'sucess',
                            'message'=>'Display Registration Url',
                            'result' => $registration, 
                          ],200);
          }else{
              return response()->success([
                            'success' => 'error',
                            'message'=>"Unable to retrive url",
                            'result' => $registration, 
                          ],422);
  
          }
  
      }

      public function add_vehicle_brand(Request $request){


        $validator = Validator::make($request->all(), [
            'brand_name' => 'required',
        ]);
        
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
        
        return response()->validationError($data, 422);   
                   
        }else{
        
         $id= DB::table('vehicle_brand')->insertGetId([
            'brand_name' => $request->brand_name,
            'brand_name_arabic' => $request->brand_name_arabic,         
        ]);
        
        
        $result = DB::table('vehicle_brand')
          ->select('*')
          ->where('id', '=', $id)
          ->get();
        
        
        return response()->success([
            'success' => 'sucess',
            'message'=>'Added Vehicle type type',
            'result' => $result,
              ],200);
        
        
            
        }
        
        
        
        }
        
        public function get_vehicle_brand_with_id($id){
        
        if(empty($id)){
        
            return response()->success([
                'fail' => 'fail',
                'message'=>' ID is empty ',
                'result' => (Object) array(),
                  ],200);
        
        }else{
        
            $result = DB::table('vehicle_brand')
            ->where('id', '=', $id)
            ->where('vehicle_brand.is_deleted', '=',0)
            ->get();
        
        
            return response()->success([
                'success' => 'sucess',
                'message'=>'Data Successfully fetched',
                'result' => $result,
                  ],200);
        
        
        }
        
        }
        
        public function get_vehicle_brand_all(){
        
        
        $result = DB::table('vehicle_brand')
        ->where('vehicle_brand.is_deleted', '=',0)
        ->get();
        
        
        return response()->success([
            'success' => 'sucess',
            'message'=>'Data Successfully fetched',
            'result' => $result,
              ],200);
        
        
        
        }
        
        public function update_vehicle_brand(Request $request){
        
        
        $validator = Validator::make($request->all(), [
            'brand_name' => 'required',
            'brand_name_arabic' => 'required',
        ]);
        
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
        
            return response()->validationError($data, 422);   
                   
        }else{
        
        $id=$request->id;
        
        
        DB::table('vehicle_brand')->where('id', $id)->update(['brand_name' => $request->brand_name,'brand_name_arabic' =>$request->brand_name_arabic]);
        
        
        $result = DB::table('vehicle_brand')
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
        
        public function delete_vehicle_brand(Request $request,$id){
            $room_functions = DB::table('vehicle_brand')->find($id);
           
             if(!empty($room_functions)){
               
                DB::table('vehicle_brand')->where('id',$id)->update( [ 'is_deleted' => 1 ]);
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



         public function get_vehicle_purpose_all(){

              
        $result = DB::table('vehicle_purpose')
        ->get();
        
        
        return response()->success([
            'success' => 'sucess',
            'message'=>'Data Successfully fetched',
            'result' => $result,
              ],200);
        


         }


  public function add_vehicle(request $request){


                
        $validator = Validator::make($request->all(), [
            'vehicle_brand' => 'required',
            'vehicle_model' => 'required',
            'vehicle_type' => 'required',
            'vehicle_gear_type' => 'vehicle_gear_type',
            'vehicle_purpose' => 'required',
            'vehicle_registration_no' => 'required',
            'vehicle_chasis_no' => 'required',
            'vehicle_for_gender' => 'required',
            'vehicle_school_id' => 'required',
            'vehicle_usage_status' => 'required',
        ]);
        
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
        
        return response()->validationError($data, 422);   
                   
        }else{
        
         $id= DB::table('vehicle_brand')->insertGetId([
            'vehicle_brand' => $request->vehicle_brand,
            'vehicle_model' => $request->vehicle_model,         
            'vehicle_type' => $request->vehicle_type,         
            'vehicle_gear_type' => $request->vehicle_gear_type,         
            'vehicle_purpose' => $request->vehicle_purpose,         
            'vehicle_registration_no' => $request->vehicle_registration_no,         
            'vehicle_chasis_no' => $request->vehicle_chasis_no,         
            'vehicle_passenger_capacity' => $request->vehicle_passenger_capacity,         
            'vehicle_model_year' => $request->vehicle_model_year,         
            'vehicle_legal_status' => $request->vehicle_legal_status,         
            'vehicle_rented_from' => $request->vehicle_rented_from,         
            'vehicle_rented_to' => $request->vehicle_legal_status,         
            'vehicle_insurance_expiry_date' => $request->vehicle_insurance_expiry_date,         
            'vehicle_for_gender' => $request->vehicle_for_gender,         
            'vehicle_operational_status' => $request->vehicle_operational_status,         
            'vehicle_maintanance_scheduled_cycle' => $request->vehicle_maintanance_scheduled_cycle,         
            'vehicle_scheduled_maintanance' => $request->vehicle_scheduled_maintanance,         
            'vehicle_estimated_delay' => $request->vehicle_estimated_delay,         
            'vehicle_usage_status' => $request->vehicle_usage_status,         
            'vehicle_school_id' => $request->vehicle_school_id,         
        ]);
        
        
        $result = DB::table('vehicles')
          ->select('*')
          ->where('id', '=', $id)
          ->get();
        
        
        return response()->success([
            'success' => 'success',
            'message'=>'Added Vehicle ',
            'result' => $result,
              ],200);
        
        
            
        }


         }


         public function list_vehicles_by_schoolid(Request $request,$id){

            
        if(empty($id)){

            return response()->success([
                'fail' => 'fail',
                'message'=>'School ID is empty ',
                'result' => (Object) array(),
                  ],200);

        }else{

            $result = DB::table('vehicles')
            ->leftjoin('vehicle_brand', 'vehicle_brand.id', '=', 'vehicles.vehicle_brand')
            ->leftjoin('vehicle_type', 'vehicle_type.id', '=', 'vehicles.vehicle_type')
            ->leftjoin('vehicle_purpose', 'vehicle_purpose.id', '=', 'vehicles.vehicle_purpose')
            ->select('*','vehicles.id as id')
            ->where('vehicles.vehicle_school_id', '=', $id)
            ->where('vehicles.is_deleted', '=', 0)
            ->get();


            return response()->success([
                'success' => 'sucess',
                'message'=>'Datas Successfully fetched',
                'result' => $result,
                  ],200);


        }




         }

         public function get_vehicle_by_id(Request $request,$id){

            
            if(empty($id)){
    
                return response()->success([
                    'fail' => 'fail',
                    'message'=>'School ID is empty ',
                    'result' => (Object) array(),
                      ],200);
    
            }else{
    
                $result = DB::table('vehicles')
                ->leftjoin('vehicle_brand', 'vehicle_brand.id', '=', 'vehicles.vehicle_brand')
                ->leftjoin('vehicle_type', 'vehicle_type.id', '=', 'vehicles.vehicle_type')
                ->leftjoin('vehicle_purpose', 'vehicle_purpose.id', '=', 'vehicles.vehicle_purpose')
                ->select('*','vehicles.id as id')
                ->where('vehicles.is_deleted', '=', 0)
                ->where('vehicles.id', '=', $id)
                ->get();
    
    
                return response()->success([
                    'success' => 'sucess',
                    'message'=>'Datas Successfully fetched',
                    'result' => $result,
                      ],200);
    
    
            }
    
    
    
    
             }


             public function update_vehicle(Request $request){
        
        
                $validator = Validator::make($request->all(), [
                    'vehicle_brand' => 'required',
                    'vehicle_model' => 'required',
                    'vehicle_type' => 'required',
                    'vehicle_gear_type' => 'vehicle_gear_type',
                    'vehicle_purpose' => 'required',
                    'vehicle_registration_no' => 'required',
                    'vehicle_chasis_no' => 'required',
                    'vehicle_for_gender' => 'required',
                    'vehicle_school_id' => 'required',
                    'vehicle_usage_status' => 'required',
                ]);
                
                if ($validator->fails()) {
                    $messages = $validator->errors()->all();
                    $msg = $messages[0];
                    $data['msg'] = $msg;
                
                    return response()->validationError($data, 422);   
                           
                }else{
                
                $id=$request->id;
                
                
                DB::table('vehicles')->where('id', $id)
                ->update(
                ['vehicle_brand' => $request->vehicle_brand,
                'vehicle_model' => $request->vehicle_model,         
                'vehicle_type' => $request->vehicle_type, 
                'vehicle_gear_type' => $request->vehicle_gear_type,         
                'vehicle_purpose' => $request->vehicle_purpose,         
                'vehicle_registration_no' => $request->vehicle_registration_no,         
                'vehicle_chasis_no' => $request->vehicle_chasis_no,         
                'vehicle_passenger_capacity' => $request->vehicle_passenger_capacity,         
                'vehicle_model_year' => $request->vehicle_model_year,         
                'vehicle_legal_status' => $request->vehicle_legal_status,         
                'vehicle_rented_from' => $request->vehicle_rented_from,         
                'vehicle_rented_to' => $request->vehicle_legal_status,         
                'vehicle_insurance_expiry_date' => $request->vehicle_insurance_expiry_date,         
                'vehicle_for_gender' => $request->vehicle_for_gender,         
                'vehicle_operational_status' => $request->vehicle_operational_status,         
                'vehicle_maintanance_scheduled_cycle' => $request->vehicle_maintanance_scheduled_cycle,         
                'vehicle_scheduled_maintanance' => $request->vehicle_scheduled_maintanance,         
                'vehicle_estimated_delay' => $request->vehicle_estimated_delay,         
                'vehicle_usage_status' => $request->vehicle_usage_status,    
            
            ]);
                
                
                $result = DB::table('vehicles')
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
                public function delete_vehicle(Request $request,$id){
                    $room_functions = DB::table('vehicles')->find($id);
                   
                     if(!empty($room_functions)){
                       
                        DB::table('vehicles')->where('id',$id)->update( [ 'is_deleted' => 1 ]);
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
        

 public function add_circuit(request $request){


                
                    $validator = Validator::make($request->all(), [
                        'availability_for' => 'required',
                        'circuit_name' => 'required',
                        'circuit_max_capacity' => 'required',
                        'circuit_legal_capacity' => 'required',
                        'no_of_vehicles_can_used' => 'required',
                    
                    ]);
                    
                    if ($validator->fails()) {
                        $messages = $validator->errors()->all();
                        $msg = $messages[0];
                        $data['msg'] = $msg;
                    
                    return response()->validationError($data, 422);   
                               
                    }else{
                    
                     $id= DB::table('circuits')->insertGetId([
                        'circuit_function' => $request->circuit_function,
                        'availability_for' => $request->availability_for,         
                        'circuit_name' => $request->circuit_name,         
                        'circuit_max_capacity' => $request->circuit_max_capacity,         
                        'circuit_legal_capacity' => $request->circuit_legal_capacity,         
                        'no_of_vehicles_can_used' => $request->no_of_vehicles_can_used,         
                        'circuit_school_id' => $request->circuit_school_id,         
                        'circuit_status' => $request->circuit_status,    
                    ]);
                    
                    
                    $result = DB::table('circuits')
                      ->select('*')
                      ->where('id', '=', $id)
                      ->get();
                    
                    
                    return response()->success([
                        'success' => 'success',
                        'message'=>'Added Circuit',
                        'result' => $result,
                          ],200);
                    
                    
                        
                    }
            
            
                     }

public function list_circuit_by_schoolid(Request $request,$id){

            
        if(empty($id)){

            return response()->success([
                'fail' => 'fail',
                'message'=>'Circuit ID is empty ',
                'result' => (Object) array(),
                  ],200);

        }else{

            $result = DB::table('circuits')
            ->where('circuits.circuit_school_id', '=', $id)
            ->where('circuits.is_deleted', '=', 0)
            ->get();


            return response()->success([
                'success' => 'sucess',
                'message'=>'Circuit Datas Successfully fetched',
                'result' => $result,
                  ],200);


        }




         }

         public function get_circuit_by_id(Request $request,$id){

            
            if(empty($id)){
    
                return response()->success([
                    'fail' => 'fail',
                    'message'=>'Circuit ID is empty',
                    'result' => (Object) array(),
                      ],200);
    
            }else{
    
                $result = DB::table('circuits')
                ->where('circuits.id', '=', $id)
                ->where('circuits.is_deleted', '=', 0)
                ->get();
    
                return response()->success([
                    'success' => 'sucess',
                    'message'=>'Datas Successfully fetched',
                    'result' => $result,
                      ],200);
    
    
            }
        
             }

             public function update_circuit(Request $request){
        
        
                $validator = Validator::make($request->all(), [
                    'availability_for' => 'required',
                    'circuit_name' => 'required',
                    'circuit_max_capacity' => 'required',
                    'circuit_legal_capacity' => 'required',
                    'no_of_vehicles_can_used' => 'required',
                ]);
                
                if ($validator->fails()) {
                    $messages = $validator->errors()->all();
                    $msg = $messages[0];
                    $data['msg'] = $msg;
                
                    return response()->validationError($data, 422);   
                           
                }else{
                
                $id=$request->id;
                
                
                DB::table('circuits')->where('id', $id)
                ->update([

                'circuit_function' => $request->circuit_function,
                'availability_for' => $request->availability_for,         
                'circuit_name' => $request->circuit_name,         
                'circuit_max_capacity' => $request->circuit_max_capacity,         
                'circuit_legal_capacity' => $request->circuit_legal_capacity,         
                'no_of_vehicles_can_used' => $request->no_of_vehicles_can_used,                 
                'circuit_status' => $request->circuit_status,    
            
            ]);
                
                
                $result = DB::table('circuits')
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

                public function delete_circuit(Request $request,$id){
                    $data = DB::table('circuits')->find($id);
                   
                     if(!empty($data)){
                       
                        DB::table('circuits')->where('id',$id)->update( [ 'is_deleted' => 1 ]);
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
				 
	 public function resources_list(Request $request){
        
        $all_resources = Resources::all();
        

        
        
        if(count($all_resources) > 0){
            return response()->success([
                          'success' => 'sucess',
                          'message'=>'Resources list',
                          'result' => $all_resources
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
