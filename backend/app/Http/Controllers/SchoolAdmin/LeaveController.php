<?php

namespace App\Http\Controllers\SchoolAdmin;

use Illuminate\Http\Request;
use App\Models\Trainer;
use App\Models\Leave;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use  \Carbon\Carbon;


class LeaveController extends Controller
{
    public function get_leave_types($school_id){

        if(empty($school_id)){

            return response()->error([
                'error' => 'true',
                'error_message' =>"School_id is empty"
             ], 200);

        }else{

           // $leave_types=DB::table('leave_types')->where('school_id',$school_id)->get();
            $leave_types=DB::table('leave_types')->get();
            return response()->success([
                'error' => 'false',
                'result' => $leave_types,
                'message' => 'Data fetched Successfully'
             ], 200);


        }

    }

    public function apply_leave(Request $request){
        
         Carbon::now()->format('Y-m-d');

        $validator = Validator::make($request->all(), [

            'user_id' => 'required',

            'leave_from' => 'required',

            'leave_type' => 'required',

            'leave_reason' => 'required',

            'leave_school_id' => 'required',
           
            'leave_document' => 'max:5120',
            
            'leave_applied_on'=> 'required',

        ]);

        if($validator->fails()) {

            $messages = $validator->errors()->all();

            $msg = $messages[0];

            $data['msg'] = $msg;

           // return response()->validationError($data, 422);
            
            
              return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'error_message' => $data['msg']
                    ], 200);
            
            

        }

        if(!empty($request->input('leave_document'))){
        $imageName = time().'.'.$request->leave_document->extension(); 
        $request->leave_document->storeAs('public/documents/leave_document', $imageName);
        }else{
          $imageName='';  
        }
        
        $user_id = $request->input('user_id');
        $leave_from = $request->input('leave_from');
        $leave_to = $request->input('leave_to');
        $leave_duration = $request->input('leave_duration');
        $leave_type = $request->input('leave_type');
        if(!empty($request->input('leave_document'))){
        $leave_document = 'documents/leave_document/'.$imageName;
        }else{
         $leave_document ='';   
        }
        $leave_reason = $request->input('leave_reason');
        if(!empty($request->input('leave_document'))){
        $leave_status = $request->input('leave_status');}else{
             $leave_status=2;
        }
        $leave_school_id = $request->input('leave_school_id');
        
        $leave_applied_on = Carbon::now()->format('Y-m-d');
        
        
        $data=array(
            'user_id'=>$user_id,
            "leave_from"=>$leave_from,
            "leave_to"=>$leave_to,
            "leave_duration"=>$leave_duration,
            "leave_type"=>$leave_type,
            "leave_document"=>$leave_document,
            "leave_reason"=>$leave_reason,
            "leave_status"=>$leave_status,
            "leave_school_id"=>$leave_school_id,
            "leave_applied_on" => $leave_applied_on
        );
        
       $inserted_id = DB::table('leaves')->insertGetId($data);

        
            return response()->success([

                'success' => 'sucess',

                'message'=>'Leave Application Created successfully',

                'result' => DB::table('leaves')->where('id',$inserted_id)->get(), 

              ],200);

    }
    
    public function trainer_leaves($id)
    {
        
     
        $trainer_leaves = DB::select('select  ls.leave_applied_on as date,ls.id as leave_id, ls.leave_from,ls.leave_to,ls.leave_reason,lts.leave_status_name from leaves as ls
                        
                                LEFT JOIN leave_status lts ON ls.leave_status = lts.id
                                Where ls.user_id='.$id
                                
                                );
                                
                                 return response()->success([
                      'success' => 'success',
                      'message'=>'data fetched successfully',
                      'result' => $trainer_leaves, 
                    ],200);
    
                            
    }
    
    
    public function trainer_leaves_list()
    {
        
     
        $trainer_leaves = DB::select('select  ls.leave_applied_on as date,ls.id as leave_id, ls.leave_from,ls.leave_to,ls.leave_reason,lts.leave_status_name from leaves as ls
                        
                                LEFT JOIN leave_status lts ON ls.leave_status = lts.id'
                               // Where user_id='.$id
                                
                                );
                                
                                 return response()->success([
                      'success' => 'success',
                      'message'=>'data fetched successfully',
                      'result' => $trainer_leaves, 
                    ],200);

                            
    }
    
    public function leave_approve_reject(Request $request ,$id)
    {
        
            $leave = Leave::find($id);
            $leave->leave_status = $request->leave_status;
            $leave->save();
            
           
                                 return response()->success([
                      'success' => 'success',
                      'message'=>'Leave  updated successfully',
                      
                    ],200);

 
    }
    
    
    
    
    
  
}
