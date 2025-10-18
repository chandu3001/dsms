<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CommunicationMode;
use App\Models\ComponentMap;
use App\Models\TrainingMode;
use App\Models\Errors;



use App\Models\MediaFiles;

use Validator;
use Illuminate\Support\Facades\Storage;

class ErrorsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        
        $list = Errors::all();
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
            'error_name' => 'required|unique:errors,error_name',
            'error_name_arabic' => 'required|unique:errors,error_name_arabic',
            'group_id' =>'required',
            'status'=> 'required',

        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
       
        $error = Errors::whereId($id)->first();
       
        if(isset($request->error_name)){
            $error->error_name = $request->error_name;
            $error->error_name_arabic = $request->error_name_arabic;
            $error->group_id =  $request->group_id;
            $error->status = $request->status;

        }

        
        
        $error->save();
       
        if($error->exists){
            return response()->success([
                'success' => 'success',
                'message'=>'Error  update successfully',
                'result' => Errors::whereId($id)->get(), 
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
}
