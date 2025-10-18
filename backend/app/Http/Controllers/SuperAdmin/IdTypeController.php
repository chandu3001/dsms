<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\PoliceType;
use App\Models\IdType;




use App\Models\MediaFiles;

use Validator;
use Illuminate\Support\Facades\Storage;

class IdTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        
        $list = IdType::all();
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
            'type_name' => 'required',
          //  'school_id'=> 'required',

        ]);
		
	//	print_r($request->fields);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        } 

        $police_type = new PoliceType();
        $police_type->type_name = $request->type_name;
        //$skillgroup->school_id = $request->school_id;

        $police_type->save();
        
        if($police_type->wasRecentlyCreated){
            return response()->success([
                'success' => 'success',
                'message'=>'Police Type added successfully',
                'result' => PoliceType::all(), 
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
    
		$list = PoliceType::where("id",$id)->get();
		//ComponentSessions::where("school_id",$id)->get();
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
    
		$list = PoliceType::where("id",$id)->first();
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
            'type_name' => 'required',
          //  'school_id'=> 'required',

        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
       
        $police_type = PoliceType::whereId($id)->first();
       
        if(isset($police_type->type_name)){
            $police_type->type_name = $request->type_name;
            //$skillgroup->school_id = $request->school_id;

        }

        
        
        $police_type->save();
       
        if($police_type->exists){
            return response()->success([
                'success' => 'success',
                'message'=>'Police Updated successfully',
                'result' => PoliceType::whereId($id)->get(), 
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
        $police_type = PoliceType::whereId($id)->first();
        if($police_type){
        $police_type->delete();
        return response()->success([
            'success' => 'success',
            'message'=>'Police Type Deleted successfully',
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
