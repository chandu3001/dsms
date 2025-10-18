<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use App\Models\Organization;
use App\Models\User;
use Carbon\Carbon;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class OrganizationController extends Controller
{
      /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 10);

        if ($request->query('query')) {
            $query = ($request->query('query'));
            $data = Organization::where('group_name_english','LIKE','%'.$query.'%')->latest()->paginate($perPage);
        }else {
            # code...
            $data = Organization::latest()->paginate($perPage);
        }

        if(count($data) > 0){
            return response()->success([
                'success' => 'success',
                'message'=>'Student Data List',
                'result' => $data,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Student Data Not Available in Database',
                'result' => $data,
            ],422);
        }
        // $org = Organization::all();
        // if(!empty($org)){
        //     return response()->success([
        //         'success' => 'success',
        //         'message'=>'Organization Data List',
        //         'result' => $org,  
        //     ],200);
        // }else{
        //     return response()->success([
        //         'success' => 'success',
        //         'message'=>'Organization Data Not Available in Database',
        //     ],503);
        // }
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
            'group_name_english' => 'required',
            'group_name_arabic' => 'required',
            'group_url' => 'required',
            'role'=>'required',
			'group_admin_name' => 'required',
            'group_admin_email' => 'required|unique:users,email',
            'password' => 'required',
			
        ]);
		
           
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
		
		
		
		$creat_organization_user=new User;
		$creat_organization_user->name=$request->group_admin_name;
		$creat_organization_user->email=$request->group_admin_email;
	    $creat_organization_user->password=Hash::make($request->password);
	    $creat_organization_user->role=$request->role;


		$creat_organization_user->save();
		
		$creat_organization=new Organization;
		$creat_organization->user_id = $creat_organization_user->id;
		$creat_organization->group_name_english = $request->group_name_english;
		$creat_organization->group_name_arabic =  $request->group_name_arabic;
		$creat_organization->group_url =  $request->group_url;
		
		$creat_organization->save();


		if($creat_organization) {

        return response()->success([
            'success' => 'success',
            'message'=>'Organaization Added Successfully',
          ],200);
		}  else {
			
			return response()->success([
            'success' => 'failed',
            'message'=>'Error While Creating Organaization',
          ],200);
			
			
		}
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id = Null)
    {
      //  $org = Organization::find($request->id);
      
      //  $org = Organization::leftJoin('users)'
        
        
        $org = Organization::leftJoin('users', function($join) {
      $join->on('users.id', '=', 'organizations.user_id');
    })
    ->where('organizations.id',$id)
    ->first([
        'users.id',
        'users.email',
        'organizations.group_name_english',
        
        
    ]);
    
    //echo "saD";print_r($org);die;
        if(!empty($org)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Organization Detail Information',
                'result' => $org,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Not Available this Organization Information',
              ],200);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id = Null)
    {
        $org = Organization::find($request->all());
        if(!empty($org)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Organization Detail Information',
                'result' => $org,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Not Available this Organization Information',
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
    public function update(Request $request, $id=Null)
    {
        $validator = Validator::make($request->all(), [
            'group_name_english' => 'required',
            'group_name_arabic' => 'required',
            'group_url' => 'required',
            'group_admin_name' => 'required',
            'group_admin_email' => 'required',
            'password' => 'required',
        ]);

           
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $org = Organization::find($request->id);
        $data = $request->all();
        $organizationUpdate = $org->update($data);
        return response()->success([
            'success' => 'success',
            'message'=>'Organaization Update Successfully',
          ],200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request ,$id=null)
    {
        $org = Organization::find($request->id)->delete();
        if(!empty($org)){
            return response()->success([
                'success' => 'success',
                'message'=>'Organization Deleted Successfully',
            ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Organization Data Available not here',
            ],200);
        }
    }


    public function search(Request $request)
    {
        $search=$request->searchKey;
   
        $serach_trainer=Organization::where('group_name_english', 'like','%'.$search.'%')
                                ->orWhere('group_admin_name', 'like','%'.$search.'%')
                                ->orWhere('group_admin_email', 'like','%'.$search.'%')
                                ->get();
        if($serach_trainer){
            return response()->success([
                'success' => 'success',
                'message'=>'Organization Search Successfully',
                'result' => $serach_trainer,
                ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Organization Search Value Not Found',
                ],404);
        }
        
    }

    public function invoice(Request $request, $id = Null)
    {
        $org = Organization::find($request->id);
        if(!empty($org)){
            return response()->success([
                'success' => 'success',
                'message'=>'Organization Invoice Information',
                'result' => $org,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Not Available this Organization Invoice Information',
              ],404);
        }
    }
	
	
	   public function organization_login(Request $request){


        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
            'remember_me' => 'boolean',
			'organization_id' =>'required'
        ]);

        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $credentials = request(['email', 'password']);
		
		

        if(!Auth::attempt($credentials)){
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Unauthorized login'
                    ], 401);
        }else {
					$user_id=Auth::user()->id;
					
					$organization_validation=Organization::where('id',$request->organization_id)->where('user_id',$user_id)->get();
					
					 if(count($organization_validation) == 0){
						 
						 return response()->error([
									'error' => 'true',
									'result' => (Object) array(), 
								    'message' => 'Unauthenticated user'
								], 400);
						 
						 
					 }
					
					
					
			
                $user = $request->user();
             
              /*  if(!is_super_admin()){
                    return response()->error([
                      'error' => 'true',
                      'result' => (Object) array(), 
                      'message' => 'Unauthenticated user'
                    ], 400);

                }*/
                $tokenResult = $user->createToken('Personal Access Token');

                $token = $tokenResult->token;
                if ($request->remember_me){
                    $token->expires_at = Carbon::now()->addWeeks(1);
                }
                
                $token->save();
                
                
                   //$rolename=Auth::user()->getRoleNames();
				   
				  // print_R($rolename);die;

                     $permissions = DB::table('role_has_permissions')
                     ->select('permission_id','permissions.name as permission_name')
                     ->leftJoin('permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                     ->leftJoin('roles', 'roles.id', '=', 'role_has_permissions.role_id')
                    ->where('roles.name','groups')
                    ->get(); 

                
                  $userdata = [
                    
                     'id' =>  Auth::user()->id,
                     'fullName' =>  Auth::user()->name,
                     'ArabicName' =>  Auth::user()->arabic_name,
                     'username' =>  Auth::user()->username,
                     'avatar' =>  Auth::user()->profile_image,
                     'email' =>  Auth::user()->email,
                     'role' =>  'Groups',
                     'permissions' =>  $permissions,

                    ];
                

                $response_ary = [
                                    'access_token' => $tokenResult->accessToken,
                                    'token_type' => 'Bearer',
                                    'expires_at' => Carbon::parse($tokenResult->token->expires_at)->toDateTimeString(),
                                    'userdata' => $userdata,
                                ];
             
              
                return response()->success([
                      'success' => 'sucess',
                      'message'=>'logged in successfully',
                      'result' => $response_ary,
                      
                    ],200);
        }


    }
	
	
	 public function org_all(Request $request) 
    {
        $perPage = $request->query('per_page', 10);

       
 $data = Organization::All;
        if(count($data) > 0){
            return response()->success([
                'success' => 'success',
                'message'=>'Student Data List',
                'result' => $data,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Student Data Not Available in Database',
                'result' => $data,
            ],422);
        }
        // $org = Organization::all();
        // if(!empty($org)){
        //     return response()->success([
        //         'success' => 'success',
        //         'message'=>'Organization Data List',
        //         'result' => $org,  
        //     ],200);
        // }else{
        //     return response()->success([
        //         'success' => 'success',
        //         'message'=>'Organization Data Not Available in Database',
        //     ],503);
        // }
    }


}
