<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('first_name_english');
            $table->string('first_name_arabc');
            $table->string('second_name_english');
            $table->string('second_name_arabic');
            $table->string('family_name_english');
            $table->string('family_name_arabic');
            $table->string('sex');
            $table->string('nationality');
            $table->string('id_type');
            $table->string('id_no');
            $table->string('province');
            $table->string('address');
            $table->string('phone');
            $table->string('email');
            $table->string('level');
            $table->string('date_of_birth');
            $table->string('sub_license');
            $table->string('license_type');
            $table->string('document');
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
        Schema::dropIfExists('students');
    }
}
