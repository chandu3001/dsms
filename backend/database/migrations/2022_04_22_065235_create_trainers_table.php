<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrainersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trainers', function (Blueprint $table) {
            $table->id();
                $table->string('name_english');
                $table->string('name_arabic');
                $table->string('email');
                $table->string('phone');
                $table->string('family_name_english');
                $table->string('gender');
                $table->string('user_name');
                $table->string('nationality');
                $table->string('password');
                $table->string('certifications');
                $table->string('date_of_birth');
                $table->string('employee_type');
                $table->integer('age');
                $table->string('trainer_type');
                $table->string('working_timing');
                $table->string('speciality');
                $table->string('outdoor_training');
                $table->string('extra_hours');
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
        Schema::dropIfExists('trainers');
    }
}
