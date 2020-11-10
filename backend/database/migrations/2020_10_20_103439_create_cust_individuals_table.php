<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCustIndividualsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cust_individuals', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->string('present_address')->nullable();
            $table->string('present_city')->nullable();
            $table->string('present_post_code')->nullable();
            $table->string('present_country')->nullable();
            $table->string('perm_address')->nullable();
            $table->string('perm_city')->nullable();
            $table->string('perm_post_code')->nullable();
            $table->string('perm_country')->nullable();
            $table->tinyInteger('is_phone_verified')->default('0');
            $table->tinyInteger('is_otp')->default('1');
            $table->tinyInteger('is_verified')->default('0');            
            $table->date('verified_date')->nullable();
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
        Schema::dropIfExists('cust_individuals');
    }
}
