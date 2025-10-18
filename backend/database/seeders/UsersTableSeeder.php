<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        DB::table('users')->insert([
            'name'        => 'Superadmin',
            'username'    => 'superadmin',
            'email'             => 'superadmin@dev.com',
            'password'          => bcrypt('admin123'),
            'phone'             => '112 666 888',
            'status'            => 1,
            'created_at'        => date("Y-m-d H:i:s"),

        ]);

        $user = \App\Models\User::where('email', 'superadmin@dev.com')->first();
        $user->assignRole('superadmin');

        DB::table('users')->insert([
            'name'        => 'Schooladmin',
            'username'    => 'schooladmin',
            'email'             => 'schooladmin@dev.com',
            'password'          => bcrypt('admin123'),
            'phone'             => '112 666 888',
            'status'            => 1,
            'created_at'        => date("Y-m-d H:i:s"),

        ]);

        $user = \App\Models\User::where('email', 'schooladmin@dev.com')->first();
        $user->assignRole('schooladmin');
    }

}