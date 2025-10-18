<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Validator;

class RoleController extends AdminController
{
    protected $role_class;
    public function __construct()
    {
        //parent::__construct();
        $this->role_class = Role::class;
    }

    public function index()
    {

        //$check_role = $this->checkPermission('role_view');
        
        $get_all_roles = Role::All();
      
        $all_roles = $get_all_roles;
        if(count($all_roles) > 0){
            foreach($all_roles as $r => $role){
                $label_name = str_replace("_"," ",$role->name);
                $all_roles[$r]->label_name = ucfirst($label_name);
            }
            $data = [
                'rows' => $all_roles,
            ];
            return response()->success([
                      'success' => 'sucess',
                      'message'=>'All Roles',
                      //'result' => $data,
                      'result' => $get_all_roles, 
                  ],200);
        }else{
             return response()->error(
                   [
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 404);
        }

    }

    public function store(Request $request, $id){
        if($id>0){
            //$this->checkPermission('role_update');
            $row = Role::find($id);
            if (empty($row)) {
                 return response()->error(
                   [
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 404);
            }
        }else{
            //$this->checkPermission('role_create');
            $row = new Role();
        }
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        $role_name = str_replace(' ', '_', $request->input('name'));
        $role_name = strtolower($role_name);
        $res = Role::create(['guard_name' => 'web', 'name' => $role_name]);
        if ($res) {
            if($id > 0 ){
                return response()->success([
                      'success' => 'success',
                      'message'=>'Role Updated',
                      'result' => $res, 
                      
                  ],200);

            }else{
                return response()->success([
                      'success' => 'success',
                      'message'=>'Role Added',
                      'result' => $res, 

                      
                  ],200);
            }
        }else{
             return response()->error(
                   [
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Something went wrong !'
                   ], 400);
        }
    }
    
    public function role_destroy($id,Request $request){
        $get_role = Role::find($id);
        
        if(!empty($get_role)){
            $get_role->delete();
            return response()->success([
                      'success' => 'sucess',
                      'message'=>'Role deleted successfully',
                      'result' => $get_role, 
                    ],200);
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'Invalid data',
                      'result' => (Object) array(), 
                    ],422);
        }
        
    }
    
    public function permission_matrix(){
        $permissions = Permission::all();
        $permissiongrp = [];
        $permissions_group = [
            'other' => []
        ];
        if (!empty($permissions)) {
            foreach ($permissions as $p => $permission) {
                $sCheck = strpos($permission->name, '_');
                if ($sCheck == false) {
                    $permissions_group['other'][] = $permission;
                    continue;
                }
                $grName = substr($permission->name, 0, $sCheck);
                $label_name = str_replace("_"," ",$permission->name);
                $permission->label_name = ucfirst($label_name);
                $permissions[$p]->label_name = ucfirst($label_name);
                if (!isset($permissions_group[$grName]))
                    $permissions_group[$grName] = [];
                    $permissions_group[$grName][] = $permission;
                
            }
        }
        if (empty($permissions_group['other'])) {
            unset($permissions_group['other']);
        }
        $roles = Role::all();
        
        $selectedIds = [];
        if (!empty($roles)) {
            foreach ($roles as $role) {
                $selectedIds[$role->id] = [];
                $selected = $role->permissions;
                if (!empty($selected)) {
                    foreach ($selected as $permission) {
                        $selectedIds[$role->id][] = $permission->id;
                    }
                }
            }
        }
        
        $data = [
            'permissions'       => $permissions,
            'roles'             => $roles,
            'permissions_group' => $permissiongrp,
            'selected_role_permissions'       => $selectedIds,
            'role'              => $role
        ];
        
        return response()->success([
                          'success' => 'sucess',
                          'message'=>'Permissions & roles',
                          'result' => $data
                        ],200);

        
    }
    
    public function role_assign(Request $request){
        
        // dd($request);
        $validator = Validator::make($request->all(), [
            'role_id' => 'required',
            'permission_id' => 'required',
            'check_status' => 'required',
        ]);
        
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        $role_id = $request->role_id;
        $permissionId = $request->permission_id;
        $role = Role::find($role_id);
        if (!empty($role)) {
            $permission = Permission::find($permissionId);
            if($request->check_status == 1){
                $role->givePermissionTo($permission);
            }else{
                $role->revokePermissionTo($permission);

            }

            return response()->success([
                          'success' => 'sucess',
                          'message'=>'Permission updated',
                          'result' => $role,
                        ],200);
            
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'Invalid Data',
                      'result' => (Object) array(), 
                    ],404);
        }

    }
    
    public function role_edit($id){
        $get_role = Role::find($id);
        
        if(!empty($get_role)){
           return response()->success([
                          'success' => 'sucess',
                          'message'=>'Role Information',
                          'result' => $get_role,
                        ],200); 
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'Invalid Data',
                      'result' => (Object) array(), 
                    ],404);
        }
        
    }
    
    public function get_roles_permissions($id){
        $role = Role::find($id);
        
        if(!empty($role)){
          $permissions = $role->permissions;
       
          $permissions_list = [];
          foreach($permissions as $l => $list){
              $permissions_list[$l]['permission_id'] = $list->id;
          }
          return response()->success([
                          'success' => 'sucess',
                          'message'=>'Permissions list',
                          'result' => $permissions_list,
                        ],200); 
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'Invalid Data',
                      'result' => (Object) array(), 
                    ],404);
        }
    }
     public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            //'permission' => 'required',
        ]);
    
        $role = Role::find($id);
        $role->name = $request->input('name');
        $role->save();
    
        $role->syncPermissions($request->input('permission'));
    
        // return redirect()->route('roles.index')
        //                 ->with('success','Role updated successfully');
         return response()->success([
                          'success' => 'sucess',
                          'message'=>'Role updated successfully',
                         // 'result' => $permissions_list,
                        ],200); 
    }
    
    
    
    
}
