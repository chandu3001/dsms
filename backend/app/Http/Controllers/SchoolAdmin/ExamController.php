<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ExamType;
use App\Models\Exam;
use Illuminate\Support\Facades\DB;




use App\Models\MediaFiles;

use Validator;
use Illuminate\Support\Facades\Storage;

class ExamController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        
        $list = Exam::all();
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
            'exam_name' => 'required|unique:exams,exam_name',
            'exam_name_arabic' => 'required|unique:exams,exam_name_arabic',
            'exam_type_id' => 'required',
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

        $examtype = new Exam();
        $examtype->exam_name = $request->exam_type;
        $examtype->exam_name_arabic = $request->exam_name_arabic;
        $examtype->exam_type_id = $request->exam_type_id;
        $examtype->school_id = $request->school_id;
        $examtype->status = $request->status;


        $examtype->save();
        
        if($examtype->wasRecentlyCreated){
            return response()->success([
                'success' => 'success',
                'message'=>'Exam  added successfully',
                'result' => Exam::all(), 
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
    
		$list = Exam::whereId($id)->get();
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
    
		$list = Exam::where("id",$id)->first();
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
            'exam_name' => 'required|unique:exams,exam_name',
            'exam_name_arabic' => 'required|unique:exams,exam_name_arabic',
            'exam_type_id' => 'required',
            'status'=> 'required',


        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
       
        $exam = Exam::whereId($id)->first();
       
        if(isset($request->exam_type)){
        $exam->exam_name = $request->exam_type;
        $exam->exam_name_arabic = $request->exam_name_arabic;
        $exam->exam_type_id = $request->exam_type_id;
        $exam->status = $request->status;

        }

        
        
        $exam->save();
       
        if($exam->exists){
            return response()->success([
                'success' => 'success',
                'message'=>'Exam  updated successfully',
                'result' => Exam::whereId($id)->get(), 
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
        $exam = Exam::whereId($id)->first();
        if($exam){
        $exam->delete();
        return response()->success([
            'success' => 'success',
            'message'=>'Exam  Deleted successfully',
          ],200);
        }
        else{
            return response()->success([
                'success' => 'fail',
                'message'=>'No Data Found',
              ],200);
         }
       
    }
    
        public function studen_grid_exams($id) {
        
        $studen_grid_exams = DB::select('select e.*, es.student_id, es.student_name from exams  e 

LEFT join exam_students es ON e.id=es.exam_id where es.exam_id='.$id);

 return response()->success([
                      'success' => 'success',
                      'message'=>'data fetched successfully',
                      'result' => $studen_grid_exams, 
                    ],200);
    }
    
    public function studen_grid_exams_byplan(Request $request,$id) {
        
        $studen_grid_exams = DB::select('select e.*, es.student_id, es.student_name from exams  e 

LEFT join exam_students es ON e.id=es.exam_id where es.exam_id='.$id.' and e.plan ="'.$request->plan.'"' );

 return response()->success([
                      'success' => 'success',
                      'message'=>'data fetched successfully',
                      'result' => $studen_grid_exams, 
                    ],200);
    }
    
    
        public function studen_grid_exams_bylicensetype(Request $request,$id) {
        
                $studen_grid_exams = DB::select('select e.*, es.student_id, es.student_name from exams  e 
        
        LEFT join exam_students es ON e.id=es.exam_id where es.exam_id='.$id.' and e.license_type ="'.$request->license_type.'"' );
        
         return response()->success([
                              'success' => 'success',
                              'message'=>'data fetched successfully',
                              'result' => $studen_grid_exams, 
                            ],200);
    }
    
     public function studen_grid_exams_bybatch(Request $request,$id) {
        
        $studen_grid_exams = DB::select('select e.*, es.student_id, es.student_name from exams  e 

LEFT join exam_students es ON e.id=es.exam_id where es.exam_id='.$id.' and e.batch ="'.$request->batch.'"' );

 return response()->success([
                      'success' => 'success',
                      'message'=>'data fetched successfully',
                      'result' => $studen_grid_exams, 
                    ],200);
    }
    
    
    
    
    
    
        
        
    
}
