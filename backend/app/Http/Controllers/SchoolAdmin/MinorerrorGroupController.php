<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CommunicationMode;
use App\Models\ComponentMap;
use App\Models\TrainingMode;
use App\Models\MinorerrorGroup;



use App\Models\MediaFiles;

use Validator;
use Illuminate\Support\Facades\Storage;

class MinorerrorGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        
        $list = MinorerrorGroup::all();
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
    
     public function minor_errorgroup_list($school_id)
    {
        
        $list = MinorerrorGroup::where('school_id',$school_id)->get();
        if($list){
            return response()->success([
            'error' => 'false',
            'success' => 'success',
            'message'=>'Data Found',
            'result' => $list
      ],200);
      }
		else{
			return response()->success([
			      'error' => 'true',
				'success' => 'fail',
				'message'=>'No Data Found',
				'result' => $list
		  ],200);
		}
    }
    
    
    
    
     /* added by robin on 21-0-2022 - start*/
    public function evaluation_minor_errorgroup_list($school_id,$license_id, $sub_license_id)
    {
        
        $list = MinorerrorGroup::where('school_id',$school_id)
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
            'group_name' => 'required|unique:minor_error_group,group_name',
            'group_name_arabic' => 'required|unique:minor_error_group,group_name_arabic',
            'school_id'=> 'required',
           
            'license_type_id'=> 'required',
            'sub_license_typeid'=>'required',
           // 'sub1_id'=> 'required',
            //'sub2_id'=> 'required',
           // 'sub3_id'=> 'required',
           // 'status'=> 'required',

        ]);
		
	//	print_r($request->fields);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        } 

        $errorgroup = new MinorerrorGroup();
        $errorgroup->group_name = $request->group_name;
        $errorgroup->group_name_arabic = $request->group_name_arabic;
        $errorgroup->school_id = $request->school_id;
        $errorgroup->license_type_id = $request->license_type_id;
        $errorgroup->sub_license_typeid = $request->sub_license_typeid;
        $errorgroup->sub1_id= $request->sub1_id;
        $errorgroup->sub2_id= $request->sub2_id;
        $errorgroup->sub3_id= $request->sub3_id;
      //  $errorgroup->status = $request->status;

        

        $errorgroup->save();
        
        if($errorgroup->wasRecentlyCreated){
            return response()->success([
                'success' => 'success',
                'message'=>'Minor Error Group added successfully',
                'result' => MinorerrorGroup::all(), 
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
    
		$list = MinorerrorGroup::whereId($id)->get();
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
    
		$list = MinorerrorGroup::where("id",$id)->first();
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
            'group_name' => 'required|unique:minor_error_group,group_name',
            'group_name_arabic' => 'required|unique:minor_error_group,group_name_arabic',
            'license_type_id'=> 'required',
            'sub_license_typeid'=> 'required',
            //'sub1_id'=> 'required',
          //  'sub2_id'=> 'required',
          //  'sub3_id'=> 'required',
           // 'status'=> 'required',

        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
       
        $errorgroup = MinorerrorGroup::whereId($id)->first();
       
        if(isset($request->group_name)){
            $errorgroup->group_name = $request->group_name;
            $errorgroup->group_name_arabic = $request->group_name_arabic;
            $errorgroup->license_type_id =       $request->license_type_id;
            $errorgroup->sub_license_typeid =    $request->sub_license_typeid;
            $errorgroup->sub1_id=                $request->sub1_id;
            $errorgroup->sub2_id=                $request->sub2_id;
            $errorgroup->sub3_id=                $request->sub3_id;

           // $errorgroup->status = $request->status;

        }

        
        
        $errorgroup->save();
       
        if($errorgroup->exists){
            return response()->success([
                'success' => 'success',
                'message'=>'Minor Error Group update successfully',
                'result' => MinorerrorGroup::whereId($id)->get(), 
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
        $errorgroup = MinorerrorGroup::whereId($id)->first();
        if($errorgroup){
        $errorgroup->delete();
        return response()->success([
            'success' => 'success',
            'message'=>'Minor Error Group Deleted successfully',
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
