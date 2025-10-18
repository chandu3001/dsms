<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePreSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pre_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('name_english')->nullable();
            $table->string('name_arabic')->nullable();
            $table->string('subscription_id')->nullable();
            $table->string('component_id')->nullable();
            $table->string('schedule_type')->nullable();
            $table->string('status')->nullable();
            $table->string('date')->nullable();
            $table->string('legal_capacity')->nullable();
            $table->string('avoided_days')->nullable();
            $table->string('school_id')->nullable();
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
        Schema::dropIfExists('pre_schedules');
    }
}
