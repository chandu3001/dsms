<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\RoleController;
use App\Http\Controllers\SuperAdmin\SuperAdminController;
use App\Http\Controllers\SchoolAdmin\SchoolAdminController;
use App\Http\Controllers\SuperAdmin\SchoolController;
use App\Http\Controllers\SuperAdmin\LicenseController;
use App\Http\Controllers\SchoolAdmin\SubscriptionController;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\SuperAdmin\HomeController;
use App\Http\Controllers\SchoolAdmin\CMSController;
use App\Http\Controllers\SchoolAdmin\StudentsController;
use App\Http\Controllers\SchoolAdmin\ComponentController;
use App\Http\Controllers\SchoolAdmin\SettingsController;
use App\Http\Controllers\StudentAddDevController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\SchoolAdmin\ComponentFieldsController;
use App\Http\Controllers\SchoolAdmin\ResourcesController;
use App\Http\Controllers\SchoolAdmin\TestimonialsController;
use App\Http\Controllers\SchoolAdmin\ReviewController;
use App\Http\Controllers\SchoolAdmin\MenuController;
use App\Http\Controllers\SchoolAdmin\CommunicationModeController;
use App\Http\Controllers\SchoolAdmin\ComponentMapController;
use App\Http\Controllers\SchoolAdmin\TrainingModeController;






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





Route::group([
    'prefix' => 'auth'
], function () {
    Route::post('/schooladmin_login', [SchoolAdminController::class, 'schooladminlogin']);
     Route::post('/forgot_password', [SuperAdminController::class, 'forgot_password']);
    Route::post('/superadmin_login', [SuperAdminController::class, 'adminlogin']);
   // Route::post('/schooladmin_login', [SchoolAdminController::class, 'schooladminlogin']);
    Route::post('/admin_login_with_schoolid', [SchoolAdminController::class, 'schooladminlogin_id']);
    Route::post('/trainer_login', [SchoolAdminController::class, 'trainer_login']);
    Route::post('/registration_status_update/{id}', [SchoolAdminController::class, 'registration_status_update']);
    Route::post('/student_register', [StudentController::class, 'student_registration']);
    Route::post('/otp_verfiy', [StudentController::class, 'verify_student']);
    Route::post('/upload_documents', [StudentController::class, 'documents_upload']);
    Route::get('/school_licenses/{school_id}', [SubscriptionController::class, 'school_main_license']);
    Route::post('/category_tab_licenses', [FrontendController::class, 'school_tabs_licenses']);
    Route::post('/select_tab_licenses', [FrontendController::class, 'get_category_licenses']);
    Route::get('/hhp_homepage_contents/{lang?}', [FrontendController::class, 'hhp_landing_page_contents']);
    Route::get('/school_homepage_contents/{lang?}/{id}', [CMSController::class, 'school_landing_page_contents']);
    Route::get('/listing_schools', [FrontendController::class, 'schools_list']);
    Route::get('/school_details/{school_id}/{lang?}', [FrontendController::class, 'school_details']);
  	Route::get('/get_subscriptionplan_schoolid/{id}', [SubscriptionController::class, 'get_subscription_byid_school']);
    
    
    
  	 //trainer start api
    Route::get('/trainer/all', [TrainerController::class, 'index']);
    Route::post('/trainer/store', [TrainerController::class, 'store']);
    Route::get('/trainer/show/{id?}', [TrainerController::class, 'show']);
    Route::get('/trainer/edit/{id?}', [TrainerController::class, 'edit']);
    Route::post('/trainer/update/{id?}', [TrainerController::class, 'update']);
    Route::get('/trainer/delete/{id?}', [TrainerController::class, 'destroy']);
    Route::post('/trainer/search', [TrainerController::class, 'search']);
    // trainer end api 

    //studentSchoolAdmin api route start here
    Route::get('/student/all', [StudentAddDevController::class, 'index']);
    Route::post('/student/store', [StudentAddDevController::class, 'store']);
    Route::get('/student/show/{id?}', [StudentAddDevController::class, 'show']);
    Route::get('/student/edit/{id?}', [StudentAddDevController::class, 'edit']);
    Route::post('/student/update/{id?}', [StudentAddDevController::class, 'update']);
    Route::get('/student/delete/{id?}', [StudentAddDevController::class, 'destroy']);
    Route::post('student/search', [StudentAddDevController::class, 'search']);
    //studentSchoolAdmin api route end here

    //Organization api route start here
    Route::get('/organization/all', [OrganizationController::class, 'index']);
    Route::post('/organization/store', [OrganizationController::class, 'store']);
    Route::get('/organization/show/{id?}', [OrganizationController::class, 'show']);
    Route::get('/organization/edit/{id?}', [OrganizationController::class, 'edit']);
    Route::post('/organization/update/{id?}', [OrganizationController::class, 'update']);
    Route::get('/organization/delete/{id?}', [OrganizationController::class, 'destroy']);
    Route::post('organization/search', [OrganizationController::class, 'search']);
    Route::get('organization/invoice', [OrganizationController::class, 'invoice']);
    //Organization api route end here


  	
    
    
    
    Route::group(['middleware' => 'auth:api','cors', 'json.response'], function () {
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
    
        // Schools
        Route::post('/add_school', [SchoolController::class, 'school_add']);
        Route::post('/update_school/{id}', [SchoolController::class, 'school_update']);
        Route::delete('/delete_school/{id}', [SchoolController::class, 'school_destroy']);
        Route::get('/all_schools', [SchoolController::class, 'schools_list']);
        Route::get('/school/{id}', [SchoolController::class, 'get_school_info']);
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
        Route::post('/update_license', [LicenseController::class, 'license_update']);
        Route::delete('/delete_license/{id}', [LicenseController::class, 'license_destroy']);
        Route::get('/all_main_license/{school_id?}', [LicenseController::class, 'get_license_lists']);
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
        Route::get('/component_get/{id}', [ComponentController::class, 'get_component']);
        Route::get('/components_list', [ComponentController::class, 'component_list']);
        Route::get('/components_delete/{id}', [ComponentController::class, 'component_delete']);
        
        
        Route::get('/componentfields_list', [ComponentFieldsController::class, 'componentfields_list']);




    });

        // Classroom section in backend	
        Route::post('/add_classroom', [SchoolController::class, 'add_class_room']);	
        Route::get('/get_classroom_with_school_id/{id}', [SchoolController::class, 'get_classroom_with_school_id']);	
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
        Route::post('/update_vehicle_type', [SchoolController::class, 'update_vehicle_type']);  
        Route::delete('/delete_vehicle_type/{id}', [SchoolController::class, 'delete_vehicle_type']);	
        
        //ended vehicle types
        //Vehicle Purpose started
        Route::get('/get_vehicle_purpose_all', [SchoolController::class, 'get_vehicle_purpose_all']);
    
        //ended Vehicle Purpose
        //VEHICLE BRAND

        Route::post('/add_vehicle_brand', [SchoolController::class, 'add_vehicle_brand']);  
        Route::get('/get_vehicle_brand_with_id/{id}', [SchoolController::class, 'get_vehicle_brand_with_id']);
        Route::get('/get_vehicle_brand_all', [SchoolController::class, 'get_vehicle_brand_all']);
        Route::post('/update_vehicle_brand', [SchoolController::class, 'update_vehicle_brand']);  
        Route::delete('/delete_vehicle_brand/{id}', [SchoolController::class, 'delete_vehicle_brand']);	



        //ENDED VEHICLE BRAND

        //ADD Vehicle 
        Route::post('/add_vehicle', [SchoolController::class, 'add_vehicle']);  
        Route::get('/list_vehicles_by_schoolid/{id}', [SchoolController::class, 'list_vehicles_by_schoolid']);  
        Route::get('/get_vehicle_by_id/{id}', [SchoolController::class, 'get_vehicle_by_id']);  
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

    // Ended  Classroom section in backend
        // getting the school datas in frontend

         Route::get('/school_data/{id}', [SchoolController::class, 'get_school_info']);

         //getting the countries list

        Route::get('/get_countries', [CommonController::class, 'country_list']);
        Route::get('/get_city/{id}', [CommonController::class, 'get_cities']);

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





       // TRAINER MOBILEAPPLICATION

       Route::get('/get_trainer_profile/{id}', [TrainerController::class, 'get_trainer_profile']);


       // ENDED THE TRAINERS MOBILE APPLICATION
       Route::get('/storage_link', function () {
        Artisan::call('storage:link');
        dd('storage linked');
    });

});


