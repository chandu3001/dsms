<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

class SuperAdminPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

            $super_admin_permissions = [
                                            'role_view',
                                            'role_create',
                                            'role_update',
                                            'role_delete',
                                            'multi_db_access',
                                            'single_db_access',
                                            'permission_view',
                                            'permission_create',
                                            'permission_update',
                                            'permission_delete',
                                            'school_setting_update',
                                            'general_Settings',
                                            'menu_view',
                                            'menu_create',
                                            'menu_update',
                                            'menu_delete',
                                            'footer_update',
                                            'page_view',
                                            'page_create',
                                            'page_update',
                                            'page_delete',
                                            'payment_settings',
                                            'sms_settings',
                                            'school_settings',
                                            'school_view',
                                            'school_create',
                                            'school_update',
                                            'school_delete',
                                            'user_view',
                                            'user_create',
                                            'user_update',
                                            'user_delete',
                                            'homepage_update',
                                            'school_reports_view',
                                            'testimonial_view',
                                            'testimonial_update'
                                        ];

            foreach ($super_admin_permissions as $key => $permission) {
                Permission::findOrCreate($permission);
            }

            $role = Role::findOrCreate('superadmin');

            foreach ($super_admin_permissions as $key => $permissions) {
                $role->givePermissionTo($permissions);
            }
            
    }


}
