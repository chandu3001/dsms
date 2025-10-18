<?php

namespace App\Http\Controllers;
use App\Http\Controllers\MainScheduleGroupController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;
use Illuminate\Support\Facades\Response;
use App\Models\SubscriptionPlan;
use App\Models\LicenseType;
use App\Models\SubLicenseLevelone;
use App\Models\SubLicenseLevelTwo;
use App\Models\SubLicenseLevelThree;
use App\Models\User;
use App\Models\WaitingList;
use App\Models\StudentMeta;
use App\Models\SubscriptionPayments;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\MainScheduleGroup;


use App\Models\MainSchedule;


class Waitinglist_Controller extends Controller
{
 public function primary_waitinglist_school_id($schoo_id){

    $waitingList=DB::table('waiting_list')
    ->select(
        'waiting_list.*',
        'waiting_list_type.*',
        'evaluation_status.*',
        'waiting_list.id as id',
        'subscription_plans.name as subscription_plans_name',
        'subscription_plans.arabic_name as subscription_plans_arabic_name',
        'levels.level_name as level_name',
        'evaluation_status.name as evaluation_status_name',
        'waiting_list_type.name as waiting_list_type_name',
        'a.name as license_type_name',
        'b.name as sub_license_name',
        'sublicense_level_one.name as sub_license_lv1_name',
        'sublicense_level_two.name as sub_license_lv2_name',
        'sublicense_level_three.name as sub_license_lv3_name',
        'users.name as student_name',
        'users.arabic_name as student_name_arabic',
        'users.email as student_email',
        'users.gender as student_gender'
        )
    ->leftJoin('waiting_list_type','waiting_list_type.id','waiting_list.waiting_list_type')
    ->leftJoin('subscription_plans','subscription_plans.id','waiting_list.subscription_plan')
    ->leftJoin('levels','levels.id','subscription_plans.level_id')
    ->leftJoin('license_types as a','a.id','subscription_plans.license_type_id')
    ->leftJoin('license_types as b','b.id','subscription_plans.sub_license_id')
    ->leftJoin('sublicense_level_one','sublicense_level_one.id','subscription_plans.sub_license_lv1_id')
    ->leftJoin('sublicense_level_two','sublicense_level_two.id','subscription_plans.sub_license_lv2_id')
    ->leftJoin('sublicense_level_three','sublicense_level_three.id','subscription_plans.sub_license_lv3_id')
    ->leftJoin('students','students.id','waiting_list.student_id')
    ->leftJoin('users','users.id','students.user_id')
    ->leftJoin('evaluation_status','evaluation_status.id','waiting_list.evaluation_status')
    ->where('waiting_list.school_id',$schoo_id)
    ->get();
					

        return response()->error([
                   'error' => 'false',
                   'success' => 'true',
                   'result' =>  $waitingList, 
                   'message' => 'Waiting List Fetched'
               ], 200);
  
 }

     public function primary_waitinglist_search(Request $request){
    
        $query=DB::table('waiting_list')
        ->select(
            'waiting_list.*',
            'waiting_list_type.*',
            'evaluation_status.*',
            'waiting_list.id as id',
            'subscription_plans.name as subscription_plans_name',
            'subscription_plans.arabic_name as subscription_plans_arabic_name',
            'levels.level_name as level_name',
            'evaluation_status.name as evaluation_status_name',
            'waiting_list_type.name as waiting_list_type_name',
            'a.name as license_type_name',
            'b.name as sub_license_name',
            'sublicense_level_one.name as sub_license_lv1_name',
            'sublicense_level_two.name as sub_license_lv2_name',
            'sublicense_level_three.name as sub_license_lv3_name',
            'users.name as student_name',
            'users.arabic_name as student_name_arabic',
            'users.email as student_email',
            'users.gender as student_gender',
            )
        ->leftJoin('waiting_list_type','waiting_list_type.id','waiting_list.waiting_list_type')
        ->leftJoin('subscription_plans','subscription_plans.id','waiting_list.subscription_plan')
        ->leftJoin('levels','levels.id','subscription_plans.level_id')
        ->leftJoin('license_types as a','a.id','subscription_plans.license_type_id')
        ->leftJoin('license_types as b','b.id','subscription_plans.sub_license_id')
        ->leftJoin('sublicense_level_one','sublicense_level_one.id','subscription_plans.sub_license_lv1_id')
        ->leftJoin('sublicense_level_two','sublicense_level_two.id','subscription_plans.sub_license_lv2_id')
        ->leftJoin('sublicense_level_three','sublicense_level_three.id','subscription_plans.sub_license_lv3_id')
        ->leftJoin('students','students.id','waiting_list.student_id')
        ->leftJoin('users','users.id','students.user_id')
        ->leftJoin('evaluation_status','evaluation_status.id','waiting_list.evaluation_status')
        ->where('waiting_list.school_id',$request->school_id);
        if($request->waiting_list_type>0){
            $query->where('waiting_list_type',$request->waiting_list_type);
                                            }
        if($request->evaluation_status>0){
         $query->where('evaluation_status',$request->evaluation_status);
          }
          $result= $query->get();
    					
    
            return response()->error([
                       'error' => 'false',
                       'success' => 'true',
                       'result' =>  $result, 
                       'message' => 'Waiting List Fetched'
                   ], 200);
      
     }

     public function get_evaluation_status(){
                $result=DB::table('evaluation_status')->get();
                return response()->error([
                    'error' => 'false',
                    'success' => 'true',
                    'result' =>  $result, 
                    'message' => 'Data List Fetched'
                ], 200);
     }

     public function get_waitinglist_type(){
        $result=DB::table('waiting_list_type')->get();
        return response()->error([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $result, 
            'message' => 'Data List Fetched'
        ], 200);
    }

    public function view_primary_waitinglist($id){
    
        $waitingList=DB::table('waiting_list')
        ->select(
            'waiting_list.*',
            'waiting_list_type.*',
            'evaluation_status.*',
            'waiting_list.id as id',
            'subscription_plans.name as subscription_plans_name',
            'subscription_plans.arabic_name as subscription_plans_arabic_name',
            'levels.level_name as level_name',
            'evaluation_status.name as evaluation_status_name',
            'waiting_list_type.name as waiting_list_type_name',
            'a.name as license_type_name',
            'b.name as sub_license_name',
            'sublicense_level_one.name as sub_license_lv1_name',
            'sublicense_level_two.name as sub_license_lv2_name',
            'sublicense_level_three.name as sub_license_lv3_name',
            'users.name as student_name',
            'users.arabic_name as student_name_arabic',
            'users.email as student_email',
            'users.gender as student_gender',
            )
        ->leftJoin('waiting_list_type','waiting_list_type.id','waiting_list.waiting_list_type')
        ->leftJoin('subscription_plans','subscription_plans.id','waiting_list.subscription_plan')
        ->leftJoin('levels','levels.id','subscription_plans.level_id')
        ->leftJoin('license_types as a','a.id','subscription_plans.license_type_id')
        ->leftJoin('license_types as b','b.id','subscription_plans.sub_license_id')
        ->leftJoin('sublicense_level_one','sublicense_level_one.id','subscription_plans.sub_license_lv1_id')
        ->leftJoin('sublicense_level_two','sublicense_level_two.id','subscription_plans.sub_license_lv2_id')
        ->leftJoin('sublicense_level_three','sublicense_level_three.id','subscription_plans.sub_license_lv3_id')
        ->leftJoin('students','students.id','waiting_list.student_id')
        ->leftJoin('users','users.id','students.user_id')
        ->leftJoin('evaluation_status','evaluation_status.id','waiting_list.evaluation_status')
        ->where('waiting_list.id',$id)
        ->first();
    					
    
            return response()->error([
                       'error' => 'false',
                       'success' => 'true',
                       'result' =>  $waitingList, 
                       'message' => 'Waiting List Fetched'
                   ], 200);
      
    }

    public function update_evaluation_status(Request $request){
    
        $validator = Validator::make($request->all(), [
            'evaluation_status' => 'required',
            'waiting_list_type' => 'required',
            'id' => 'required',
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }else{
    
            DB::table('waiting_list')->where('id', $request->id)
            ->update([
                'evaluation_status' => $request->evaluation_status,
                'waiting_list_type' => $request->waiting_list_type,
             ]);
    
             return response()->error([
                'error' => 'false',
                'success' => 'true',
                'message' => 'Waiting List Fetched'
            ], 200);  
            
        }
    }

    public function checking_evaluation_amount_is_paid($student_id){
    
       $check =  DB::table('waiting_list')->where('student_id',$student_id)->where('status',0)->first();
    
       return response()->error([
        'error' => 'false',
        'result' => $check->is_evaluation_amount_paid,
        'message' => ' Fetched'
    ], 200); 
    
    }

    public function Trigger_waitingList($id){
     
            $schedule_group=DB::table('main_schedule_groups')->find($id);
            $subscription_id = $schedule_group->subscription_id;
            $subscription_data = DB::table('subscription_plans')->find($subscription_id);
            $plan_type = $subscription_data->plan_type_id;
            
            $max_session_capacity=DB::table('plan_components')->where('id',$schedule_group->component_id)->select('max_session_capacity')->first();
            if($plan_type==2){
               
            $waitingList = DB::table('waiting_list')
            ->where('evaluation_plan_id',$schedule_group->subscription_id)
            ->where('is_evaluation_amount_paid',1)
            ->where('is_plan_amount_paid',0)
            ->where('status',1)
            ->where('moved_to_publishing_list',0)
            ->limit($max_session_capacity->max_session_capacity)
            ->get();
            }else{

                $waitingList = DB::table('waiting_list')
                ->where('subscription_plan',$schedule_group->subscription_id)
                ->where('moved_to_AWL',1)->where('status',1)
                ->where('moved_to_publishing_list',0)
                ->limit($max_session_capacity->max_session_capacity)
                ->get();
            }

           
            // dd($waitingList);
            foreach($waitingList as $wl){
             
                $awl_exists = DB::table('active_waiting_list')
                ->leftJoin('waiting_list','waiting_list.id','active_waiting_list.waiting_list_id')
                ->where('schedule_group_id',$schedule_group->id)
                ->where('waiting_list_id',$wl->id)->first();


         if(empty($awl_exists)){
       

        $awl_exists1 = DB::table('active_waiting_list')
        ->leftJoin('main_schedule_groups','main_schedule_groups.id','active_waiting_list.schedule_group_id')
        ->leftJoin('waiting_list','waiting_list.id','active_waiting_list.waiting_list_id')
        ->where('main_schedule_groups.subscription_id',$schedule_group->subscription_id)
        ->where('main_schedule_groups.component_id',$schedule_group->component_id)
        ->where('main_schedule_groups.mode_of_learn_id',$schedule_group->mode_of_learn_id)
        ->where('waiting_list_id',$wl->id)->first();

    if(empty($awl_exists1)){
        
         DB::table('active_waiting_list')->insert([
                        "waiting_list_id"=>$wl->id,
                        "schedule_group_id"=>$id,
                        "awl_status"=>1,
                        "status"=>1,
           ]);
        }

     
       
                }
               
    
            }
    
         
            return 1;
     
    
    }

    public function get_the_wl_awl_data(Request $request){
        $schedule_ids = $request->schedule_ids;
        $school_id = $request->school_id;
        $array = [];
        $confirmd_students = 0;
        $published_students = 0;
        $awl = [];
        $max = 0;
        
        $subscription_plans = DB::table('main_schedule_groups')
            ->whereIn('id',$schedule_ids)
            ->where('status', 1)
            ->pluck('subscription_id');
        
        $wl = DB::table('waiting_list')
            ->leftJoin('students','students.id','waiting_list.student_id')
            ->leftJoin('users','users.id','students.user_id')
            ->select('users.name as student_name','students.id_number as student_id','waiting_list.id as wl_id')
            ->where('waiting_list.school_id', $school_id)
            ->where(function($query) use ($subscription_plans) {
                $query->whereIn('waiting_list.evaluation_plan_id',$subscription_plans)
                ->orWhereIn('waiting_list.subscription_plan',$subscription_plans);
            })
            ->where('waiting_list.is_plan_amount_paid',1)
            ->get();
     
        foreach($wl as $data){
            $val = DB::table('active_waiting_list')
            ->where('waiting_list_id',$data->wl_id)
            ->whereIn('schedule_group_id',$schedule_ids)
            ->count();

            if($val==0){
                array_push($array,$data);
            }
        }

       
        foreach($schedule_ids as $schedule_id) {
            $schedule_group=DB::table('main_schedule_groups')->find($schedule_id);
            $schedule_data = [
                'id' => $schedule_group->id,
                'name' => $schedule_group->name_en
            ];

            $awl_data = DB::table('active_waiting_list')
                ->leftJoin('waiting_list','waiting_list.id','active_waiting_list.waiting_list_id')
                ->leftJoin('students','students.id','waiting_list.student_id')
                ->leftJoin('users','users.id','students.user_id')
                // ->where('active_waiting_list.is_published',0)
                ->where('active_waiting_list.schedule_group_id', $schedule_id)
                ->where('students.id','!=','')
                ->select('users.name as student_name','students.id_number as student_id','active_waiting_list.id as awl_id')
                ->get();
            if($awl_data){
                foreach($awl_data as $akey => $awldata) {
                    $awl_data[$akey]->schedule = $schedule_data;
                    array_push($awl, $awl_data[$akey]);
                }
            }

            
            $max_session_capacity=DB::table('plan_components')->where('id',$schedule_group->component_id)->select('max_session_capacity')->first();
        
            if($max_session_capacity!=""){
                $max += $max_session_capacity->max_session_capacity ?? 0;
            }  else {
                $max += 0;
            }

            $confirmd_students_count = DB::table('active_waiting_list')
                ->where('active_waiting_list.is_published',1)
                ->where('active_waiting_list.is_confirmed',1)
                ->where('active_waiting_list.schedule_group_id',$schedule_id)
                ->where('active_waiting_list.status',1)
                ->count();
            $confirmd_students += $confirmd_students_count;
            $published_students_count = DB::table('active_waiting_list')
                ->where('active_waiting_list.is_published',1)
                ->where('active_waiting_list.is_confirmed',0)
                ->where('active_waiting_list.schedule_group_id',$schedule_id)
                ->where('active_waiting_list.status',1)
                ->count();
            $published_students += $published_students_count;
        }

        $data = [
            "waiting_list" => $array,
            "active_waiting_list" => $awl,
            "waiting_list_count" => count($array),
            "schedule_capacity" => $max,
            "confirmd_students" => $confirmd_students,
            "published_students" => $published_students,
        ];
        return response()->success([
            'error' => 'false',
            'result' =>$data,
            'message' => ' Fetched'
        ], 200); 
    }
    
    
    public function gget_the_wl_awl_data(Request $request){
        
        $val=explode(',',$request->schedule_id);
           
            if(isset($val[0]) && $val[0]!=""){
           
              // print_r($subscription_plan);die;
            $subscription_plan = DB::table('main_schedule_groups')->whereIn('id',$val)->select('subscription_id')->get();
            
             $subscriptionplan_id =$subscription_plan[0]->subscription_id;
             $schedule_id=$val;
            
            
            } else
            
            {
                
                    $subscription_plan = DB::table('main_schedule_groups')->where('id',$request->schedule_id)->select('subscription_id')->get();
                    
                     $subscriptionplan_id =$subscription_plan->subscription_id;
                     $schedule_id= $request->schedule_id;
                
            }

                $t=[];
               
                foreach($subscription_plan as $r)
                {
                    
                     $t[]=$r->subscription_id;
                    
                }
                
                
               $count_array=[];
      $schedule_group=DB::table('main_schedule_groups')->whereIn('id',$schedule_id)->select('component_id')->get();
       foreach($schedule_group as $schedule_group_comp){
           
        $max_session_capacity=DB::table('plan_components')->where('id',$schedule_group_comp->component_id)->select('max_session_capacity')->first();

           $count_array[]=$max_session_capacity->max_session_capacity;
         }
       
       
       $max_capacity=array_sum($count_array);
       
 
       $confirmd_students = DB::table('active_waiting_list')
       ->where('active_waiting_list.is_published',1)
       ->where('active_waiting_list.is_confirmed',1)
       ->whereIn('active_waiting_list.schedule_group_id',$schedule_id)
       ->where('active_waiting_list.status',1)
       ->count();
       
       $limit=$max_capacity-$confirmd_students;
       
               // echo "saad";die;

        if(count(array_unique($t)) === 1) { 
            
                        $awl = DB::table('waiting_list')
                        ->leftJoin('students','students.id','waiting_list.student_id')
                        ->leftJoin('users','users.id','students.user_id')
                      //  ->leftJoin('active_waiting_list','active_waiting_list.waiting_list_id','waiting_list.id')
                        ->select('users.name as student_name','students.id_number as student_id','waiting_list.id as wl_id')
                        ->where('waiting_list.moved_to_AWL',0)
                        ->where('waiting_list.evaluation_plan_id',$subscriptionplan_id)
                        ->orWhere('waiting_list.subscription_plan',$subscriptionplan_id)        
                        ->where('students.id','!=','')
                        ->orderBy('added_date','ASC')
                        ->skip(0)
                        ->take($limit)
                        
                
                       ->get();

                      // print_r($wl);die;
                       
                        $wl = DB::table('waiting_list')
                        ->leftJoin('students','students.id','waiting_list.student_id')
                        ->leftJoin('users','users.id','students.user_id')
                      //  ->leftJoin('active_waiting_list','active_waiting_list.waiting_list_id','waiting_list.id')
                        ->select('users.name as student_name','students.id_number as student_id','waiting_list.id as wl_id')
                        ->where('moved_to_AWL',0)
                        ->where('waiting_list.evaluation_plan_id',$subscriptionplan_id)
                        ->orWhere('waiting_list.subscription_plan',$subscriptionplan_id)        
                        ->where('students.id','!=','')
                        ->orderBy('added_date','ASC')
                        ->skip($limit)  
                        ->take(100)
                
                       ->get();
                     /* $array = [];
                    foreach($wl as $data){
                
                           $vals = DB::table('active_waiting_list')
                           ->where('waiting_list_id',$data->wl_id)
                           ->whereIn('schedule_group_id',$schedule_id)
                           ->count();
                
                         if($vals==0){
                    
                            array_push($array,$data);
                         }
                    }*/
   

      /* $awl = DB::table('active_waiting_list')
       ->leftJoin('waiting_list','waiting_list.id','active_waiting_list.waiting_list_id')
       ->leftJoin('students','students.id','waiting_list.student_id')
       ->leftJoin('users','users.id','students.user_id')
       ->where('active_waiting_list.is_published',0)
       ->whereIn('active_waiting_list.schedule_group_id',$schedule_id)
       ->where('students.id','!=','')
       ->select('users.name as student_name','students.id_number as student_id','active_waiting_list.id as awl_id')
       ->get();*/


     //  $schedule_group=DB::table('main_schedule_groups')->find($schedule_id);
       
       
       //print_R($schedule_group);die;
       
       

       

       
       $published_students = DB::table('active_waiting_list')
       ->where('active_waiting_list.is_published',1)
       ->where('active_waiting_list.is_confirmed',0)
       ->whereIn('active_waiting_list.schedule_group_id',$schedule_id)
       ->where('active_waiting_list.status',1)
       ->count();

//print_r($array);die;

       $data = ["waiting_list" => $wl,
      // "active_waiting_list" => $awl,
       "active_waiting_list" =>$awl,
       "waiting_list_count" => count($wl),
       "schedule_capacity" => $max_capacity,
       "confirmd_students" => $confirmd_students,
       "published_students" => $published_students,
       
    ];
    return response()->success([
        'error' => 'false',
        'result' =>$data,
        'message' => ' Fetched'
    ], 200); 
            
            
            
            
        } else {
      return response()->success([
        'error' => 'true',
        'result' =>[],
        'message' => 'Please select schedule with same subscription plan'
    ], 200); 
}



      
    }


    public function get_evaluation_wl($school_id){
        $results =[];
        $plans = DB::table('subscription_plans')
        ->select('*','subscription_plans.name as name','subscription_plans.id as id','subscription_plans.id as id','levels.level_name as level_name',
        'a.name as license_types_name','b.name as sub_license_name',
        'sublicense_level_one.name as sublicense_level_one_name',
        'sublicense_level_two.name as sublicense_level_two_name',
        'sublicense_level_three.name as sublicense_level_three_name',
        )
        ->leftJoin('levels','levels.id','subscription_plans.level_id')
        ->leftJoin('license_types as a','a.id','subscription_plans.license_type_id')
        ->leftJoin('license_types as b','b.id','subscription_plans.sub_license_id')
        ->leftJoin('sublicense_level_one','sublicense_level_one.id','subscription_plans.sub_license_lv1_id')
        ->leftJoin('sublicense_level_two','sublicense_level_two.id','subscription_plans.sub_license_lv2_id')
        ->leftJoin('sublicense_level_three','sublicense_level_three.id','subscription_plans.sub_license_lv3_id')
        ->where('subscription_plans.school_id',$school_id)
        ->where('subscription_plans.plan_type_id',2)
        ->get();
        foreach($plans as $pl){
            //$wl = DB::table('waiting_list')->where('evaluation_plan_id',$pl->id)->where('status','1')->count(); 
            
        $wl = DB::table('waiting_list')->where('evaluation_plan_id',$pl->id)->where(['status' => '1', 'moved_to_AWL' => 0])->count();

            if($wl>0){
                $res = [
                "plan_id"=>$pl->id ,
                "plan_name"=>$pl->name,
                "plan_name_arabic"=>$pl->arabic_name,
                "total_number" => $wl,
                 "level_name"=>$pl->level_name,
                 "license_types_name"=>$pl->license_types_name,
                 "sub_license_name"=>$pl->sub_license_name,
                 "sublicense_level_one_name"=>$pl->sublicense_level_one_name,
                 "sublicense_level_two_name"=>$pl->sublicense_level_two_name,
                 "sublicense_level_three_name"=>$pl->sublicense_level_three_name,
                 "type"=>$pl->level_id == 1 ? "Regular" : "Evaluation ",
                ];
                array_push($results,$res);
            }
            
        }
        
         $wl = DB::table('waiting_list')->where('evaluation_plan_id',$pl->id)->where(['status' => '1', 'moved_to_AWL' => 0])->count();
        return response()->error([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $results, 
            'message' => 'Waiting List Fetched'
        ], 200); 
    
        // $waitingList=DB::table('waiting_list')
        // ->select(
        //     'waiting_list.*',
        //     'waiting_list_type.*',
        //     'evaluation_status.*',
        //     'waiting_list.id as id',
        //     'subscription_plans.name as subscription_plans_name',
        //     'subscription_plans.arabic_name as subscription_plans_arabic_name',
        //     'levels.level_name as level_name',
        //     'evaluation_status.name as evaluation_status_name',
        //     'waiting_list_type.name as waiting_list_type_name',
        //     'a.name as license_type_name',
        //     'b.name as sub_license_name',
        //     'sublicense_level_one.name as sub_license_lv1_name',
        //     'sublicense_level_two.name as sub_license_lv2_name',
        //     'sublicense_level_three.name as sub_license_lv3_name',
        //     'users.name as student_name',
        //     'users.arabic_name as student_name_arabic',
        //     'users.email as student_email',
        //     'users.gender as student_gender',
        //     )
        // ->leftJoin('waiting_list_type','waiting_list_type.id','waiting_list.waiting_list_type')
        // ->leftJoin('subscription_plans','subscription_plans.id','waiting_list.evaluation_plan_id')
        // ->leftJoin('levels','levels.id','subscription_plans.level_id')
        // ->leftJoin('license_types as a','a.id','subscription_plans.license_type_id')
        // ->leftJoin('license_types as b','b.id','subscription_plans.sub_license_id')
        // ->leftJoin('sublicense_level_one','sublicense_level_one.id','subscription_plans.sub_license_lv1_id')
        // ->leftJoin('sublicense_level_two','sublicense_level_two.id','subscription_plans.sub_license_lv2_id')
        // ->leftJoin('sublicense_level_three','sublicense_level_three.id','subscription_plans.sub_license_lv3_id')
        // ->leftJoin('students','students.id','waiting_list.student_id')
        // ->leftJoin('users','users.id','students.user_id')
        // ->leftJoin('evaluation_status','evaluation_status.id','waiting_list.evaluation_status')
        // ->where('subscription_plans.school_id',$school_id)
        // ->where('subscription_plans.plan_type_id',2)
        // ->where('waiting_list.moved_to_AWL',0)
        // ->get();
    					
    
        //     return response()->error([
        //                'error' => 'false',
        //                'success' => 'true',
        //                'result' =>  $waitingList, 
        //                'message' => 'Waiting List Fetched'
        //            ], 200); 
    }

    public function primary_waitinglist_regular_school_id($school_id){
    
        $waitingList=DB::table('waiting_list')
        ->select(
            'waiting_list.*',
            'waiting_list_type.*',
            'evaluation_status.*',
            'waiting_list.id as id',
            'subscription_plans.name as subscription_plans_name',
            'subscription_plans.arabic_name as subscription_plans_arabic_name',
            'levels.level_name as level_name',
            'evaluation_status.name as evaluation_status_name',
            'waiting_list_type.name as waiting_list_type_name',
            'a.name as license_type_name',
            'b.name as sub_license_name',
            'sublicense_level_one.name as sub_license_lv1_name',
            'sublicense_level_two.name as sub_license_lv2_name',
            'sublicense_level_three.name as sub_license_lv3_name',
            'users.name as student_name',
            'users.arabic_name as student_name_arabic',
            'users.email as student_email',
            'users.gender as student_gender',
            )
        ->leftJoin('waiting_list_type','waiting_list_type.id','waiting_list.waiting_list_type')
        ->leftJoin('subscription_plans','subscription_plans.id','waiting_list.subscription_plan')
        ->leftJoin('levels','levels.id','subscription_plans.level_id')
        ->leftJoin('license_types as a','a.id','subscription_plans.license_type_id')
        ->leftJoin('license_types as b','b.id','subscription_plans.sub_license_id')
        ->leftJoin('sublicense_level_one','sublicense_level_one.id','subscription_plans.sub_license_lv1_id')
        ->leftJoin('sublicense_level_two','sublicense_level_two.id','subscription_plans.sub_license_lv2_id')
        ->leftJoin('sublicense_level_three','sublicense_level_three.id','subscription_plans.sub_license_lv3_id')
        ->leftJoin('students','students.id','waiting_list.student_id')
        ->leftJoin('users','users.id','students.user_id')
        ->leftJoin('evaluation_status','evaluation_status.id','waiting_list.evaluation_status')
        ->where('subscription_plans.school_id',$school_id)
        ->where('subscription_plans.plan_type_id',1)
        ->get();
    					
    
            return response()->error([
                       'error' => 'false',
                       'success' => 'true',
                       'result' =>  $waitingList, 
                       'message' => 'Waiting List Fetched'
                   ], 200); 
    
    }

    public function waiting_list_based_on_plan($school_id){
       $results =[];
        $plans = DB::table('subscription_plans')
        ->select('*','subscription_plans.name as name','subscription_plans.id as id','subscription_plans.id as id','levels.level_name as level_name',
        'a.name as license_types_name','b.name as sub_license_name',
        'sublicense_level_one.name as sublicense_level_one_name',
        'sublicense_level_two.name as sublicense_level_two_name',
        'sublicense_level_three.name as sublicense_level_three_name',
        )
        ->leftJoin('levels','levels.id','subscription_plans.level_id')
        ->leftJoin('license_types as a','a.id','subscription_plans.license_type_id')
        ->leftJoin('license_types as b','b.id','subscription_plans.sub_license_id')
        ->leftJoin('sublicense_level_one','sublicense_level_one.id','subscription_plans.sub_license_lv1_id')
        ->leftJoin('sublicense_level_two','sublicense_level_two.id','subscription_plans.sub_license_lv2_id')
        ->leftJoin('sublicense_level_three','sublicense_level_three.id','subscription_plans.sub_license_lv3_id')
        ->where('subscription_plans.school_id',$school_id)
        // ->where('subscription_plans.plan_type_id',1)
        ->get();
        foreach($plans as $pl){
            /*added by robin on 21-09-2022 - start */
            $wl = DB::table('waiting_list')->where('subscription_plan',$pl->id)->where('is_plan_amount_paid','1')->where('status','1')->count(); 
            /*added by robin on 21-09-2022 - end */
            if($wl>0){
                $res = [
                "plan_id"=>$pl->id ,
                "plan_name"=>$pl->name,
                "plan_name_arabic"=>$pl->arabic_name,
                "total_number" => $wl,
                 "level_name"=>$pl->level_name,
                 "license_types_name"=>$pl->license_types_name,
                 "sub_license_name"=>$pl->sub_license_name,
                 "sublicense_level_one_name"=>$pl->sublicense_level_one_name,
                 "sublicense_level_two_name"=>$pl->sublicense_level_two_name,
                 "sublicense_level_three_name"=>$pl->sublicense_level_three_name,
                 "type"=>$pl->level_id == 1 ? "Regular" : "Evaluation Before Regular",
                ];
                array_push($results,$res);
            }
            
        }
        return response()->error([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $results, 
            'message' => 'Waiting List Fetched'
        ], 200); 
    
    }

    public function listing_plan_schedule_students($plan_id){
    
        $wl = DB::table('waiting_list')->where('subscription_plan',$plan_id)
        ->leftJoin('students','students.id','waiting_list.student_id')
        ->leftJoin('users','users.id','students.user_id')
        ->leftJoin('subscription_plans','subscription_plans.id','waiting_list.subscription_plan')
        ->leftJoin('levels','levels.id','subscription_plans.level_id')
        ->select('waiting_list.id as id','students.id_number as student_id','users.name as full_name','users.arabic_name as full_name_ar','dob',
        'users.nationality as nationality','users.city as city','levels.level_name as level','is_evaluation_amount_paid','is_plan_amount_paid')
        ->where('waiting_list.status','1')
        ->where('waiting_list.is_plan_amount_paid','1')
        
        
        ->get();
        /*added by robin on 21-09-2022 */
        
        // added line  ->where('waiting_list.is_plan_amount_paid','1')
    
        return response()->error([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $wl, 
            'message' => 'Waiting List Fetched' 
        ], 200); 
    
    }

    public function schedule_list_based_on_plan($id){
    
            $schedule_list = DB::table('main_schedule_groups')
            ->leftJoin('plan_components','plan_components.id','main_schedule_groups.component_id')
            ->where('subscription_id',$id)->where('main_schedule_groups.status',1)->get();
            //  $component_datas = 
            return response()->error([
                'error' => 'false',
                'success' => 'true',
                'result' =>  $schedule_list, 
                'message' => 'Waiting List Fetched'
            ], 200); 
    
    
    }

    public function on_click_of_schedule($awl_id){

        $waiting_list_id = DB::table('active_waiting_list')->select('waiting_list_id')->find($awl_id)->waiting_list_id;
        $check = DB::table('active_waiting_list')->where('waiting_list_id',$waiting_list_id)->where('is_confirmed',1)->count(); 
        if($check > 0)
        {
            return response()->error([
                'error' => true,
                'success' => false,
                'message' => 'You are already confirmed a schedule!'
            ], 200);
        }

        DB::enableQueryLog();
        $awl = DB::table('active_waiting_list')
            ->leftJoin('main_schedule_groups', 'main_schedule_groups.id', '=', 'active_waiting_list.schedule_group_id')
            ->where('active_waiting_list.is_published', 1)
            ->where('main_schedule_groups.status', 1)
            ->where('active_waiting_list.id', $awl_id)
            ->select('active_waiting_list.*')
            ->first();
        $query = DB::getQueryLog();
            // return  $awl;
        if ($awl) {
            $scheduleSession = DB::table('main_schedule_groups')
                ->leftJoin('main_schedules', 'main_schedules.group_id', '=', 'main_schedule_groups.id')
                ->where('main_schedule_groups.id', $awl->schedule_group_id)
                ->select('main_schedules.*')
                ->first();
            $scheduleCapacity = $scheduleSession->session_capacity;
            $confirmedCount = DB::table('active_waiting_list')
                ->where('is_confirmed', 1)
                ->where('schedule_group_id', $awl->schedule_group_id)
                ->count();
            
            if ($confirmedCount < $scheduleCapacity) {
                DB::table('active_waiting_list')->where('id',$awl_id)->update([
                    "is_confirmed"=> 1,
                    "confirmed_on"=>date('Y-m-d H:i:s'),
                ]);
                return response()->success([
                    'error' => false,
                    'success' => true,
                    'message' => 'Schedule confirmed'
                ], 200);
            } else {
                return response()->error([
                    'error' => true,
                    'success' => false,
                    'message' => 'Schedule already confirmed'
                ], 200);
            }
        } else {
            return response()->error([
                'error' => true,
                'success' => false,
                'message' => 'Schedule not available'
            ], 200); 
        }
       

        // $data = DB::table("active_waiting_list")->find($awl_id);
        // if($data->moved_to_batch == 0){
        //     $waiting_list = DB::table('waiting_list')->find($data->waiting_list_id);
        //     $sessions = DB::table('main_schedules')
        //         ->leftJoin('main_schedule_groups','main_schedule_groups.id','main_schedules.group_id')
        //         ->select(
        //         'main_schedules.id as schedule_id',
        //         'main_schedule_groups.id as main_schedule_group_id',
        //         'main_schedule_groups.component_id',
        //         'main_schedules.session_id'
        //         )
        //         ->where('group_id',$data->schedule_group_id)->get();     

        //     foreach($sessions as $sess){
    
        //         $batch_id = DB::table('session_batch')->insertGetId([
        //             "awl_id" => $awl_id,
        //             "main_schedule" => $sess->schedule_id,
        //             "main_schedule_group" => $sess->main_schedule_group_id,
        //             "main_schedule_session_id" => $sess->session_id,
        //             "component_id" => $sess->component_id,
        //             "batch_status" => 1,
        //             "student_id" => $waiting_list->student_id,
        //         ]);

        //         $student_datas = DB::table('students')->find($waiting_list->student_id);
        //         $user_datas = DB::table('users')->find($student_datas->user_id);
        
        //         if($waiting_list->is_evaluation_amount_paid == 1 && $waiting_list->moved_to_AWL <> 1 && empty($waiting_list->subscription_plan))  { 
        //             $plan_datas = DB::table('subscription_plans')->find($waiting_list->evaluation_plan_id);
        //             DB::table('evaluation_results')->insert([
        //                 "session_batch_id" =>$batch_id,
        //                 "student_id" => $waiting_list->student_id,
        //                 "first_name" => $student_datas->first_name_english,
        //                 "last_name" => $student_datas->second_name_english,
        //                 "family_name" => $student_datas->family_name_arabic,
        //                 "plan" =>$waiting_list->subscription_plan,
        //                 "license_type" => $plan_datas->license_type_id,
        //                 "sub_license_type" => $plan_datas->sub_license_id,
        //                 "sub1" => $plan_datas->sub_license_lv1_id,
        //                 "sub2" => $plan_datas->sub_license_lv2_id,
        //                 "sub3" => $plan_datas->sub_license_lv3_id,
        //                 "school_id" => $plan_datas->school_id,
        //                 "full_name" => $student_datas->first_name_english." ".$student_datas->second_name_english,
        //                 "dob" => $user_datas->dob,
        //                 // "nationality" => $user_datas->nationality,
        //                 // "city" =>  $user_datas->city,
        //                 "applied_level" => $plan_datas->level_id,
        //             ]);
        //         }
        //     }

        //     DB::table("active_waiting_list")->where('id',$awl_id)->update([
        //         "moved_to_batch"=>1,
        //     ]);
    
        //     return response()->error([
        //         'error' => 'false',
        //         'success' => 'true',
        //         'message' => 'Added  Batches'
        //     ], 200); 
    
        // }  else {
        //     return response()->error([
        //         'error' => 'false',
        //         'success' => 'true',
        //         'message' => 'Already added in batches'
        //     ], 200); 
        // } 
    
    }

    public function on_click_of_schedule_cancel($awl_id)
    {
        DB::table('active_waiting_list')->where('id',$awl_id)->update([
            "is_confirmed"=>0,
            "moved_to_batch" => 0
        ]);
        DB::table('session_batch')->where('awl_id',$awl_id)->delete();
        return response()->json([
            'error' => 'false',
            'success' => 'true',
            'message' => 'Successfully canceled schedule'
        ], 200);
    }

    public function get_invoice_list($student_id){
    
        $plans = DB::table('subscription_payments')
        ->select('*','subscription_payments.*',
        'subscription_payments.id as id', 
        'subscription_plans.total_amount as plan_total_amount', 
        'subscription_plans.name as plan_name', 
        'subscription_plans.plan_type_id as plan_type', 
        'subscription_plans.arabic_name as plan_name_arabic', 
        'levels.level_name as level_name',
        'a.name as license_types_name','b.name as sub_license_name',
        'sublicense_level_one.name as sublicense_level_one_name',
        'sublicense_level_two.name as sublicense_level_two_name',
        'sublicense_level_three.name as sublicense_level_three_name',
        'subscription_payments.pay_status as pay_status',
        )
        ->leftJoin('subscription_plans','subscription_plans.id','subscription_payments.subscription_id')
        ->leftJoin('schools','schools.id','subscription_plans.school_id')
        ->leftJoin('levels','levels.id','subscription_plans.level_id')
        ->leftJoin('license_types as a','a.id','subscription_plans.license_type_id')
        ->leftJoin('license_types as b','b.id','subscription_plans.sub_license_id')
        ->leftJoin('sublicense_level_one','sublicense_level_one.id','subscription_plans.sub_license_lv1_id')
        ->leftJoin('sublicense_level_two','sublicense_level_two.id','subscription_plans.sub_license_lv2_id')
        ->leftJoin('sublicense_level_three','sublicense_level_three.id','subscription_plans.sub_license_lv3_id')
        ->where('subscription_payments.student_id',$student_id)->get();
        $array = [];
   
        foreach($plans as $data){

            $plan_amount = $data->plan_total_amount;
            $vat_percent = $data->vat_percentage;

            $array_val = [
                "id"=>$data->id,
                "created_at"=> $data->created_at,
                "invoice_number"=> "INV ".$data->id,
                "pay_status"=> $data->pay_status,
                "subscription_id"=> $data->subscription_id,
                "student_id"=> $data->student_id,
                "plan_name"=> $data->plan_name,
                "plan_type"=> $data->plan_type == 1 ? "Regular" : "Evaluation",
                "plan_name_arabic"=> $data->plan_name_arabic,
                "waiting_list_id"=> $data->waiting_list_id,
                "total_amount"=> ($plan_amount) + (($plan_amount)/100)*($vat_percent),
                "amount"=> ($plan_amount) + (($plan_amount)/100)*($vat_percent),
                
            ];
            array_push($array,$array_val);
        }

        return response()->success([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $array, 
            // 'result' =>  $plans, 0
            'message' => 'invoice list fetched'
        ], 200);
    }



    public function get_invoice_details($payment_id){

        // $plans = DB::table('subscription_payments')
        // ->select('*','subscription_plans.id as id',
        // )
        // ->leftJoin('subscription_plans','subscription_plans.id','subscription_payments.subscription_id')
        // ->leftJoin('license_types as a','a.id','subscription_plans.license_type_id')
        // ->where('subscription_payments.id',$payment_id)->get();
        $plan_id = DB::table('subscription_payments')->where('subscription_payments.id', $payment_id)
        ->select(
        'subscription_plans.name as plan_name',
        'subscription_plans.id as plan_id',
        'subscription_plans.total_amount as plan_total_amount',
        'schools.name as school_name',
        'schools.id as school_id',
        'students.id as student_id',
        'users.name as student_name',
        'subscription_payments.id as id',
        'subscription_payments.created_at as created_at',
        'levels.level_name as level_name',
        'schools.tax_number as tax_number',
        'schools.vat_percentage as vat_percentage',
        'schools.reg_of_commerce as reg_of_commerce',
        )
        ->leftJoin('subscription_plans','subscription_plans.id','subscription_payments.subscription_id')
        ->leftJoin('levels','levels.id','subscription_plans.level_id')
        ->leftJoin('schools','schools.id','subscription_plans.school_id')
        ->leftJoin('students','students.id','subscription_payments.student_id')
        ->leftJoin('users','users.id','students.user_id')
        ->first();
        // dd($plan_id);
        $getsub_plan = DB::table('subscription_plans')->select('components')->where('id',$plan_id->plan_id)
        ->first();
        // dd($plan_id);
              $plan_amount = $plan_id->plan_total_amount;
             //$vat_percent = $plan_id->vat_percentage;
              $vat_percent =$plan_id->vat_percentage;
              $vat_percent_amount=$vat_percent/100;
              $vat_amount=$plan_amount*$vat_percent_amount;

        $top_data_inject = [
            "invoice_no" => $plan_id->id,
            "invoice_date" => $plan_id->created_at,
            "student_id" => $plan_id->student_id,
            "student_name" => $plan_id->student_name,
            "plan_name" => $plan_id->plan_name,
            "level" => $plan_id->level_name,
            "school_name" => $plan_id->school_name,
            "tax_number" => $plan_id->tax_number,
            "reg_of_commerce" => $plan_id->reg_of_commerce,
           // "final_amount_to_be_paid" => ($plan_amount) + (($plan_amount)/100)*($vat_percent),
            "final_amount_to_be_paid" => $plan_amount,
             "vat_percentage"=>$vat_percent,
             "vat_amount"=>$vat_amount,
            "currency" => "SR",
            ];

            // dd($top_data_inject);
       
       $total_plans=array();
      

       
       if(!empty($getsub_plan->components)){
          
         $data= json_decode($getsub_plan->components);
    // dd($data);
             $array = array();
           foreach($data as $component){
              
               $component_data = DB::table('plan_components')->select('name')->where('id',$component->compid)->first();
                $component_amount = DB::table('component_mapping')->where('type_id',$component->compid)->where('school_id',$plan_id->school_id)->first();
                // dd($component_amount);
                $school_id = DB::table('schools')->find($plan_id->school_id);
                if(!empty($component_amount)){
                $component_amount = json_decode($component_amount->data);
                $component_amount = $component_amount[0];
               array_push($array,json_encode([
                    "component_name" => $component_data->name,
                // "number_of_hrs" => $component->total_hours,
                   "compid" => $component->compid,
                   "order" => $component->order,
                   "session_total_price" => $component_amount->price,
                   "total_hours" => $component_amount->total_hours,
                   "sessions" => $component_amount->sessions,
                   "price_per_hr" => $component_amount->pricr_session,
                   "vat_amount" => (($component_amount->price)/100)*($school_id->vat_percentage),
                   "total" => ($component_amount->price) + (($component_amount->price)/100)*($school_id->vat_percentage),
                   "currency" => "SR",
                   "name" => $component_data->name,
                   "vat_percentage" => $school_id->vat_percentage
                  
               ]));}

           }
           $getsub_plan->components = $array;
       }
       array_push($total_plans,$getsub_plan);

   $array = [
    "top_values"=>$top_data_inject,
    "component_datas"=>$total_plans,
];
       return response()->success([
                     'success' => 'sucess',
                     'message'=>'Plan found',
                     'result' => $array, 
                   ],200);

    }


    public function missed_session_invoice_list($student_id){


        $missed_sessions = DB::table('missed_session_invoices')
        ->leftJoin('session_batch','session_batch.id','missed_session_invoices.session_batch')

        ->leftJoin('main_schedule_groups','main_schedule_groups.id','session_batch.main_schedule_group')
        ->leftJoin('plan_components','plan_components.id','session_batch.component_id')
        ->leftJoin('component_sessions','component_sessions.id','session_batch.main_schedule_session_id')
        ->leftJoin('subscription_plans','subscription_plans.id','main_schedule_groups.subscription_id')
        ->leftJoin('license_types','subscription_plans.license_type_id','license_types.id')
        ->leftJoin('sublicense_level_one','subscription_plans.sub_license_lv1_id','sublicense_level_one.id')
        ->leftJoin('sublicense_level_two','subscription_plans.sub_license_lv2_id','sublicense_level_two.id')
        ->leftJoin('sublicense_level_three','subscription_plans.sub_license_lv3_id','sublicense_level_three.id')
        ->leftJoin('levels','levels.id','subscription_plans.level_id')
        ->leftJoin('main_schedules','main_schedules.group_id','main_schedule_groups.id')
        ->leftJoin('users','users.id','main_schedules.trainer_id')
        ->select('missed_session_invoices.id as id',
        'missed_session_invoices.amount as amount',
        'missed_session_invoices.paid_or_not as paid_or_not',
        'missed_session_invoices.created_at as created_at',
        'missed_session_invoices.payment_refference as payment_refference',
        'session_batch.main_schedule_group as batch_id',
        'session_batch.main_schedule as session_id',
        'main_schedule_groups.schedule_type','main_schedule_groups.name_en',
        'component_sessions.session_name as session_name',
        'plan_components.name as component_name'
        ,'subscription_plans.name as subscription_plan'
        ,'license_types.name as license_type','sublicense_level_one.name as sub1',
        'sublicense_level_two.name as sub2','sublicense_level_three.name as sub3',
        'levels.level_name as level','users.name as trainer_name'
        
        )
        ->where('session_batch.student_id',$student_id)
        ->get();

        dd($missed_sessions);

    }
    
    public function evaluation_waiting_list_based_plan($school_id){
    
        $results =[];
        $plans = DB::table('subscription_plans')
        ->select('*','subscription_plans.id as id','levels.level_name as level_name',
        'a.name as license_types_name','b.name as sub_license_name',
        'sublicense_level_one.name as sublicense_level_one_name',
        'sublicense_level_two.name as sublicense_level_two_name',
        'sublicense_level_three.name as sublicense_level_three_name',
        )
        ->leftJoin('levels','levels.id','subscription_plans.level_id')
        ->leftJoin('license_types as a','a.id','subscription_plans.license_type_id')
        ->leftJoin('license_types as b','b.id','subscription_plans.sub_license_id')
        ->leftJoin('sublicense_level_one','sublicense_level_one.id','subscription_plans.sub_license_lv1_id')
        ->leftJoin('sublicense_level_two','sublicense_level_two.id','subscription_plans.sub_license_lv2_id')
        ->leftJoin('sublicense_level_three','sublicense_level_three.id','subscription_plans.sub_license_lv3_id')
        ->where('subscription_plans.level_id','<>',1)
        ->where('subscription_plans.school_id',$school_id)
        ->get();
        foreach($plans as $pl){
            $wl = DB::table('waiting_list')->where('subscription_plan',$pl->id)
            ->where('status',1)
            ->where('evaluation_status','<',6)
            ->where('evaluation_status','>',1)
            ->count(); 
            if($wl>0){
                $res = ["plan_name"=>$pl->name,
                "plan_name_arabic"=>$pl->arabic_name,
                "total_number" => $wl,
                 "level_name"=>$pl->level_name,
                 "license_types_name"=>$pl->license_types_name,
                 "sub_license_name"=>$pl->sub_license_name,
                 "sublicense_level_one_name"=>$pl->sublicense_level_one_name,
                 "sublicense_level_two_name"=>$pl->sublicense_level_two_name,
                 "sublicense_level_three_name"=>$pl->sublicense_level_three_name,
                 "type"=>$pl->level_id == 1 ? "Regular" : "Evaluation Before Regular",
                 "status" => "On Evaluation State"
                ];
                array_push($results,$res);
            }
            
        }
        return response()->error([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $results, 
            'message' => 'Evaluation Waiting List Fetched'
        ], 200); 
    
    }

    public function listing_evaluation_plan_schedule_students_rename($plan_id){
    
        $wl = DB::table('waiting_list')->where('evaluation_plan_id',$plan_id)
        ->leftJoin('students','students.id','waiting_list.student_id')
        ->leftJoin('users','users.id','students.user_id')
        ->leftJoin('subscription_plans','subscription_plans.id','waiting_list.evaluation_plan_id')
        ->leftJoin('levels','levels.id','subscription_plans.level_id')
        ->select('waiting_list.id as id','students.id as student_id','users.name as full_name','users.arabic_name as full_name_ar','dob',
        'users.nationality as nationality','users.city as city','levels.level_name as level','is_evaluation_amount_paid as is_plan_amount_paid')
        ->where('waiting_list.status','1')
        ->where('waiting_list.status','1')
       /* ->where('subscription_plans.level_id','<>',1)
        ->where('evaluation_status','<',6)
        ->where('evaluation_status','>',1)*/
        ->get();
    
        return response()->error([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $wl, 
            'message' => 'Evaluation Waiting List Fetched'
        ], 200); 
    
    }
    
    
    public function listing_evaluation_plan_schedule_students($plan_id){
    
        $wl = DB::table('waiting_list')->where('evaluation_plan_id',$plan_id)
        ->leftJoin('students','students.id','waiting_list.student_id')
        ->leftJoin('users','users.id','students.user_id')
        ->leftJoin('subscription_plans','subscription_plans.id','waiting_list.evaluation_plan_id')
        ->leftJoin('levels','levels.id','subscription_plans.level_id')
        ->select('waiting_list.id as id','students.id_number as student_id','users.name as full_name','users.arabic_name as full_name_ar','dob',
        'users.nationality as nationality','users.city as city','levels.level_name as level','is_evaluation_amount_paid as is_plan_amount_paid')
        ->where('waiting_list.status','1')
        ->where('waiting_list.status','1')
        ->where('subscription_plans.level_id','<>',1)
        ->where('evaluation_status','<',6)
        ->where('evaluation_status','>',1)
        ->get();
    
        return response()->error([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $wl, 
            'message' => 'Evaluation Waiting List Fetched'
        ], 200); 
    
    }

    public function get_active_waiting_list_components($school_id){
    
    $wl = DB::table('active_waiting_list')->get();
    
    return response()->error([
        'error' => 'false',
        'success' => 'true',
        'result' =>  $wl, 
        'message' => 'Waiting List Fetched'
    ], 200); 
    
    }


    public function publish_the_awl($awl_id){
    
       $data = DB::table("active_waiting_list")->find($awl_id);
       if($data->moved_to_batch == 0){
       $waiting_list = DB::table('waiting_list')->find($data->waiting_list_id);
       $sessions = DB::table('main_schedules')
       ->leftJoin('main_schedule_groups','main_schedule_groups.id','main_schedules.group_id')
       ->select(
        'main_schedules.id as schedule_id',
        'main_schedule_groups.id as main_schedule_group_id',
      'main_schedule_groups.component_id',
      'main_schedules.session_id'
      )
       ->where('group_id',$data->schedule_group_id)->get();     
    //    dd($sessions);
       foreach($sessions as $sess){
    
        // $component = DB::table('plan_components')->where('id',$sess->)
    
        DB::table('session_batch')->insert([
            "awl_id" => $awl_id,
            "main_schedule" => $sess->schedule_id,
            "main_schedule_group" => $sess->main_schedule_group_id,
            "main_schedule_session_id" => $sess->session_id,
            "component_id" => $sess->component_id,
            "batch_status" => 1,
            "student_id" => $waiting_list->student_id,
        ]);
    }
    DB::table("active_waiting_list")->where('id',$awl_id)->update([
        "moved_to_batch"=>1,
    ]);
    
    return response()->error([
        'error' => 'false',
        'success' => 'true',
        'message' => 'Added  Batches'
    ], 200); 
    
       }  else {
    
        return response()->error([
            'error' => 'false',
            'success' => 'true',
            'message' => 'Already added in batches'
        ], 200); 
    
       }  
    }

    
    public function list_of_batches($school_id){
    
    $datas = DB::table('session_batch')
    ->leftJoin('main_schedule_groups','main_schedule_groups.id','session_batch.main_schedule_group')
    ->leftJoin('plan_components','plan_components.id','session_batch.component_id')
    ->leftJoin('component_sessions','component_sessions.id','session_batch.main_schedule_session_id')
    ->leftJoin('subscription_plans','subscription_plans.id','main_schedule_groups.subscription_id')
    
    ->leftJoin('license_types','subscription_plans.license_type_id','license_types.id')

    ->leftJoin('sublicense_level_one','subscription_plans.sub_license_lv1_id','sublicense_level_one.id')


    ->leftJoin('sublicense_level_two','subscription_plans.sub_license_lv2_id','sublicense_level_two.id')


    ->leftJoin('sublicense_level_three','subscription_plans.sub_license_lv3_id','sublicense_level_three.id')
    ->leftJoin('levels','levels.id','subscription_plans.level_id')
    
    ->leftJoin('main_schedules','main_schedules.group_id','main_schedule_groups.id')
    
    ->leftJoin('users','users.id','main_schedules.reguler_trainer_id')

    ->where('main_schedule_groups.school_id',$school_id)
    ->select('session_batch.main_schedule_group as batch_id',
    'session_batch.main_schedule as session_id',
    'main_schedule_groups.schedule_type','main_schedule_groups.name_en',
    'component_sessions.session_name as session_name',
    'plan_components.name as component_name',
    'main_schedules.start_time','subscription_plans.name as subscription_plan'
    ,'license_types.name as license_type','sublicense_level_one.name as sub1',
    'sublicense_level_two.name as sub2','sublicense_level_three.name as sub3','levels.level_name as level','users.name as trainer_name','main_schedules.trainer_confirmation'
    )
    ->groupBy('session_batch.main_schedule_group')
    ->get();
    $array = [];
    foreach($datas as $data){
    
        $count = DB::table('session_batch')->where('main_schedule_group',$data->batch_id)->count();
        $loop = [ 
            // "id" => $data->batch_id,
            "batch_id" => $data->batch_id,
            "session_id" => $data->session_id,
            "schedule_type" => $data->schedule_type,
            "schedule_name" => $data->name_en,
            "trainer_name" => $data ->trainer_name,
            "session_name" => $data->session_name,
            "component_name" => $data->component_name,
            "start_time" => $data->start_time,
            "subscription_plan" => $data->subscription_plan,
            "license_type" =>$data->license_type,
            "level" => $data->level,
            "sub1" =>$data->sub1,
            "sub2" =>$data->sub2,
            "sub3" =>$data->sub3,
            "trainer_confirmation" =>$data->trainer_confirmation,
            "student_count" => $count,
           
    ];
    array_push($array,$loop);
    }
    
    return response()->error([
        'error' => 'false',
        'success' => 'true',
        'result' =>  $array,
        'message' => 'Fetched'
    ], 200); 
    
    }

    public function list_of_batches_trainer($trainer_id){
        

    $datas = DB::table('session_batch')
    ->leftJoin('main_schedule_groups','main_schedule_groups.id','session_batch.main_schedule_group')
    ->leftJoin('plan_components','plan_components.id','session_batch.component_id')
    ->leftJoin('component_sessions','component_sessions.id','session_batch.main_schedule_session_id')
    ->leftJoin('subscription_plans','subscription_plans.id','main_schedule_groups.subscription_id')
    
    ->leftJoin('main_schedules','main_schedules.group_id','main_schedule_groups.id')
    ->leftJoin('levels','levels.id','subscription_plans.level_id')
   // ->where('main_schedules.reguler_trainer_id', $trainer_id)
      ->whereJsonContains('main_schedules.reguler_trainer_id', (int)$trainer_id)
      ->ORwhereJsonContains('main_schedules.standby_trainer_id', (int)$trainer_id)

    ->select('session_batch.id as session_batchid','session_batch.main_schedule as batch_id',
    'main_schedules.group_id as group_id','main_schedules.trainer_confirmation as trainer_confirmation',
    'schedule_type',
    'component_sessions.session_name as session_name',
    'plan_components.name as component_name',
    'main_schedule_groups.start_time','subscription_plans.name as subscription_plan','levels.level_name as level'
    )
    ->groupBy('session_batch.main_schedule_group')
    ->get();
    $array = [];
    foreach($datas as $data){  
    
        $count = DB::table('session_batch')->where('main_schedule',$data->batch_id)->count();
        
        $loop = [ 
            "group_id" =>$data->group_id,
            "batch_id" => $data->batch_id,
            "schedule_type" => $data->schedule_type,
            "session_name" => $data->session_name,
            "component_name" => $data->component_name,
            "level" => $data->level,
            "start_time" => $data->start_time,
            "subscription_plan" => $data->subscription_plan,
            'trainer_confirmation'=>$data->trainer_confirmation,
            "student_count" => $count,
           
    ];
    array_push($array,$loop);
    }
    
    return response()->error([
        'error' => 'false',
        'success' => 'true',
        'result' =>  $array,
        'message' => 'Fetched'
    ], 200); 
    
        // $array = DB::table('session_batch')
    // ->leftJoin('main_schedules','main_schedules.id','session_batch.main_schedule')
    // ->where('main_schedules.trainer_id',$trainer_id)
    // ->get();

    }

 

    public function getting_list_of_sessions($active_waiting_list_id){
    
        $datas = DB::table('session_batch')
        ->leftJoin('main_schedule_groups','main_schedule_groups.id','session_batch.main_schedule_group')
    ->leftJoin('plan_components','plan_components.id','session_batch.component_id')
    ->leftJoin('component_sessions','component_sessions.id','session_batch.main_schedule_session_id')
    ->leftJoin('subscription_plans','subscription_plans.id','main_schedule_groups.subscription_id')
        ->where('session_batch.awl_id',$active_waiting_list_id)->get();
    
        return response()->error([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $datas,
            'message' => 'Fetched'
        ], 200);
    }
    public function getting_list_of_session_before($group_id){
          $datas = DB::table('main_schedules')
                    ->leftJoin('component_sessions','component_sessions.id','main_schedules.session_id')
                    ->where('main_schedules.group_id',$group_id)->get();
    
        return response()->error([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $datas,
            'message' => 'Fetched'
        ], 200);
    }

    public function update_attendence(Request $request,$id,$date) {
        
        $datas = DB::table('session_batch')->find($id);

        if($datas->student_attended_or_not == 0){

            $check_invoice_exist = DB::table('missed_session_invoices')->where('session_batch',$id)->count();
            if($check_invoice_exist > 0){
                DB::table('missed_session_invoices')->where('session_batch',$id)->delete();
            }
        }else{

            $component_mapping = DB::table('component_mapping')->where('type_id',$datas->component_id)->first();
            $mappping_data = json_decode($component_mapping->data);
            $subscription_data = DB::table('main_schedule_groups')->find($datas->main_schedule_group);
            $plan_missed_session_number = DB::table('subscription_plans')->find($subscription_data->subscription_id);
            $total_count_of_missedSessions = DB::table('missed_session_invoices')
            ->leftJoin('session_batch','session_batch.id','missed_session_invoices.session_batch')
            ->leftJoin('main_schedule_groups','main_schedule_groups.id','session_batch.main_schedule_group')
            ->where('session_batch.student_id',$datas->student_id)
            ->where('main_schedule_groups.subscription_id',$subscription_data->subscription_id)
            ->count();
            // dd($total_count_of_missedSessions);
            // dd($plan_missed_session_number->no_of_missed_sessions);
            // dd($mappping_data[0]->miss_session_price);
            if($total_count_of_missedSessions > $plan_missed_session_number->no_of_missed_sessions || $plan_missed_session_number->no_of_missed_sessions == 0){
                // dd(12);
                DB::table('missed_session_invoices')->insert([
                    "session_batch" => $id,
                    "amount" => $mappping_data[0]->miss_session_price,
                    "paid_or_not" => 0,
                    "status" => 1
            ]);
            }else{

                DB::table('missed_session_invoices')->insert([
                    "session_batch" => $id,
                    "amount" => 0,
                    "paid_or_not" => 1,
                    "status" => 1
            ]);

            }
          
        }

        DB::table('session_batch')->where('id',$id)->update(['student_attended_or_not'=> $datas->student_attended_or_not == 1 ? 0 : 1]);
        
        $updated=DB::table('session_batch')->where('id',$id)->first('student_attended_or_not');
        
        
         return response()->success([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $updated,
            'message' => 'Attendence updated successfully'
        ], 200);
 
    }

    public function get_the_list_of_schedules($school_id){
        
        $date = date("Y-m-d H:i:s");

        $data = DB::table('main_schedule_groups')
        ->leftJoin('subscription_plans','subscription_plans.id','main_schedule_groups.subscription_id')
        ->select('main_schedule_groups.id as id','name_en','subscription_id','subscription_plans.name as subscription_plan')
        ->where('main_schedule_groups.school_id',$school_id)
        ->where('main_schedule_groups.start_time','>=',$date)
        ->where('main_schedule_groups.status', 1)
        ->get();

        return response()->success([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $data,
            'message' => 'Datas Fetched Successfully'
        ], 200);
    }

    
    /**
     * Function Name: getAvailabilityToMove
     * Usage: Checking the availability for moving
     */
    protected function getAvailabilityToMove(int $capacity, int $awlCount, int $wlCount = 0) {
        if ($wlCount <= 0) {
            return [
                'move' => false,
                'message' => 'There is no student in waiting list'
            ];
        }

        $balanceCapacity = ($capacity - $awlCount);
                
        if ($balanceCapacity > 0) {
            if ($wlCount <=  $balanceCapacity) {
                return [
                    'move' => true,
                    'message' => 'Selected list exceeds capacity'
                ];
            } else {
                return [
                    'move' => false,
                    'message' => 'Selected list exceeds capacity'
                ];
            }
        } else {
            return [
                'move' => false,
                'message' => 'Active waiting list is full'
            ];
            
        }

    }

    public function get_schedules_with_wl_awl_data(Request $request) {

        // Request validation
        $validator = Validator::make($request->all(), [
            'plan_id' => 'required',
            'school_id' => 'required'
        ]);

        if($validator->fails()) {
            $errorMessages = $validator->messages();
            return response()->validationError($errorMessages, 422);
        }

        $plan_id = $request->plan_id;
        $school_id = $request->school_id;
        $schedules_capacity = 0;
        $confirmd_students = 0;
        $published_students = 0;
        $awl = [];
        $wl = [];
        $schedules = DB::table('subscription_plans AS sp')
            ->join('main_schedule_groups AS msp', 'msp.subscription_id', '=', 'sp.id')
            ->where('sp.id', $plan_id)
            ->where('sp.school_id', $school_id)
            ->where('sp.status', 1)
            ->where('msp.school_id', $school_id)
            // ->where('msp.is_published', 0)
            ->where('msp.status', 1)
    		->select('msp.*')
    		->get();
        
        $schedule_ids = [];
        $subscription_plan_ids = [];
        $schedules_new = [];
        
        if ($schedules) {
            foreach($schedules as $schedule) {

                $scheduleDetail = DB::table('main_schedule_groups AS msg')
                    ->join('main_schedules AS ms', 'ms.group_id', '=', 'msg.id')
                    ->select('msg.*', 'ms.legal_capacity', 'ms.session_capacity')
                    ->where('msg.id', (int)$schedule->id)
                    ->where('msg.school_id', (int)$school_id)
                    ->first();
                
                $schedules_capacity += $scheduleDetail->session_capacity; 
                
                // Assign schedule details & get awl details
                array_push($schedule_ids, $schedule->id);
                array_push($schedules_new, $schedule);
                array_push($subscription_plan_ids, $schedule->subscription_id);

            }

            $awl = DB::table('waiting_list')
                ->join('students','students.id','waiting_list.student_id')
                    ->join('users','users.id','students.user_id')
                    ->whereIn('waiting_list.subscription_plan', $subscription_plan_ids)
                    ->where('students.id','!=','')
                    ->where('waiting_list.is_taken', 1)
                    ->select('users.name as student_name','students.id as student_id','waiting_list.id as awl_id')
                    ->get();
                // if($awl_data){
                //     foreach($awl_data as $akey => $awldata) {
                //         array_push($awl, $awl_data[$akey]);
                //     }
                // }
            
            // Get active waiting list
            $activeWaitingLists = DB::table('waiting_list')
                ->whereIn('subscription_plan', $subscription_plan_ids)
                ->where('is_taken', 1)
                ->pluck('id');

            $waitingListsQuery = DB::table('waiting_list AS wl')
                ->leftJoin('students AS stud','stud.id', '=', 'wl.student_id')
                ->leftJoin('users AS usr','usr.id', '=', 'stud.user_id')
                ->select('usr.name as student_name','stud.id as student_id','wl.id as wl_id')
                ->where('wl.school_id', (int)$school_id)
                ->where(function($query) use ($subscription_plan_ids) {
                    $query->whereIn('wl.evaluation_plan_id', $subscription_plan_ids)
                    ->orWhereIn('wl.subscription_plan', $subscription_plan_ids);
                })
                ->where('wl.is_plan_amount_paid', 1);
            
            if ($activeWaitingLists) {
                $waitingListsQuery->whereNotIn('wl.id', $activeWaitingLists);
            }
            $waitingLists = $waitingListsQuery->orderBy('wl.id', 'asc')->get();
            
            $wlCount = $waitingLists ? count($waitingLists) : 0;
            $awlCount = $activeWaitingLists ? count($activeWaitingLists) : 0;

            return response()->success([
                'errors' => 'false',
                'message' => 'Schedules available',
                'result' => [
                    "schedules" => $schedules_new,
                    "waiting_list" => $waitingLists,
                    "active_waiting_list" => $awl,
                    "schedule_capacity" => $schedules_capacity,
                    "confirmd_students" => $confirmd_students,
                    "published_students" => $published_students,
                ]
            ]);
        } else {
            return response()->error([
                'error' => 'true',
                'success' => 'false',
                'message' => 'No schedules available'
            ]);
        }
    }

    public function move_to_awl(Request $request) {

        // Request validation
        $validator = Validator::make($request->all(), [
            'schedule_id' => 'required',
            'school_id' => 'required',
            'wl_id' => 'required'
        ]);

        if($validator->fails()) {
            $errorMessages = $validator->messages();
            return response()->validationError($errorMessages, 422);
        }

        $wl_ids =  $request->wl_id;
        $schedule_ids = $request->schedule_id;
        $school_id = $request->school_id;
                
        // Get waiting list count
        $wlCount = count($wl_ids);

        $capacity = 0; 
        $awlCount = 0;
        $schedules = [];
        $subscription_plan_id = 0;

        // Get schedules detail
        foreach($schedule_ids as $schedule_id) {
            $schedule = DB::table('main_schedule_groups AS msg')
                ->join('main_schedules AS ms', 'ms.group_id', '=', 'msg.id')
                ->select('msg.*', 'ms.legal_capacity', 'ms.session_capacity')
                ->where('msg.id', (int)$schedule_id)
                ->where('msg.school_id', (int)$school_id)
                ->first();
            if(!$schedule) {
                array_push($schedules, 0);
                break;
            } else {
                array_push($schedules, 1);
            }

            $subscription_plan_id = $schedule->subscription_id ?? 0;
            $capacity += $schedule->session_capacity ?? 0; 

        }
        
        // Get active waiting list
        $awlCountz = DB::table('waiting_list')
            ->where('subscription_plan', $subscription_plan_id)
            ->where('school_id', (int)$school_id)
            ->where('is_taken', 1)
            ->count();

        $awlCount += $awlCountz ?? 0;
        
        if (in_array(0, $schedules)) {
            return response()->error([
                'message' => 'schedule is not available'
            ]);
        }
        // return [
        //     'capacity' => $capacity, 
        //     'awl' => $awlCount, 
        //     'wl' => $wlCount
        // ];
        $availability = $this->getAvailabilityToMove($capacity, $awlCount, $wlCount);
        if ($availability['move']) {
            // foreach($schedule_ids as $schedule_id) {
                foreach($wl_ids as $wl_id) {
                    // $count = DB::table('active_waiting_list')
                    //     ->where('waiting_list_id',$wl_id)
                    //     ->where('schedule_group_id', $schedule_id)
                    //     ->count();
                    // if($count == 0) {
                    //     DB::table('active_waiting_list')->insert([
                    //         "waiting_list_id" => (int)$wl_id ,
                    //         "schedule_group_id" => (int)$schedule_id ,
                    //         "school_id" => (int)$school_id,
                    //         "awl_status" => 1,
                    //         "is_confirmed" => 0,
                    //         "is_published" => 0,
                    //         "result" => 0,
                    //         "status" => 1,
                    //         "moved_to_batch" => 0,
                    //     ]);

                    //     DB::table('waiting_list')->where('id',$wl_id)
                    //         ->update([
                    //             "moved_to_AWL"=> 1,
                    //             "moved_to_publishing_list"=> 1,
                    //     ]);
                    // }

                    DB::table('waiting_list')->where('id',$wl_id)
                        ->update([
                            "is_taken"=> 1
                    ]);
                }
            // }
            return response()->success([
                'error' => 'false',
                'success' => 'true',
                'message' => 'Students Moved Successfully'
            ], 200);
        } else {
            return response()->error([
                'error' => 'true',
                'success' => 'false',
                'message' => $availability['message']
            ]);
        }
    }

    public function move_to_wl(Request $request) {

        // Request validation
        $validator = Validator::make($request->all(), [
            'awl_id' => 'required',
        ]);
        
        if($validator->fails()) {
            $errorMessages = $validator->messages();
            return response()->validationError($errorMessages, 422);
        }
        
        $awl_ids  = $request->awl_id;
        foreach($awl_ids as $awl_id) {
            $list = DB::table('waiting_list')
                ->where('id', $awl_id)
                ->where('is_taken', 1)
                ->first();
            
            if ($list) {
                // DB::table('waiting_list')->where('id',$list->waiting_list_id)
                // ->update([
                //     "moved_to_AWL"=> 0,
                //     "moved_to_publishing_list"=> 0,
                // ]);
                DB::table('waiting_list')->where('id',$list->id)
                    ->update([
                        "is_taken"=> 0
                ]);
            }
            
        }
        return response()->success([
            'error' => 'false',
            'success' => 'true',
            'message' => 'Students Moved Successfully'
        ], 200);
    }

    public function published_schedules($school_id){

        $value = DB::table('active_waiting_list')
        ->leftJoin('main_schedule_groups','main_schedule_groups.id','active_waiting_list.schedule_group_id')
        ->leftJoin('subscription_plans','subscription_plans.id','main_schedule_groups.subscription_id')
        ->leftJoin('plan_components','plan_components.id','main_schedule_groups.component_id')
        ->where('active_waiting_list.school_id',$school_id)
        ->where('active_waiting_list.is_published',1)
        ->where('active_waiting_list.status',1)
        ->groupBy('active_waiting_list.schedule_group_id')
        ->select('main_schedule_groups.id as main_schedule_groups_id','main_schedule_groups.name_en',
        'main_schedule_groups.name_ar','subscription_plans.name as subscription_plan','plan_components.name as component','max_session_capacity','active_waiting_list.is_confirmed')
        ->get();
        // dd($value);
        $array = [];
        foreach($value as $val){
            $students_count = DB::table('active_waiting_list')
            ->where('active_waiting_list.is_published',1)
            ->where('active_waiting_list.status',1)
            ->where('active_waiting_list.schedule_group_id',$val->main_schedule_groups_id)->count();

            $confirmd_students_count = DB::table('active_waiting_list')
            ->where('active_waiting_list.is_published',1)
            ->where('active_waiting_list.status',1)
            ->where('active_waiting_list.is_confirmed',1)
            ->where('active_waiting_list.schedule_group_id',$val->main_schedule_groups_id)->count();

            $val->students_count = $students_count;
            $val->confirmd_students_count = $confirmd_students_count;

            array_push($array,$val);
            
        }

        return response()->success([
            'error' => 'false',
            'success' => 'true',
            'result' => $array,
            'message' => 'Fetched Successfully'
        ], 200);

        
    }

    public function view_published_students($main_schedule_groups_id){

        $value = DB::table('active_waiting_list')
        ->leftJoin('main_schedule_groups','main_schedule_groups.id','active_waiting_list.schedule_group_id')
        ->leftJoin('subscription_plans','subscription_plans.id','main_schedule_groups.subscription_id')
        ->leftJoin('plan_components','plan_components.id','main_schedule_groups.component_id')
        ->leftJoin('waiting_list','waiting_list.id','active_waiting_list.waiting_list_id')
        ->leftJoin('students','students.id','waiting_list.student_id')
        ->leftJoin('users','users.id','students.user_id')   
        ->where('active_waiting_list.is_published',1)
        ->where('main_schedule_groups.id',$main_schedule_groups_id)
        ->where('active_waiting_list.status',1)
        ->select('active_waiting_list.id as id','users.name','users.arabic_name','users.email','users.phone','students.id_number as student_id'
        ,'active_waiting_list.is_confirmed as student_confirmation','active_waiting_list.published_on','active_waiting_list.confirmed_on'
        ,'active_waiting_list.moved_to_batch as is_added_to_batch','province','users.city')
        ->get();

        return response()->success([
            'error' => 'false',
            'success' => 'true',
            'result' => $value,
            'message' => 'Fetched Successfully'
        ], 200);



    }
    
    
    
     public function list_of_activewaitinglist($school_id){
    
    $datas = DB::table('session_batch')
    ->leftJoin('main_schedule_groups','main_schedule_groups.id','session_batch.main_schedule_group')
    ->leftJoin('plan_components','plan_components.id','session_batch.component_id')
    ->leftJoin('component_sessions','component_sessions.id','session_batch.main_schedule_session_id')
    ->leftJoin('subscription_plans','subscription_plans.id','main_schedule_groups.subscription_id')
    
    ->leftJoin('license_types','subscription_plans.license_type_id','license_types.id')

    ->leftJoin('sublicense_level_one','subscription_plans.sub_license_lv1_id','sublicense_level_one.id')


    ->leftJoin('sublicense_level_two','subscription_plans.sub_license_lv2_id','sublicense_level_two.id')


    ->leftJoin('sublicense_level_three','subscription_plans.sub_license_lv3_id','sublicense_level_three.id')
    ->leftJoin('levels','levels.id','subscription_plans.level_id')

    ->where('main_schedule_groups.school_id',$school_id)
    ->select('session_batch.main_schedule as batch_id',
    'main_schedule_groups.schedule_type','main_schedule_groups.name_en',
    'component_sessions.session_name as session_name',
    'plan_components.name as component_name',
    'start_time','subscription_plans.name as subscription_plan'
    ,'license_types.name as license_type','sublicense_level_one.name as sub1',
    'sublicense_level_two.name as sub2','sublicense_level_three.name as sub3','levels.level_name as level'
    )
    ->groupBy('session_batch.main_schedule_group')->get();
    $array = [];
    foreach($datas as $data){
    
        $count = DB::table('session_batch')->where('main_schedule',$data->batch_id)->count();
        $loop = [ 
            "batch_id" => $data->batch_id,
            "schedule_type" => $data->schedule_type,
            "schedule_name" => $data->name_en,
            "session_name" => $data->session_name,
            "component_name" => $data->component_name,
            "start_time" => $data->start_time,
            "subscription_plan" => $data->subscription_plan,
            "license_type" =>$data->license_type,
            "level" => $data->level,
            "sub1" =>$data->sub1,
            "sub2" =>$data->sub2,
            "sub3" =>$data->sub3,
            "student_count" => $count,
           
    ];
    array_push($array,$loop);
    }
    
    return response()->error([
        'error' => 'false',
        'success' => 'true',
        'result' =>  $array,
        'message' => 'Fetched'
    ], 200); 
    
    }
    
    
    public function get_the_student_activewaiting_list($batch_id){
    
    $datas = DB::table('session_batch')
    ->select('*','session_batch.id as id')
    ->leftJoin('students','students.id','session_batch.student_id')
    ->leftJoin('users','users.id','students.user_id')
    ->leftJoin('countries','countries.id','users.nationality')
    
    ->where('session_batch.main_schedule',$batch_id)->get();
    $value =[];
    foreach($datas as $val){
        // $va= ['paid_status' => 1];
        // array_push($val,$va);
        $val->paid_status = 1;
        array_push($value,$val);
    }
    return response()->error([
        'error' => 'false',
        'success' => 'true',
        'result' =>  $value,
        'message' => 'Fetched'
    ], 200); 
    }

    public function list_of_misssedsession($school_id){
    
        $datas = DB::table('session_batch')
        ->leftJoin('main_schedule_groups','main_schedule_groups.id','session_batch.main_schedule_group')
        ->leftJoin('plan_components','plan_components.id','session_batch.component_id')
        ->leftJoin('component_sessions','component_sessions.id','session_batch.main_schedule_session_id')
        ->leftJoin('subscription_plans','subscription_plans.id','main_schedule_groups.subscription_id')
        
        ->leftJoin('license_types','subscription_plans.license_type_id','license_types.id')
    
        ->leftJoin('sublicense_level_one','subscription_plans.sub_license_lv1_id','sublicense_level_one.id')
    
    
        ->leftJoin('sublicense_level_two','subscription_plans.sub_license_lv2_id','sublicense_level_two.id')
    
    
        ->leftJoin('sublicense_level_three','subscription_plans.sub_license_lv3_id','sublicense_level_three.id')
        ->leftJoin('levels','levels.id','subscription_plans.level_id')
        
        ->leftJoin('main_schedules','main_schedules.group_id','main_schedule_groups.id')
        
        ->leftJoin('users','users.id','main_schedules.trainer_id')
    
        ->where('main_schedule_groups.school_id',$school_id)
        ->select('session_batch.main_schedule_group as batch_id',
        'session_batch.main_schedule as session_id',
        'main_schedule_groups.schedule_type','main_schedule_groups.name_en',
        'component_sessions.session_name as session_name',
        'plan_components.name as component_name',
        'main_schedules.start_time','subscription_plans.name as subscription_plan'
        ,'license_types.name as license_type','sublicense_level_one.name as sub1',
        'sublicense_level_two.name as sub2','sublicense_level_three.name as sub3','levels.level_name as level','users.name as trainer_name','main_schedules.trainer_confirmation'
        )
        ->groupBy('session_batch.main_schedule_group')
        ->get();
        $array = [];
        foreach($datas as $data){
        
            $count = DB::table('session_batch')->where('main_schedule_group',$data->batch_id)->where('student_attended_or_not',0)->count();
            $loop = [ 
                // "id" => $data->batch_id,
                "batch_id" => $data->batch_id,
                "session_id" => $data->session_id,
                "schedule_type" => $data->schedule_type,
                "schedule_name" => $data->name_en,
                "trainer_name" => $data ->trainer_name,
                "session_name" => $data->session_name,
                "component_name" => $data->component_name,
                "start_time" => $data->start_time,
                "subscription_plan" => $data->subscription_plan,
                "license_type" =>$data->license_type,
                "level" => $data->level,
                "sub1" =>$data->sub1,
                "sub2" =>$data->sub2,
                "sub3" =>$data->sub3,
                "trainer_confirmation" =>$data->trainer_confirmation,
                "student_count" => $count,
               
        ];
        array_push($array,$loop);
        }
        
        return response()->error([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $array,
            'message' => 'Fetched'
        ], 200); 
        
    
    }
    
    
    public function get_the_student_missedsession_list($batch_id){
    
    $datas = DB::table('session_batch')
    ->select('*','session_batch.id as id')
    ->leftJoin('students','students.id','session_batch.student_id')
    ->leftJoin('users','users.id','students.user_id')
    ->leftJoin('countries','countries.id','users.nationality')
    
    ->where('session_batch.main_schedule',$batch_id)->get();
    $value =[];
    foreach($datas as $val){
        // $va= ['paid_status' => 1];
        // array_push($val,$va);
        $val->paid_status = 1;
        array_push($value,$val);
    }
    return response()->error([
        'error' => 'false',
        'success' => 'true',
        'result' =>  $value,
        'message' => 'Fetched'
    ], 200); 
    }

public function get_list_sessions($batch_id){

     
    $datas = DB::table('session_batch')
    ->select('*','session_batch.id as id')
    ->leftJoin('students','students.id','session_batch.student_id')
    ->leftJoin('users','users.id','students.user_id')
    ->leftJoin('countries','countries.id','users.nationality')
    
    ->where('session_batch.main_schedule',$batch_id)->get();
    $value =[];
    foreach($datas as $val){
        // $va= ['paid_status' => 1];
        // array_push($val,$va);
        $val->paid_status = 1;
        array_push($value,$val);
    }
    return response()->error([
        'error' => 'false',
        'success' => 'true',
        'result' =>  $value,
        'message' => 'Fetched'
    ], 200); 

    } 

    public function get_list_of_plans($school_id){
        
        $data = DB::table('subscription_plans')
        ->where('school_id',$school_id)
        ->get();

        return response()->success([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $data,
            'message' => 'Datas Fetched Successfully'
        ], 200);
    }
    public function get_components_with_plan_id($plan_id){
        
        $data = DB::table('subscription_plans')
        ->select('components')
        ->where('subscription_plans.id',$plan_id)
        ->first();
        $compdata = json_decode($data->components);
        // dd($compdata);
        $componens = [];
        foreach($compdata as $comp){
          $val =   DB::table('plan_components')->select('id','name','arabic_name')->find($comp->compid);
            array_push($componens,$val);
        }
       
        return response()->success([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $componens,
            'message' => 'Datas Fetched Successfully'
        ], 200);
    }

    public function list_of_schedules_wrt_datas($plan_id,$component_id){

        $data = DB::table('main_schedule_groups')->where('subscription_id',$plan_id)->where('component_id',$component_id)->get();
        return response()->success([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $data,
            'message' => 'Datas Fetched Successfully'
        ], 200);
    }

    public function list_of_sessions_wrt_schedule($schedule_id){

        $data = DB::table('main_schedules')->where('group_id',$schedule_id)->get();
        return response()->success([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $data,
            'message' => 'Datas Fetched Successfully'
        ], 200);
    }

    public function get_the_list_of_sessions($schedule_goup_id){

        $data = DB::table('main_schedules')->where('group_id',$schedule_goup_id)->select('id','session_id')->groupBy('session_id')->get();
        $array = [];
        foreach($data as $val){
            $values  = DB::table('component_sessions')->find($val->session_id);
            array_push($array,$values);
        }
        return response()->success([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $values,
            'message' => 'Datas Fetched Successfully'
        ], 200);

        
    }

    public function get_the_student_datas_with_batch_id($batch_id,$session_id){
    
        $datas = DB::table('session_batch')
        ->select('*','session_batch.id as id')
        ->leftJoin('students','students.id','session_batch.student_id')
        ->leftJoin('main_schedules','main_schedules.id','session_batch.main_schedule')
        ->leftJoin('component_sessions','component_sessions.id','main_schedules.session_id')
        ->leftJoin('users','users.id','students.user_id')
        ->leftJoin('countries','countries.id','users.nationality')
        ->where('session_batch.main_schedule_group',$batch_id);
        if($session_id <> 0){
            $datas->where('session_batch.main_schedule_session_id',$session_id);
        }
       $dat = $datas->get();
        $value =[];
        foreach($dat as $val){
            $val->paid_status = 1;
            array_push($value,$val);
        }
        return response()->error([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $value,
            'message' => 'Fetched'
        ], 200); 
        }
        
        
          /*added by robin on 20-09-2022 - start*/


        public function get_evl_student_by_trainer($trainer_id){


           

            $datas = DB::table('session_batch')
            ->select('*','session_batch.id as id')
            ->leftJoin('students','students.id','session_batch.student_id')
            ->leftJoin('main_schedules','main_schedules.id','session_batch.main_schedule')
            ->leftJoin('component_sessions','component_sessions.id','main_schedules.session_id')
            ->leftJoin('users','users.id','students.user_id')
            ->leftJoin('countries','countries.id','users.nationality')
            ->leftJoin('waiting_list','waiting_list.student_id','students.id')
           // ->where('session_batch.main_schedule_group',$batch_id);
           
           //->whereNotIn('students.id', DB::table('evaluation_results')->pluck('student_id'))
           
             /* ->whereNotIn('students.id', function($query)
    {
        $query->select('evaluation_results.student_id')
              ->from('evaluation_results')
              ->whereRaw('evaluation_results.student_id = students.id');
               
    })
             */
           ->where('waiting_list.evaluation_status','<',6)
           ->where('waiting_list.evaluation_status','>',1)

        //  ->where('main_schedules.trainer_id',$trainer_id);
           
            ->whereJsonContains('main_schedules.reguler_trainer_id', (int)$trainer_id)
 ->ORwhereJsonContains('main_schedules.standby_trainer_id', (int)$trainer_id);


           
           $dat = $datas->get();
           
      
            $value =[];
            foreach($dat as $val){
                $val->paid_status = 1;
                array_push($value,$val);
            }
            return response()->error([
                'error' => 'false',
                'success' => 'true',
                'result' =>  $value,
                'message' => 'Evaluation Students List for teachers'
            ], 200);
            }
            
            
            
            
        public function get_evl_students($school_id){


           

            $datas = DB::table('waiting_list')
            ->select('*','waiting_list.id as id')
            ->leftJoin('students','students.id','waiting_list.student_id')
            ->leftJoin('users','users.id','students.user_id')
            ->leftJoin('countries','countries.id','users.nationality')
           // ->where('session_batch.main_schedule_group',$batch_id);
           
           //->whereNotIn('students.id', DB::table('evaluation_results')->pluck('student_id'))
           
             /* ->whereNotIn('students.id', function($query)
    {
        $query->select('evaluation_results.student_id')
              ->from('evaluation_results')
              ->whereRaw('evaluation_results.student_id = students.id');
               
    })
             */
           ->where('waiting_list.evaluation_status','<',6)
           ->where('waiting_list.evaluation_status','>',1)
           ->where('waiting_list.school_id',$school_id)

          // ->where('main_schedules.trainer_id',$trainer_id);
           ->get();

           
        
           
      
            $value =[];
            foreach($datas as $val){
                $val->paid_status = 1;
                array_push($value,$val);
            }
            return response()->error([
                'error' => 'false',
                'success' => 'true',
                'result' =>  $value,
                'message' => 'Evaluation Students List'
            ], 200);
            }


         /*added by robin on 20-09-2022 - end*/

        public function get_the_student_missed_datas_with_batch_id($batch_id,$session_id){
    
            $datas = DB::table('session_batch')
            ->select('*','session_batch.id as id')
            ->leftJoin('students','students.id','session_batch.student_id')
            ->leftJoin('main_schedules','main_schedules.id','session_batch.main_schedule')
            ->leftJoin('component_sessions','component_sessions.id','main_schedules.session_id')
            ->leftJoin('users','users.id','students.user_id')
            ->leftJoin('countries','countries.id','users.nationality')
            ->where('session_batch.main_schedule_group',$batch_id)
            ->where('session_batch.student_attended_or_not',0);
            if($session_id <> 0){
                $datas->where('session_batch.main_schedule_session_id',$session_id);
            }
           $dat = $datas->get();
            $value =[];
            foreach($dat as $val){
                $val->paid_status = 1;
                array_push($value,$val);
            }
            return response()->error([
                'error' => 'false',
                'success' => 'true',
                'result' =>  $value,
                'message' => 'Fetched'
            ], 200); 
            }
    

        
         public function get_the_student_datas_with_batch_id_session_list($batch_id){

            $datas = DB::table('session_batch')
            ->select('component_sessions.session_name','component_sessions.id')
            ->leftJoin('students','students.id','session_batch.student_id')
            ->leftJoin('main_schedules','main_schedules.id','session_batch.main_schedule')
            ->leftJoin('component_sessions','component_sessions.id','main_schedules.session_id')
            ->leftJoin('users','users.id','students.user_id')
            ->leftJoin('countries','countries.id','users.nationality')
            ->where('session_batch.main_schedule_group',$batch_id)
            ->groupBy('session_batch.main_schedule')
            ->get();
           
            return response()->error([
                'error' => 'false',
                'success' => 'true',
                'result' =>  $datas,
                'message' => 'Fetched'
            ], 200); 

         }
        public function get_batch_student_datas($schedule_group_id,$session_id){

            
        $datas = DB::table('session_batch')
        ->select('*','session_batch.id as id')
        ->leftJoin('students','students.id','session_batch.student_id')
        ->leftJoin('users','users.id','students.user_id')
        ->leftJoin('countries','countries.id','users.nationality')
        ->leftJoin('main_schedules','main_schedules.id','session_batch.main_schedule')
        
        ->where('session_batch.main_schedule_group',$schedule_group_id)
        ->where('main_schedules.session_id',$session_id)
        ->get();
        $value =[];
        foreach($datas as $val){
            // $va= ['paid_status' => 1];
            // array_push($val,$va);
            $val->paid_status = 1;
            array_push($value,$val);
        }
        return response()->error([
            'error' => 'false',
            'success' => 'true',
            'result' =>  $value,
            'message' => 'Fetched'
        ], 200); 


        }

        public function add_student_in_batch($main_schedule_group_id,$session_id,$student_id,$batch_id){
          $data =   DB::table('session_batch')
            // ->where('session_batch.student_id',$student_id)
            ->where('session_batch.main_schedule_group',$batch_id)
            ->first();
            // dd($data);

            $data1 = DB::table('session_batch')->where('main_schedule_group',$main_schedule_group_id)->where('main_schedule_session_id',$session_id)->first();

            DB::table('session_batch')->insert([
                "awl_id" =>$data->awl_id,
                "main_schedule" => $data1->main_schedule ,
                "main_schedule_group" => $data1->main_schedule_group,
                "batch_status" => $data1->batch_status,
                "component_id" => $data1->component_id,
                "main_schedule_session_id" =>$data1->main_schedule_session_id,
                "student_id" => $student_id,
                "is_guest"=> 1,
                "guest_batch_id"=> $batch_id,
            ]);

            return response()->error([
                'error' => 'false',
                'success' => 'true',
                'result' => "Student Added",
                'message' => 'Fetched'
            ], 200); 
    

        }

        public function get_confirmed_schedules($student_id){

            $schedules = DB::table('active_waiting_list')
            ->leftJoin('waiting_list','waiting_list.id','active_waiting_list.waiting_list_id')
            ->leftJoin('main_schedule_groups','main_schedule_groups.id','active_waiting_list.schedule_group_id')
            ->where('waiting_list.student_id',$student_id)
            // ->where('waiting_list.subscription_plan',$plan_id)
            ->select('active_waiting_list.id as id',
                        'main_schedule_groups.id as group_id',
                        'schedule_type',
                        'name_en',
                        'name_ar',
                        'subscription_id',
                        'component_id',
                        'mode_of_learn_id',
                        'start_time',
                        'time_per_sesstion',
                        'mode_of_learning',
                        )
                    ->leftJoin('plan_components','plan_components.id','main_schedule_groups.component_id')
                    // ->where('subscription_id',$plan_id)
                    ->where('active_waiting_list.is_confirmed',1)
                    ->where('main_schedule_groups.status',1)
                    ->where('active_waiting_list.is_published',1)
                    ->get();
                     $array = [];
                foreach($schedules as $list){
                    $get_total_confirmation =  DB::table('active_waiting_list')->where('schedule_group_id',$list->group_id)->where('is_confirmed',1)->count();
                    $get_the_capacity = DB::table('main_schedules')->where('group_id',$list->group_id)->first();
                    $mol = json_decode($list->mode_of_learning);
                    $mode_of_learning_name = "";
                    foreach($mol as $mo){
                        if($mo->id == $list->mode_of_learn_id){
                            $mode_of_learning_name = $mo->name;
                        }
                    }
                    $waiting_list_settings = DB::table('waiting_list_settings')->first();
                    // dd($waiting_list_settings);
                    // $new_time = date("Y-m-d h:i:s", strtotime('-5 hours'));
                    // dd($new_time);
                    $lopp_value = [
                        "id"=>$list->id,
                        "schedule_type"=>$list->schedule_type,
                        "schedule_group"=>$list->group_id,
                        "name_en"=>$list->name_en,
                        "name_ar"=>$list->name_ar,
                        "subscription_id"=>$list->subscription_id,
                        "component_id"=>$list->component_id,
                        "mode_of_learn_id"=>$list->mode_of_learn_id,
                        "start_time"=>$list->start_time,
                        "time_per_sesstion"=>$list->time_per_sesstion,
                        "mode_of_learning"=>$mode_of_learning_name,
                        "total_confirmation" => $get_total_confirmation,
                        "session_capacity" => $get_the_capacity->session_capacity,
                        "total_confirmation_hours" => $waiting_list_settings->confirmation_sms_timeout_hrs,
                    ];
        
                    array_push($array,$lopp_value);
                }
        
               
        
                return response()->success([
                    'success' => 'sucess',
                    'message'=>'Schedule List',
                    'result' => $array
                  ],200);
        }
    
        public function change_status_of_invoice($invoice_id){
            if(!empty($invoice_id)){
            $val = DB::table('subscription_payments')->find($invoice_id);

            DB::table('subscription_payments')->where('id',$invoice_id)->update([
                "pay_status" => $val->pay_status == 1 ? 0 : 1 ,
            ]);
            
             /*added by robin on 24-09-2022 - start*/

            DB::table('waiting_list')->where('student_id',$val->student_id)->update([
                "is_plan_amount_paid" =>  1 ,
            ]);

            /*added by robin on 24-09-2022 - end*/
            

            return response()->error([
                'error' => 'false',
                'success' => 'true',
                'message' => 'Changed'
            ], 200);
        }

        }
        
    


}