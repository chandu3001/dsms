<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;



class MainScheduleGroup extends Model
{

    use HasFactory;

    protected $fillable = [
        'schedule_type',
        'status',
        'name_en',
        'name_ar',
        'schedule_type_id',
        'subscription_id',
        'component_id',
        'mode_of_learn_id',
        'trainer_mode',
        'start_time',
        'time_per_sesstion',
        'type',
        'is_waiting_list_created',
        'is_private',
        'school_id',
        'language',
        'is_published',
        'published_on'
    ];

}