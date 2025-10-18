<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\PlanDetails;

use App\Models\PlanPrerequisites;



class SubscriptionPlan extends Model

{

    use HasFactory, SoftDeletes;





    public function get_plans($license_type,$license_id){



        $license_plans = SubscriptionPlan::where($license_type,$license_id)->orderBy('id','asc')->get();

        return $license_plans;

    }



    //public static function add_plan_info($plan,$rowid){
    public  function add_plan_info($plan,$rowid){

      

        if($rowid == 0){

            $subplan = new SubscriptionPlan;

        }else{

            $subplan = SubscriptionPlan::find($rowid);

        }

        $subplan->name = $plan->name;

        $subplan->arabic_name = $plan->arabic_name;

        $subplan->arabic_description = $plan->arabic_description;

        $subplan->description = $plan->description;

        $subplan->gender = $plan->gender;

        $subplan->min_age = $plan->min_age;

        $subplan->total_hrs = $plan->total_hrs;

        $subplan->total_amount = $plan->total_amount;

        $subplan->license_type_id = $plan->license_type_id;

        $subplan->plan_type = $plan->plan_type;

        $subplan->plan_type_id = $plan->plan_type_id;

        $subplan->gear_type = $plan->gear_type;

        $subplan->level_id = $plan->level_id;

        $subplan->sub_license_id = $plan->sub_license_id;

        $subplan->sub_license_lv1_id = $plan->sub_license_lv1_id;

        $subplan->sub_license_lv2_id = $plan->sub_license_lv2_id;

        $subplan->sub_license_lv3_id = $plan->sub_license_lv3_id;

        $subplan->no_of_wl_restrict_for_register = $plan->no_of_wl_restrict_for_register;

        $subplan->online_registration_allowed = $plan->online_registration_allowed;
        $subplan->no_of_missed_sessions = $plan->no_of_missed_sessions;

        if(!empty($plan->components)){

            $subplan->components = json_encode($plan->components);

        }else{

            $subplan->components = '';

        }

        $subplan->school_id = $plan->school_id;

        $subplan->save();



        if(!empty($plan->components)){

            $plan_components = $plan->components;

            if($rowid == 0){

                foreach ($plan_components as $key => $list) {

                    $details = new PlanDetails;

                    $details->plan_id = $subplan->id;

                    $details->component_id = $list['compid'];

                    $details->ordering = $list['order'];

                    $details->save();

                } 

            }else{

                foreach ($plan_components as $key => $list) {

                    $details = PlanDetails::where('plan_id',$subplan->id)->where('component_id',$list['compid'])->first();

                    if(empty($details)){

                        $details = new PlanDetails;

                        $details->plan_id = $subplan->id;

                        $details->component_id = $list['compid'];

                    }

                    $details->ordering = $list['order'];

                    $details->save();

                }

            }



            

            

        }

        return $subplan;



    }



    







}

