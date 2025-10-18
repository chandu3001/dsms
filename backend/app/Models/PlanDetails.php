<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Components;

class PlanDetails extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'plan_details';
    
    public function getcomponent($lang=null){
        $component = Components::where('id',$this->component_id)->first();
        if(!empty($component)){
            if($lang == 'en' || $lang == ''){
                return $component->name;
            }else{
                return $component->arabic_name;
            }
            
        }else{
            return;
        }
    }
    
    public function component_info(){
        $component = Components::where('id',$this->component_id)->first();
        if(!empty($component)){
            return $component;
        }else{
            return;
        }
    }
    
    
}
