<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->string('preschedule_id')->nullable();
            $table->string('student_per_session')->nullable();
            $table->string('book')->nullable();
            $table->string('num_of_sessions')->nullable();
            $table->string('trainer_mode')->nullable();
            $table->string('allowed_num_of_session_per_day_per_student')->nullable();
            $table->string('repeat_num_of_days')->nullable();
            $table->string('available_trainers')->nullable();
            $table->string('backup_trainers')->nullable();
            $table->string('available_vehicles')->nullable();
            $table->string('backup_vahicles')->nullable();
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
        Schema::dropIfExists('schedules');
    }
}
