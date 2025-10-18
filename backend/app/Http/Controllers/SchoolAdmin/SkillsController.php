<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CommunicationMode;
use App\Models\ComponentMap;
use App\Models\TrainingMode;
use App\Models\Skills;
use App\Models\SkillsGroup;




use App\Models\MediaFiles;

use Validator;
use Illuminate\Support\Facades\Storage;

class SkillsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        
        $list = Skills::all();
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
            
            'skill_name' => 'required|unique:skills,skill_name',
            'skill_name_arabic' => 'required|unique:skills,skill_name_arabic',
            'group_id' => 'required',
            'school_id'=> 'required',
            'mandatory'=> 'required|',

            'status'=> 'required',

        ]);
		
	//	print_r($request->fields);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        } 

        $skills = new Skills();
        $skills->skill_name = $request->skill_name;
        $skills->skill_name_arabic = $request->skill_name_arabic;
        $skills->group_id = $request->group_id;
        $skills->school_id = $request->school_id;
        $skills->mandatory = $request->mandatory;
        $skills->status = $request->status;

        $skills->save();
        
        if($skills->wasRecentlyCreated){
            return response()->success([
                'success' => 'success',
                'message'=>'Skills added successfully',
                'result' => Skills::all(), 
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
    
		$list = Skills::where("school_id",$id)->get();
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
    
		$list = Skills::where("id",$id)->first();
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
            'skill_name' => 'required|unique:skills,skill_name',
            'skill_name_arabic' => 'required|unique:skills,skill_name_arabic',
            'group_id' => 'required',
            'mandatory' => 'required',
            'status'=> 'required',

        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
       
        $skill = Skills::whereId($id)->first();
       
        if(isset($request->skill_name)){
            $skill->skill_name = $request->skill_name;
            $skill->skill_name_arabic = $request->skill_name_arabic;
            $skill->group_id = $request->group_id;
            $skill->mandatory = $request->mandatory;
            $skill->status = $request->status;

        }


        $skill->save();
       
        if($skill->exists){
            return response()->success([
                'success' => 'success',
                'message'=>'Skill  update successfully',
                'result' => Skills::whereId($id)->get(), 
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
        $skill = Skills::whereId($id)->first();
        if($skill){
        $skill->delete();
        return response()->success([
            'success' => 'success',
            'message'=>'Skill  Deleted successfully',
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
