<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSublicenseLevelOneTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sublicense_level_one', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->binary('image')->nullable();
            $table->string('gender');
            $table->integer('parent_id');
            $table->integer('license_type_id');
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
        Schema::dropIfExists('sublicense_level_one');
    }
}
