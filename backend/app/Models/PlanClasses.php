<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Components;

class PlanClasses extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'plan_classes';
    
    public function get_mode_of_learning($lang=null){
        $component = Components::where('id',$this->component_id)->first();
        if(!empty($component)){
            
            if(!empty($component->mode_of_learning)){
                $mode_of_learning = json_decode($component->mode_of_learning);
                foreach($mode_of_learning as $l => $learn){
                    if($learn->id == $this->mode_of_learning){
                        if($lang == 'en'){
                           return $learn->name; 
                        }else{
                            return $learn->arb_name;
                        }
                        
                    }else{
                        continue;
                    }
                    
                }
            }else{
                return;
            }
            
        }else{
            return;
        }  
    }
    
}
