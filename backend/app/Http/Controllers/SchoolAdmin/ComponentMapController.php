<?php



namespace App\Http\Controllers\SchoolAdmin;



use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\CommunicationMode;

use App\Models\ComponentMap;



use App\Models\MediaFiles;



use Validator;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;



class ComponentMapController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function index(Request $request)

    {

        

        $list = CommunicationMode::all();

        if($list){

            return response()->success([

            'success' => 'sucess',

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

        

        $json_decode=json_encode($request->data);

       // print_r($json_decode);

        $validator = Validator::make($request->all(), [

			'type_id' => 'required',

			'school_id' => 'required',



			'type_name' => 'required',

			'data' => 'required',

  

       

        ]);

		



        if($validator->fails()) {

            $messages = $validator->errors()->all();

            $msg = $messages[0];

            $data['msg'] = $msg;

            return response()->validationError($data, 422);

        }

       

echo $request->sub_tab_name;die;

        $communicationmap = new ComponentMap();

        $communicationmap->type_id = $request->type_id;

        $communicationmap->school_id = $request->school_id;

		$communicationmap->sub_tab_name = $request->sub_tab_name;

		$communicationmap->type_name = $request->type_name;

		$communicationmap->data = $json_decode;



        $communicationmap->save();

        

        if($communicationmap->wasRecentlyCreated){

            return response()->success([

                'success' => 'sucess',

                'message'=>'Communication Configuration added successfully',

                'result' => ComponentMap::all(), 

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

    public function show($type_id)

    {

    

		$list = ComponentMap::where('type_id',$type_id)->get();
        $component_datas=DB::table('plan_components')->find($type_id);

 
        $array=array();
        foreach ($list as $list1){
       
        array_push($array,[
            "id"=>$list1->id,
            "type_id"=>$list1->type_id,
            "school_id"=>$list1->school_id,
            "type_name"=>$list1->type_name,
            "sub_tab_name"=>$list1->sub_tab_name,
            "data"=>$list1->data,
            "created_at"=>$list1->created_at,
            "max_session_capacity"=>$component_datas->max_session_capacity,
            "max_session_legal_capacity"=>$component_datas->max_session_legal_capacity,
                                            ]);
        }

		if($list){

    			return response()->success([

    			'success' => 'sucess',

    			'message'=>'Data Found',

    			'result' => $array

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

    public function get_price_hours($type_id)

    {

		$list = ComponentMap::where('type_id',$type_id)->get('data');

		

		 $list_decode[]="";

		 $price[]="";

		 $hours[]="";

		 

		foreach($list as $listdata){

		    if($listdata->data!="") {

		        $list_decode[]=json_decode($listdata->data);

		    }
   
		}


		foreach($list_decode as $data){


		    if($data!=""){

		        $price[]=$data[0]->price;

		        $hours[]=$data[0]->total_hours;

		    }

		}


         $price_sum_array=array_sum($price);

         $hours_sum_array=array_sum($hours);

         $price_list_array=[ 'price'=>$price_sum_array,'hours'=>$hours_sum_array];

		if($list){

    			return response()->success([

    			'success' => 'sucess',

    			'message'=>'Data Found',

    			'result' => $price_list_array
    			// 'result' => $list
                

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

       /* $validator = Validator::make($request->all(), [

            'name' => 'required',

        ]);



        if($validator->fails()) {

            $messages = $validator->errors()->all();

            $msg = $messages[0];

            $data['msg'] = $msg;

            return response()->validationError($data, 422);

        }*/

        

        $json_encode=json_encode($request->data);

       // print_r($json_decode);

        $validator = Validator::make($request->all(), [

		

			'data' => 'required',

  

       

        ]);

		



        if($validator->fails()) {

            $messages = $validator->errors()->all();

            $msg = $messages[0];

            $data['msg'] = $msg;

            return response()->validationError($data, 422);

        }

       

        $communicationmap = ComponentMap::whereId($id)->first();

       

        if(isset($request->data)){

            $communicationmap->data = $json_encode;

        }



        

        

        $communicationmap->save();

       

        if($communicationmap->exists){

            return response()->success([

                'success' => 'sucess',

                'message'=>'Component Config Updated Successfully',

                'result' => ComponentMap::whereId($id)->get(), 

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

        $communication = Communication::whereId($id)->first();

        if($communication){

        $communication->delete();

        return response()->success([

            'success' => 'sucess',

            'message'=>'Testmonial Deleted successfully',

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

