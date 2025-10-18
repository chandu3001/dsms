<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubscriptionPlan;
use App\Models\LicenseType;
use Illuminate\Support\Facades\Response;
use App\Models\Schools;
use App\Models\PlanDetails;
use App\Models\PlanComponentDetails;
use App\Models\PlanPrerequisites;
use App\Models\Components;
use App\Models\PlanClasses;
use Validator;
use Illuminate\Support\Facades\DB;


class SubscriptionController extends Controller
{
    //
    public function subscription_add(Request $request){
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'total_amount' => 'required',
            'license_type_id' => 'required',
            'sub_license_id' => 'required',
            'school_id' => 'required|int',
            'level_id' => 'required|int',
            'gender'  => 'required',
            'min_age' => 'required',

        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        
        /* added by robin on 26-09-2022  - start*/
        
       // $all_datas=$request->all();
       
       if($request->plan_type_id==2)
       {
        
     
        
         $regular_plans=SubscriptionPlan::where('license_type_id',$request->license_type_id);
        
        $regular_plans->where('sub_license_id',$request->sub_license_id);
        
        if($request->sub1)
        {
            $regular_plans->where('sub_license_lv1_id',$request->sub1);
        }
        
         if($request->sub2)
        {
            $regular_plans->where('sub_license_lv2_id',$request->sub2);
        }
        
         if($request->sub3)
        {
            $regular_plans->where('sub_license_lv3_id',$request->sub3);
        }
        
        $regular_plans->where('plan_type_id',1);
        
        // plan  active - status is 1
        
        $regular_plans->where('status',1);
       // $regular_plans->where('level_id',$request->level_id);
        $regular_plans->where('school_id',$request->school_id);
       // $regular_plans->select('level_id' );
        
        $student_plan=$regular_plans->select('level_id')->distinct()->get()->pluck('level_id')->toArray();
        
        
        
        
      
        
       // $plan_lists_level = array_unique($student_plan);
       
       $missing_plan="";

        if (!in_array("1", $student_plan)) {
              $missing_plan.= "Beginner Plan, ";
         }
         
         if (!in_array("2", $student_plan)) {
               $missing_plan.= "Intermediate Plan, ";
         }
         
         if (!in_array("3", $student_plan)) {
              $missing_plan.= "Expert Plan";
         }
         
        if($missing_plan !="")
        {
            
            return response()->error([
                      'error' => 'error',
                      'message'=>'plan_missing',
                      'result' => $missing_plan,
                    ],422);
                    
               
            
            
            
        }
        
      
       
        
       }
       
       
        
        
        /* added by robin on 26-09-2022  - end*/
        $subscriptionModel = new SubscriptionPlan();
       $subscription_add = $subscriptionModel->add_plan_info($request,0);        
        return response()->success([
                      'success' => 'sucess',
                      'message'=>'Subscription plan added successfully',
                      'result' => $subscription_add, 
                    ],200);
        
        
    }

    public function get_subscription_byid($id){

        $getsub_plan = SubscriptionPlan::find($id);
        if(!empty($getsub_plan)){
            if(!empty($getsub_plan->components)){
                $getsub_plan->components = json_decode($getsub_plan->components);
            }
            return response()->success([
                          'success' => 'sucess',
                          'message'=>'Plan found',
                          'result' => $getsub_plan, 
                        ],200);
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'Invalid data',
                      'result' => (Object) array(),
                    ],404);
        }


    }

    public function delete_subscription_byid($id){

        $getsub_plan = SubscriptionPlan::find($id)->delete();
       
            return response()->success([
                          'success' => 'sucess',
                          'message'=>'Plan Deleted Successfully',
                           ]);
       

    }

    
 public function get_subscription_home(Request $request){
    if($request->level_id ==1){
    
    $query = SubscriptionPlan::where('school_id',$request->school_id);
    if($request->license_type_id>0){
    $query->where('license_type_id',$request->license_type_id);
                                    }
    if($request->sub_license_id>0){
    $query->where('sub_license_id',$request->sub_license_id);
                                 }
    if($request->sub_license_lv1_id>0){
    $query->where('sub_license_lv1_id',$request->sub_license_lv1_id);
                                          }
    if($request->sub_license_lv2_id>0){
    $query->where('sub_license_lv2_id',$request->sub_license_lv2_id);
                                        }
    if($request->sub_license_lv3_id>0){
    $query->where('sub_license_lv3_id',$request->sub_license_lv3_id);
                                        }
    if($request->level_id>0){
    $query->where('level_id',$request->level_id);

    //$query->where('plan_type_id',1);
                            }
    $result= $query->get();
    
    return response()->success([
        'success' => 'sucess',
        'message'=>'Plan found',
        'result' => $result, 
      ],200);

    }else{

        $query = SubscriptionPlan::where('school_id',$request->school_id);
       if($request->license_type_id>0){
        $query->where('license_type_id',$request->license_type_id);
                                        }
        if($request->sub_license_id>0){
        $query->where('sub_license_id',$request->sub_license_id);
                                     }
        if($request->sub_license_lv1_id>0){
        $query->where('sub_license_lv1_id',$request->sub_license_lv1_id);
                                              }
        if($request->sub_license_lv2_id>0){
        $query->where('sub_license_lv2_id',$request->sub_license_lv2_id);
                                            }
        if($request->sub_license_lv3_id>0){
        $query->where('sub_license_lv3_id',$request->sub_license_lv3_id);
                                   }
         $query->where('plan_type_id',2);                           
                                   
             /*                                    
        if($request->level_id>0){
        //$query->where('level_id',$request->level_id);

        $query->where('plan_type_id',2);
                                }
                                */
        $result= $query->get();

        if(count($result) >= 1){

            $query1 = SubscriptionPlan::where('school_id',$request->school_id);
            if($request->license_type_id>0){
            $query1->where('license_type_id',$request->license_type_id);
                                            }
            if($request->sub_license_id>0){
            $query1->where('sub_license_id',$request->sub_license_id);
                                         }
            if($request->sub_license_lv1_id>0){
            $query1->where('sub_license_lv1_id',$request->sub_license_lv1_id);
                                                  }
            if($request->sub_license_lv2_id>0){
            $query1->where('sub_license_lv2_id',$request->sub_license_lv2_id);
                                                }
            if($request->sub_license_lv3_id>0){
            $query1->where('sub_license_lv3_id',$request->sub_license_lv3_id);
                                                }
            if($request->level_id>0){
           // $query1->where('level_id',$request->level_id);
     
            //$query1->where('plan_type_id',1);
                                    }
               /*added by robin on 29-09-2022 */                     
              $query1->where('plan_type_id',2); 
              
               /*added by robin on 29-09-2022 */  
            $result1= $query1->get();

            return response()->success([
                'success' => 'sucess',
                'message'=>'Plan found',
                'result' => $result1, 
                'evaluation' => $result,
              ],200);
        }else {

            return response()->success([
                'success' => 'falied',
                'message'=>'there is no evaluation plan',
                // 'result' => $result1, 
              ],200);

        }

      

    }

}
  
    public function get_subscriptionplans_evaluation_home(Request $request){

        $query = SubscriptionPlan::where('school_id',$request->school_id);
        // if($request->license_type_id>0){
        $query->where('license_type_id',$request->license_type_id);
                                        // }
        // if($request->sub_license_id>0){
        $query->where('sub_license_id',$request->sub_license_id);
                                    //  }
        // if($request->sub_license_lv1_id>0){
        $query->where('sub_license_lv1_id',$request->sub_license_lv1_id);
                                            //   }
        // if($request->sub_license_lv2_id>0){
        $query->where('sub_license_lv2_id',$request->sub_license_lv2_id);
                                            // }
        // if($request->sub_license_lv3_id>0){
        $query->where('sub_license_lv3_id',$request->sub_license_lv3_id);
                                            // }
        // if($request->level_id>0){
        $query->where('level_id',$request->level_id);

        $query->where('plan_type_id',2);
                                // }
        $result= $query->first();

        return response()->success([
            'success' => 'sucess',
            'message'=>'Plan found',
            'result' => $result, 
          ],200);

    }

    public function get_evaluation_schedules($plan_id){
        $schedules = DB::table('main_schedule_groups')->where('subscription_id',$plan_id)->where('status',1)->get();
        return response()->success([
            'success' => 'sucess',
            'message'=>'Evaluation Schedule List',
            'result' => $schedules
          ],200);
    }

    public function get_mainplan_schedules($plan_id,$student_id){
       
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
                ->where('active_waiting_list.is_confirmed',0)
               ->where('main_schedule_groups.start_time', '>=', date('Y-m-d H:i:s'))
                ->where('active_waiting_list.is_published',1)
                ->where('main_schedule_groups.status', 1)
                ->get();
                
                //print_R($schedules);die;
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

                $capacity = $get_the_capacity->session_capacity;
                
                if ($get_total_confirmation < $capacity) {
                    $waiting_list_settings = DB::table('waiting_list_settings')->first();
                    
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
            }
    
            return response()->success([
                'success' => 'sucess',
                'message'=>'Main Plan Schedule List',
                'result' => $array
              ],200);
        }

    public function get_confirmed_mainplan_schedules($plan_id,$student_id){
       
        //     $schedules = DB::table('main_schedule_groups')
        //     ->select(
        //         'main_schedule_groups.id as id',
        //         'schedule_type',
        //         'name_en',
        //         'name_ar',
        //         'subscription_id',
        //         'component_id',
        //         'mode_of_learn_id',
        //         'start_time',
        //         'time_per_sesstion',
        //         'mode_of_learning',
        //         )
        //     ->leftJoin('plan_components','plan_components.id','main_schedule_groups.component_id')
        //     ->where('subscription_id',$plan_id)
        //     ->where('main_schedule_groups.status',1)
        //     ->get();
        //  $array = [];
        //     foreach($schedules as $list){
        //         $get_total_confirmation =  DB::table('active_waiting_list')->where('schedule_group_id',$list->id)->where('is_confirmed',1)->count();
        //         $get_the_capacity = DB::table('main_schedules')->where('group_id',$list->id)->first();
        //         $mol = json_decode($list->mode_of_learning);
        //         $mode_of_learning_name = "";
        //         foreach($mol as $mo){
        //             if($mo->id == $list->mode_of_learn_id){
        //                 $mode_of_learning_name = $mo->name;
        //             }
        //         }
        //         $lopp_value = [
        //             "id"=>$list->id,
        //             "schedule_type"=>$list->schedule_type,
        //             "name_en"=>$list->name_en,
        //             "name_ar"=>$list->name_ar,
        //             "subscription_id"=>$list->subscription_id,
        //             "component_id"=>$list->component_id,
        //             "mode_of_learn_id"=>$list->mode_of_learn_id,
        //             "start_time"=>$list->start_time,
        //             "time_per_sesstion"=>$list->time_per_sesstion,
        //             "mode_of_learning"=>$mode_of_learning_name,
        //             "total_confirmation" => $get_total_confirmation,
        //             "session_capacity" => $get_the_capacity->session_capacity,
        //         ];
        //     }
    
        $schedules = DB::table('active_waiting_list')
        ->leftJoin('waiting_list','waiting_list.id','active_waiting_list.waiting_list_id')
        ->leftJoin('main_schedule_groups','main_schedule_groups.id','active_waiting_list.schedule_group_id')
        ->where('waiting_list.student_id',$student_id)
        ->where('waiting_list.subscription_plan',$plan_id)
        ->where('active_waiting_list.is_confirmed',1)
        ->select(   'active_waiting_list.id as id',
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
                ->where('subscription_id',$plan_id)
                ->where('main_schedule_groups.status',1)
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
                'message'=>'Main Plan Schedule List',
                'result' => $array
              ],200);
        }

    public function set_evaluation_schedule_on_wl(Request $request){
        DB::table('waiting_list')->where('id',$request->waiting_list_id)->set([
            'evaluation_schedule_group_id'=>$request->schedule_group_id,
            'evaluation_status'=>3,
        ]);
        return response()->success([
            'success' => 'sucess',
            'message'=>'Schedule set successfully',
          ],200);
    }

    public function going_after_payment(Request $request){
        
        $validator = Validator::make($request->all(), [
            
            // 'payment_refferance_id' => 'required',
            'subscription_plan_id' => 'required',
            'student_id' => 'required',
            // 'evaluation_plan_id' => 'required',
            'amount' => 'required',
            'waiting_list_id' => 'required',
        
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }


        $payment_refferance_id = $request->payment_refferance_id;
        $subscription_plan_id = $request->subscription_plan_id;
        $SubscriptionPlan_data =  SubscriptionPlan::find($subscription_plan_id);
        $student_id = $request->student_id;
        $evaluation_plan_id=$request->evaluation_plan_id;
        $amount = $request->amount;
        $waiting_list_id=$request->waiting_list_id;
        DB::table('subscription_payments')
        ->where('student_id',$student_id)
        ->where('subscription_id',$subscription_plan_id)
        ->update([
            'payment_refferance_id' => $payment_refferance_id,
            'payment_date' => date("Y-m-d h:i:s"),
            'pay_status' => 1
        ]);
        // dd($SubscriptionPlan_data);
        if($SubscriptionPlan_data->plan_type_id==1){
            //for regular
             DB::table('waiting_list')->where('id',$waiting_list_id)->update([
                "plan_amount_refferance_id"=> $payment_refferance_id,
                "plan_amount_paid_on"=>date("Y-m-d h:i:s"),
                "moved_to_AWL"=>1,
                "is_plan_amount_paid"=>1,  
             ]);
             return response()->success([
                'success' => 'sucess',
                'message'=>'Payment Saved'
              ],200);
        }else{
            // for evaluation
            DB::table('waiting_list')->where('id',$waiting_list_id)->update([
            //    "evaluation_plan_id"=> $subscription_plan_id,
                "is_evaluation_amount_paid"=> 1,
                "evaluation_amount_refferance_id"=> $payment_refferance_id,
                "evaluation_amount_paid_on"=> date("Y-m-d h:i:s"),
                "evaluation_amount"=> $amount,
             ]);
             return response()->success([
                'success' => 'sucess',
                'message'=>'Payment Saved'
              ],200);
        }
    }


    public function get_subscription_byid_school($id){

    		 $getsub_plan = SubscriptionPlan::where('school_id',$id)
    		 ->select('*','subscription_plans.id as id','name as title','total_hrs as duration','total_amount as price','description as description','arabic_description as arabic_description')
    		 ->get();
    		 

    		 
        if(!empty($getsub_plan)){
            
            $total_plans=array();
            foreach($getsub_plan as $plans){

            
            if(!empty($plans->components)){
               
              $data= json_decode($plans->components);
           
                  $array = array();
                foreach($data as $component){
                    
                    $component_data = DB::table('plan_components')->select('name','component_type')->where('id',$component->compid)->first();
                   // print_R($component_data);die;
             
                    if(isset($component_data->name)) {
                        array_push($array,json_encode([
                            "compid" => $component->compid,
                            "order" => $component->order,
                            "name" => $component_data->name,
                            "component_type" => $component_data->component_type
                        ]));
                    }
                }
                $plans->components = $array;
            }
            array_push($total_plans,$plans);
        }
            return response()->success([
                          'success' => 'sucess',
                          'message'=>'Plan found',
                          'result' => $total_plans, 
                        ],200);
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'Invalid data',
                      'result' => (Object) array(),
                    ],200);
        }

    }
    public function get_subscription_byid_school_pagination($id){

    		 $getsub_plan = SubscriptionPlan::where('school_id',$id)
    		 ->select('*','subscription_plans.id as id','name as title','total_hrs as duration','total_amount as price','description as description','arabic_description as arabic_description')
    		 ->paginate(10);
        if(!empty($getsub_plan)){
            if(!empty($getsub_plan->components)){
                $getsub_plan->components = json_decode($getsub_plan->components);
            }
            return response()->success([
                          'success' => 'sucess',
                          'message'=>'Plan found',
                          'result' => $getsub_plan, 
                        ],200);
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'Invalid data',
                      'result' => (Object) array(),
                    ],404);
        }

    }
    
    public function update_subscription_plan(Request $request,$id){
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'total_amount' => 'required',
            'license_type_id' => 'required',
            'sub_license_id' => 'required',
            'school_id' => 'required|int',
            'gender'  => 'required',
            'min_age' => 'required',

        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        
        $subscriptionModel = new SubscriptionPlan();
        $subscription_update = $subscriptionModel->add_plan_info($request,$id);        
        return response()->success([
              'success' => 'sucess',
              'message'=>'Subscription plan updated successfully',
              'result' => $subscription_update, 
            ],200);
    }

    
    public function school_main_license($school_id,$gender_id){
        $get_school = Schools::where('id',$school_id)->first();
        if(empty($get_school)){
            return response()->error([
                      'error' => 'error',
                      'message'=>'School Not found',
                      'result' => (Object) array(), 
                    ],404);
        }else{

            // $get_school_license = LicenseType::school_licenses($school_id);
            $get_school_license = DB::table('license_types')->where('schools_id',$school_id)->where('gender',$gender_id)->get();
            $plan_datas = [];
            foreach($get_school_license as $plan){
            
            $datas = [
                "id" => $plan->id,
                "name" => $plan->name,
                "name_arabic" => $plan->name_arabic,
                "image" => asset('storage/'.$plan->image)
            ];

            array_push($plan_datas, $datas);

            }
            if(!empty($get_school_license)){
                return response()->success([
                          'success' => 'sucess',
                          'message'=>'School Licenses',
                          'result' => $plan_datas, 
                        ],200);
        }else{

            return response()->error([
                              'error' => 'empty result',
                              'message'=>'Not found',
                              'result' => (Object) array(), 
                            ],200);
        }
       
        
    }
}
    
    public function plan_details($plan_id){
        $details = PlanDetails::where('plan_id',$plan_id)->orderBy('ordering','asc')->get();
        if(!$details->isEmpty()){
            $components = [];
            
            foreach($details as $d => $list){
                $components[$d]['label_en'] = $list->getcomponent('en');
                $components[$d]['label_ar'] = $list->getcomponent('ar');
                $components[$d]['key'] = $list->component_id;
                $componentdetails = Components::where('id',$list->component_id)->first();
              
                if(!empty($componentdetails)){
                    if(!empty($componentdetails->mode_of_learning)){
                        $componentdetails->mode_of_learning = json_decode($componentdetails->mode_of_learning);
                        $list->component_details = $componentdetails->mode_of_learning;
                    }else{
                        $list->component_details = '';
                    }
                    
                }else{
                    $list->component_details = '';
                }
                
                $list->component_type = $componentdetails->component_type;
                $list->communication_mode = $componentdetails->communication_mode;
                $components[$d]['data'] = $list;
            }
            return response()->success([
                      'success' => 'success',
                      'message'=>'Plan details',
                      'result' => $components, 
                    ],200);
            
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'Not found',
                      'result' => (Object) array(), 
                    ],404);
        }

        
    }
    
    public function get_plan_component_details($plan_id){
        $get_plan_components = PlanComponentDetails::select('component_id')->where('plan_id',$plan_id)->groupBy('component_id')->get();
       	if(!$get_plan_components->isEmpty()){
	       	foreach($get_plan_components as $k => $list){
	           $get_plan_components[$k]->component_name = $list->getcomponent('en');
	        }
	        return response()->success([
                      'success' => 'success',
                      'message'=>'Plan components',
                      'result' => $get_plan_components, 
                    ],200);
       	}else{
       		 return response()->error([
                      'error' => 'error',
                      'message'=>'Not found',
                      'result' => (Object) array(), 
                    ],404);
       	}
   
    }
    
    public function add_plan_details(Request $request){
      
        $mode_learning = $request->modelearning;
        if(!empty($mode_learning)){
            foreach($mode_learning as $k => $list){
                $comp_details = new PlanComponentDetails;
                $comp_details->plan_id = $request->plan_id;
                $comp_details->component_id = $request->component_id;
                $comp_details->mode_of_learning = $k;
                $comp_details->component_price = $list['component_price'];
                $comp_details->component_hours = $list['component_hours'];
                $comp_details->no_of_sessions = $list['no_of_sessions'];
                $comp_details->no_of_days = $list['no_of_days'];
                $comp_details->time_per_session = $list['time_per_session'];
                $comp_details->no_of_free_missed_session = $list['no_of_free_missed_session'];
                $comp_details->price_per_session = $list['price_per_session'];
                $comp_details->missed_session_price = $list['missed_session_price'];
                $comp_details->extra_session_price = $list['extra_session_price'];
                $comp_details->allowed_no_of_session_per_day = $list['allowed_no_of_session_per_day'];
                $comp_details->save();
            }
            
        }else{
                $comp_details = new PlanComponentDetails;
                $comp_details->plan_id = $request->plan_id;
                $comp_details->component_id = $request->component_id;
                $comp_details->mode_of_learning = '';
                $comp_details->component_price = $request->component_price;
                $comp_details->component_hours = $request->component_hours;
                $comp_details->no_of_sessions = $request->no_of_sessions;
                $comp_details->no_of_days = $request->no_of_days;
                $comp_details->time_per_session = $request->time_per_session;
                $comp_details->no_of_free_missed_session = $request->no_of_free_missed_session;
                $comp_details->price_per_session = $request->price_per_session;
                $comp_details->missed_session_price = $request->missed_session_price;
                $comp_details->extra_session_price = $request->extra_session_price;
                $comp_details->allowed_no_of_session_per_day = $request->allowed_no_of_session_per_day;
                $comp_details->save();
        }
        $plan_details = PlanDetails::where('plan_id',$request->plan_id)->where('component_id',$request->component_id)->first();

        if(!empty($plan_details)){
            $plan_details->can_attend_training_with_due_invoice = $request->can_attend_training_with_due_invoice;
            $plan_details->can_attend_training_based_on_balance = $request->can_attend_training_based_on_balance;
            $plan_details->end_with_exam = $request->end_with_exam;
            $plan_details->exam_min_pass_score = $request->exam_min_pass_score;
            $plan_details->exam_price = $request->exam_price;
            $plan_details->missed_exam_price = $request->missed_exam_price;
            $plan_details->free_exam_tentatives = $request->free_exam_tentatives;
            $plan_details->pre_requisites = $request->pre_requisites;
           
            $plan_details->repeated_exam_price = $request->repeated_exam_price;
            $plan_details->can_attend_exam_with_due_invoice = $request->can_attend_exam_with_due_invoice;
            $plan_details->can_attend_exam_based_on_balance = $request->can_attend_exam_based_on_balance;
            if(!empty($request->attempts)){
                $attempts = $request->attempts;
                $no_of_attempts = [];
                foreach($attempts as $a => $row){
                    $no_of_attempts[$a]['id'] = $a+1;
                    $no_of_attempts[$a]['no_of_attempts'] = $row['no_of_attempts'];
                    $no_of_attempts[$a]['exam_per_price_applied'] = $row['exam_per_price_applied'];
                    $no_of_attempts[$a]['sub_plan_id'] = $row['sub_plan_id'];
                }
                $plan_details->attempts_failed = json_encode($no_of_attempts);
            }
            $plan_details->save();
        
        }
        if(!empty($mode_learning)){
            foreach($mode_learning as $k => $mode){
                $addplanclass = $mode['no_of_sessions'];
                for($i=1; $i<=$addplanclass; $i++){
                   $plan_class = new PlanClasses;
                   $plan_class->plan_id = $request->plan_id;
                   $plan_class->component_id = $request->component_id;
                   $plan_class->mode_of_learning = $k;
                   $plancomponent = Components::where('id',$request->component_id)->first();
                   if(!empty($plancomponent)){
                      $plan_class->name = $plancomponent->name.' '.$i;
                   }
                   $plan_class->save();
                }
            }
        }else{
            $addplanclass = $request->no_of_sessions;
            for($i=1; $i<=$addplanclass; $i++){
               $plan_class = new PlanClasses;
               $plan_class->plan_id = $request->plan_id;
               $plan_class->component_id = $request->component_id;
               $plan_class->mode_of_learning = $k;
               $plancomponent = Components::where('id',$request->component_id)->first();
               if(!empty($plancomponent)){
                  $plan_class->name = $plancomponent->name.' '.$i;
               }
               $plan_class->save();
            }
        }
        
        if(!empty($request->pre_requisites)){
        	$pre_requisites = $request->pre_requisites;
        	foreach($pre_requisites as $pre){
        		$requisites = new PlanPrerequisites;
        		$requisites->plan_id = $request->plan_id;
        		$requisites->component_id = $request->component_id;
        		$requisites->comp_exam_suc = $pre['comp_exam_suc'];
        		$requisites->comp_exam_attd = $pre['comp_exam_attd'];
        		$requisites->pre_req_attd_all_ses = $pre['pre_req_attd_all_ses'];
        		$requisites->req_no_of_ses = $pre['req_no_of_ses'];
        		if(!empty($pre['pre_req_ses'])){
        			$pre_req_ses = implode(",",$pre['pre_req_ses']);
        			$requisites->pre_req_ses = $pre_req_ses;
        		}
        		$requisites->save();
        	}
        }

        $data = array('plan_details' => $plan_details);
        return response()->success([
                      'success' => 'success',
                      'message'=>'Plan details',
                      'result' => $data, 
                    ],200);
        
        
        
    }
    
    public function get_plan_classes($plan_id,$comp_id){
    	$component_info = Components::where('id',$comp_id)->where('communication_mode',22)->first();
    	if(!empty($component_info)){
    		$plan_class = PlanClasses::where('plan_id',$plan_id)->where('component_id',$component_info->id)->get();
    		if(!$plan_class->isEmpty()){
    		    $classes = [];
    		    $ary_clas = [];
    			foreach($plan_class as $p => $plan){
    			    $plan_class[$p]->mode_name = $plan->get_mode_of_learning('en');
    			 //   if(in_array($plan->mode_of_learning,$ary_clas)){
    			 //       $classes[$p]['label'] = $plan->get_mode_of_learning('en');
    			 //       echo 'jj<pre>'; print_r($ary_clas);
    			 //   }else{
    			 //       array_push($ary_clas,$plan->mode_of_learning);
    			        
    			 //   }
    			    
    			}
    			return response()->success([
                      'success' => 'success',
                      'message'=>'components list',
                      'result' => $plan_class, 
                    ],200);
    		}else{
    		}
    	
    			
    	}else{
    	   return response()->error([
                      'error' => 'error',
                      'message'=>'Not found',
                      'result' => (Object) array(), 
                    ],404);
    	}
    }
    public function main_plan_invoice_details($id){
        
        $plans = DB::table('subscription_plans')->
        select('*','subscription_plans.id as id','levels.level_name as level_name',
        'a.name as license_types_name','b.name as sub_license_name',
        'sublicense_level_one.name as sublicense_level_one_name',
        'sublicense_level_two.name as sublicense_level_two_name',
        'sublicense_level_three.name as sublicense_level_three_name',
        'subscription_plans.total_amount as total_amount',
        )
        ->leftJoin('levels','levels.id','subscription_plans.level_id')
        ->leftJoin('license_types as a','a.id','subscription_plans.license_type_id')
        ->leftJoin('license_types as b','b.id','subscription_plans.sub_license_id')
        ->leftJoin('sublicense_level_one','sublicense_level_one.id','subscription_plans.sub_license_lv1_id')
        ->leftJoin('sublicense_level_two','sublicense_level_two.id','subscription_plans.sub_license_lv2_id')
        ->leftJoin('sublicense_level_three','sublicense_level_three.id','subscription_plans.sub_license_lv3_id')
        ->where('subscription_plans.id',$id)
        ->first();

        return response()->success([
            'success' => 'success',
            'message'=>'Plan invoice details',
            'result' => $plans, 
          ],200);
    }    


    public function publish_awl_list(Request $request){
        $schedule_ids = $request->schedule_id;
        $school_id = $request->school_id;
        $students = [];

        if($schedule_ids) {
            foreach($schedule_ids as $schedule_id) {
                $scheduleDetail = DB::table('main_schedule_groups AS msg')
                    ->join('main_schedules AS ms', 'ms.group_id', '=', 'msg.id')
                    ->select('msg.*', 'ms.legal_capacity', 'ms.session_capacity')
                    ->where('msg.id', (int)$schedule_id)
                    ->where('msg.school_id', (int)$school_id)
                    ->first();

                // DB::enableQueryLog();
                $awl_array = DB::table('waiting_list')
                    ->where('subscription_plan', $scheduleDetail->subscription_id)
                    ->where('school_id', (int)$school_id)
                    ->where('is_taken', 1)
                    // ->where('is_confirmed', 0)
                    ->get();
                // $query[] = DB::getQueryLog();
                // $awl_array = $request->awl_id;
                $schedule_settings = DB::table('waiting_list_settings')->first();
                $confirmation_sms_timeout_hrs = $schedule_settings->confirmation_sms_timeout_hrs;
                // $date_after_hours = date("Y-m-d H:i:s", strtotime("+1 hours"));
                // dd($date_after_hours);
                foreach($awl_array as $data){ 
                    $wl = DB::table('waiting_list')->where('id', $data->id)->first();

                    // array_push($students, $wl->student_id);

                    // DB::table('active_waiting_list')->where('id', $data->id)->update([
                    //     "is_published"=> 1,
                    //     "published_on"=> date('Y-m-d H:i:s'),
                    // ]);
                    $count = DB::table('active_waiting_list')
                            ->where('waiting_list_id',$data->id)
                            ->where('schedule_group_id', $schedule_id)
                            ->where('is_published', 1)
                            ->count();
                    if($count == 0) {
                        DB::table('active_waiting_list')->insert([
                            "waiting_list_id" => (int)$data->id,
                            "schedule_group_id" => (int)$schedule_id,
                            "school_id" => (int)$request->school_id,
                            "awl_status" => 1,
                            "is_confirmed" => 0,
                            "is_published" => 1,
                            "published_on"=> date('Y-m-d H:i:s'),
                            "result" => 0,
                            "status" => 1,
                            "moved_to_batch" => 0,
                        ]);

                        DB::table('waiting_list')->where('id', $data->id)->update([
                            "moved_to_AWL"=> 1,
                        ]);
                    }

                }

                DB::table('main_schedule_groups')->where('id', $schedule_id)->update([
                    "is_published"=> 1,
                    "published_on"=> date('Y-m-d H:i:s'),
                ]);
            }
            
            // return $students;
            // Add schedule to students
            // if ($students) {
            //     foreach($students as $student_id) {
            //         foreach($schedule_ids as $schedule_id) {
            //             // $data = DB::table('student_schedules')
            //             //     ->where('student_id', $student_id)
            //             //     ->where('schedule_id', $schedule_id)
            //             //     ->where('is_published', 1)
            //             //     ->first();
                        
            //             // if (!$data) {
            //             //     DB::table('student_schedules')
            //             //         ->insert([
            //             //             'student_id' => $student_id,
            //             //             'schedule_id' => $schedule_id,
            //             //             'created_on' => date('Y-m-d H:i:s'),
            //             //             'is_published' => 1
            //             //         ]);
            //             // }

                        
            //         }
            //     }
            // }
            return response()->success([
            'errors' => 'false',
            'message'=>'Successfully published'
            ],200);
        } else {
            return response()->error([
                'errors' => 'true',
                'message'=>'Schedules not avaialble'
                ],200);
        }

    }


    
}
