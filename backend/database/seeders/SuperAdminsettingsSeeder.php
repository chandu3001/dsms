<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SuperAdminsettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'banner',
            'settings_key'    => 'banner_title',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'banner',
            'settings_key'    => 'banner_description',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'banner',
            'settings_key'    => 'banner_image',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'about_us',
            'settings_key'    => 'about_title',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'about_us',
            'settings_key'    => 'about_description',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'about_us',
            'settings_key'    => 'about_us_image',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);


        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'feature',
            'settings_key'    => 'feature_title',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'feature',
            'settings_key'    => 'feature_description',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'feature',
            'settings_key'    => 'feature_sub_title1',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'feature',
            'settings_key'    => 'feature_sub_title2',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'feature',
            'settings_key'    => 'feature_sub_title3',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'feature',
            'settings_key'    => 'feature_sub_title4',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'feature',
            'settings_key'    => 'feature_sub_description1',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'feature',
            'settings_key'    => 'feature_sub_description2',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'feature',
            'settings_key'    => 'feature_sub_description3',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'feature',
            'settings_key'    => 'feature_sub_description4',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'feature',
            'settings_key'    => 'feature_image1',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'feature',
            'settings_key'    => 'feature_image2',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'feature',
            'settings_key'    => 'feature_image3',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'feature',
            'settings_key'    => 'feature_image4',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'news',
            'settings_key'    => 'news_title',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'news',
            'settings_key'    => 'news_description',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'news',
            'settings_key'    => 'content_title1',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'news',
            'settings_key'    => 'content_title2',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'news',
            'settings_key'    => 'content_description1',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'news',
            'settings_key'    => 'content_description2',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'news',
            'settings_key'    => 'content_image1',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'news',
            'settings_key'    => 'content_image2',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'testimonial',
            'settings_key'    => 'testimonial_title',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'testimonial',
            'settings_key'    => 'testimonial_description',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'contact_us',
            'settings_key'    => 'contact_title',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'contact_us',
            'settings_key'    => 'contact_description',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'contact_us',
            'settings_key'    => 'contact_address',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'contact_us',
            'settings_key'    => 'contact_email',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

        DB::table('super_admin_core_settings')->insert([
            'groups'        => 'hhp_landing_page',
            'sub_groups'    => 'contact_us',
            'settings_key'    => 'contact_phone',
            'settings_value'    => '',
            'created_at'        => date("Y-m-d H:i:s"),
        ]);

    }
}
