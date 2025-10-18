<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Components;
use App\Models\ComponentFields;
use App\Models\ComponentMap;
use Illuminate\Support\Facades\DB;
use Validator;

class ComponentController extends Controller
{
    //

   /* public function add_components(Request $request){
      
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $component = new Components;
        $component->name = $request->name;
         $component->schools_id = $request->schools_id;
        $component->arabic_name = $request->arabic_name;
        $component->communication_mode = $request->communication_mode;
        if(!empty($request->mode_of_learning)){
            $component->mode_of_learning = json_encode($request->mode_of_learning);
        }else{
            $component->mode_of_learning = '';
        }
        if(!empty($request->resources)){
            $resources = $request->resources;
            foreach($resources as $row){
               $list_ary[] = $row['value']; 
            }
            $list_resources = implode(",",$list_ary);
            $component->resources = $list_resources;
        }else{
            $component->resources = '';
        }
        $component->component_type = $request->component_type;
        $component->save();
        if(!empty($component->mode_of_learning)){
            $component->mode_of_learning = json_decode($component->mode_of_learning);
        }
        return response()->success([
                      'success' => 'success',
                      'message'=>'Component added',
                      'result' => $component, 
                    ],200);

    }*/
    
    
    public function add_components(Request $request){
      
        $validator = Validator::make($request->all(), [
           // 'name' => ['required','unique:plan_components'],
           
           'name' =>'required',
            'status' =>'required',
            'plan_type_id' =>'required',
        ]);
         
          // modified the validation details by robinon 30-09-2022
          
          
          
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        

        $valu= Components::where('name',$request->name)->where('schools_id',$request->schools_id)->where('deleted_at',NULL)->get();
      
      
        
        if(count($valu)>0){
            
            $result ="Component Name Already Exists";
            return response()->validationError($result, 422);
        }
        
        $component = new Components;
        $component->name = $request->name;
        $component->schools_id = $request->schools_id;
        $component->arabic_name = $request->arabic_name;
        
        // modified by robinon 30-09-2022 
        $component->plan_type_id = $request->plan_type_id;
        
        
        
        $component->max_session_capacity = $request->max_session_capacity;
        $component->max_session_legal_capacity = $request->max_session_legal_capacity;
      //  $component->communication_mode = $request->communication_mode;
        $component->status = $request->status;
        if(!empty($request->mode_of_learning)){
            
            //$component->mode_of_learning = json_encode($request->mode_of_learning);
            $component->mode_of_learning = json_encode($request->mode_of_learning);
        }else{
            $component->mode_of_learning = '';
        }
        /*if(!empty($request->resources)){
            $resources = $request->resources;
            foreach($resources as $row){
               $list_ary[] = $row['value']; 
            }
            $list_resources = implode(",",$list_ary);
            $component->resources = $list_resources;
        }else{
            $component->resources = '';
        }*/
        
        if(!empty($request->resources)){
            $component->resources = json_encode($request->resources);
        }else{
            $component->resources = ''; 
        }
        
        if(!empty($request->trainer_mode)){
          //  $component->trainer_mode = json_encode($request->trainingMode);
            $component->trainer_mode = $request->trainer_mode;
        }else{
            $component->trainer_mode = '';
        }
        
        
        
        /*if(!empty($request->component_type)){
            $component->component_type = json_encode($request->component_type);
        }else{
            $component->component_type = '';
        }*/
        
        
        $component->component_type = $request->component_type;
        $component->save();
      /*  if(!empty($component->mode_of_learning)){
            $component->mode_of_learning = json_decode($component->mode_of_learning);
        }*/
        return response()->success([
                      'success' => 'success',
                      'message'=>'Component added',
                      'result' => $component, 
                    ],200);

    }

    public function get_component($id){
        $component = Components::find($id);
        
        //print_R( $component);die;
        if(!empty($component)){
            if(!empty($component->mode_of_learning)){
                $component->mode_of_learning = json_decode($component->mode_of_learning);
                $component->resources = json_decode($component->resources);
           
                foreach($component->mode_of_learning as $mol){
    
                    $value1 = DB::table('component_sessions')->where('plan_components',$component->id)->where('mode_of_learning',$mol->id)->whereNull('deleted_at')->get();
                   $array[] = array('id'=>$mol->id ,'name'=>$mol->name ,'arb_name'=>$mol->arb_name,'sessions'=>$value1);

                }
            }
            // if(!empty($component->resources)){
            //     $component->resources = explode(",",$component->resources);
            // }
            $data = array('component' => $component,
                          'mode_of_learn' => $array
                          );
                            
            return response()->success([
                      'success' => 'success',
                      'message'=>'Component found',
                      'result' => $data, 
                    ],200);

        }else{
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 404);
        }

    }

	public function get_label($school_id)
	{
		$labels = Components::select('resources')->where("schools_id",$school_id)->latest()->first();
		return response()->success([
                      'success' => 'success',
                      'message'=>'Component found',
                      'result' => $labels, 
                    ],200);

	}
	public function get_session_time($id)
	{
		$data  = ComponentMap::select('data')->find($id);
		$data->data = json_decode($data->data);
		if(count($data->data) > 0)
			return response()->success([
                      'success' => 'success',
                      'message'=>'data found',
                      'result' => array("time_per_session" => $data->data[0]->time_sesstion), 
                    ],200);

		
	}

    public function update_components(Request $request,$id){
        $validator = Validator::make($request->all(), [
             'name' => ['required'],
             'status' =>'required',
             'plan_type_id' =>'required',
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        $component = Components::find($id);
        if(!empty($component)){
            $component->name = $request->name;
            $component->schools_id = $request->schools_id;

            $component->arabic_name = $request->arabic_name;
            
            // modified by robinon 30-09-2022 
            $component->plan_type_id = $request->plan_type_id;
            
            /*$component->mode_of_learning = json_encode($request->mode_of_learning);*/
            $component->component_type = $request->component_type;
            $component->max_session_capacity = $request->max_session_capacity;
            $component->max_session_legal_capacity = $request->max_session_legal_capacity;
         //   $component->communication_mode = $request->communication_mode;
            
           /* if(!empty($request->resources)){
                $resources = $request->resources;
                
                foreach($resources as $row){
                   $list_ary[] = $row; 
                }
                $list_resources = implode(",",$list_ary);
                $component->resources = $list_resources;
            }else{
                $component->resources = '';
            }*/
            
            if(!empty($request->mode_of_learning)){
                $component->mode_of_learning = json_encode($request->mode_of_learning);
            }
            
            if(!empty($request->resources)){
                $component->resources = json_encode($request->resources);
            }
            
             if(!empty($request->trainer_mode)){
                $component->trainer_mode = $request->trainer_mode;
            }
            
            $component->status = $request->status;
            $component->save();
            return response()->success([
                      'success' => 'success',
                      'message'=>'Component updated',
                      'result' => $component, 
                    ],200);

        }else{
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 404);
        }

    }


    public function component_fieldlist(Request $request){
        $get_components_fields = ComponentFields::all();
        if(!$get_components_fields->isEmpty()){
            return response()->success([
                      'success' => 'success',
                      'message'=>'List found',
                      'result' => $get_components_fields, 
                    ],200);

        }else{
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 200);
        }

    }
     
    public function componentfields_list(Request $request){ 
        $get_components_fields = ComponentFields::all();
        if(!$get_components_fields->isEmpty()){
            return response()->success([
                      'success' => 'success',
                      'message'=>'List found',
                      'result' => $get_components_fields, 
                    ],200);

        }else{
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 200);
        }

    }
    
    public function component_list(Request $request,$id){
        //$get_components = Components::all();
      $get_components = Components::where('schools_id',$id)->whereNotNull('plan_type_id')->whereNull('deleted_at')->get();
      
     // $get_components = Components::where('schools_id',$id)->whereNotNull('plan_type_id')->whereNull('deleted_at')->where('status','1')->get();
      
      
    //   foreach( $get_components as $component){
          
    //         if(!empty($component->mode_of_learning)){
    //             $component->mode_of_learning = json_decode($component->mode_of_learning);
    //             $number = 0;
    //             foreach($component->mode_of_learning as $mol){
                 

    //                 $count = DB::table('component_sessions')->where('plan_components',$component->id)->where('mode_of_learning',$mol->id)->whereNull('deleted_at')->count();
                    
    //                 // $array[] = array('sessions'=>$value1);
                    
    //                 $number += $count;
    //                 // $array[] = array('id'=>$mol->id ,'name'=>$mol->name ,'arb_name'=>$mol->arb_name,'sessions'=>$value1);
    //             }

    //             $array[] = array(
    //                 'id'=>$component->id,
    //                 'schools_id'=>$component->schools_id,
    //                 'name'=>$component->name,
    //                 'arabic_name'=>$component->arabic_name,
    //                 'component_type'=>$component->component_type,      
    //                 'sessions'=>$number
    //             );
    //         }
    //   }
      
        if(!$get_components->isEmpty()){
            return response()->success([
                      'success' => 'success',
                      'message'=>'List found',
                      'result' => $get_components, 
                    ],200);

        }else{
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 200);
        }

    }

    public function component_list_with_sessions(Request $request,$id){
        //$get_components = Components::all();
      $get_components = Components::where('schools_id',$id)->whereNotNull('plan_type_id')->whereNull('deleted_at')->where('status','1')->get();
      

      foreach( $get_components as $component){
          
            if(!empty($component->mode_of_learning)){
                $component->mode_of_learning = json_decode($component->mode_of_learning);
                $number = array();
                // foreach($component->mode_of_learning as $mol){
                 

                    $count = DB::table('component_sessions')->select('id','session_name','session_name_arabic')
                    ->where('plan_components',$component->id)
                    ->whereNull('deleted_at')->get()->toArray();
                    
                    
                    $tabs = DB::table('component_mapping')->select('id','sub_tab_name','data')
                    ->where('type_id',$component->id)
                    ->get()->toArray();
                    // $array[] = array('sessions'=>$value1);
                    // print_r($number);
                    // print_r($count);
                    // die;
                    // array_push($number,$count);
                    // $array[] = array('id'=>$mol->id ,'name'=>$mol->name ,'arb_name'=>$mol->arb_name,'sessions'=>$value1);
                // }

                $array[] = array(
                    'id'=>$component->id,
                    'schools_id'=>$component->schools_id,
                    'name'=>$component->name,
                    'arabic_name'=>$component->arabic_name,
                    // 'number'=>$number,      
                    // 'count'=>$number,      
                    'component_type'=>$component->component_type,    
                    'subtabs' => $component->mode_of_learning,
                    'sessions'=>$count
                );
            }
      }
      
        if(!$get_components->isEmpty()){
            return response()->success([
                      'success' => 'success',
                      'message'=>'List found',
                      'result' => $array, 
                    ],200);

        }else{
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 200);
        }

    }
    
    public function learningmode_dropdown($id){
      

                    
                    
                    $tabs = DB::table('component_mapping')->select('id','sub_tab_name')
                    ->where('type_id',$id)
                    ->get()->toArray();
                   
               
        if(count($tabs) >0 ){
            return response()->success([
                      'success' => 'success',
                      'message'=>'List found',
                      'result' => $tabs, 
                    ],200);

        }else{
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 200);
        }

    }
    

    public function component_list_with_plantype(Request $request,$id,$plan_type_id){
        //$get_components = Components::all();
      $get_components = Components::where('schools_id',$id)->where('plan_type_id',$plan_type_id)->where('status','1')->get();

      foreach( $get_components as $component){

            if(!empty($component->mode_of_learning)){
                $component->mode_of_learning = json_decode($component->mode_of_learning);
                $number = array();
             


                    $count = DB::table('component_sessions')->select('id','session_name','session_name_arabic')
                    ->where('plan_components',$component->id)
                    ->whereNull('deleted_at')->get()->toArray();
                    
                    
               $tabs = DB::table('component_mapping')->select('id','sub_tab_name')
                    ->where('type_id',$component->id)
                    ->get()->toArray();

               
                $array[] = array(
                    'id'=>$component->id,
                    'schools_id'=>$component->schools_id,
                    'name'=>$component->name,
                    'arabic_name'=>$component->arabic_name,
                    // 'number'=>$number,
                    // 'count'=>$number,
                    'component_type'=>$component->component_type,
                     'subtabs'=>$tabs,
                    'sessions'=>$count
                );
            }
      }

        if(!$get_components->isEmpty()){
            return response()->success([
                      'success' => 'success',
                      'message'=>'List found',
                      'result' => $array,
                    ],200);

        }else{
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(),
                       'message' => 'Not Found'
                   ], 200);
        }

    }


      /*added by robin on 30-09-2022 - end */
    
    public function component_delete($id){
        $get_component = Components::where('id',$id)->first();
        if(!empty($get_component)){
            $get_component->delete();
            return response()->success([
                      'success' => 'success',
                      'message'=>'Deleted successfully',
                      'result' => (Object) array(), 
                    ],200);
        }else{
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 404);
        }
        
    }
    
    public function get_mode_of_learning_schoolid($school_id){


    }
    
    
    public function price_hours($id){
      
                 $data = DB::table('component_mapping')->select('data','type_id')->where('id',$id)
                    ->get()->toArray();
                    
           if(count($data) > 0 ){          
                    
                $json_data= json_decode($data[0]->data);
               /* echo $json_data[0]->price;die;
                print_R($json_data);die;*/
                
              //  print_R($json_data);die;
                    
                $price= $json_data[0]->price;
                   
                $total_hours = $json_data[0]->total_hours;
                
                $id=$data[0]->type_id;

       
            return response()->success([
                      'success' => 'success',
                      'id' => $id,
                      'price' => $price,
                      'total_hours' => $total_hours,
                    ],200);

        }else{
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 200);
        }

    }



}
