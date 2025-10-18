<?php

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\SuperAdmin\SuperAdminController;
use App\Http\Controllers\SchoolAdmin\SchoolAdminController;
use App\Http\Controllers\SuperAdmin\SchoolController;
use App\Http\Controllers\SuperAdmin\LicenseController;
use App\Http\Controllers\SchoolAdmin\SubscriptionController;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\SuperAdmin\HomeController;
use App\Http\Controllers\SchoolAdmin\CMSController;
use App\Http\Controllers\SchoolAdmin\StudentsController;
use App\Http\Controllers\SchoolAdmin\ComponentController;
use App\Http\Controllers\SchoolAdmin\SettingsController;
use App\Http\Controllers\StudentCRUDController;
use App\Http\Controllers\TrainerController;
// use App\Http\Controllers\CircuitController;
use App\Http\Controllers\SchoolAdmin\ComponentFieldsController;
use App\Http\Controllers\SchoolAdmin\ResourcesController;
use App\Http\Controllers\SchoolAdmin\LeaveController;
use App\Http\Controllers\SchoolAdmin\TestimonialsController;
use App\Http\Controllers\SchoolAdmin\ReviewController;
use App\Http\Controllers\SchoolAdmin\MenuController;
use App\Http\Controllers\SchoolAdmin\CommunicationModeController;
use App\Http\Controllers\SchoolAdmin\ComponentMapController;
use App\Http\Controllers\SchoolAdmin\TrainingModeController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\PreScheduleController;
use App\Http\Controllers\AllocateController;
use App\Http\Controllers\SimulatorController;
use App\Http\Controllers\CircuitController;
use App\Http\Controllers\SchoolAdmin\ComponentSessionsController;

use App\Http\Controllers\SchoolAdmin\SkillsGroupController;
use App\Http\Controllers\SchoolAdmin\SkillsController;
use App\Http\Controllers\SchoolAdmin\ErrorsGroupController;
use App\Http\Controllers\SchoolAdmin\ErrorsController;
use App\Http\Controllers\SuperAdmin\PoliceTypeController;
use App\Http\Controllers\SuperAdmin\PoliceController;
use App\Http\Controllers\SuperAdmin\IdTypeController;
use App\Http\Controllers\SuperAdmin\LevelsController;
use App\Http\Controllers\MainScheduleController;
use App\Http\Controllers\MainScheduleGroupController;

use App\Http\Controllers\SchoolAdmin\ExamTypeController;
use App\Http\Controllers\SchoolAdmin\ExamController;
use App\Http\Controllers\SchoolAdmin\HolidaysController;
use App\Http\Controllers\SchoolAdmin\MinorerrorGroupController;
use App\Http\Controllers\SchoolAdmin\MinorErrorController;
use App\Http\Controllers\SchoolAdmin\MajorErrorController;
use App\Http\Controllers\Waitinglist_Controller;
use App\Http\Controllers\SchoolAdmin\StudentNotificationController;
use App\Http\Controllers\SchoolAdmin\PoliceNoitificationController;
use App\Http\Controllers\SchoolAdmin\ExamResultController;
use App\Http\Controllers\SchoolAdmin\ErrorsSettingsController;
use App\Http\Controllers\SchoolAdmin\EvaluationResultsController;
use App\Http\Controllers\SchoolAdmin\PracticalResultsController;
use App\Http\Controllers\SchoolAdmin\PaymentInvoicesController;
use App\Http\Controllers\SuperAdmin\NationalPoliceController;
use App\Http\Controllers\SuperAdmin\RegionalPoliceController;
use App\Http\Controllers\SchoolAdmin\ExtraServicesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SchoolAdmin\SmsTypeController;






/*

|--------------------------------------------------------------------------

| API Routes

|--------------------------------------------------------------------------

|

| Here is where you can register API routes for your application. These

| routes are loaded by the RouteServiceProvider within a group which

| is assigned the "api" middleware group. Enjoy building your API!

|

*/



// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {

//     return $request->user();

// });






header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: *");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS, DELETE, PATCH");




Route::group([

    'prefix' => 'auth'

], function () {

    Route::get('/school/profile/{school_id}', [ProfileController::class, 'school_profile']);
    Route::get('super_admin_profile/{id}', [ProfileController::class, 'super_admin_profile']);
    Route::post('/school/change-password', [ProfileController::class, 'changePassword']);
    Route::post('/school/update-profile', [ProfileController::class, 'update']);
    Route::post('/superadmin/update-profile', [ProfileController::class, 'superadmin_profile_update']);





   Route::get('/student_status/{id}', [StudentsController::class, 'student_status_update']);


    Route::post('/schooladmin_login', [SchoolAdminController::class, 'schooladminlogin']);

    Route::post('/forgot_password', [SuperAdminController::class, 'forgot_password']);

    Route::post('/superadmin_login', [SuperAdminController::class, 'adminlogin']);
    Route::get('/all_student_list', [SuperAdminController::class, 'getAllStudents']);

	
	Route::post('/organization_login', [OrganizationController::class, 'organization_login']);
	
   Route::post('/student_login', [StudentController::class, 'student_login']);



   // Route::post('/schooladmin_login', [SchoolAdminController::class, 'schooladminlogin']);

    Route::post('/admin_login_with_schoolid', [SchoolAdminController::class, 'schooladminlogin_id']);

    Route::post('/trainer_login', [SchoolAdminController::class, 'trainer_login']);

    Route::post('/registration_status_update/{id}', [SchoolAdminController::class, 'registration_status_update']);

    Route::post('/student_register', [StudentController::class, 'student_registration']);

    Route::post('/otp_verfiy', [StudentController::class, 'verify_student']);

    Route::post('/upload_documents', [StudentController::class, 'documents_upload']);
    

    Route::get('/school_licenses/{school_id}/{gender_id}', [SubscriptionController::class, 'school_main_license']);

    Route::post('/category_tab_licenses', [FrontendController::class, 'school_tabs_licenses']);

    Route::post('/select_tab_licenses', [FrontendController::class, 'get_category_licenses']);

    Route::get('/hhp_homepage_contents/{lang?}', [FrontendController::class, 'hhp_landing_page_contents']);

    Route::get('/school_homepage_contents/{lang?}/{id}', [CMSController::class, 'school_landing_page_contents']);

    Route::get('/listing_schools', [FrontendController::class, 'schools_list']);

    Route::get('/school_details/{school_id}/{lang?}', [FrontendController::class, 'school_details']);

  	Route::get('/get_subscriptionplan_schoolid/{id}', [SubscriptionController::class, 'get_subscription_byid_school']);
  	
    Route::get('/get_subscriptionplan_schoolid_pagination/{id}', [SubscriptionController::class, 'get_subscription_byid_school_pagination']);
    

  	 //trainer start api

    Route::get('/trainer/all/{id}', [TrainerController::class, 'index']);
    
    
    Route::get('/trainer/speciality_list/{school_id}/{id}', [TrainerController::class, 'get_specialitybased_trainer']);

    
    

    Route::post('/trainer/store', [TrainerController::class, 'store']);

    Route::get('/trainer/show/{id?}', [TrainerController::class, 'show']);

    Route::get('/trainer/edit/{id?}', [TrainerController::class, 'edit']);

    Route::post('/trainer/update/{id?}', [TrainerController::class, 'update']);

    Route::delete('/trainer/delete/{id?}', [TrainerController::class, 'destroy']);

    Route::patch('/trainer/updateStatus/{id?}/{status?}', [TrainerController::class, 'updateStatus']);

    Route::get('/get_trainer_certification/{id}', [TrainerController::class, 'get_trainer_certification']);
    Route::get('/get_employee_type', [TrainerController::class, 'get_employee_type']);
    Route::get('/get_trainer_position/{id}', [TrainerController::class, 'get_trainer_position']);
    Route::get('/get_trainer_speciality/{id}', [TrainerController::class, 'get_trainer_speciality']);
    Route::get('/get_training_languages/{id}', [TrainerController::class, 'get_training_languages']);

    Route::get('/trainer/search', [TrainerController::class, 'search']);

    Route::get('/certifications/{school_id}', [TrainerController::class, 'get_all_certifications']);
    Route::post('/add_certifications', [TrainerController::class, 'add_certifications']);
    Route::get('/edit_certifications/{id}', [TrainerController::class, 'edit_certifications']);
    Route::post('/update_certifications', [TrainerController::class, 'update_certifications']);
    Route::delete('/delete_certifications/{id}', [TrainerController::class, 'delete_certifications']);

    // trainer end api 

    //student api route start here

    Route::get('/student/all/{id}', [StudentCRUDController::class, 'index']);
    Route::get('/student/count/{license_id}', [StudentCRUDController::class, 'studentCount']);


    Route::post('/student/store', [StudentCRUDController::class, 'store']);

    Route::get('/student/show/{id?}', [StudentCRUDController::class, 'show']);
    /*added by robin on 21-09-2022 */
    Route::get('/student/details/{id?}', [StudentCRUDController::class, 'details']);

    Route::get('/student/edit/{id?}', [StudentCRUDController::class, 'edit']);

    Route::post('/student/update/{id?}', [StudentCRUDController::class, 'update']);

    Route::put('/student/updateStatus/{id?}/{status?}', [StudentCRUDController::class, 'updateStatus']);

    Route::delete('/student/delete/{id?}', [StudentCRUDController::class, 'destroy']);

    Route::get('student/search', [StudentCRUDController::class, 'search']);
    Route::get('student/get-name/{id}', [StudentCRUDController::class, 'getStudentName']);
    Route::get('student/get-schools/', [StudentCRUDController::class, 'getAllSchools']);
    Route::get('get-dashborad-details/{school_id}', [StudentCRUDController::class, 'examModuleDashBoard']);

    Route::get('password-reset', [StudentCRUDController::class, 'resetLink']);
    Route::post('password-reset', [StudentCRUDController::class, 'resetPassword']);



    Route::get('student/student-validation/{id}', [StudentCRUDController::class, 'statusValidation']);



    //student api route end here



  //organization api route start here

  Route::get('/organization/all', [OrganizationController::class, 'org_all']);

  Route::post('/organization/store', [OrganizationController::class, 'store']);

  Route::get('/organization/show/{id?}', [OrganizationController::class, 'show']);

  Route::get('/organization/edit/{id?}', [OrganizationController::class, 'edit']);

  Route::post('/organization/update/{id?}', [OrganizationController::class, 'update']);

  Route::delete('/organization/delete/{id?}', [OrganizationController::class, 'destroy']);

  Route::get('organization/search', [OrganizationController::class, 'search']);

  Route::get('organization/invoice', [OrganizationController::class, 'invoice']);

    //Organization api route end here



   //Session api route start here

   Route::get('/session/all', [SessionController::class, 'index']);

   Route::post('/session/store', [SessionController::class, 'store']);

   Route::get('/session/show/{id?}', [SessionController::class, 'show']);

   Route::get('/session/edit/{id?}', [SessionController::class, 'edit']);

   Route::post('/session/update/{id?}', [SessionController::class, 'update']);

   Route::get('/session/delete/{id?}', [SessionController::class, 'destroy']);

   //Session api route end here

  	

    

    

    

    Route::group(['middleware' => 'cors', 'json.response'], function () {

        Route::post('/reset-password', [SuperAdminController::class, 'reset_password'])

                ->name('password.update');

        

        Route::get('user', [SuperAdminController::class, 'user']);

        

        Route::post('/add_role/{id}', [RoleController::class, 'store']);

        Route::get('/all_roles', [RoleController::class, 'index']);

        Route::delete('/delete_role/{id}', [RoleController::class, 'role_destroy']);

        Route::get('/roles_and_permissions',[RoleController::class, 'permission_matrix']);

        Route::post('/assign_role_permission', [RoleController::class, 'role_assign']);

        Route::get('/get_role/{id}', [RoleController::class, 'role_edit']);

        Route::get('/role_permissions/{id}', [RoleController::class, 'get_roles_permissions']);
        Route::post('/update_role/{id}', [RoleController::class, 'update']);


    

        // Schools

        Route::post('/add_school', [SchoolController::class, 'school_add']);

        Route::post('/update_school/{id}', [SchoolController::class, 'school_update']);

        Route::delete('/delete_school/{id}', [SchoolController::class, 'school_destroy']);

        Route::get('/all_schools', [SchoolController::class, 'schools_list']);

        Route::get('/school/{id}', [SchoolController::class, 'get_school_info']);
        Route::get('/school_info/{id}', [SchoolController::class, 'school_info']);


        Route::get('/all_schools_list', [SchoolController::class, 'schools_list_select']);

        Route::post('/update_school_status/{id}', [SchoolController::class, 'school_status_update']);	

        Route::get('/registration_url', [SchoolController::class, 'registration_url']);

        Route::post('/registration_settings_update', [SchoolController::class, 'registration_settings_update']);

       

        

        // testimonials

        Route::resource('testimonials', TestimonialsController::class);



        // Menue

        Route::resource('menu', MenuController::class);

        

        // Review

        Route::resource('review', ReviewController::class);

        

        

        // licence types

        Route::post('/add_license', [LicenseController::class, 'license_add']);

        Route::post('/update_license/{id}', [LicenseController::class, 'license_update']);

        Route::delete('/delete_license/{id}', [LicenseController::class, 'license_destroy']);

        
        Route::get('/all_main_license_paginate/{school_id?}', [LicenseController::class, 'get_license_lists_paginate']);

        Route::get('/license/{id}/{school_id}', [LicenseController::class, 'get_license']);

        Route::get('/main_licenses/{school_id?}', [LicenseController::class, 'get_main_license']);

        

        // sub license type

        Route::post('/add_sublicense', [LicenseController::class, 'sublicense_add']);

        Route::post('/update_sublicense/{id}', [LicenseController::class, 'sublicense_update']);

        Route::delete('/delete_sublicense/{id}', [LicenseController::class, 'sublicense_destroy']);

        Route::get('/sub_license_list/{license_id}', [LicenseController::class, 'get_sub_license_lists']);

        Route::get('/sub_license/{id}', [LicenseController::class, 'get_sub_license_id']);

        Route::get('/list_sub_licenses/{school_id}', [LicenseController::class, 'all_sub_license_lists']);

        

        // sublicense types level 1

        Route::post('/add_sublicense_one', [LicenseController::class, 'addsublicense_lv_one']);

        Route::post('/update_sublicense_one/{id}',[LicenseController::class,'update_sublicense_one']);

        Route::delete('/delete_sublicense_one/{id}', [LicenseController::class, 'sublicense_one_destroy']);

        Route::get('/sub_license_list_lv_one/{sub_license_id}', [LicenseController::class, 'get_sublicense_level_one']);

        Route::get('/get_sublicense_level1/{id}', [LicenseController::class, 'get_sublicense_level1']);

        

        // sublicense types level 2

        Route::post('/add_sublicense_two', [LicenseController::class, 'add_sublicense_lv_two']);

        Route::post('/update_sublicense_two/{id}',[LicenseController::class,'update_sublicense_two']);

        Route::delete('/delete_sublicense_two/{id}', [LicenseController::class, 'sublicense_two_destroy']);

        Route::get('/sub_license_list_lv_two/{sublicense_level_1_id}', [LicenseController::class, 'get_sublicense_level_two']);

        Route::get('/get_sublicense_level2/{id}', [LicenseController::class, 'get_sublicense_level2']);

        

        // sublicense types level 3

        Route::post('/add_sublicense_three', [LicenseController::class, 'sublicense_add_lv_three']);

        Route::post('/update_sublicense_three/{id}',[LicenseController::class,'sublicense_update_lv_three']);

        Route::delete('/delete_sublicense_three/{id}', [LicenseController::class, 'sublicense_three_destroy']);

        Route::get('/sub_license_list_lv_three/{sublicense_level_2_id}', [LicenseController::class, 'get_sublicense_level_three']);

        Route::get('/get_sublicense_level3/{id}', [LicenseController::class, 'get_sublicense_level3']);

        Route::get('/sublicense_level3_plans/{sub_license_lv3_id}', [LicenseController::class, 'get_level_three_plans']);

        Route::get('/list_sublicense_levels/{level}/{school_id}', [LicenseController::class, 'get_sublicense_levels_list']);

        

        // Subscription plan

        Route::post('/add_subscription_plan', [SubscriptionController::class, 'subscription_add']);

        Route::get('/get_subscriptionplan/{id}', [SubscriptionController::class, 'get_subscription_byid']);

      

        Route::post('/update_subscriptionplan/{id}', [SubscriptionController::class, 'update_subscription_plan']);

        Route::get('/plandetails/{plan_id}', [SubscriptionController::class, 'plan_details']);

        Route::get('/get_plan_components/{plan_id}', [SubscriptionController::class, 'get_plan_component_details']);

        Route::get('/get_plan_classes/{plan_id}/{comp_id}', [SubscriptionController::class, 'get_plan_classes']);

        Route::post('/add_component_details', [SubscriptionController::class, 'add_plan_details']);

        

        // hhp landing page

        Route::post('/add_banner_settings', [HomeController::class, 'hhp_banner_settings']);

        Route::post('/add_about_us_settings', [HomeController::class, 'hhp_aboutus_settings']);

        Route::post('/add_feature_settings', [HomeController::class, 'hhp_feature_settings']);

        Route::post('/add_news_settings', [HomeController::class, 'hhp_news_settings']);

        Route::post('/add_testimonials_settings', [HomeController::class, 'hhp_testimonials']);

        Route::post('/add_contact_settings', [HomeController::class, 'hhp_contactus_settings']);

        Route::get('/get_subgroups/{sub_group}/{lang}', [HomeController::class, 'get_subgroups_contents']);

        Route::post('/school_settings', [SettingsController::class, 'school_settings']);



        //school_cms


         Route::get('/cms_settings/{model_id}/{type}', [CMSController::class, 'cms_settings']);
         Route::post('/cms_settings_update/{type}', [CMSController::class, 'cms_settings_update']);

         Route::post('/add_banner_settings_school', [CMSController::class, 'school_banner_settings']);

        Route::post('/add_about_us_settings_school', [CMSController::class, 'school_aboutus_settings']);

        Route::post('/add_feature_settings_school', [CMSController::class, 'school_feature_settings']);

         Route::post('/add_news_settings_school', [CMSController::class, 'school_news_settings']);

         Route::post('/add_testimonials_settings_school', [CMSController::class, 'school_testimonials']);

         Route::post('/add_contact_settings_school', [CMSController::class, 'school_contactus_settings']);

         Route::get('/get_subgroups_school/{sub_group}/{lang}/{id}', [CMSController::class, 'school_subgroups_contents']);

       // Route::post('/school_settings_school', [CMSController::class, 'school_settings']);

        

        //Students

        Route::post('/add_student', [StudentsController::class, 'student_add']);

        Route::get('/students_list', [StudentsController::class, 'all_students']);

        Route::delete('/delete_student/{id}', [StudentsController::class, 'student_destroy']);

      

        Route::post('/update_student/{id}', [StudentsController::class, 'student_update']);

        Route::post('/activate_new_plan', [StudentsController::class, 'activate_new_plan']);

        Route::get('/student_status/{id}/{status}', [StudentsController::class, 'student_activation']);


        

        //components

        Route::post('/components_add', [ComponentController::class, 'add_components']);

        Route::post('/components_update/{id}', [ComponentController::class, 'update_components']);


        //Route::get('/components_list', [ComponentController::class, 'component_list']);
        
        Route::get('/components_list_with_sessions/{id}', [ComponentController::class, 'component_list_with_sessions']);
        
        

 //added by robin on 30-09-2022 

       



        Route::get('/components_delete/{id}', [ComponentController::class, 'component_delete']);
        
        Route::get('/get_price_hours/{id}', [ComponentMapController::class, 'get_price_hours']);

        Route::get('/get_mode_of_learning_schoolid/{id}', [ComponentController::class, 'get_mode_of_learning_schoolid']);


        

        

        Route::get('/componentfields_list', [ComponentFieldsController::class, 'componentfields_list']);

        //moved by robin on23-09-2022

      Route::get('/get_evaluation_list/{id}', [PoliceController::class, 'get_evaluation_list']);
      
      Route::post('/update_evaluation_status/{id}', [PoliceController::class, 'update_evaluation_status']);
      
      
        /*added by robin on 22-09-2022 */

Route::post('store__evaluation_result', [EvaluationResultsController::class,'store__evaluation_result']);
/*added by robin on 22-09-2022 */







    });



        // Classroom section in backend	

        Route::post('/add_classroom', [SchoolController::class, 'add_class_room']);	

        Route::get('/get_classroom_with_school_id/{id}', [SchoolController::class, 'get_classroom_with_school_id']);
	Route::get('/classroom/all/{id}', [SchoolController::class, 'get_classroom_with_school_id']);

        Route::get('/get_classroom_with_id/{id}', [SchoolController::class, 'get_classroom_with_id']);	

        Route::post('/update_classroom', [SchoolController::class, 'update_classroom']);	

        Route::delete('/delete_classroom/{id}', [SchoolController::class, 'delete_classroom']);	

        // Room types	

        Route::post('/add_room_types', [SchoolController::class, 'add_room_types']);	

        Route::get('/get_room_types_with_id/{id}', [SchoolController::class, 'get_room_types_with_id']);	

        Route::get('/get_room_types_with_school_id/{id}', [SchoolController::class, 'get_room_types_with_school_id']);	

        Route::post('/update_room_types', [SchoolController::class, 'update_room_types']);	

        Route::delete('/delete_room_type/{id}', [SchoolController::class, 'delete_room_type']);	

        	

        //Ended room types	

        //Room functions	

        Route::post('/add_room_functions', [SchoolController::class, 'add_room_functions']);  	

        Route::get('/get_room_functions_with_id/{id}', [SchoolController::class, 'get_room_functions_with_id']);	

        Route::get('/get_room_functions_with_school_id/{id}', [SchoolController::class, 'get_room_functions_with_school_id']);	

        Route::post('/update_room_functions', [SchoolController::class, 'update_room_functions']);  	

        Route::delete('/delete_room_functions/{id}', [SchoolController::class, 'delete_room_functions']);	

        	

        //Room functions ended	

      



        //vehicle types

        Route::post('/add_vehicle_type', [SchoolController::class, 'add_vehicle_type']);  

        Route::get('/get_vehicle_type_with_id/{id}', [SchoolController::class, 'get_vehicle_type_with_id']);

        Route::get('/get_vehicle_type_all', [SchoolController::class, 'get_vehicle_type_all']);
        Route::get('/get_vehicle_type_schoolid/{id}', [SchoolController::class, 'get_vehicle_type_schoolid']);

        Route::get('/get_vehicle_mode_all', [SchoolController::class, 'get_vehicle_mode_all']);
        
       Route::get('/get_gear_all', [SchoolController::class, 'get_gear_all']);



        Route::post('/update_vehicle_type', [SchoolController::class, 'update_vehicle_type']);  

        Route::delete('/delete_vehicle_type/{id}', [SchoolController::class, 'delete_vehicle_type']);	

        

        //ended vehicle types

        //Vehicle Purpose started

        Route::get('/get_vehicle_purpose_all', [SchoolController::class, 'get_vehicle_purpose_all']);

    

        //ended Vehicle Purpose

        //VEHICLE BRAND



        Route::post('/add_vehicle_brand', [SchoolController::class, 'add_vehicle_brand']);  

        Route::get('/get_vehicle_brand_with_id/{id}', [SchoolController::class, 'get_vehicle_brand_with_id']);
        
        Route::get('/get_vehicle_brand_with_schoolid/{id}', [SchoolController::class, 'get_vehicle_brand_with_schoolid']);

        Route::get('/get_vehicle_brand_all', [SchoolController::class, 'get_vehicle_brand_all']);

        Route::post('/update_vehicle_brand', [SchoolController::class, 'update_vehicle_brand']);  

        Route::delete('/delete_vehicle_brand/{id}', [SchoolController::class, 'delete_vehicle_brand']);	







        //ENDED VEHICLE BRAND



        //ADD Vehicle 

        Route::post('/add_vehicle', [SchoolController::class, 'add_vehicle']);  

        Route::get('/list_vehicles_by_schoolid/{id}', [SchoolController::class, 'list_vehicles_by_schoolid']);  
        Route::get('/vehicle/all/{id}', [SchoolController::class, 'list_vehicles_by_schoolid']);  


        Route::get('/get_vehicle_by_id/{id}/{schoolid}', [SchoolController::class, 'get_vehicle_by_id']);  

        Route::post('/update_vehicle', [SchoolController::class, 'update_vehicle']);  

        Route::delete('/delete_vehicle/{id}', [SchoolController::class, 'delete_vehicle']);	



        //Ended Adding Vehicles



       // CIRCUITS



        Route::post('/add_circuit', [SchoolController::class, 'add_circuit']);  

        Route::get('/list_circuit_by_schoolid/{id}', [SchoolController::class, 'list_circuit_by_schoolid']);  

        Route::get('/get_circuit_by_id/{id}', [SchoolController::class, 'get_circuit_by_id']);  

        Route::post('/update_circuit', [SchoolController::class, 'update_circuit']);  

        Route::delete('/delete_circuit/{id}', [SchoolController::class, 'delete_circuit']);	



       //Ended Circuits
       
       


        //Session_freshsoft api route start here
        Route::get('/session/all', [SessionController::class, 'index']);
        Route::post('/session/store', [SessionController::class, 'store']);
        Route::get('/session/show/{id?}', [SessionController::class, 'show']);
        Route::get('/session/edit/{id?}', [SessionController::class, 'edit']);
        Route::post('/session/update/{id?}', [SessionController::class, 'update']);
        Route::delete('/session/delete/{id?}', [SessionController::class, 'destroy']);
        //Session api route end here

        //PreSchedule api route start here
       /* Route::get('/preschedule/all', [PreScheduleController::class, 'index']);
        Route::post('/preschedule/store', [PreScheduleController::class, 'store']);
        Route::get('/preschedule/show/{id?}', [PreScheduleController::class, 'show']);
        Route::get('/preschedule/edit/{id?}', [PreScheduleController::class, 'edit']);
        Route::post('/preschedule/update/{id?}', [PreScheduleController::class, 'update']);
        Route::delete('/preschedule/delete/{id?}', [PreScheduleController::class, 'destroy']);*/
        //PreSchedule api route end here

        //Schedule api route start here
        /*Route::get('/schedule/all/{id?}', [MainScheduleController::class, 'index']);
        Route::get('/schedule/all', [MainScheduleController::class, 'index']);
        Route::post('/schedule/store', [MainScheduleController::class, 'store']);
        Route::get('/schedule/show/{id?}', [MainScheduleController::class, 'show']);
        Route::get('/schedule/edit/{id?}', [MainScheduleController::class, 'edit']);
        Route::post('/schedule/update/{id?}', [MainScheduleController::class, 'update']);
        Route::delete('/schedule/delete/{id?}', [MainScheduleController::class, 'destroy']);
        Route::post('/schedule/available/{school_id?}', [MainScheduleController::class, 'available']);*/
        
        Route::get('/schedule/all/{id?}', [MainScheduleGroupController::class, 'index']);
        Route::get('/unpublish_schedule/{id}', [MainScheduleGroupController::class, 'unpublish_Schedule']);
        Route::get('/on_click_of_schedule/{active_waiting_list_id}', [Waitinglist_Controller::class, 'on_click_of_schedule']);


        Route::post('/schedule/store', [MainScheduleGroupController::class, 'store']);
        Route::get('/schedule/show/{id?}', [MainScheduleGroupController::class, 'show']);
        Route::get('/schedule/show_sessions/{schedule_id?}/{session_id?}', [MainScheduleGroupController::class, 'show_sessions']);

        Route::get('/schedule/edit/{id?}', [MainScheduleGroupController::class, 'edit']);
        Route::post('/schedule/update/{id?}', [MainScheduleGroupController::class, 'update']);
        Route::post('/schedule/update_session/{id?}', [MainScheduleController::class, 'update']);
        Route::any('/schedule/update_status/{id?}', [MainScheduleGroupController::class, 'updateStatus']);
        Route::delete('/schedule/delete/{id?}', [MainScheduleGroupController::class, 'destroy']);
        Route::delete('/schedule/delete_session/{id?}', [MainScheduleController::class, 'destroy']);
        Route::post('/schedule/available/{school_id?}', [MainScheduleGroupController::class, 'available']);
        //Schedule api route end here

        //PreSchedule api route start here
        Route::get('/allocated/all', [AllocateController::class, 'index']);
        Route::post('/allocated/store', [AllocateController::class, 'store']);
        Route::get('/allocated/show/{id?}', [AllocateController::class, 'show']);
        Route::get('/allocated/edit/{id?}', [AllocateController::class, 'edit']);
        Route::post('/allocated/update/{id?}', [AllocateController::class, 'update']);
        Route::delete('/allocated/delete/{id?}', [AllocateController::class, 'destroy']);
        //PreSchedule api route end here

        //Circuit api route start here
        Route::get('/circuit/all/{id?}', [CircuitController::class, 'index']);
        // Route::get('/circuit/all', [CircuitController::class, 'index']);
        Route::get('/circuit/search', [CircuitController::class, 'search']);
        Route::post('/circuit/store', [CircuitController::class, 'store']);
        Route::get('/circuit/show/{id?}', [CircuitController::class, 'show']);
        Route::get('/circuit/edit/{id?}', [CircuitController::class, 'edit']);
        Route::post('/circuit/update/{id?}', [CircuitController::class, 'update']);
        Route::delete('/circuit/delete/{id?}', [CircuitController::class, 'destroy']);
        //Circuit api route end here

        //Simulator api route start here
        
        
       Route::get('/simulator/all/{id?}', [SimulatorController::class, 'index']);
      
       //Route::get('/simulator/all', [SimulatorController::class, 'index']);
        Route::post('/simulator/store', [SimulatorController::class, 'store']);
        Route::get('/simulator/show/{id?}', [SimulatorController::class, 'show']);
        Route::get('/simulator/edit/{id?}', [SimulatorController::class, 'edit']);
        Route::post('/simulator/update/{id?}', [SimulatorController::class, 'update']);
        Route::delete('/simulator/delete/{id?}', [SimulatorController::class, 'destroy']);
        //Simulator api route end here






    // Ended  Classroom section in backend

        // getting the school datas in frontend



         Route::get('/school_data/{id}', [SchoolController::class, 'get_school_info']);



         //getting the countries list



        Route::get('/get_countries', [CommonController::class, 'country_list']);

        Route::get('/get_city/{id}', [CommonController::class, 'get_cities']);
        
        Route::get('/get_province/', [CommonController::class, 'get_province']);




        Route::get('/all_schools_list', [FrontendController::class, 'schools_list_all']);



        Route::get('/get_student_id/{id}', [StudentsController::class, 'get_student_info']);





        Route::post('/update_student_profile', [StudentsController::class, 'update_student_profile']);

        Route::post('/update_license_details', [StudentsController::class, 'update_license_details']);



        // For the student offline registration



        Route::post('/student_offline_registration', [StudentsController::class, 'student_offline_registration']);

		

		Route::get('/resources_list', [ResourcesController::class, 'resources_list']);

        Route::resource('communicationmode', CommunicationModeController::class);

		Route::resource('trainingmode', TrainingModeController::class);



		Route::post('/component_map', [ComponentMapController::class, 'store']);
		Route::get('/component_map/{id}', [ComponentMapController::class, 'show']);
		Route::post('/component_map/{id}', [ComponentMapController::class, 'update']);

      
      
		


    //Testimonial of hhp landing page

    Route::get('/testimonials_hhp', [TestimonialsController::class, 'testimonials_hhp']);
    Route::get('/testimonials_id/{id}', [TestimonialsController::class, 'testimonials_id']);

       // TRAINER MOBILEAPPLICATION



       Route::get('/get_trainer_profile/{id}', [TrainerController::class, 'get_trainer_profile']);

    Route::get('/foo', function () {
        Artisan::call('storage:link');
    });

    Route::post('/forgot_password_trainer',[SuperAdminController::class, 'forgot_password_trainer']);
    Route::post('/reset_password_trainer', [SuperAdminController::class, 'reset_password_trainer'])->name('password.update');




    // LEAVE SECTION START

    Route::get('/get_leave_types/{id}', [LeaveController::class, 'get_leave_types']);
    Route::post('/apply_leave', [LeaveController::class, 'apply_leave']);

    // ENDED LEAVE SECTION
    Route::get('/students_lists/{id}', [StudentsController::class, 'student_lists']);
 
    Route::get('/organization/all', [OrganizationController::class, 'index']);
       
    Route::get('/get_description/{id}', [LicenseController::class, 'get_license']);

    Route::get('/schools_gender_list', [SchoolController::class, 'schools_gender_list']);
        
    Route::get('/listing_schools1', [FrontendController::class, 'schools_list']);
        
    Route::resource('component_session', ComponentSessionsController::class); 
     
    Route::get('get_sessions_with_ids/{comp_id}/{mol_id}',[ ComponentSessionsController::class,'get_sessions_with_ids']); 
Route::get('get_sessions_with_idss/{comp_id}/{mol_id}/{school_id}',[ ComponentSessionsController::class,'get_sessions_with_ids']); 

     
    Route::get('/component_session/editdetails/{id}', [ComponentSessionsController::class, 'editdetails']);
     
    Route::resource('skills', SkillsController::class); 
    Route::get('/skills/editdetails/{id}', [SkillsController::class, 'editdetails']);
    Route::resource('skills_group', SkillsGroupController::class); 
    Route::get('/skills_group/editdetails/{id}', [SkillsGroupController::class, 'editdetails']);
    
    
    Route::resource('errors', ErrorsController::class); 
    Route::get('/errors/editdetails/{id}', [ErrorsController::class, 'editdetails']);
    Route::resource('errors_group', ErrorsGroupController::class); 
    Route::get('/errors_group/editdetails/{id}', [ErrorsGroupController::class, 'editdetails']);
    
    Route::resource('police_type', PoliceTypeController::class); 
    Route::get('/police_type/editdetails/{id}', [PoliceTypeController::class, 'editdetails']);
    
    Route::resource('police', PoliceController::class); 
    
    Route::post('police/add', [PoliceController::class,'store']); 
    Route::post('localpolice/add', [PoliceController::class,'police_add']); 
    
    Route::resource('id_type', IdTypeController::class); 
    Route::resource('levels', LevelsController::class); 
    
    Route::resource('exam_type', ExamTypeController::class);
    Route::get('/exam_type/editdetails/{id}', [ExamTypeController::class, 'editdetails']);
    
    Route::resource('exam', ExamController::class);
    Route::get('/exam/editdetails/{id}', [ExamController::class, 'editdetails']);
    
    Route::resource('holidays', HolidaysController::class);
    
    Route::get('/holidays/list/{id}', [HolidaysController::class, 'holiday_list']);
    
    Route::get('/vehicle_usage/list/', [SchoolController::class, 'get_vehicle_usage']);
    
    Route::get('/trainer_employment_type/list/', [TrainerController::class, 'trainer_employment_type']);
    
    Route::get('/trainer_standby/list/{id}', [TrainerController::class, 'get_standby_trainer']);
    Route::get('/trainer_reguler/list/{id}', [TrainerController::class, 'get_reguler_trainer']);
    
    Route::get('/vehicle_standby/list/{id}', [SchoolController::class, 'get_vehicle_standby']);
    Route::get('/vehicle_reguler/list/{id}', [SchoolController::class, 'get_vehicle_reguler']);
    Route::get('/get_subscriptionplan_front/{id}', [SubscriptionController::class, 'get_subscription_byid']);

    Route::get('/get_previous_licenses', [LicenseController::class, 'get_previous_licenses']);
    Route::delete('/subscriptionplan_delete/{id}', [SubscriptionController::class, 'delete_subscription_byid']);
    
    Route::resource('minor_errors_group', MinorerrorGroupController::class); 
    Route::get('/minor_errors_group/editdetails/{id}', [MinorerrorGroupController::class, 'editdetails']);
    Route::get('/minor_errorgroup_list/{school_id}', [MinorerrorGroupController::class, 'minor_errorgroup_list']);
    
    
    Route::resource('minor_errors', MinorErrorController::class); 
    Route::get('/minor_errors/editdetails/{id}', [MinorErrorController::class, 'editdetails']);
    Route::get('/minor_error_list/{school_id}', [MinorErrorController::class, 'minor_error_list']);
    
    
    Route::resource('major_errors', MajorErrorController::class); 
    Route::get('/major_errors/editdetails/{id}', [MajorErrorController::class, 'editdetails']);
    Route::get('/major_error_list/{school_id}', [MajorErrorController::class, 'major_error_list']);
    
    
    /*added by robin on 21-09-2022 - start */

    Route::get('/evaluation_major_error_list/{school_id}/{license_id}/{sub_license_id}', [MajorErrorController::class, 'evaluation_major_error_list']);

    Route::get('/evaluation_minor_errorgroup_list/{school_id}/{license_id}/{sub_license_id}', [MinorerrorGroupController::class, 'evaluation_minor_errorgroup_list']); 
    
    Route::get('/evaluation_minor_error_list/{school_id}/{license_id}/{sub_license_id}', [MinorErrorController::class, 'evaluation_minor_error_list']);
    /*added by robin on 21-09-2022 - end */


    // For the Home page
     
    Route::get('/main_licenses_home/{school_id?}', [LicenseController::class, 'get_main_license']);
    Route::get('/sub_license_list_home/{license_id}', [LicenseController::class, 'get_sub_license_lists']);
    Route::get('/sub_license_list_lv_one_home/{sub_license_id}', [LicenseController::class, 'get_sublicense_level_one']);
    Route::get('/sub_license_list_lv_two_home/{sublicense_level_1_id}', [LicenseController::class, 'get_sublicense_level_two']); 
    Route::get('/sub_license_list_lv_three_home/{sublicense_level_2_id}', [LicenseController::class, 'get_sublicense_level_three']);
    Route::post('/get_subscriptionplans_home', [SubscriptionController::class, 'get_subscription_home']);
    
    Route::get('/get_trainer_schedule/{id}', [TrainerController::class, 'get_trainer_schedule']);
    
    Route::get('/get_evaluation_schedule/{id}', [TrainerController::class, 'get_trainer_schedule']);

    // For the Waiting Lists
    
    Route::get('/primary_waitinglist_school_id/{id}', [Waitinglist_Controller::class, 'primary_waitinglist_school_id']);
    Route::get('/primary_waitinglist_regular_school_id/{id}', [Waitinglist_Controller::class, 'primary_waitinglist_regular_school_id']);
     Route::get('/get_evaluation_status', [Waitinglist_Controller::class, 'get_evaluation_status']);
    Route::get('/get_waitinglist_type', [Waitinglist_Controller::class, 'get_waitinglist_type']);
    Route::get('/view_primary_waitinglist/{id}', [Waitinglist_Controller::class, 'view_primary_waitinglist']);
    Route::post('/primary_waitinglist_search', [Waitinglist_Controller::class, 'primary_waitinglist_search']);
    
    Route::resource('student_notification', StudentNotificationController::class); 
    
  //  Route::get('/get_evaluation_list/{id}', [PoliceController::class, 'get_evaluation_list']);
    

    // Route::post('/update_evaluation_status/{id}', [PoliceController::class, 'update_evaluation_status']);
    
    
    Route::get('/get_practical_list/{id}', [PoliceController::class, 'get_practical_list']);
    
    Route::post('/update_practical_status/{id}', [PoliceController::class, 'update_practical_status']);

    Route::get('/police_by_school/{id}', [PoliceController::class, 'police_by_school']);
    Route::resource('police_notification', PoliceNotificationController::class); 

    Route::post('/police_login', [PoliceController::class, 'police_login']);
    
    Route::post('/regional_police_login', [PoliceController::class, 'regional_police']);
    
    
    Route::post('/national_police_login', [PoliceController::class, 'national_police']);

    
    Route::resource('police_notification', PoliceNotificationController::class); 

    Route::get('police_notification_list/{id}', [PoliceNoitificationController::class,'police_notification_list']); 
    
    Route::resource('exam_results', ExamResultController::class); 
    
    
   Route::resource('error_settings', ErrorsSettingsController::class);
   
   Route::get('error_settings/list/{id}', [ErrorsSettingsController::class,'list']); 

   Route::get('get_schedule_type', [MainScheduleGroupController::class,'get_schedule_type']); 
   
  Route::get('/get_student_plan_update/{student_id}/{plan_id}', [StudentController::class, 'get_student_plan_update']);
  
//   Route::get('/get_student_plan_update/{student_id}/{plan_id}', [StudentController::class, 'get_student_plan_update']);
  
  Route::post('/get_subscriptionplans_evaluation_home', [SubscriptionController::class, 'get_subscriptionplans_evaluation_home']);
//   Route::post('/get_subscriptionplans_regular_home', [SubscriptionController::class, 'get_subscriptionplans_regular_home']);
  
  Route::post('/going_after_payment', [SubscriptionController::class, 'going_after_payment']);
  
Route::resource('evaluation_results', EvaluationResultsController::class);

Route::resource('practical_results', PracticalResultsController::class);


Route::post('get_evaluation_result', [EvaluationResultsController::class,'get_evaluation_result']);

Route::post('get_practical_result', [PracticalResultsController::class,'get_practical_result']);

/*added by robin on 22-09-2022 */

//Route::post('store_evalidation_result', [EvaluationResultsController::class,'store_evalidation_result']);
/*added by robin on 22-09-2022 */




Route::get('get_evaluation_schedules/{id}', [SubscriptionController::class,'get_evaluation_schedules']); 

Route::get('get_mainplan_schedules/{id}/{student_id}', [SubscriptionController::class,'get_mainplan_schedules']); 

Route::get('get_confirmed_mainplan_schedules/{id}/{student_id}', [SubscriptionController::class,'get_confirmed_mainplan_schedules']); 

Route::get('get_evaluation_wl/{school_id}', [Waitinglist_Controller::class,'get_evaluation_wl']); 

Route::post('set_evaluation_schedule_on_wl', [SubscriptionController::class,'set_evaluation_schedule_on_wl']);
 
Route::get('/studen_grid_exams/{id}', [ExamController::class, 'studen_grid_exams']);

Route::post('/studen_grid_exams_byplan/{id}', [ExamController::class, 'studen_grid_exams_byplan']);

Route::post('/studen_grid_exams_bylicensetype/{id}', [ExamController::class, 'studen_grid_exams_bylicensetype']);

Route::post('/studen_grid_exams_bybatch/{id}', [ExamController::class, 'studen_grid_exams_bybatch']);




Route::resource('payment_invoices', PaymentInvoicesController::class);

Route::get('payment_invoices_with_school_id/{id}', [PaymentInvoicesController::class,'index']);

Route::get('payment_invoices/list/{id}', [PaymentInvoicesController::class,'invoices']);

Route::get('new_student_lists/{id}', [StudentsController::class,'new_student_lists']);


Route::get('theory_result', [ExamResultController::class,'theory_result']);

Route::get('practical_result', [ExamResultController::class,'practical_result']);

Route::get('waiting_list_based_on_plan/{id}',[Waitinglist_Controller::class,'waiting_list_based_on_plan']);

Route::get('schedule_list_based_on_plan/{id}',[Waitinglist_Controller::class,'schedule_list_based_on_plan']);

Route::get('get_invoice_list/{id}',[Waitinglist_Controller::class,'get_invoice_list']);

Route::get('main_plan_invoice_details/{id}',[SubscriptionController::class,'main_plan_invoice_details']);

Route::get('listing_plan_schedule_students/{id}',[Waitinglist_Controller::class,'listing_plan_schedule_students']);

Route::get('/trainer_leaves/{id}', [LeaveController::class, 'trainer_leaves']);

Route::get('/trainer_leaves_list', [LeaveController::class, 'trainer_leaves_list']);


Route::put('/leave_approve_reject/{id}', [LeaveController::class, 'leave_approve_reject']);



    
Route::put('/trainer_schedule_confirmation/{id}', [TrainerController::class, 'trainer_confirmation']);

Route::get('list_gender', [StudentController::class,'list_gender']);

Route::get('evaluation_waiting_list_based_plan/{id}',[Waitinglist_Controller::class,'evaluation_waiting_list_based_plan']);

Route::get('listing_evaluation_plan_schedule_students/{school_id}',[Waitinglist_Controller::class,'listing_evaluation_plan_schedule_students']);


    Route::get('/nationalpolice_by_school/{id}', [NationalPoliceController::class, 'nationalpolice_by_school']);
    
    Route::post('national_police/add', [NationalPoliceController::class,'national_police_add']); 

    Route::resource('national_police', NationalPoliceController::class); 


    Route::get('/regionalpolice_by_school/{id}', [RegionalPoliceController::class, 'regionalpolice_by_school']);
    
    Route::post('regional_police/add', [RegionalPoliceController::class,'regional_police_add']); 

    Route::resource('regional_police', RegionalPoliceController::class);


    Route::get('/get_trainer_notification/{id}', [TrainerController::class, 'get_trainer_notification']);
    
    Route::get('/registration_count/{id}', [SchoolAdminController::class, 'registration_count']);
    
     Route::get('/men_count/{id}', [SchoolAdminController::class, 'men_count']);
    
    Route::get('/women_count/{id}', [SchoolAdminController::class, 'women_count']);
    
    Route::post('/update_profile_image', [SchoolAdminController::class, 'updateProfileImage']);

    
    
    
    Route::get('/registration_count_today/{id}', [SchoolAdminController::class, 'registration_count_today']);
    
     Route::get('/men_count_today/{id}', [SchoolAdminController::class, 'men_count_today']);
    
    Route::get('/women_count_today/{id}', [SchoolAdminController::class, 'women_count_today']);
    
    
    
    

     
      Route::get('/licensetype_count/{id}', [SchoolAdminController::class, 'licensetype_count']);
      
       Route::get('/evaluation_count/{id}', [SchoolAdminController::class, 'evaluation_count']);

    Route::get('/get_active_waiting_list_components/{id}', [Waitinglist_Controller::class, 'get_active_waiting_list_components']);
    
    Route::get('/publish_the_awl/{id}', [Waitinglist_Controller::class, 'publish_the_awl']);

    
     Route::get('/get_the_student_datas_with_batch_id/{id}/{session_id}', [Waitinglist_Controller::class, 'get_the_student_datas_with_batch_id']);
     
       Route::get('/get_the_student_missed_datas_with_batch_id/{id}/{session_id}', [Waitinglist_Controller::class, 'get_the_student_missed_datas_with_batch_id']);
     
     Route::get('/get_the_student_datas_with_batch_id_session_list/{id}', [Waitinglist_Controller::class, 'get_the_student_datas_with_batch_id_session_list']);
     
     Route::get('/list_of_batches/{school_id}', [Waitinglist_Controller::class, 'list_of_batches']);
     
      Route::get('/list_of_batches_trainer/{trainer_id}', [Waitinglist_Controller::class, 'list_of_batches_trainer']);
     
     Route::get('/on_click_of_schedule_cancel/{active_waiting_list_id}', [Waitinglist_Controller::class, 'on_click_of_schedule_cancel']);

      Route::get('/getting_list_of_sessions/{active_waiting_list_id}', [Waitinglist_Controller::class, 'getting_list_of_sessions']);
      
      Route::get('/getting_list_of_session_before/{group_id}', [Waitinglist_Controller::class, 'getting_list_of_session_before']);
      
      Route::get('/update_attendence/{id}/{date}', [Waitinglist_Controller::class, 'update_attendence']);
      
      Route::get('/get_invoice_details/{payment_id}', [Waitinglist_Controller::class, 'get_invoice_details']);
      
      Route::get('/missed_session_list', [StudentsController::class, 'missed_session_list']);
      
    Route::get('/get_the_list_of_schedules/{id}', [Waitinglist_Controller::class, 'get_the_list_of_schedules']);
    

    //  Route::get('/get_the_wl_awl_data/{id}', [Waitinglist_Controller::class, 'get_the_wl_awl_data']);
     
   Route::post('/get_the_wl_awl_data', [Waitinglist_Controller::class, 'get_the_wl_awl_data']);
    
    
     /* added by robin on 20-09-2022 */
     Route::get('/get_evl_student_by_trainer/{trainer_id}', [Waitinglist_Controller::class, 'get_evl_student_by_trainer']);
     Route::get('/get_evl_students/{school_id}', [Waitinglist_Controller::class, 'get_evl_students']);

     
     

      /* added by robin on 20-09-2022 */

     
     
     
     
     Route::get('/local_today_count/{id}', [SchoolAdminController::class, 'local_today_count']);
     
     
     Route::post('/local_monthwise_count/{id}', [SchoolAdminController::class, 'monthwise_count']);
    
    
    Route::post('/local_yearwise_count/{id}', [SchoolAdminController::class, 'yearwise_count']);
     
    Route::post('/national_yearwise_count/{id}', [SchoolAdminController::class, 'national_yearwise_count']);
    Route::post('/national_monthwise_count/{id}', [SchoolAdminController::class, 'national_monthwise_count']);
    Route::get('/national_today_count/{id}', [SchoolAdminController::class, 'national_today_count']);

    


    Route::post('/regional_yearwise_count/{id}', [SchoolAdminController::class, 'regional_yearwise_count']);
    Route::post('/regional_monthwise_count/{id}', [SchoolAdminController::class, 'regional_monthwise_count']);
    Route::get('/regional_today_count/{id}', [SchoolAdminController::class, 'regional_today_count']);
    
    Route::post('/get_schedules_with_wl_awl_data', [Waitinglist_Controller::class, 'get_schedules_with_wl_awl_data']);

    Route::post('/move_to_awl', [Waitinglist_Controller::class, 'move_to_awl']);
    Route::post('/auto_move_to_awl', [Waitinglist_Controller::class, 'auto_move_to_awl']);
     
    Route::post('/move_to_wl', [Waitinglist_Controller::class, 'move_to_wl']);
    Route::post('/auto_move_to_wl', [Waitinglist_Controller::class, 'auto_move_to_wl']);
     
    Route::resource('extra_services', ExtraServicesController::class);
    
    Route::post('/publish_awl_list', [SubscriptionController::class, 'publish_awl_list']);
    
    Route::post('/extraservice_purchase', [StudentsController::class, 'extraservice_purchase']);

 Route::get('/published_schedules/{id}', [Waitinglist_Controller::class, 'published_schedules']);
 
 Route::get('/view_published_students/{id}', [Waitinglist_Controller::class, 'view_published_students']);
 
 
  Route::get('/get_the_student_activewaiting_list/{id}', [Waitinglist_Controller::class, 'get_the_student_activewaiting_list']);
     
  Route::get('/list_of_activewaitinglist/{school_id}', [Waitinglist_Controller::class, 'list_of_activewaitinglist']);
    
    
  Route::get('/list_of_misssedsession/{school_id}', [Waitinglist_Controller::class, 'list_of_misssedsession']);
     
     
  Route::get('/get_the_student_missedsession_list/{id}', [Waitinglist_Controller::class, 'get_the_student_missedsession_list']);
  
  
   Route::get('/schooladmin_dashboard/{id}', [SchoolAdminController::class, 'schooladmin_dashboard']);
     
    Route::get('/get_list_sessions/{id}', [Waitinglist_Controller::class, 'get_list_sessions']);
    
     Route::get('/get_list_of_plans/{id}', [Waitinglist_Controller::class, 'get_list_of_plans']);
    
     Route::get('/get_components_with_plan_id/{id}', [Waitinglist_Controller::class, 'get_components_with_plan_id']);
     
     
     Route::get('/list_of_schedules_wrt_datas/{plan_id}/{component_id}', [Waitinglist_Controller::class, 'list_of_schedules_wrt_datas']);
     
     
     Route::get('/list_of_sessions_wrt_schedule/{id}', [Waitinglist_Controller::class, 'list_of_sessions_wrt_schedule']);


    Route::get('/get_the_list_of_sessions/{id}', [Waitinglist_Controller::class, 'get_the_list_of_sessions']);
    
    
    Route::get('/get_batch_student_datas/{schedule_group_id}/{session_id}', [Waitinglist_Controller::class, 'get_batch_student_datas']);
    
    
     Route::get('/add_student_in_batch/{main_schedule_group}/{session_id}/{student_id}/{batch_id}', [Waitinglist_Controller::class, 'add_student_in_batch']);
    
    
   Route::get('/get_confirmed_schedules/{student_id}', [Waitinglist_Controller::class, 'get_confirmed_schedules']);
      
    Route::get('/change_status_of_invoice/{invoice_id}', [Waitinglist_Controller::class, 'change_status_of_invoice']);
      
     Route::post('testarray', [EvaluationResultsController::class,'testarray']);
      
    Route::resource('sms_type', SmsTypeController::class);

    Route::get('missed_session_invoice_list/{id}',[Waitinglist_Controller::class,'missed_session_invoice_list']);
    
    Route::post('/student_registration_backend', [StudentController::class, 'student_registration_backend']);
    Route::get('/component_get/{id}', [ComponentController::class, 'get_component']);
    Route::get('/get_lables_by_school_id/{id}', [ComponentController::class, 'get_label']);




    Route::get('/learningmode_dropdown/{id}', [ComponentController::class, 'learningmode_dropdown']);

    Route::get('/price_hours/{id}', [ComponentController::class, 'price_hours']);

    Route::get('/component_list_with_plantype/{id}/{plan_type_id}', [ComponentController::class, 'component_list_with_plantype']);
    Route::get('/student_profile', [App\Http\Controllers\StudentController::class, 'student_profile'])->name('student_profile');
    Route::get('/license_type_applied', [App\Http\Controllers\StudentController::class, 'license_type_applied'])->name('license_type_applied');
    Route::get('/payment_details', [App\Http\Controllers\StudentController::class, 'payment_details'])->name('payment_details');
    Route::get('/all_session_details', [App\Http\Controllers\StudentController::class, 'all_session_details'])->name('all_session_details');
    Route::get('/sch_proposed_booked', [App\Http\Controllers\StudentController::class, 'sch_proposed_booked'])->name('sch_proposed_booked');
    Route::get('/evalution_details', [App\Http\Controllers\StudentController::class, 'evalution_details'])->name('evalution_details');
    Route::get('/all_main_license/{school_id?}', [LicenseController::class, 'get_license_lists']);
            Route::get('/components_list/{id}', [ComponentController::class, 'component_list']);
            Route::get('/components_map_by_id/{id}', [ComponentController::class, 'get_session_time']);



    
});





