<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

class AdminPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

      
        Permission::findOrCreate('super_admin_dashboard_access');
        Permission::findOrCreate('school_admin_dashboard_access');


        $role = Role::findOrCreate('superadmin');

        $role->givePermissionTo(Permission::all());
    }


}
