<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class StudentAddDevController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $student = Student::all();
        if(!empty($student)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Student Data List',
                'result' => $student,  
            ],200);
        }else{
            return response()->success([
                'success' => 'sucess',
                'message'=>'Student Data Not Available in Database',
            ],503);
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
            'first_name_english' => 'required',
            'first_name_arabc' => 'required',
            'second_name_english' => 'required',
            'second_name_arabic' => 'required',
            'family_name_english' => 'required',
            'family_name_arabic' => 'required',
            'sex' => 'required',
            'nationality' => 'required',
            'id_no' => 'required',
            'id_type' => 'required',
            'province' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'level' => 'required',
            'date_of_birth' => 'required',
            
            
        ]);
         
        if($validator->fails()) {
            //$result = $validator->messages();
            //return response()->validationError($result, 422);
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);   
        }

            
        

        $student = new Student();
        $student->first_name_english = $request->first_name_english ;
        $student->first_name_arabc = $request->first_name_arabc ;
        $student->second_name_english = $request->second_name_english ;
        $student->second_name_arabic = $request->second_name_arabic ;
        $student->family_name_english = $request->family_name_english ;
        $student->family_name_arabic = $request->family_name_arabic ;

        $student->sex = $request->sex ;
        $student->nationality = $request->nationality ;
        $student->id_type = $request->id_type ;
        $student->id_no = $request->id_no ;
        $student->province = $request->province ;
        $student->address = $request->address ;
        $student->phone = $request->phone ;
        $student->email = $request->email ;
        $student->level = $request->level ;
        $student->date_of_birth = $request->date_of_birth ;
        $student->sub_license = $request->sub_license ;
        $student->license_type = $request->license_type ;
 
       

        $image=$request->file('document');
        if ($image){
        $image_name=Str::random(20);
        $ext=strtolower($image->getClientOriginalExtension());
        $image_full_name=$image_name.'.'.$ext;
        $upload_path='student/document/';
        $image_url=$upload_path.$image_full_name;
        $success=$image->move($upload_path,$image_full_name);
            if ($success) {
            $student['document']=$image_url;
                }
            }
            



        $student->save();

        return response()->success([
            'success' => 'sucess',
            'message'=>'Student Added Successfully',
          ],200);
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {
        $student = Student::find($request->id);
        if(!empty($student)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Trainer Detail Information',
                'result' => $student,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Not Available this Trainer Information',
              ],200);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        $student = Student::find($request->id);
        if(!empty($student)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Student edit Information',
                'result' => $student,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Not Available this Student Information',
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
    public function update(Request $request, $id=null)
    {
        $validator = Validator::make($request->all(), [
            'first_name_english' => 'required',
            'first_name_arabc' => 'required',
            'second_name_english' => 'required',
            'second_name_arabic' => 'required',
            'family_name_english' => 'required',
            'family_name_arabic' => 'required',
            'sex' => 'required',
            'nationality' => 'required',
            'id_no' => 'required',
            'id_type' => 'required',
            'province' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'level' => 'required',
            'sub_license' => 'required',
            'date_of_birth' => 'required',
            'license_type' => 'required',

            'document' => 'required',


            
        ]);
         
        if($validator->fails()) {
            //$result = $validator->messages();
            //return response()->validationError($result, 422);
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);   
        }


        $student = Student::find($request->id);
        $student->first_name_english = $request->first_name_english ;
        $student->first_name_arabc = $request->first_name_arabc ;
        $student->second_name_english = $request->second_name_english ;
        $student->second_name_arabic = $request->second_name_arabic ;
        $student->family_name_english = $request->family_name_english ;
        $student->family_name_arabic = $request->family_name_arabic ;

        $student->sex = $request->sex ;
        $student->nationality = $request->nationality ;
        $student->id_type = $request->id_type ;
        $student->id_no = $request->id_no ;
        $student->province = $request->province ;
        $student->address = $request->address ;
        $student->phone = $request->phone ;
        $student->email = $request->email ;
        $student->level = $request->level ;
        $student->date_of_birth = $request->date_of_birth ;
        $student->sub_license = $request->sub_license ;
        $student->license_type = $request->license_type ;
 
       

        if($request->document){
            $image=$request->file('document');
            if ($image){
            $image_name=Str::random(20);
            $ext=strtolower($image->getClientOriginalExtension());
            $image_full_name=$image_name.'.'.$ext;
            $upload_path='student/document/';
            $image_url=$upload_path.$image_full_name;
            $success=$image->move($upload_path,$image_full_name);
                if ($success) {
                $student['document']=$image_url;
                    }
                }
        }else{
            $student['document'] = $student->document;
        }
        
            



        $student->save();

        return response()->success([
            'success' => 'sucess',
            'message'=>'Student update Successfully',
            'result' => $student,
          ],200);
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        
        $student = Student::find($request->id)->delete();
        if(!empty($student)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Student Deleted Successfully',
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Student Data Available not here',
              ],200);
        }
    }


    public function search(Request $request)
    {
        $search=$request->searchKey;
   
        $serach_student=Student::where('first_name_english', 'like','%'.$search.'%')
                                ->orWhere('second_name_english', 'like','%'.$search.'%')
                                ->orWhere('license_type', 'like','%'.$search.'%')
                                ->orWhere('id', 'like','%'.$search.'%')
                                ->orWhere('phone', 'like','%'.$search.'%')
                                ->get();
        if($serach_student){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Student Search Successfully',
                'result' => $serach_student,
                ],200);
        }else{
            return response()->success([
                'success' => 'sucess',
                'message'=>'Student Search Value Not Found',
                ],404);
        }
        
     
    }
}
