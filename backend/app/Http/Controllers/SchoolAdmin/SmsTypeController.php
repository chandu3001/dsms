<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Models\SmsType;

Class SmsTypeController extends Controller
{
    
    /**
     * Display a listing of resource.
     * 
     * @return Illuminate\Http\Request
     * 
     */
    
    public function index(Request $request){
        
        $list = SmsType::all();
        
        if($list) {
            
                     return response()->success(
                       
                        [
                            'success' => 'success',
                            'message' => 'Data Found',
                            'result'  => $list
                            
                        ],
                       
                      200 );
             } else {
                 
                    return response()->success(
                            [
                               'success' => 'fail',
                               'message' => 'No data found',
                               'result'  => $list
                                
                            ],
                        200 );
                    
             }
    }
    
    /**
     * Store a newly created resource in storage
     * @param \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    
    public function store(Request $request) {
        
            $validator = Validator::make($request->all(), 
            
                [
                     "sms_type" =>'required|unique:sms_type,sms_type',
                     "sms_english" => 'required',
                     "sms_arabic"  => 'required'
 
                ]
            );
            
            
            if($validator->fails()){
                //echo "asda";die;
                $message = $validator->errors()->all();
                $msg     = $message[0];
                $data['msg'] = $msg;
                return response()->validationError($data,422);
                
            }


            $smstype = new SmsType;

            $smstype->sms_type= $request->sms_type;
            $smstype->sms_english =   $request->sms_english;
            $smstype->sms_arabic =   $request->sms_arabic;
            
            $smstype->save();
            
            if($smstype->wasRecentlyCreated){
                
                return response()->success([
                    
                        'success' => 'success',
                        'message' => 'SMS Type Added Successfully',
                        'result'  => $smstype
                     
                    
                    ],200);
            } else {
                
                
                return response()->success([
                    
                        'success' => 'success',
                        'message' => 'No SMS Type is found',
                        'result'  =>$smstype
                    
                    
                    
                   ],200);
                
            }
        
    }
    
    /**
     * Display the specified resource.
     * 
     * @param int $id
     * @return \Illuminate\Http\Response
     */
     
     public function show($id) {
         
         $list = SmsType::whereId($id)->get();
         
         if($list) {
             
                return response()->success([
                    
                    "success" => 'success',
                    "message" => "Data Found",
                    "result"  => $list,
                    
                    
                    ],200);
             
         } else {
             
             return response()->success([
                 
                    'success' => "success",
                    'message' => "No data found",
                    'result'  => $list
                 
                 ],200);
             
         }
         
     }
     
     /**
      * Update the specified resource in storage
      * 
      * @param \Illuminate\Http\Request $request
      * @param in $id
      * return \Illuminate\Http\Response
      */
      
      public function update(Request $request,$id) {
          
          $validator = Validator::make($request->all(), [
              
                "sms_type" =>'required|unique:sms_type,sms_type',
                "sms_english" => 'required',
                "sms_arabic"  => 'required',
                
              ]);
              
              
        if($validator->fails()){
            
            $messages   = $validator->errors()->all();
            $msg        = $messages[0];
            $data['msg']= $msg;
            
            return response()->validationError($data,422);
         }
         
         
         $sms_type= SmsType::whereId($id)->first();
         
         if(isset($request->sms_type)){
             
             $sms_type->sms_type = $request->sms_type;
         }
         
         if(isset($request->sms_english)){
             
             $sms_type->sms_english = $request->sms_english;
         }
         
         if(isset($request->sms_arabic)){
             
             $sms_type->sms_arabic = $request->sms_arabic;
         }
         
         $sms_type->save();
         
         if($sms_type->exists) {
             
             return response()->success([
                 
                        "success" => 'success',
                        "message" => 'SMS Type Updated Successfully',
                        "result"  => SmsType::whereId($id)
                 
                 ],200);
             
         } else {
             
              return response()->success([
                 
                        "success" => 'faile',
                        "message" => 'Error While Updating SMS Type',
                        "result"  => (Object) array(),
                 
                 ],200);
             
             
             
         }
          
    }
    
    
    /**
     * Remove the specified resource from storage
     * @param int $id
     * @return  \Illuminate\Http\Response
     */
     
     public function destroy($id){
     
         $sms_type = SmsType::whereId($id)->first();
         
         if($sms_type){
             
             $sms_type->delete();
             
             return response()->success([
                 
                    "success" => "success",
                    "message" => "SMS Type Deleted Successfully",
                  
                 
                 ],200);
         } else {
             
             return response()->success([
                    
                    "success" => "success",
                    "message" => "error while deleteing SMS Type"
                 
                 ],200);
             
             
         }
     }
    
            
    
}


