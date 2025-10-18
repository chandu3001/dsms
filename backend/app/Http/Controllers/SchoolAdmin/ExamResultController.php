<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\ExamResult;
use App\Models\Holiday;




use App\Models\MediaFiles;

use Validator;
use Illuminate\Support\Facades\Storage;

class ExamResultController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        
        $list = ExamResult::all();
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
    
    public function theory_result(Request $request)
    {
        
        $list = ExamResult::where("type_id","Theory")->get();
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
    
    public function practical_result(Request $request)
    {
        
        $list = ExamResult::where("type_id","Practical")->get();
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
    
    public function holiday_list(Request $request,$id)
    {
        
        $list = Holidays::where('school_id',$id)->get();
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'holiday_name' => 'required|unique:holidays,holiday_name',
            'holiday_date' => 'required|unique:holidays,holiday_date',
            'school_id' =>'required'

        ]);
		
	//	print_r($request->fields);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        } 

        $holiday = new Holidays();
        $holiday->holiday_name = $request->holiday_name;
        $holiday->holiday_date = $request->holiday_date;
        $holiday->school_id = $request->school_id;

      
        
        $holiday->save();
        
        if($holiday->wasRecentlyCreated){
            return response()->success([
                'success' => 'success',
                'message'=>'Holiday  added successfully',
                'result' => Holidays::all(), 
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
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
             'holiday_name' => 'required|unique:holidays,holiday_name',
             'holiday_date' => 'required|unique:holidays,holiday_date',

        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
       
        $holiday = Holidays::whereId($id)->first();
       
        if(isset($request->holiday_name)){
           $holiday->holiday_name = $request->holiday_name;
           $holiday->holiday_date = $request->holiday_date;

        }

        $holiday->save();
       
        if($holiday->exists){
            return response()->success([
                'success' => 'success',
                'message'=>'Holiday  update successfully',
                'result' => Holidays::whereId($id)->get(), 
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
        $holiday = Holidays::whereId($id)->first();
        if($holiday){
        $holiday->delete();
        return response()->success([
            'success' => 'success',
            'message'=>'Holiday  Deleted successfully',
          ],200);
        }
        else{
            return response()->success([
                'success' => 'fail',
                'message'=>'No Data Found',
              ],200);
         }
       
    }
    
        public function show($id)
    {
    
		$list = Holidays::whereId($id)->get();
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

   
}
