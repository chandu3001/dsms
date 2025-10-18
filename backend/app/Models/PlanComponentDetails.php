<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Components;

class PlanComponentDetails extends Model
{
    use HasFactory, SoftDeletes;
    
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
}
