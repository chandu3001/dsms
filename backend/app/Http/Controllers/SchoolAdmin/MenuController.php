<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;

use Validator;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       
        $list = Menu::whereSchool_id(auth()->user()->schools_id)->first();
    
        if($list){ 
             $array = json_decode($list->menu_array, true);
     $list->menu_array = $array;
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
        $validator = Validator::make($request->all(), [
            'menu_array' => 'required|json',
            // 'slug' => 'nullable',
            // 'target' => 'required|in:_self,_blank,_parent',
            // 'position' => 'required|in:header,footer',
        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
       
        $menu = Menu::whereSchool_id(auth()->user()->schools_id)->first();
        if(!$menu){
             $menu = new Menu();
        }
     
        $menu->school_id = auth()->user()->schools_id;
        $menu->menu_array = $request->menu_array;
       
        // $menu->label = $request->label;
        // $menu->slug = $request->slug;
        // $menu->target = $request->target;
        // if(isset($request->col_key)){
        //     $menu->col_key = $request->col_key;
        // }
        // if(isset($request->parent)){
        //     $menu->parent = $request->parent;
        // }
        // if(isset($request->menu_order)){
        //     $menu->menu_order = $request->menu_order;
        // }
        // if(isset($request->class)){
        //     $menu->class = $request->class;
        // }
        
        $menu->save();
     $menu = Menu::whereSchool_id(auth()->user()->schools_id)->first();
     $array = json_decode($menu->menu_array, true);
 
     $menu->menu_array = $array;
        if($menu){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Menu Update successfully',
                'result' => $menu, 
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
    
    $list = Menu::whereSchool_id(auth()->user()->schools_id)->whereId($id)->get();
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
            'label' => 'required',
            'slug' => 'nullable',
            'target' => 'required|in:_self,_blank,_parent',
            'position' => 'required|in:header,footer',
        ]);

        if($validator->fails()) {
            $messages = $validator->errors()->all();
            $msg = $messages[0];
            $data['msg'] = $msg;
            return response()->validationError($data, 422);
        }
       
        $menu = Menu::whereSchool_id(auth()->user()->schools_id)->whereId($id)->first();
        if(!$menu){
           
        return response()->success([
            'success' => 'fail',
            'message'=>'Menu not Exist',
            'result' => (Object) array(), 
          ],200);
       }
        if(isset($request->position)){
            $menu->position = $request->position;
        }

        if(isset($request->label)){
            $menu->label = $request->label;
        }

        if(isset($request->slug)){
            $menu->slug = $request->slug;
        }
        if(isset($request->target)){
            $menu->target = $request->target;
        }

        if(isset($request->col_key)){
            $menu->col_key = $request->col_key;
        }
        if(isset($request->parent)){
            $menu->parent = $request->parent;
        }
        if(isset($request->menu_order)){
            $menu->menu_order = $request->menu_order;
        }
        if(isset($request->class)){
            $menu->class = $request->class;
        }
        
        $menu->save();
       
        if($menu->exists){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Menu update successfully',
                'result' => Menu::whereSchool_id(auth()->user()->schools_id)->get(), 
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
        $menu = Menu::whereSchool_id(auth()->user()->schools_id)->whereId($id)->first();
        if($menu){
        $menu->delete();
        return response()->success([
            'success' => 'sucess',
            'message'=>'Menu Deleted successfully',
            'result' => Menu::whereSchool_id(auth()->user()->schools_id)->get(), 
          ],200);
        }
        else{
            return response()->success([
                'success' => 'fail',
                'message'=>'No Data Found',
                'result' => (Object) array(), 
              ],200);
         }
       
    }
}
