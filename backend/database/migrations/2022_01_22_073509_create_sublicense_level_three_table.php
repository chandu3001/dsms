<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSublicenseLevelThreeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sublicense_level_three', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->binary('image')->nullable();
            $table->string('gender');
            $table->integer('parent_id');
            $table->integer('license_type_id');
            $table->integer('sublicense_level_1_id');
            $table->integer('sublicense_level_2_id');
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
        Schema::dropIfExists('sublicense_level_three');
    }
}
