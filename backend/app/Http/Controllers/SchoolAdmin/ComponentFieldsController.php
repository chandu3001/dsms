<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ComponentsFields;
use App\Models\Components;

use Validator;

class ComponentFieldsController extends Controller
{
    //

    public function add_components(Request $request){
      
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

    }

    public function get_component($id){
        $component = Components::find($id);
        if(!empty($component)){
            if(!empty($component->mode_of_learning)){
                $component->mode_of_learning = json_decode($component->mode_of_learning);
            }
            if(!empty($component->resources)){
                $component->resources = explode(",",$component->resources);
            }
            $data = array('component' => $component,
                          'mode_of_learning' => $component->mode_of_learning,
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

    public function update_components(Request $request,$id){
        $validator = Validator::make($request->all(), [
            'name' => 'required',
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
            $component->mode_of_learning = json_encode($request->mode_of_learning);
            $component->component_type = $request->component_type;
            $component->communication_mode = $request->communication_mode;
            
            if(!empty($request->resources)){
                $resources = $request->resources;
                
                foreach($resources as $row){
                   $list_ary[] = $row; 
                }
                $list_resources = implode(",",$list_ary);
                $component->resources = $list_resources;
            }else{
                $component->resources = '';
            }
            
            if(!empty($component->mode_of_learning)){
                $component->mode_of_learning = json_decode($component->mode_of_learning);
            }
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
    



}
