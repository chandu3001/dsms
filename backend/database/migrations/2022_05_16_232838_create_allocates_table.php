<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAllocatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('allocates', function (Blueprint $table) {
            $table->id();
            $table->string('schedule_id')->nullable();
            $table->string('allocated_teacher')->nullable();
            $table->string('teacher_start_session')->nullable();
            $table->string('teacher_end_session')->nullable();
            $table->string('teacher_allocated_date')->nullable();
            $table->string('allocated_vehicles')->nullable();
            $table->string('vehicle_start_session')->nullable();
            $table->string('vehicle_end_session')->nullable();
            $table->string('vehicle_allocated_date')->nullable();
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
        Schema::dropIfExists('allocates');
    }
}
