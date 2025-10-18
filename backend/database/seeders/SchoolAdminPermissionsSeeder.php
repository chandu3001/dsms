<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

class SchoolAdminPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

            $school_admin_permissions = [
                                            's_role_view',
                                            's_role_create',
                                            's_role_update',
                                            's_role_delete',
                                            's_permission_view',
                                            's_permission_create',
                                            's_permission_update',
                                            's_permission_delete',
                                            's_school_setting_update',
                                            's_general_Settings',
                                            's_menu_view',
                                            's_menu_create',
                                            's_menu_update',
                                            's_menu_delete',
                                            's_footer_update',
                                            's_page_view',
                                            's_page_create',
                                            's_page_update',
                                            's_page_delete',
                                            's_payment_settings',
                                            's_sms_settings',
                                            's_school_settings',
                                            's_school_view',
                                            's_school_create',
                                            's_school_update',
                                            's_school_delete',
                                            's_user_view',
                                            's_user_create',
                                            's_user_update',
                                            's_user_delete',
                                            's_homepage_update',
                                            's_school_reports_view',
                                            's_testimonial_view',
                                            's_testimonial_update',
                                            's_student_view',
                                            's_student_create',
                                            's_student_update',
                                            's_student_delete',
                                            's_trainer_view',
                                            's_trainer_create',
                                            's_trainer_update',
                                            's_trainer_delete',
                                            's_trainer_schedule',
                                            's_schedule_view',
                                            's_schedule_create',
                                            's_schedule_update',
                                            's_schedule_delete',
                                            's_simulator_view',
                                            's_simulator_create',
                                            's_simulator_update',
                                            's_simulator_delete',
                                            's_simulator_schedule',
                                            's_room_view',
                                            's_room_create',
                                            's_room_update',
                                            's_room_delete',
                                            's_room_schedule',
                                            's_license_view',
                                            's_license_create',
                                            's_license_update',
                                            's_license_delete',
                                            's_sub_license_view',
                                            's_sub_license_create',
                                            's_sub_license_update',
                                            's_sub_license_delete',
                                            's_sub_license_level',
                                            's_plans_view',
                                            's_plans_create',
                                            's_plans_update',
                                            's_plans_delete',
                                            's_school_schedule',
                                            's_circuit_view',
                                            's_circuit_create',
                                            's_circuit_update',
                                            's_circuit_delete',
                                            's_circuit_schedule',
                                            's_vehicle_view',
                                            's_vehicle_create',
                                            's_vehicle_update',
                                            's_vehicle_delete',
                                            's_vehicle_schedule',
                                            's_fee_payments',
                                            's_vacation_requests',
                                            's_vacation_approves',
                                            's_feedback_view',
                                            's_feedback_update',
                                            's_theory_exam_create',
                                            's_theory_exam_results',
                                            's_exam_create',
                                            's_exam_results',
                                            's_practical_exam_create',
                                            's_practical_exam_results',
                                            's_training_programs',
                                            's_outdoor_schedules',
                                            's_schedules_wl_view',
                                            's_schedules_wl_update',
                                            's_circuit_wl_view',
                                            's_circuit_wl_update',
                                            's_simulator_wl_view',
                                            's_simulator_wl_update',
                                            's_theory_session_wl_view',
                                            's_theory_session_wl_update',
                                            's_theory_exam_wl_view',
                                            's_theory_exam_wl_update',
                                            's_practical_session_wl_view',
                                            's_practical_session_wl_update',
                                            's_practical_exam_wl_view',
                                            's_practical_exam_wl_update',
                                            's_school_reports',
                                            's_payment_reports',
                                            's_reports_license_issued',
                                            's_invoice_reports',
                                            's_attendance_reports',
                                            's_trainer_attendance_reports',
                                            's_student_attendance_reports',

                                        ];

            foreach ($school_admin_permissions as $key => $permission) {
                Permission::findOrCreate($permission);
            }

            $admin_role = Role::findOrCreate('schooladmin');
            $super_admin_role = Role::findOrCreate('superadmin');

            foreach ($school_admin_permissions as $key => $permissions) {
                $admin_role->givePermissionTo($permissions);
                $super_admin_role->givePermissionTo($permissions);
            }

    }


}
