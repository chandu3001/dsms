<?php



namespace App\Http\Controllers\SchoolAdmin;



use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\CommunicationMode;

use App\Models\ComponentMap;

use App\Models\TrainingMode;

use App\Models\Errors;

use App\Models\EvaluationResults;

use App\Models\ErrorsSettings;




/* added by robin on 23-09-2022 */

use Auth;

use App\Models\Trainer;

/* added by robin on 23-09-2022 */




use App\Models\MediaFiles;



use Validator;

use Illuminate\Support\Facades\Storage;



class EvaluationResultsController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function index(Request $request)

    {

        

        $list = EvaluationResults::all();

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

            'error_name' => 'required|unique:errors,error_name',

            'error_name_arabic' => 'required|unique:errors,error_name_arabic',

            'group_id' =>'required',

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



        $error = new Errors();

        $error->error_name = $request->error_name;

        $error->error_name_arabic = $request->error_name_arabic;

        $error->group_id = $request->group_id;

        $error->school_id = $request->school_id;

        $error->status = $request->status;

        

        $error->save();

        

        if($error->wasRecentlyCreated){

            return response()->success([

                'success' => 'success',

                'message'=>'Error  added successfully',

                'result' => Errors::all(), 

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

    

		$list = Errors::where("school_id",$id)->get();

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

    

		$list = Errors::where("id",$id)->first();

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

            // 'minor_error' => 'required',

            // 'minor_error_group' => 'required',

            // 'major_error' =>'required',

            // 'result'=> 'required',



        ]);



        if($validator->fails()) {

            $messages = $validator->errors()->all();

            $msg = $messages[0];

            $data['msg'] = $msg;

            return response()->validationError($data, 422);

        }

       

        $error = EvaluationResults::whereId($id)->first();

        

           

        if(isset($request->minor_error)){

            $error->minor_error = json_encode($request->minor_error);

            $error->minor_error_group = json_encode($request->minor_error_group);

            $error->major_error =  json_encode($request->major_error);

            // $error->result = $request->result;

            if(!empty($error->major_error)){
                $error->result = 1;
            }else{

                if(count($error->minor_error) > 5){
                    $error->result = 2;
                }else{
                    $error->result = 3;
                }
            }

        }



        

        

        $error->save();

       

        if($error->exists){

            return response()->success([

                'success' => 'success',

                'message'=>'Evaluation results  updated successfully',

                'result' => EvaluationResults::whereId($id)->get(), 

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

        $error = Errors::whereId($id)->first();

        if($error){

        $error->delete();

        return response()->success([

            'success' => 'success',

            'message'=>'Error  Deleted successfully',

          ],200);

        }

        else{

            return response()->success([

                'success' => 'fail',

                'message'=>'No Data Found',

              ],200);

         }

       

    }

    

    /*

    public function get_evaluation_result(Request $request)

    {

        $validator = Validator::make($request->all(), [

           // 'test' =>'required',

            'minor_error_allowed' => 'required',

            'major_error_allowed' => 'required',

            'license_type_id'=> 'required',

            'sublicense_type_id' => 'required',

            'sub1'                => 'required',

            'sub2' =>'required',

            'sub3' =>'required'

        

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

       

        $result = ErrorsSettings::where('test','>=','Evaluation')->where('minor_error_allowed','>=',$request->minor_error_allowed)

                                  ->where('major_error_allowed','>=',$request->major_error_allowed)

                                  ->where('license_type_id','=',$request->license_type_id)

                                  ->where('sublicense_type_id','=',$request->sublicense_type_id)

                                  ->where('sub1','=',$request->sub1)

                                  ->where('sub2','=',$request->sub2)

                                  ->where('sub3','=',$request->sub3)

                                  ->first('level');

        

        if($result->exists){

            return response()->success([

                'success' => 'success',

                'result' => $result, 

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

    

    */
    
    
    
    
    
    
    
    
     /*added by robin on 22-02-2022 - start */
     
     
     
         /*added by robin on 22-02-2022 - start */

     public function store__evaluation_result(Request $request)

     {
         
         
         $datas=$request->all();
         
         print_r($datas);
         exit;
 
         $validator = Validator::make($request->all(), [
 
             'school_id' => 'required',
 
             'student_id' => 'required',
 
             'no_eval_minor_error' =>'required',
 
             'no_eval_major_error'=> 'required',

             'applied_level' => 'required',
 
             'evaluation_result' => 'required',
 
             //'police_approval'=> 'required',
 
 
 
 
         ]);
 
 
 
 
         $user_id = Auth::user()->id;
         
        
        
         $trainer_ids =Trainer::where('user_id','=',$user_id)->select('id')->first();
         $trainer_id =$trainer_ids->id;
 
         if($validator->fails()) {
 
             $messages = $validator->errors()->all();
 
             $msg = $messages[0];
 
             $data['msg'] = $msg;
 
             return response()->validationError($data, 422);
 
         }
 
 
 
         $results = new EvaluationResults();
 
         $results->student_id = $request->student_id;
 
         $results->school_id = $request->school_id;
         
         /*modified by robin on 25-09-2022 */
 
         $results->minor_error = json_encode($request->minor_error);
 
         $results->major_error = json_encode($request->major_error);
 
         $results->no_eval_minor_error = $request->no_eval_minor_error;

         $results->no_eval_major_error = $request->no_eval_major_error;
         $results->applied_level = $request->applied_level;
         $results->evaluation_result = $request->evaluation_result;

         $results->police_approval = 0;


         $results->trainer_id = $trainer_id;
        
 
         $results->save();
 
 
 
         if($results->wasRecentlyCreated){
 
             return response()->success([
 
                 'success' => 'success',
 
                 'message'=>'Evaluation Results  added successfully',
 
                 'result' => EvaluationResults::whereId($results->id)->get(),
 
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
   
     /*added by robin on 22-02-2022 - end */
    
   /* modified by robin on 22-0-2022 - Start */
    public function get_evaluation_result(Request $request)

    {
        
       $data=$request->all();
        
       
        $validator = Validator::make($request->all(), [

           // 'test' =>'required',

            'no_eval_minor_error' => 'required',

            'no_eval_major_error' => 'required',

            'license_type_id'=> 'required',

            'sublicense_type_id' => 'required',

            //'sub1'                => 'required',

           // 'sub2' =>'required',

            //'sub3' =>'required',
            'student_id' =>'required',
            'school_id' =>'required'

        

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

       

   
        
        
       // $student_result=Student::where('id','=',$request->student_id)->first('level');
        
        
        $student_result=Student::leftJoin("levels", "levels.id", "=", "students.level")
                        ->where('students.id','=',$request->student_id)
                        ->select('students.level','levels.level_name')
                       
                        ->first();
 
       
      
        $plan_level=$student_result->level;
        
        $applied_planname=$student_result->level_name;
        
        
      
        
         
        $query = ErrorsSettings::where('test','>=','Evaluation')
                                  ->where('license_type_id','=',$request->license_type_id)

                                  ->where('sublicense_type_id','=',$request->sublicense_type_id);
                                  
                                  
         if($request->sub1)
         {
             $query->where('sub1','=',$request->sub1);
         }
         
          if($request->sub2)
         {
         $query->where('sub2','=',$request->sub2);
         }
         
          if($request->sub3)
         {

         $query->where('sub3','=',$request->sub3);
         }
         
        
          $query->where('level','=',2);
         

          $query->select('level','major_error_allowed','minor_error_allowed');
          $result=$query->first();
          
          //print_r($result);
         // echo "<br>";
          //exit;
          
       
        $major_error_intermediate=@$result->major_error_allowed;
         
         
         
        $minor_error_intermediate=@$result->minor_error_allowed;
         
        
         
        $plan_type_intermediate = @$result->level;
        
        
        
        
        $query_export = ErrorsSettings::where('test','>=','Evaluation')
                                  ->where('license_type_id','=',$request->license_type_id)

                                  ->where('sublicense_type_id','=',$request->sublicense_type_id);
                                  
                                  
         if($request->sub1)
         {
             $query_export->where('sub1','=',$request->sub1);
         }
         
          if($request->sub2)
         {
            $query_export->where('sub2','=',$request->sub2);
         }
         
          if($request->sub3)
         {

            $query_export->where('sub3','=',$request->sub3);
         }
         
        
          $query_export->where('level','=',3);
         

          $query_export->select('level','major_error_allowed','minor_error_allowed');
          $result_export=$query_export->first();
          
       
          
       
        $major_error_export=@$result_export->major_error_allowed;
         
         
         
        $minor_error_export=@$result_export->minor_error_allowed;
         
        
         
        $plan_type_export = @$result_export->level;
        
        
        
        $no_eval_minor_error=$request->no_eval_minor_error;
        
        $no_eval_major_error=$request->no_eval_major_error;
        
       
        $plan_result=""; 
         $plan_result_id="";
        
        if($no_eval_major_error == $major_error_export  && $no_eval_minor_error <= $minor_error_export )
        {
            $plan_result= "Expert Level";
             $plan_result_id=3;
        }
         else if($no_eval_major_error == $major_error_intermediate && $no_eval_minor_error <= $minor_error_intermediate )
        {
            $plan_result= "Intermediate Level";
             $plan_result_id=2;
        }
        else
        {
            $plan_result= "Beginner";
            $plan_result_id=1;
        }
        
        /*added by robin on 25-09-2022 */
        $output['applied_planname']=$applied_planname;
        $output['plan_result']=$plan_result;
        
        $output['applied_planname_id']=$plan_level;
        $output['evaluation_result_id']=$plan_result_id;

        

        if($result){

            return response()->success([

                'success' => 'success',

                'result' => $output, 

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

    

     /* modified by robin on 22-0-2022 - End */


    
    
    
    

    public function testarray(){

        

         $error = new EvaluationResults();

         

         $array=array("test","test2");





        $error->minor_error = json_encode($array);

        $error->save();die;

        

        

        

        

    }

}

