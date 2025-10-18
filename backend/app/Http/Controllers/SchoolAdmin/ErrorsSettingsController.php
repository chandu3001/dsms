<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CommunicationMode;
use App\Models\ComponentMap;
use App\Models\TrainingMode;
use App\Models\Errors;
use App\Models\ErrorsSettings;
use App\Models\MediaFiles;
use Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;


class ErrorsSettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request,$id)
    {
        
        $list = ErrorsSettings::all();
        if($list){
            return response()->success([
            'success' => 'success',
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
    
        public function list($id)
    {
      //  $list = ErrorsSettings::where('school_id',$id)->get();
        
        $list= DB::table('error_settings')
	        ->leftJoin('license_types as a','a.id','error_settings.license_type_id')
	        ->leftJoin('license_types as b','b.parent_id','error_settings.sublicense_type_id')
	        ->leftJoin('sublicense_level_one','sublicense_level_one.id','error_settings.sub1')
	        ->leftJoin('sublicense_level_two','sublicense_level_two.id','error_settings.sub2')
	        ->leftJoin('sublicense_level_three','sublicense_level_three.id','error_settings.sub3')
	        ->leftJoin('levels','levels.id','error_settings.level')

	        
	        
	        ->where('error_settings.school_id',$id)
	        ->select(
	       "error_settings.id",
                "error_settings.school_id",
                "error_settings.test",
                "error_settings.level",
                "a.name as license_type",
                "b.name as sublicense_type",
                "sublicense_level_one.name as sub1",
                "sublicense_level_two.name as sub2",
                "sublicense_level_three.name as sub3",
                "error_settings.major_error_allowed",
                "error_settings.minor_error_allowed",
                "levels.level_name as level"
	            
	            )
	        ->get();
        
        if($list){
            return response()->success([
            'success' => 'success',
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
            'school_id' => 'required',
            'test' => 'required',
            'level' => 'required',
           'license_type_id' =>'required',
           'sublicense_type_id' =>'required', 
          /* 'sub1' =>'required', 
           'sub2' =>'required', 
           'sub3' =>'required', */
            'major_error_allowed'=> 'required',
            'minor_error_allowed'=> 'required',


        ]);
		
	//	print_r($request->fields);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        } 

        $error = new ErrorsSettings();
        $error->school_id = $request->school_id;
        $error->test = $request->test;
        $error->level = $request->level;
        $error->license_type_id = $request->license_type_id;
        $error->sublicense_type_id = $request->sublicense_type_id;
        $error->sub1 = $request->sub1;
        $error->sub2 = $request->sub2;
        $error->sub3 = $request->sub3;


        
     
        $error->major_error_allowed = $request->major_error_allowed;
        $error->minor_error_allowed = $request->minor_error_allowed;
        
        $error->save();
        
        if($error->wasRecentlyCreated){
            return response()->success([
                'success' => 'success',
                'message'=>'Error Settings  added successfully',
                'result' => ErrorsSettings::all(), 
              ],200);
         }
         else{
            return response()->success([
                'success' => 'fail',
                'message'=>'somthing went wrong',
                'result' => (Object) array(), 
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
    
		$list = ErrorsSettings::where("id",$id)->get();
		if($list){
			return response()->success([
			'success' => 'success',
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
    


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
                
            'test' => 'required',
            'level' => 'required',
            'license_type_id' =>'required',
            'sublicense_type_id' =>'required', 
          /*  'sub1' =>'required', 
            'sub2' =>'required', 
            'sub3' =>'required', */
            'major_error_allowed'=> 'required',
            'minor_error_allowed'=> 'required',
                

        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
       
        $error = ErrorsSettings::whereId($id)->first();
       
        if(isset($request->test)){
        $error->test = $request->test;
        $error->level = $request->level;
        $error->license_type_id = $request->license_type_id;
        
        $error->sublicense_type_id = $request->sublicense_type_id;
        $error->sub1 = $request->sub1;
        $error->sub2= $request->sub2;
        $error->sub3 = $request->sub3;
        
       
        $error->major_error_allowed = $request->major_error_allowed;
        $error->minor_error_allowed = $request->minor_error_allowed;
        }

        
        
        $error->save();
       
        if($error->exists){
            return response()->success([
                'success' => 'success',
                'message'=>'Error Settings Updated Successfully',
                'result' => ErrorsSettings::whereId($id)->get(), 
              ],200);
         }
         else{
            return response()->success([
                'success' => 'fail',
                'message'=>'somthing went wrong',
                'result' => (Object) array(), 
              ],200);
         }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $error = ErrorsSettings::whereId($id)->first();
        if($error){
        $error->delete();
        return response()->success([
            'success' => 'success',
            'message'=>'Error Settings  Deleted successfully',
          ],200);
        }
        else{
            return response()->success([
                'success' => 'fail',
                'message'=>'No Data Found',
              ],200);
         }
       
    }
}
