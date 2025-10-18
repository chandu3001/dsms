<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CommunicationMode;
use App\Models\ComponentMap;
use App\Models\TrainingMode;
use App\Models\MajorError;



use App\Models\MediaFiles;

use Validator;
use Illuminate\Support\Facades\Storage;

class MajorErrorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        
        $list = MajorError::all();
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
    
    
    public function major_error_list($school_id)
    {
        
        $list = MajorError::where('school_id',$school_id)->get();
        if($list){
            return response()->success([
            'error'   => 'false',
            'success' => 'success',
            'message'=>'Data Found',
            'result' => $list
      ],200);
      }
		else{
			return response()->success([
			    'error'   => 'true',
				'success' => 'fail',
				'message'=>'No Data Found',
				'result' => $list
		  ],200);
		}
    }
    
    
    
    
    
    /* added by robin on 21-0-2022 - start*/

    

    public function evaluation_major_error_list($school_id ,$license_id, $sub_license_id)
    {
        
        $list = MajorError::where('school_id',$school_id)
                ->where('license_type_id',$license_id)
                ->where('sub_license_typeid',$sub_license_id)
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

    /* added by robin on 21-0-2022 - end*/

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
            'error_name' => 'required|unique:major_error,error_name',
            'error_name_arabic' => 'required|unique:major_error,error_name_arabic',
            'school_id'=> 'required',
            'license_type_id'=> 'required',
            'sub_license_typeid'=> 'required',
            //'sub1_id'=> 'required',
           // 'sub2_id'=> 'required',
           // 'sub3_id'=> 'required',
            


        ]);
		
	//	print_r($request->fields);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        } 

        $error = new MajorError();
        $error->error_name = $request->error_name;
        $error->error_name_arabic = $request->error_name_arabic;
        $error->school_id = $request->school_id;
        $error->license_type_id = $request->license_type_id;
        $error->sub_license_typeid  = $request->sub_license_typeid;
        $error->sub1_id= $request->sub1_id;
        $error->sub2_id= $request->sub2_id;
        $error->sub3_id= $request->sub3_id;
       // $error->status = $request->status;
        
        $error->save();
        
        if($error->wasRecentlyCreated){
            return response()->success([
                'success' => 'success',
                'message'=>'Major Error  added successfully',
                'result' => MajorError::all(), 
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
    
		$list = MajorError::whereId($id)->get();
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
    
      public function editdetails($id)
    {
    
		$list = MajorError::where("id",$id)->first();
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
            'error_name' => 'required|unique:major_error,error_name',
            'error_name_arabic' => 'required|unique:major_error,error_name_arabic',
            'license_type_id'=> 'required',
            'sub_license_typeid'=> 'required',
            //'sub1_id'=> 'required',
          //  'sub2_id'=> 'required',
            //'sub3_id'=> 'required',


        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
       
        $error = MajorError::whereId($id)->first();
       
        if(isset($request->error_name)){
            $error->error_name = $request->error_name;
            $error->error_name_arabic = $request->error_name_arabic;
            $error->license_type_id = $request->license_type_id;
            $error->sub_license_typeid = $request->sub_license_typeid;
            $error->sub1_id= $request->sub1_id;
            $error->sub2_id= $request->sub2_id;
            $error->sub3_id= $request->sub3_id;
            //$error->error_group_id =  $request->group_id;
           // $error->status = $request->status;

        }

        
        
        $error->save();
       
        if($error->exists){
            return response()->success([
                'success' => 'success',
                'message'=>'Major Error  Updated successfully',
                'result' => MajorError::whereId($id)->get(), 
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
        $error = MajorError::whereId($id)->first();
        if($error){
        $error->delete();
        return response()->success([
            'success' => 'success',
            'message'=>'Major Error  Deleted successfully',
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
