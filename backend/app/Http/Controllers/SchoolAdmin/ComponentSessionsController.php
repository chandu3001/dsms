<?php



namespace App\Http\Controllers\SchoolAdmin;



use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\CommunicationMode;

use App\Models\ComponentMap;

use App\Models\TrainingMode;

use App\Models\ComponentSessions;







use App\Models\MediaFiles;



use Validator;

use Illuminate\Support\Facades\Storage;



class ComponentSessionsController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function index(Request $request)

    {

        

        $list = ComponentSessions::all();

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

    

    public function get_sessions_with_ids($comp_id,$mol_id){

        

          $list = ComponentSessions::where('plan_components',$comp_id)->where('mode_of_learning',$mol_id)->get();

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

public function get_sessions_with_idss($comp_id,$mol_id,$school_id){

        

          $list = ComponentSessions::where('school_id', $school_id)->where('plan_components',$comp_id)->where('mode_of_learning',$mol_id)->get();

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

            'session_name' => 'required',

            'session_name_arabic' => 'required',

            'school_id' => 'required',

            'plan_components' => 'required',

            'mode_of_learning' => 'required',


        ]);

		

	//	print_r($request->fields);



        if($validator->fails()) {

            $messages = $validator->errors()->all();

            $msg = $messages[0];

            $data['message'] = $msg;

            return response()->validationError($data, 422);

        } else {

       $exist_data = ComponentSessions::where('plan_components',$request->plan_components)->where('mode_of_learning',$request->mode_of_learning)
       ->where('session_name',$request->session_name)->count();
       if(!empty($exist_data>0)){

        
      return response()->error([

          'error' => 'True',

          'message'=>'Session name Already Exists',

          'result' => ComponentSessions::all(), 

        ],422);

       }

        $component_session = new ComponentSessions();
        $component_session->session_name = $request->session_name;
        $component_session->session_name_arabic = $request->session_name_arabic;
        $component_session->school_id = $request->school_id;
        $component_session->plan_components = $request->plan_components;
        $component_session->mode_of_learning = $request->mode_of_learning;
        $component_session->save();

        

        if($component_session->wasRecentlyCreated){

            return response()->success([

                'success' => 'success',

                'message'=>'Session added successfully',

                'result' => ComponentSessions::all(), 

              ],200);

         }

         else{

            return response()->success([

                'success' => 'fail',

                'message'=>'somthing went wrong',

                'result' => (Object) array(), 

              ],200);

         }}

    }



    /**

     * Display the specified resource.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function show($id)

    {

    

		$list = ComponentSessions::where("school_id",$id)->get();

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

    

		$list = ComponentSessions::where("id",$id)->first();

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

            'session_name' => 'required',

            'session_name_arabic' => 'required',

            'school_id' => 'required',

        ]);



        if($validator->fails()) {

            $messages = $validator->errors()->all();

            $msg = $messages[0];

            $data['msg'] = $msg;

            return response()->validationError($data, 422);

        }

       

        $component_session = ComponentSessions::whereId($id)->first();

       

        if(isset($request->session_name)){

            $component_session->session_name = $request->session_name;

            $component_session->session_name_arabic = $request->session_name_arabic;

            $component_session->school_id = $request->school_id;

        }



        

        

        $component_session->save();

       

        if($component_session->exists){

            return response()->success([

                'success' => 'success',

                'message'=>'Session updated successfully',

                'result' => ComponentSessions::whereId($id)->get(), 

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

        $component_session = ComponentSessions::whereId($id)->first();

        if($component_session){

        $component_session->delete();

        return response()->success([

            'success' => 'success',

            'message'=>'Session Deleted successfully',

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

