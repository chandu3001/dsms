<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentMeta extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'students';
    
    
    public function student_info_update($studentinfo,$user_id='',$student_status){
        if($student_status == 1){
            $student = new StudentMeta;
        }else{
            $student = StudentMeta::where('student_id',$user_id)->first();
        }

        $student->user_id = $user_id;
        $student->id_type = $studentinfo->id_type;
        $student->id_number = $studentinfo->id_number;
        $student->country_code = $studentinfo->country_code;
        $student->group_belong = $studentinfo->group_belong;
        $student->age = $studentinfo->age;
        $student->second_name = $studentinfo->second_name;
        $student->second_name_arabic = $studentinfo->second_name_arabic;
        $student->family_name = $studentinfo->family_name;
        $student->family_name_arabic = $studentinfo->family_name_arabic;
        $student->province = $studentinfo->province;
        $student->license_type = $studentinfo->license_type;
        $student->sub_license = $studentinfo->sub_license;
        
        if($studentinfo->hasfile('medical_report')){
            $file = $studentinfo->medical_report;
            $filename = time() . '.' . $file->getClientOriginalExtension($file);
            $file->move(public_path('uploads/students/'),$filename);
            $student->medical_report = $filename;
        }

        if($studentinfo->hasfile('current_license')){
            $file1 = $studentinfo->current_license;
            $filename1 = time() . '.' . $file1->getClientOriginalExtension($file1);
            $file1->move(public_path('uploads/students/'),$filename1);
            $student->current_license = $filename1;
        }

        if($studentinfo->hasfile('proof_id')){
            $file2 = $studentinfo->proof_id;
            $filename2 = time() . '.' . $file2->getClientOriginalExtension($file2);
            $file2->move(public_path('uploads/students/'),$filename2);
            $student->proof_id = $filename2;
        }
        if($studentinfo->hasfile('photo')){
            $file2 = $studentinfo->photo;
            $filename2 = time() . '.' . $file2->getClientOriginalExtension($file2);
            $file2->move(public_path('uploads/students/'),$filename2);
            $student->photo = $filename2;
        }

        
        $student->school_id = $studentinfo->school_id;
        $student->subscription_id = $studentinfo->subscription_id;
        $student->source = 'hhp_dsms';
        $student->save();

        return $student;

    }
}
