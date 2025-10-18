<?php



namespace App\Http\Controllers\SuperAdmin;



use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\LicenseType;

use App\Models\SubLicenseLevelone;

use App\Models\SubLicenseLevelTwo;

use App\Models\SubLicenseLevelThree;

use App\Models\SubscriptionPlan;

use Illuminate\Support\Facades\Response;

use Validator;

use Image;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Storage;



class LicenseController extends Controller

{

    public function license_add(Request $request){



        $validator = Validator::make($request->all(), [

            'name' => 'required|string',

            'gender' => 'required',

            'schools_id' => 'required|int',

            'image' => 'required|mimes:png,jpg,jpeg|max:200000000'

            

        ]);

         

        if($validator->fails()) {

            $result = $validator->messages();

            return response()->validationError($result, 422);

        }

        

        $licence = new LicenseType;

        if($request->hasFile('image')){

               $imageName = time().'.'.$request->image->extension(); 

                $request->image->storeAs('public/license', $imageName);

                $licence->image = 'license/'.$imageName;

            }

     

        $licence->name = $request->input('name');

         $licence->name_arabic = $request->input('name_arabic');

        $licence->gender = $request->input('gender');

        $licence->schools_id = $request->input('schools_id');

        if(isset($request->description)){

            $licence->description = $request->description;

        }
        
    
        if(isset($request->registration_status)){

            $licence->registration_status = $request->registration_status;

        }

        $licence->save();

        

        $get_license = LicenseType::find($licence->id);

        // $con = "data:image/png;base64,";

        // if(!empty($get_license->image)){

        //     $img = base64_encode($get_license->image);

        //     $get_license->image = $con.$img;

        // }else{

        //     $get_license->image = '';

        // }



        return response()->success([

                      'success' => 'sucess',

                      'message'=>'Licence added successfully',

                      'result' => $get_license, 

                    ],200);



    }



    public function license_update(Request $request,$id){

        $id=$request->id;

        $license = LicenseType::find($id);
        

        $validator = Validator::make($request->all(), [

            'name' => 'required|string',

            'gender' => 'required',

            'schools_id' => 'required|int',

            'image' => 'nullable|mimes:png,jpg,jpeg|max:200000000'

        ]);

         

        if($validator->fails()) {

            $result = $validator->messages();

            return response()->validationError($result, 422);

        }

        if(empty($license)){

            return response()->error([

                      'error' => 'error',

                      'message'=>'Not found',

                      'result' => $id, 

                    ],404);

        }

        if(!empty($license)){

             if($request->hasFile('image')){

              

                Storage::delete('/public/'.$license->getAttributes()['image']);

                $imageName = time().'.'.$request->image->extension(); 

                $request->image->storeAs('public/license', $imageName);

                $license->image = 'license/'.$imageName;

            }

            

            $license->name = $request->input('name');

            $license->name_arabic = $request->input('name_arabic');

            $license->gender = $request->input('gender');

            $license->schools_id = $request->input('schools_id');

            if(isset($request->description)){

                $license->description = $request->description;

            }

            if(isset($request->registration_status)){

                $license->registration_status = $request->registration_status;

            }

            $license->save();

            

            $get_license = LicenseType::find($id);

            // if(!empty($get_license->image)){

            //     $img = base64_encode($get_license->image);

            //     $con = "data:image/png;base64,";

            //     $get_license->image = $con.$img;

            // }else{

            //     $get_license->image = '';

            // }

            return response()->success([

                      'success' => 'sucess',

                      'message'=>'Licence updated successfully',

                      'result' => $get_license, 

                    ],200);



        }else{

            return response()->error([

                      'error' => 'error',

                      'message'=>'Invalid data',

                      'result' => $id,

                    ],404);



        }



    }





    public function license_destroy(Request $request,$id){

       $license = LicenseType::find($id);

        // dd($license);

        if(!empty($license)){

           // $license->delete();

             LicenseType::where('id',$id)->update( [ 'deleted_status' => 1 ]);

            return response()->success([

                      'success' => 'sucess',

                      'message'=>'Licence deleted successfully',

                      //'result' => $license, 

                    ],200);

        }else{

            return response()->error([

                      'error' => 'error',

                      'message'=>'Invalid Licence Data',

                      'result' => $id, 

                    ],422);

        }    

    }

    

    public function get_license_lists($school_id = null){  

        if(!empty($school_id)){

            $all_license = LicenseType::whereNotNull('schools_id')->whereNull('parent_id')->where('schools_id',$school_id)->where('deleted_status',0)->get();

        }else{

            $all_license = LicenseType::whereNull('parent_id')->where('deleted_status',0)->get();

        }



        

        if($all_license){

           

            return response()->success([

                          'success' => 'success',

                          'message'=>'License list found',

                          'result' => $all_license

                    ],200);

        }else{

            return response()->error([

                       'error' => 'true',

                       'result' => (Object) array(), 

                       'message' => 'Not Found'

                   ], 404);

        }

    }

     public function get_license_lists_paginate($school_id = null,Request $request)
     {

            if(!empty($school_id)){

                $all_license = LicenseType::whereNotNull('schools_id')->whereNull('parent_id')->where('schools_id',$school_id)
                ->where('deleted_status',0);

            }else if($school_id == 0){
                $all_license = LicenseType::select("schools.name as school_name","license_types.name","license_types.registration_status")
                ->join("schools","schools.id", "license_types.schools_id")->whereNotNull('schools_id')->whereNull('parent_id')->where('deleted_status',0);
            }
            else
            {
                $all_license = LicenseType::whereNull('parent_id')->where('deleted_status',0);
            }

            if($request->has('sortby') && $request->sortby)
            {
                if($request->sortby == 1)
                {
                    $all_license = $all_license->orderby('license_types.name' , 'asc');
                }
                else if($request->sortby == 2)
                {
                    $all_license = $all_license->orderby('license_types.name' , 'desc');
                }
                else
                {
                    $all_license = $all_license->latest('license_types.id');
                }
            }
            

            if($request->has('q') && $request->q)
            {
                $all_license = $all_license->where('license_types.name' , 'LIKE' , "%$request->q%");
            }        

            if($request->has('status') )
            {
            
                    $all_license = $all_license->where("registration_status",$request->status);
            
            }

            $pagesize = ($request->has('page_size') && $request->page_size) ? $request->page_size : 10;

        if($all_license){

           

            return response()->success([

                          'success' => 'success',

                          'message'=>'License list found',

                          'result' => $all_license->paginate($pagesize)

                    ],200);

        }else{

            return response()->error([

                       'error' => 'true',

                       'result' => (Object) array(), 

                       'message' => 'Not Found'

                   ], 404);

        }

    }

    

    public function get_main_license($school_id = null){

        if(!empty($school_id)){

            $all_license = LicenseType::select('id','name','image')->whereNull('parent_id')->whereNotNull('schools_id')->where('schools_id',$school_id)->where('deleted_status',0)->get();

        }else{

            $all_license = LicenseType::select('id','name','image')->whereNull('parent_id')->where('deleted_status',0)->get();

        }



        

        if(!$all_license->isEmpty()){

            return response()->success([

                          'success' => 'sucess',

                          'message'=>'License list found',

                          'result' => $all_license

                    ],200);

        }else{

            return response()->error([

                       'error' => 'true',

                       'result' => (Object) array(), 

                       'message' => 'Not Found'

                   ], 404);

        }

    }

    

    public function get_license($id=null,$schools_id=null){

        //$license = LicenseType::where('id',$id)->where('schools_id',$schools_id)->get();

        $license = LicenseType::find($id);

        if(!empty($license)){

            // if(!empty($license->image)){

            //     $img = base64_encode($license->image);

            //     $con = "data:image/png;base64,";

            //     $license->image = $con.$img;

            // }

            return response()->success([

                          'success' => 'success',

                          'message'=>'License info',

                          'result' => $license

                        ],200);

        }else{

            return response()->error([

                       'error' => 'true',

                       'result' => (Object) array(), 

                       'message' => 'Not Found'

                   ], 404);

        }

        

    }

    

    // sub license

    public function sublicense_add(Request $request){

        $validator = Validator::make($request->all(), [

            'name' => 'required|string',

            'license_type_id' => 'required',

            'schools_id' => 'required',

            'image' => 'required|mimes:png,jpg,jpeg|max:2000'

        ]);

        

        if($validator->fails()) {

            $result = $validator->messages();

            return response()->validationError($result, 422);

        }

        

        $licence = new LicenseType;

        

        if($request->hasFile('image')){

                $imageName = time().'.'.$request->image->extension(); 

                $request->image->storeAs('public/license', $imageName);

                $licence->image = 'license/'.$imageName;

            }

        $licence->name = $request->input('name');

        $licence->schools_id = $request->input('schools_id');

        $licence->parent_id = $request->input('license_type_id');

        if(isset($request->description)){

            $licence->description = $request->description;

        }

        $licence->save();

        

        $get_license = LicenseType::find($licence->id);

        

        

        return response()->success([

                      'success' => 'sucess',

                      'message'=>'Sub Licence added successfully',

                      'result' => $get_license, 

                    ],200);

        

        

    }

    

    public function sublicense_update(Request $request,$id){



        $license = LicenseType::find($id);

        if(empty($license)){

            return response()->error([

                      'error' => 'error',

                      'message'=>'Not found',

                      'result' => $id, 

                    ],404);

        }

        $validator = Validator::make($request->all(), [

            'name' => 'required|string',

            'license_type_id' => 'required|int',

            'schools_id' => 'required',

            'image' => 'nullable|mimes:png,jpg,jpeg|max:2000'

        ]);

         

        if($validator->fails()) {

            $result = $validator->messages();

            return response()->validationError($result, 422);

        }

        if(!empty($license)){

           

            if($request->hasFile('image')){

              

                Storage::delete('/public/'.$license->getAttributes()['image']);

                $imageName = time().'.'.$request->image->extension(); 

                $request->image->storeAs('public/license', $imageName);

                $license->image = 'license/'.$imageName;

            }

            $license->name = $request->input('name');

            $license->schools_id = $request->input('schools_id');

            $license->parent_id = $request->input('license_type_id');

            if(isset($request->description)){

                $license->description = $request->description;

            }

            $license->save();

            

            $get_license = LicenseType::find($id);

            

            return response()->success([

                      'success' => 'sucess',

                      'message'=>'Sub Licence updated successfully',

                      'result' => $get_license, 

                    ],200);



        }else{

            return response()->error([

                      'error' => 'error',

                      'message'=>'Invalid data',

                      'result' => $id,

                    ],404);



        }

    }

    

    public function sublicense_destroy(Request $request,$id){

       $license = LicenseType::find($id);



        // dd($license);

        if(!empty($license)){

          // $license->delete();

          LicenseType::where('id',$id)->update( [ 'deleted_status' => 1 ]);

            return response()->success([

                      'success' => 'sucess',

                      'message'=>'Sub Licence deleted successfully',

                   //   'result' => $license, 

                    ],200);

        }else{

            return response()->error([

                      'error' => 'error',

                      'message'=>'Invalid Licence Data',

                      'result' => $id, 

                    ],422);

        }    

    }

    

    // sublicense level 1 starts

    public function addsublicense_lv_one(Request $request){

        $validator = Validator::make($request->all(), [

            'name' => 'required|string',

            'parent_id' => 'required|int',

            'license_type_id' => 'required|int',

            'image' => 'mimes:png,jpg,jpeg|max:2000'

        ]);

        

        if($validator->fails()) {

            $result = $validator->messages();

            return response()->validationError($result, 422);

        }

        $sub_license_one = new SubLicenseLevelone;

        if($request->hasFile('image')){

              

               

                $imageName = time().'.'.$request->image->extension(); 

                $request->image->storeAs('public/license', $imageName);

                $sub_license_one->image = 'license/'.$imageName;

            }

        $sub_license_one->name = $request->name;

        $sub_license_one->parent_id = $request->parent_id;

        $sub_license_one->schools_id = $request->schools_id;

        $sub_license_one->license_type_id = $request->license_type_id;

        if(isset($request->description)){

            $sub_license_one->description = $request->description;

        }

        $sub_license_one->save();

        

        $get_license = SubLicenseLevelone::find($sub_license_one->id);

       

        

        return response()->success([

                      'success' => 'sucess',

                      'message'=>'SubLicense added successfully',

                      'result' => $get_license, 

                    ],200);



    }



    public function update_sublicense_one($id,Request $request){

        $validator = Validator::make($request->all(), [

            'name' => 'required|string',

            'parent_id' => 'required|int',

            'license_type_id' => 'required|int',

            //'image' => 'nullable|mimes:png,jpg,jpeg|max:2000'

        ]);

        

        if($validator->fails()) {

            $result = $validator->messages();

            return response()->validationError($result, 422);

        }



          

        $validator_image = Validator::make($request->all(), [

            'image' => 'mimes:png,jpg,jpeg|max:2000'

        ]);

       

        $sub_license_one = SubLicenseLevelone::find($id);

        

        if(empty($sub_license_one)){

            return response()->error([

                      'error' => 'error',

                      'message'=>'Not found',

                      'result' => $id, 

                    ],404);

        }

        if(!empty($sub_license_one)){

           

             if($request->hasFile('image')){

              

                Storage::delete('/public/'.$sub_license_one->getAttributes()['image']);

                $imageName = time().'.'.$request->image->extension(); 

                $request->image->storeAs('public/license', $imageName);

                $sub_license_one->image = 'license/'.$imageName;

            }

            $sub_license_one->name = $request->name;

            $sub_license_one->parent_id = $request->parent_id;

            $sub_license_one->license_type_id = $request->license_type_id;

            if(isset($request->description)){

                $sub_license_one->description = $request->description;

            }

            $sub_license_one->save();

            

            $get_license = SubLicenseLevelone::find($sub_license_one->id);

           

            return response()->success([

                          'success' => 'sucess',

                          'message'=>'SubLicense updated successfully',

                          'result' => $get_license, 

                        ],200);



        }else{

            return response()->success([

                          'error' => 'error',

                          'message'=>'Invalid SubLicense data',

                          'result' => $id, 

                        ],422);

        }

    }



    public function sublicense_one_destroy($id,Request $request){

       $license = SubLicenseLevelone::where('id',$id)->update( [ 'deleted_status' => 1 ]);

      

        if(!empty($license)){

            //$license->delete();

            return response()->success([

                      'success' => 'sucess',

                      'message'=>'SubLicence deleted successfully',

                      //'result' => $license, 

                    ],200);

        }else{

            return response()->error([

                      'error' => 'error',

                      'message'=>'Invalid Licence Data',

                      'result' => $id, 

                    ],422);

        }    

    }



    // sublicense level 2 starts

    public function add_sublicense_lv_two(Request $request){

        $validator = Validator::make($request->all(), [

            'name' => 'required|string',

            'parent_id' => 'required|int',

            'license_type_id' => 'required|int',

            'sublicense_level_1_id' => 'required|int',

            'image' => 'mimes:png,jpg,jpeg|max:2000'

            

        ]);

        // dd($request->all());

        if($validator->fails()) {

            $result = $validator->messages();

            return response()->validationError($result, 422);

        }

        $sublicense_two = new SubLicenseLevelTwo;

        

         if($request->hasFile('image')){

               

                $imageName = time().'.'.$request->image->extension(); 

                $request->image->storeAs('public/license', $imageName);

                $sublicense_two->image = 'license/'.$imageName;

            }

        $sublicense_two->name = $request->input('name');

        $sublicense_two->parent_id = $request->input('parent_id');

        $sublicense_two->license_type_id = $request->input('license_type_id');

        $sublicense_two->schools_id = $request->input('schools_id');

        $sublicense_two->sublicense_level_1_id = $request->input('sublicense_level_1_id');

        if(isset($request->description)){

            $sublicense_two->description = $request->description;

        }

        $sublicense_two->save();

        

        $get_license = SubLicenseLevelTwo::find($sublicense_two->id);

        



        return response()->success([

                      'success' => 'sucess',

                      'message'=>'SubLicence level 2 added successfully',

                      'result' => $get_license, 

                    ],200);



    }

    

    public function update_sublicense_two(Request $request,$id){

        $sub_license_two = SubLicenseLevelTwo::find($id);

        $validator = Validator::make($request->all(), [

            'name' => 'required|string',

            'parent_id' => 'required|int',

            'license_type_id' => 'required|int',

            'sublicense_level_1_id' => 'required|int',

          //  'image' => 'mimes:png,jpg,jpeg|max:2000'

        ]);

        // dd($request->all());

        if($validator->fails()) {

            $result = $validator->messages();

            return response()->validationError($result, 422);

        }



        

        $validator_image = Validator::make($request->all(), [

            'image' => 'mimes:png,jpg,jpeg|max:2000'

        ]);

        

        if($request->hasfile('image')){

            

            if($validator_image->fails()) {

            $result = $validator_image->messages();

            return response()->validationError($result, 422);

            }

  

        }

        



        if(empty($sub_license_two)){

            return response()->error([

                      'error' => 'error',

                      'message'=>'Not found',

                      'result' => $id, 

                    ],404);

        }

        if(!empty($sub_license_two)){

           

            if($request->hasFile('image')){

                Storage::delete('/public/'.$sub_license_two->getAttributes()['image']);

                $imageName = time().'.'.$request->image->extension(); 

                $request->image->storeAs('public/license', $imageName);

                $sub_license_two->image = 'license/'.$imageName;

            }

            $sub_license_two->name = $request->name;

            $sub_license_two->parent_id = $request->parent_id;

            $sub_license_two->license_type_id = $request->license_type_id;

            $sub_license_two->sublicense_level_1_id = $request->input('sublicense_level_1_id');

            if(isset($request->description)){

                $sub_license_two->description = $request->description;

            }

            $sub_license_two->save();

            

            $get_license = SubLicenseLevelTwo::find($sub_license_two->id);

           

            return response()->success([

                          'success' => 'sucess',

                          'message'=>'SubLicense updated successfully',

                          'result' => $get_license, 

                        ],200);



        }else{

            return response()->success([

                          'error' => 'error',

                          'message'=>'Invalid SubLicense data',

                          'result' => $id, 

                        ],422);

        }

    }



    public function sublicense_two_destroy($id,Request $request){

       $sub_license_two = SubLicenseLevelTwo:: where('id',$id)->update( [ 'deleted_status' => 1 ]);

        if(!empty($sub_license_two)){

          //  $sub_license_two->delete();

            return response()->success([

                      'success' => 'sucess',

                      'message'=>'SubLicence deleted successfully',

                     // 'result' => $sub_license_two, 

                    ],200);

        }else{

            return response()->error([

                      'error' => 'error',

                      'message'=>'Invalid Licence Data',

                      'result' => $id, 

                    ],422);

        }    

    }

    

    public function sublicense_add_lv_three(Request $request){

        $validator = Validator::make($request->all(), [

            'name' => 'required|string',

            'parent_id' => 'required|int',

            'license_type_id' => 'required|int',

            'sublicense_level_1_id' => 'required|int',

            'sublicense_level_2_id' => 'required|int',

            'image' => 'mimes:png,jpg,jpeg|max:2000'

        ]);

        // dd($request->all());

        if($validator->fails()) {

            $result = $validator->messages();

            return response()->validationError($result, 422);

        }

        $sublicense_three = new SubLicenseLevelThree;

        

        if($request->hasFile('image')){

                

                $imageName = time().'.'.$request->image->extension(); 

                $request->image->storeAs('public/license', $imageName);

                $sublicense_three->image = 'license/'.$imageName;

            }

        $sublicense_three->name = $request->input('name');

        $sublicense_three->parent_id = $request->input('parent_id');

        $sublicense_three->license_type_id = $request->input('license_type_id');

        $sublicense_three->sublicense_level_1_id = $request->input('sublicense_level_1_id');

        $sublicense_three->sublicense_level_2_id = $request->input('sublicense_level_2_id');

        $sublicense_three->schools_id = $request->input('schools_id');

        if(isset($request->description)){

            $sublicense_three->description = $request->description;

        }

        $sublicense_three->save();

        

        $get_license = SubLicenseLevelThree::find($sublicense_three->id);

        



        return response()->success([

                      'success' => 'sucess',

                      'message'=>'SubLicence level 3 added successfully',

                      'result' => $get_license, 

                    ],200);



    }

    

    public function sublicense_update_lv_three(Request $request,$id){

        $validator = Validator::make($request->all(), [

            'name' => 'required|string',

            'parent_id' => 'required|int',

            'license_type_id' => 'required|int',

            'sublicense_level_1_id' => 'required|int',

            'sublicense_level_2_id' => 'required|int',

            //'image' => 'mimes:png,jpg,jpeg|max:2000'

        ]);

        // dd($request->all());



        





        if($validator->fails()) {

            $result = $validator->messages();

            return response()->validationError($result, 422);

        }



        $validator_image = Validator::make($request->all(), [

            'image' => 'mimes:png,jpg,jpeg|max:2000'

        ]);

        

        if($request->hasfile('image')){

            

            if($validator_image->fails()) {

            $result = $validator_image->messages();

            return response()->validationError($result, 422);

            }

  

        }

        

   

        $sublicense_three = SubLicenseLevelThree::find($id);

        if(empty($sublicense_three)){

            return response()->error([

                      'error' => 'error',

                      'message'=>'Not found',

                      'result' => $id, 

                    ],404);

        }

       

        if($request->hasFile('image')){

                Storage::delete('/public/'.$sublicense_three->getAttributes()['image']);

                $imageName = time().'.'.$request->image->extension(); 

                $request->image->storeAs('public/license', $imageName);

                $sublicense_three->image = 'license/'.$imageName;

            }

        $sublicense_three->name = $request->input('name');

        $sublicense_three->parent_id = $request->input('parent_id');

        $sublicense_three->license_type_id = $request->input('license_type_id');

        $sublicense_three->sublicense_level_1_id = $request->input('sublicense_level_1_id');

        $sublicense_three->sublicense_level_2_id = $request->input('sublicense_level_2_id');

        if(isset($request->description)){

            $sublicense_three->description = $request->description;

        }

        $sublicense_three->save();

        

        $get_license = SubLicenseLevelThree::find($sublicense_three->id);

       



        return response()->success([

                      'success' => 'sucess',

                      'message'=>'SubLicence level 3 added successfully',

                      'result' => $get_license, 

                    ],200);



    }

    

    public function sublicense_three_destroy(Request $request,$id){

        $sublicense_three = SubLicenseLevelThree::where('id',$id)->update( [ 'deleted_status' => 1 ]);

        if(!empty($sublicense_three)){

           // $sublicense_three->delete();

            return response()->success([

                      'success' => 'sucess',

                      'message'=>'SubLicence deleted successfully',

                      //'result' => $sublicense_three, 

                    ],200);

        }else{

            return response()->error([

                      'error' => 'error',

                      'message'=>'Invalid Licence Data',

                      'result' => $id, 

                    ],422);

        }  

    }

    

    public function all_sub_license_lists($school_id,Request $request)
    {  
        if($school_id)
        {
            $all_sub_license = DB::table('license_types as a')
            ->select('a.*','b.name as main_license')
            ->leftjoin('license_types as b','b.id','=','a.parent_id')
            ->whereNotNull('a.parent_id')
            ->whereNotNull('a.schools_id')
            ->where('a.schools_id',$school_id)
            ->where('a.deleted_status',0);
        }
        else
        {
            $all_sub_license = DB::table('license_types as a')
            ->select('a.*', "schools.name as school_name", 'b.name as main_license')
            ->leftjoin('license_types as b','b.id','=','a.parent_id')
            ->join("schools", 'schools.id', 'a.schools_id')
            ->whereNotNull('a.parent_id')
            ->whereNotNull('a.schools_id')
            ->where('a.deleted_status',0);
        }


        if($request->has('sortby') && $request->sortby)
        {
            if($request->sortby == 1)
            {
                $all_sub_license = $all_sub_license->orderby('name','asc');
            }
            else if($request->sortby == 2)
            {
                $all_sub_license = $all_sub_license->orderby('name','desc');
            }
        }
        else
        {
            $all_sub_license = $all_sub_license->latest('id');
        }
        

        if($request->has('q') && $request->q)
        {
            $all_sub_license = $all_sub_license->where(function($condition)
            {
                $request = request();
                $condition->where('a.name' , 'LIKE' , "%$request->q%")->orwhere('b.name' , 'LIKE' , "%$request->q%");
            });
        }


        if($request->has('registration_status'))
        {            
            $all_sub_license = $all_sub_license->where('a.registration_status', $request->registration_status);               
        }

        $all_sub_license = $all_sub_license->paginate($request->has('page_size') && $request->page_size ? $request->page_size : 10);

        if(!$all_sub_license->isEmpty()){

            foreach($all_sub_license as $m => $license){

                if(!empty($license->image))
                {
                    $all_sub_license[$m]->image = env('ASSET_URL') .'/storage/'.$license->image; 
                }

            }

            return response()->success([

                          'success' => 'success',

                          'message'=>'List found',

                          'result' => $all_sub_license

                        ],200);

        }else{

            

            return response()->error([

                       'error' => 'true',

                       'result' => (Object) array(), 

                       'message' => 'Not Found'

                   ], 404);

        }

    }

    

    

    public function get_sub_license_lists($license_id){

        $all_sub_license = LicenseType::whereNotNull('parent_id')->where('parent_id',$license_id)->where('deleted_status',0)->where('deleted_status',0)->orderBy('id','asc')->get();

        if(!$all_sub_license->isEmpty()){

            // foreach($all_sub_license as $m => $license){

                // if(!empty($license->image)){

                //     // $img = base64_encode($license->image);

                //     // $con = "data:image/png;base64,";

                //     $all_sub_license[$m]->image = $con.$img;

                // }

            // }

            $subscription_plans = SubscriptionPlan::where('sub_license_id',$all_sub_license[0]->id)

                                                    ->whereNull('sub_license_lv1_id')

                                                    ->whereNull('sub_license_lv2_id')

                                                    ->whereNull('sub_license_lv3_id')->get();

            $data = [

                        'sub_license_list' => $all_sub_license,

                        'plans' => $subscription_plans,

                    ];

            

            return response()->success([

                          'success' => 'success',

                          'message'=>'List found',

                          'result' => $data

                        ],200);

        }else{

            

            return response()->error([

                       'error' => 'true',

                       'result' => (Object) array(), 

                       'message' => 'Empty'

                   ], 200);

        }

        

    }

    

    public function get_sub_license_id($id){

        $get_sub_license = LicenseType::whereNotNull('parent_id')->where('id',$id)->where('deleted_status',0)->first();

        if(!empty($get_sub_license)){

            // if(!empty($get_sub_license->image)){

            //     $img = base64_encode($get_sub_license->image);

            //     $con = "data:image/png;base64,";

            //     $get_sub_license->image = $con.$img;

            // }else{

            //     $get_sub_license->image = '';

            // }

            

            return response()->success([

                          'success' => 'sucess',

                          'message'=>'Sub license info',

                          'result' => $get_sub_license

                        ],200); 

        }else{

            return response()->error([

                       'error' => 'true',

                       'result' => (Object) array(), 

                       'message' => 'Not Found'

                   ], 200);

        }

        

    }

    

    public function get_sublicense_level_one($sub_license_id){

        $all_sub_license_lv1 = SubLicenseLevelone::whereNotNull('license_type_id')->where('license_type_id',$sub_license_id)->where('deleted_status',0)->orderBy('id','asc')->get();

        

        if(!$all_sub_license_lv1->isEmpty()){

            // foreach($all_sub_license_lv1 as $m => $license){

            //     if(!empty($license->image)){

            //         $img = base64_encode($license->image);

            //         $con = "data:image/png;base64,";

            //         $all_sub_license_lv1[$m]->image = $con.$img;

            //     }

            // }

            

            $subscription_plans = SubscriptionPlan::where('sub_license_lv1_id',$all_sub_license_lv1[0]->id)

                                                    ->whereNull('sub_license_lv2_id')

                                                    ->whereNull('sub_license_lv3_id')->orderBy('id','asc')->get();

            

            $data = ['sub_license_lv1' => $all_sub_license_lv1,

                     'plans' => $subscription_plans];

            

            return response()->success([

                          'success' => 'sucess',

                          'message'=>'List found',

                          'result' => $data

                        ],200);

        }else{

            $subscription_plans = SubscriptionPlan::where('sub_license_id',$sub_license_id)

                                                    ->whereNull('sub_license_lv1_id')

                                                    ->whereNull('sub_license_lv2_id')

                                                    ->whereNull('sub_license_lv3_id')->orderBy('id','asc')->get();

            

            if(!$subscription_plans->isEmpty()){

                $data = ['sub_license_lv1' => $all_sub_license_lv1,

                     'plans' => $subscription_plans];

            

                return response()->success([

                              'success' => 'sucess',

                              'message'=>'List found',

                              'result' => $data

                            ],200);

            }else{

                return response()->error([

                       'error' => 'true',

                       'result' => (Object) array(), 

                       'message' => 'Not Found'

                   ], 200);

            }

            

        }

        

    }

    

    public function get_sublicense_level1($id){

        $sub_license_level1 = SubLicenseLevelone::find($id);

        if(!empty($sub_license_level1)){

            // if(!empty($sub_license_level1->image)){

            //     $img = base64_encode($sub_license_level1->image);

            //     $con = "data:image/png;base64,";

            //     $sub_license_level1->image = $con.$img;

            // }else{

            //     $sub_license_level1->image = '';

            // }

            return response()->success([

                          'success' => 'sucess',

                          'message'=>'Sub license level 1',

                          'result' => $sub_license_level1

                        ],200);

        }else{

            return response()->error([

                       'error' => 'true',

                       'result' => (Object) array(), 

                       'message' => 'Not Found'

                   ], 200);

        }

    }

    

    public function get_sublicense_level2($id){

        $sub_license_level2 = SubLicenseLevelTwo::find($id);

        if(!empty($sub_license_level2)){

            // if(!empty($sub_license_level2->image)){

            //     $img = base64_encode($sub_license_level2->image);

            //     $con = "data:image/png;base64,";

            //     $sub_license_level2->image = $con.$img;

            // }else{

            //     $sub_license_level2->image = '';

            // }

            return response()->success([

                          'success' => 'sucess',

                          'message'=>'Sub license level 2',

                          'result' => $sub_license_level2

                        ],200);

        }else{

            return response()->error([

                       'error' => 'true',

                       'result' => (Object) array(), 

                       'message' => 'Not Found'

                   ], 404);

        }

    }

    

    public function get_sublicense_level_two($sublicense_level_1_id){

        $all_sub_license_lv2 = SubLicenseLevelTwo::whereNotNull('sublicense_level_1_id')->where('sublicense_level_1_id',$sublicense_level_1_id)->where('deleted_status',0)->orderBy('id','asc')->get();

        if(!$all_sub_license_lv2->isEmpty()){

            // foreach($all_sub_license_lv2 as $m => $license){

            //     if(!empty($license->image)){

            //         $img = base64_encode($license->image);

            //         $con = "data:image/png;base64,";

            //         $all_sub_license_lv2[$m]->image = $con.$img;

            //     }

            // }

            $subscription_plans = SubscriptionPlan::where('sub_license_lv2_id',$all_sub_license_lv2[0]->id)

                                                    ->whereNull('sub_license_lv3_id')

                                                    ->orderBy('id','asc')->get();

            

            $data = ['sub_license_lv2' => $all_sub_license_lv2,

                     'plans' => $subscription_plans];

                     

            return response()->success([

                          'success' => 'sucess',

                          'message'=>'List found',

                          'result' => $data

                        ],200);

        }else{

            $subscription_plans = SubscriptionPlan::where('sub_license_lv1_id',$sublicense_level_1_id)

                                                    ->whereNull('sub_license_lv2_id')

                                                    ->whereNull('sub_license_lv3_id')->orderBy('id','asc')->get();

            if(!$subscription_plans->isEmpty()){

                $data = ['sub_license_lv2' => $all_sub_license_lv2,

                     'plans' => $subscription_plans];

                     

            return response()->success([

                          'success' => 'sucess',

                          'message'=>'List found',

                          'result' => $data

                        ],200);

            }else{

                return response()->error([

                       'error' => 'true',

                       'result' => (Object) array(), 

                       'message' => 'Not Found'

                   ], 200);

            }

            

            

        }

    }

    

    public function get_sublicense_level_three($sublicense_level_2_id){

        $all_sub_license_lv3 = SubLicenseLevelThree::whereNotNull('sublicense_level_2_id')->where('sublicense_level_2_id',$sublicense_level_2_id)->where('deleted_status',0)->orderBy('id','asc')->get();

        if(!$all_sub_license_lv3->isEmpty()){

            // foreach($all_sub_license_lv3 as $m => $license){

            //     if(!empty($license->image)){

            //         $img = base64_encode($license->image);

            //         $con = "data:image/png;base64,";

            //         $all_sub_license_lv3[$m]->image = $con.$img;

            //     }

            // }

           

            $subscription_plans = SubscriptionPlan::where('sub_license_lv3_id',$all_sub_license_lv3[0]->id)

                                                    ->orderBy('id','asc')->get();

            

            $data = ['sub_license_lv3' => $all_sub_license_lv3,

                     'plans' => $subscription_plans];

                     

            return response()->success([

                          'success' => 'success',

                          'message'=>'List found',

                          'result' => $data

                        ],200);

        }else{

            $subscription_plans = SubscriptionPlan::where('sub_license_lv2_id',$sublicense_level_2_id)

                                                    ->whereNull('sub_license_lv3_id')->orderBy('id','asc')->get();

            if(!$subscription_plans->isEmpty()){

                $data = ['sub_license_lv3' => $all_sub_license_lv3,

                        'plans' => $subscription_plans];

                return response()->success([

                          'success' => 'success',

                          'message'=>'List found',

                          'result' => $data

                        ],200);

            }else{

                return response()->error([

                       'error' => 'true',

                       'result' => (Object) array(), 

                       'message' => 'Not Found'

                   ], 200);

            }

            

                     

            

        }

    }

    

    public function get_level_three_plans($sub_license_lv3_id){

        $get_plans = SubscriptionPlan::where('sub_license_lv3_id',$sub_license_lv3_id)->where('deleted_status',0)->orderBy('id','asc')->get();

        if(!$get_plans->isEmpty()){

            return response()->success([

                          'success' => 'sucess',

                          'message'=>'List found',

                          'result' => $get_plans

                        ],200);

        }else{

            return response()->error([

                       'error' => 'true',

                       'result' => (Object) array(), 

                       'message' => 'Not Found'

                   ], 200);

        }

        

    }

    

    public function get_sublicense_level3($id){

        $sub_license_level3 = SubLicenseLevelThree::find($id);

        if(!empty($sub_license_level3)){

            // if(!empty($sub_license_level3->image)){

            //     $img = base64_encode($sub_license_level3->image);

            //     $con = "data:image/png;base64,";

            //     $sub_license_level3->image = $con.$img;

            // }else{

            //     $sub_license_level3->image = '';

            // }

            return response()->success([

                          'success' => 'sucess',

                          'message'=>'Sub license level 3',

                          'result' => $sub_license_level3

                        ],200);

        }else{

            return response()->error([

                       'error' => 'true',

                       'result' => (Object) array(), 

                       'message' => 'Not Found'

                   ], 404);

        }

    }

    

    public function get_sublicense_levels_list($level, $school_id){

        if(empty($level)){

            return response()->error([

                       'error' => 'true',

                       'result' => (Object) array(), 

                       'message' => 'Invalid data'

                   ], 404);

        }

        switch ($level) {

          case "lv1":

                    $all_license_level = SubLicenseLevelone::where('schools_id',$school_id)->orderBy('id','asc')->where('deleted_status',0)->paginate(10);

                    break;

          case "lv2":

                    $all_license_level = SubLicenseLevelTwo::where('schools_id',$school_id)->orderBy('id','asc')->where('deleted_status',0)->paginate(10);

                    break;

          case "lv3":

                    $all_license_level = SubLicenseLevelThree::where('schools_id',$school_id)->orderBy('id','asc')->where('deleted_status',0)->paginate(10);

                    break;

          default:

            

        }

        if($all_license_level->total() > 0){

            foreach($all_license_level as $l => $level){

                // if(!empty($level->image)){

                //     $img = base64_encode($level->image);

                //     $con = "data:image/png;base64,";

                //     $all_license_level[$l]->image = $con.$img;

                // }

                $all_license_level[$l]->main_license = $level->main_license();

            }

            return response()->success([

                          'success' => 'success',

                          'message'=>'List found',

                          'result' => $all_license_level

                        ],200);

        }else{

            return response()->error([

                       'error' => 'true',

                       'result' => (Object) array(), 

                       'message' => 'Not Found'

                   ], 404);

        }

        

        

        

        

    }

    

    
public function get_previous_licenses(){

    $list=DB::table('previous_licenses')->get();
    return response()->success([

        'success' => 'success',

        'message'=>'List found',

        'result' => $list

      ],200);

}
    

    

    

}

