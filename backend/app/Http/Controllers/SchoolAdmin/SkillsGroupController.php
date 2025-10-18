<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CommunicationMode;
use App\Models\ComponentMap;
use App\Models\TrainingMode;
use App\Models\SkillsGroup;



use App\Models\MediaFiles;

use Validator;
use Illuminate\Support\Facades\Storage;

class SkillsGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        
        $list = SkillsGroup::all();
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
            'group_name' => 'required|unique:skills_group,group_name',
            'group_name_arabic' => 'required|unique:skills_group,group_name_arabic',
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

        $skillgroup = new SkillsGroup();
        $skillgroup->group_name = $request->group_name;
        $skillgroup->group_name_arabic = $request->group_name_arabic;
        $skillgroup->school_id = $request->school_id;
        $skillgroup->status = $request->status;

        $skillgroup->save();
        
        if($skillgroup->wasRecentlyCreated){
            return response()->success([
                'success' => 'success',
                'message'=>'Skill Group added successfully',
                'result' => SkillsGroup::all(), 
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
    
		$list = SkillsGroup::where("school_id",$id)->get();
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
    
		$list = SkillsGroup::where("id",$id)->first();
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
            'group_name' => 'required|unique:skills_group,group_name',
            'group_name_arabic' => 'required|unique:skills_group,group_name_arabic',
            'status' => 'required',

        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
       
        $skillgroup = SkillsGroup::whereId($id)->first();
       
        if(isset($request->group_name)){
            $skillgroup->group_name = $request->group_name;
            $skillgroup->group_name_arabic = $request->group_name_arabic;
            $skillgroup->status = $request->status;

        }

        
        
        $skillgroup->save();
       
        if($skillgroup->exists){
            return response()->success([
                'success' => 'success',
                'message'=>'Skill Group update successfully',
                'result' => SkillsGroup::whereId($id)->get(), 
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
        $skillgroup = SkillsGroup::whereId($id)->first();
        if($skillgroup){
        $skillgroup->delete();
        return response()->success([
            'success' => 'success',
            'message'=>'Skill Group Deleted successfully',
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
