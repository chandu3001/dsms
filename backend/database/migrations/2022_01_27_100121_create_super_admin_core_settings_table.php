<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSuperAdminCoreSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('super_admin_core_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('groups')->nullable();
            $table->string('sub_groups')->nullable();
            $table->string('settings_key')->nullable();
            $table->string('settings_value')->nullable();
            $table->string('settings_arabic_value')->nullable();
            $table->binary('file_uploads')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('super_admin_core_settings');
    }
}
