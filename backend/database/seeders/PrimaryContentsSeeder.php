<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrimaryContentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('primary_contents')->insert([
            'groups'         => 'gender',
            'content'        => 'Male',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'gender',
            'content'        => 'Female',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'gender',
            'content'        => 'Both',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'activity',
            'content'        => 'Theory Class',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'activity',
            'content'        => 'Practical Training',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'activity',
            'content'        => 'Simulator Training',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'activity',
            'content'        => 'Exam',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'activity_type',
            'content'        => 'Exam',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'activity_type',
            'content'        => 'Training',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'exam_type',
            'content'        => 'Theory',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'exam_type',
            'content'        => 'Practical',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'weekdays',
            'content'        => 'Monday',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'weekdays',
            'content'        => 'Tuesday',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'weekdays',
            'content'        => 'Wednesday',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'weekdays',
            'content'        => 'Thursday',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'weekdays',
            'content'        => 'Friday',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'weekdays',
            'content'        => 'Saturday',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'weekdays',
            'content'        => 'Sunday',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'part_of_day',
            'content'        => 'Morning',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('primary_contents')->insert([
            'groups'         => 'part_of_day',
            'content'        => 'Evening',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

    }
}
