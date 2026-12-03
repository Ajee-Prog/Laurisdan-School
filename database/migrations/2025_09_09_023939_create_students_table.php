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
            $table->bigIncrements('id');

            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('class_id')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->unsignedBigInteger('attendance_id')->nullable();

            $table->string('admission_no')->unique();
            $table->string('admission_date')->nullable();

            $table->string('student_code')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('middle_name');
            $table->date('date_of_birth')->nullable();
            $table->string('place_birth')->nullable();
            $table->string('gender')->nullable();
            $table->string('password')->nullable();
            $table->string('state')->nullable();
            $table->string('lga')->nullable();
            $table->string('nationality')->nullable();
            $table->string('address')->nullable();
            $table->string('medical_Att')->nullable();
            $table->string('parent_contact')->nullable();
            $table->string('religion')->nullable();
            $table->string('image')->nullable();
            $table->integer('school_open')->nullable();
            $table->integer('student_present')->nullable();
            $table->integer('student_absent')->nullable();
            $table->string('weight')->nullable();
            $table->string('height')->nullable();

            $table->timestamps();

            $table->index('parent_id');
            $table->index('attendance_id');

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            // $table->foreign('parent_id')->references('id')->on('parents')->onDelete('set null');
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('set null');



        });
    }



    /**
     *

     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('students');
    }
}
