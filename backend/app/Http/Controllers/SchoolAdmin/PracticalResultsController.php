<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CommunicationMode;
use App\Models\ComponentMap;
use App\Models\TrainingMode;
use App\Models\Errors;
use App\Models\EvaluationResults;
use App\Models\PracticalResults;

use App\Models\ErrorsSettings;




use App\Models\MediaFiles;

use Validator;
use Illuminate\Support\Facades\Storage;

class PracticalResultsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        
        $list = PracticalResults::all();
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
            'error_name' => 'required|unique:errors,error_name',
            'error_name_arabic' => 'required|unique:errors,error_name_arabic',
            'group_id' =>'required',
            'school_id'=> 'required',
            'status'=> 'required',


        ]);
		
	//	print_r($request->fields);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        } 

        $error = new Errors();
        $error->error_name = $request->error_name;
        $error->error_name_arabic = $request->error_name_arabic;
        $error->group_id = $request->group_id;
        $error->school_id = $request->school_id;
        $error->status = $request->status;
        
        $error->save();
        
        if($error->wasRecentlyCreated){
            return response()->success([
                'success' => 'success',
                'message'=>'Error  added successfully',
                'result' => Errors::all(), 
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
    
		$list = Errors::where("school_id",$id)->get();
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
    
		$list = Errors::where("id",$id)->first();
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
            'minor_error' => 'required',
            'minor_error_group' => 'required',
            'major_error' =>'required',
            'result'=> 'required',

        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
       
        $error = EvaluationResults::whereId($id)->first();
        
           
        if(isset($request->minor_error)){
            $error->minor_error = json_encode($request->minor_error);
            $error->minor_error_group = json_encode($request->minor_error_group);
            $error->major_error =  json_encode($request->major_error);
            $error->result = $request->result;

        }

        
        
        $error->save();
       
        if($error->exists){
            return response()->success([
                'success' => 'success',
                'message'=>'Evaluation results  updated successfully',
                'result' => EvaluationResults::whereId($id)->get(), 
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
        $error = Errors::whereId($id)->first();
        if($error){
        $error->delete();
        return response()->success([
            'success' => 'success',
            'message'=>'Error  Deleted successfully',
          ],200);
        }
        else{
            return response()->success([
                'success' => 'fail',
                'message'=>'No Data Found',
              ],200);
         }
       
    }
    
    
    public function get_practical_result(Request $request)
    {
        $validator = Validator::make($request->all(), [
            //'test' =>'required',
            'minor_error_allowed' => 'required',
            'major_error_allowed' => 'required',
            'license_type_id'=> 'required',
            'sublicense_type_id' => 'required',
            'sub1'                => 'required',
            'sub2' =>'required',
            'sub3' =>'required'
          
            

        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
       
        $result = ErrorsSettings::where('test','=','Practical')->where('minor_error_allowed','>=',$request->minor_error_allowed)
                                  ->where('major_error_allowed','>=',$request->major_error_allowed)
                                  ->where('license_type_id','=',$request->license_type_id)
                                  ->where('sublicense_type_id','=',$request->sublicense_type_id)
                                  ->where('sub1','=',$request->sub1)
                                  ->where('sub2','=',$request->sub2)
                                  ->where('sub3','=',$request->sub3)
                                  ->first('level');
        
  
       
        

        if($result->exists){
            return response()->success([
                'success' => 'success',
                'result' => $result, 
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
}
