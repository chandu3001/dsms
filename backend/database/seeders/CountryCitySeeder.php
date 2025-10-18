<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountryCitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        DB::table('countries')->insert([
            'name'        => 'Saudi Arabia',
            'nationality'    => 'Saudi Arabian',
            'code'   => 'SA',
            'country_code' => '+966',
        ]);

        DB::table('countries')->insert([
            'name'        => 'India',
            'nationality'    => 'Indian',
            'code'   => 'IND',
            'country_code'  => '+91',
        ]);


        DB::table('cities')->insert([
            'name'        => 'Riyadh',
            'code'   => 'RY',
            'country_id'  => '1',
        ]);

        DB::table('cities')->insert([
            'name'        => 'Dhamaam',
            'code'   => 'DH',
            'country_id'  => '1',
        ]);

        DB::table('cities')->insert([
            'name'        => 'Bengaluru',
            'code'   => 'BE',
            'country_id'  => '2',
        ]);

    }

}