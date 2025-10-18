<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CommunicationMode;
use App\Models\ComponentMap;
use App\Models\TrainingMode;
use App\Models\ErrorsGroup;



use App\Models\MediaFiles;

use Validator;
use Illuminate\Support\Facades\Storage;

class ErrorsGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        
        $list = ErrorsGroup::all();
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
            'group_name' => 'required|unique:errors_group,group_name',
            'group_name_arabic' => 'required|unique:errors_group,group_name_arabic',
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

        $errorgroup = new ErrorsGroup();
        $errorgroup->group_name = $request->group_name;
        $errorgroup->group_name_arabic = $request->group_name_arabic;
        $errorgroup->school_id = $request->school_id;
        $errorgroup->status = $request->status;

        

        $errorgroup->save();
        
        if($errorgroup->wasRecentlyCreated){
            return response()->success([
                'success' => 'success',
                'message'=>'Error Group added successfully',
                'result' => ErrorsGroup::all(), 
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
    
		$list = ErrorsGroup::whereId($id)->get();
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
    
		$list = ErrorsGroup::where("id",$id)->first();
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
            'group_name' => 'required|unique:errors_group,group_name',
            'group_name_arabic' => 'required|unique:errors_group,group_name_arabic',
            'status'=> 'required',

        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
       
        $errorgroup = ErrorsGroup::whereId($id)->first();
       
        if(isset($request->group_name)){
            $errorgroup->group_name = $request->group_name;
            $errorgroup->group_name_arabic = $request->group_name_arabic;
            $errorgroup->status = $request->status;

        }

        
        
        $errorgroup->save();
       
        if($errorgroup->exists){
            return response()->success([
                'success' => 'success',
                'message'=>'Error Group update successfully',
                'result' => ErrorsGroup::whereId($id)->get(), 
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
        $errorgroup = ErrorsGroup::whereId($id)->first();
        if($errorgroup){
        $errorgroup->delete();
        return response()->success([
            'success' => 'success',
            'message'=>'Error Group Deleted successfully',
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
