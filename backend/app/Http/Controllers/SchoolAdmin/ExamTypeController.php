<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ExamType;


use App\Models\MediaFiles;

use Validator;
use Illuminate\Support\Facades\Storage;

class ExamTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        
        $list = ExamType::all();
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
            'exam_type' => 'required|unique:exam_types,exam_type',
            'exam_type_arabic' => 'required|unique:exam_types,exam_type_arabic',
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

        $examtype = new ExamType();
        $examtype->exam_type = $request->exam_type;
        $examtype->exam_type_arabic = $request->exam_type_arabic;
        $examtype->school_id = $request->school_id;
        $examtype->status = $request->status;

        

        $examtype->save();
        
        if($examtype->wasRecentlyCreated){
            return response()->success([
                'success' => 'success',
                'message'=>'Exam Type added successfully',
                'result' => ExamType::all(), 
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
    
		$list = ExamType::whereId($id)->get();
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
    
		$list = ExamType::where("id",$id)->first();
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
            'exam_type' => 'required|unique:exam_types,exam_type',
            'exam_type_arabic' => 'required|unique:exam_types,exam_type_arabic',
            'status'=> 'required',

        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
       
        $examtype = ExamType::whereId($id)->first();
       
        if(isset($request->exam_type)){
            $examtype->exam_type = $request->exam_type;
            $examtype->exam_type_arabic = $request->exam_type_arabic;
            $examtype->status = $request->status;

        }

        
        
        $examtype->save();
       
        if($examtype->exists){
            return response()->success([
                'success' => 'success',
                'message'=>'Exam Type update successfully',
                'result' => ExamType::whereId($id)->get(), 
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
        $examtype = ExamType::whereId($id)->first();
        if($examtype){
        $examtype->delete();
        return response()->success([
            'success' => 'success',
            'message'=>'Exam Type Deleted successfully',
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
